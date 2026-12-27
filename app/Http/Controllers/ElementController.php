<?php

namespace App\Http\Controllers;

use App\Berkas;
use App\Element;
use App\Indikator;
use App\Prodi;
use App\Score;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ElementController extends Controller
{
    public function index(Prodi $prodi)
    {
        $this->authorize('view-prodi', $prodi);
        $element = Element::where('prodi_id', $prodi->id)->get();

        return view('element.index', [
            'p' => $prodi,
            'e' => $element,
            'count_element' => $element->count(),
            'count_berkas' => $element->sum("count_berkas"),
            'score_hitung' => $element->sum("score_hitung"),
        ]);
    }

    public function tambahElement(Request $request)
    {
        $selectedProdi = null;
        $data = $request->validate(['prodi' => 'nullable|string|max:255']);
        $prodiReference = $data['prodi'] ?? null;

        if ($prodiReference) {
            $query = Prodi::with('jenjang')->where('kode', $prodiReference);
            if (ctype_digit($prodiReference)) {
                $query->orWhere('id', $prodiReference);
            }
            $selectedProdi = $query->firstOrFail();
        }

        if ($selectedProdi) {
            $this->authorize('manage-prodi', $selectedProdi);
        } else {
            abort_unless(Prodi::NotIn()->contains(function (Prodi $prodi) use ($request) {
                return $request->user()->can('manage-prodi', $prodi);
            }), 403);
        }

        return view('element.tambah', [
            'selectedProdi' => $selectedProdi,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate(['prodi_id' => 'required|integer|exists:prodis,id']);
        $prodi = Prodi::findOrFail($request->prodi_id);
        $this->authorize('manage-prodi', $prodi);

        $withinJenjang = function ($table) use ($prodi) {
            return Rule::exists($table, 'id')->where('jenjang_id', $prodi->jenjang_id);
        };
        $validated = $request->validate([
            'l1_id' => 'required|array|min:1',
            'l1_id.*' => ['required', 'integer', $withinJenjang('l1_s')],
            'l2_id' => 'nullable|array',
            'l2_id.*' => ['nullable', 'integer', $withinJenjang('l2_s')],
            'l3_id' => 'nullable|array',
            'l3_id.*' => ['nullable', 'integer', $withinJenjang('l3_s')],
            'l4_id' => 'nullable|array',
            'l4_id.*' => ['nullable', 'integer', $withinJenjang('l4_s')],
            'bobot' => 'required|numeric|min:0|max:9.99',
            'ind_id' => ['required', 'integer', $withinJenjang('indikators')],
        ]);

        $row = [];
        $l1 = array_values($validated['l1_id']);
        $l2 = array_values($validated['l2_id'] ?? []);
        $l3 = array_values($validated['l3_id'] ?? []);
        $l4 = array_values($validated['l4_id'] ?? []);
        $count = max(count($l1), count($l2), count($l3), count($l4));

        for ($i = 0; $i < $count; $i++) {
            $row[] = [
                'prodi_id' => $prodi->id,
                'l1_id' => isset($l1[$i]) ? $l1[$i] : ($l1[0] ?? 0),
                'l2_id' => isset($l2[$i]) ? $l2[$i] : 0,
                'l3_id' => isset($l3[$i]) ? $l3[$i] : 0,
                'l4_id' => isset($l4[$i]) ? $l4[$i] : 0,
                'bobot' => (float) $request->bobot,
                'score_berkas' => 0,
                'score_hitung' => 0,
                'count_berkas' => 0,
                'indikator_id' => $request->ind_id,
            ];
        }

        Element::insert($row);
        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Element Berhasil Dibuat</strong>
    </div>');
        return redirect()->route('element.show', $prodi->kode);

    }

    public function unggahBerkas(Element $element)
    {
        abort_unless($element->prodi, 404);
        $this->authorize('manage-prodi', $element->prodi);
        return view('element.unggah-berkas', [
            'element' => $element,
            'score' => Score::where('indikator_id', $element->indikator_id)->get(),
            'indikator' => Indikator::where('id', $element->indikator_id)->first(),
        ]);
    }

    public function storeBerkas(Request $request)
    {
        $data = $request->validate([
            'element_id' => 'required|integer|exists:elements,id',
            'file' => Berkas::FILE_RULE,
            'file_name' => 'required_with:file|nullable|string|max:255',
            'dec' => 'nullable|string',
            'score' => Berkas::SCORE_RULE,
        ]);
        $element = Element::findOrFail($data['element_id']);
        abort_unless($element->prodi, 404);
        $this->authorize('manage-prodi', $element->prodi);
        $prodi = $element->prodi;
        $filename = $request->hasFile('file') ? Berkas::storeFile($request->file('file')) : null;

        try {
            DB::transaction(function () use ($element, $data, $filename) {
                $element = Element::lockForUpdate()->findOrFail($element->id);

                if (!$filename && $element->berkas()->exists()) {
                    throw ValidationException::withMessages([
                        'file' => 'Elemen ini sudah memiliki berkas. Unggah PDF baru atau edit nilai berkas yang ada.',
                    ]);
                }

                if ($filename) {
                    $element->berkas()->create([
                        'prodi_id' => $element->prodi_id,
                        'l1_id' => $element->l1_id,
                        'l2_id' => $element->l2_id,
                        'l3_id' => $element->l3_id,
                        'l4_id' => $element->l4_id,
                        'file_name' => $data['file_name'],
                        'file' => $filename,
                        'dec' => $data['dec'] ?? null,
                        'score' => $data['score'],
                    ]);
                }

                $element->recalculateScore($data['score']);
            });
        } catch (\Throwable $exception) {
            if ($filename) {
                Storage::disk('local')->delete('document/' . $filename);
            }
            throw $exception;
        }

        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Berkas berhasil di simpan</strong>
    </div>');
        return redirect()->route('element.show', $prodi->kode);
    }

    public function lihatBerkas(Element $element)
    {
        abort_unless($element->prodi, 404);
        $this->authorize('view-prodi', $element->prodi);
        $berkas = $element->berkas()->get();

        return view('element.lihat-berkas', [
            'element' => $element,
            'berkas' => $berkas,
            'avg' => $element->score_berkas,
        ]);
    }

    public function akreditas(Element $element)
    {
        abort_unless($element->prodi, 404);
        $this->authorize('manage-prodi', $element->prodi);
        return view('element.akreditas', [
            'element' => $element,
        ]);
    }

    public function putAkreditas(Element $element, Request $request)
    {
        return $this->updateMinimum($element, $request, 'akreditasi', 'Terakreditasi');
    }

    public function unggul(Element $element)
    {
        abort_unless($element->prodi, 404);
        $this->authorize('manage-prodi', $element->prodi);
        return view('element.unggul', [
            'element' => $element,
        ]);
    }

    public function putUnggul(Element $element, Request $request)
    {
        return $this->updateMinimum($element, $request, 'unggul', 'Peringkat Unggul');
    }

    public function baik(Element $element)
    {
        abort_unless($element->prodi, 404);
        $this->authorize('manage-prodi', $element->prodi);
        return view('element.baik', [
            'element' => $element,
        ]);
    }

    public function putBaik(Element $element, Request $request)
    {
        return $this->updateMinimum($element, $request, 'baik', 'Peringkat Baik Sekali');
    }

    public function resetData(Element $element)
    {
        abort_unless($element->prodi, 404);
        $this->authorize('manage-prodi', $element->prodi);
        $prodi = $element->prodi;
        $files = DB::transaction(function () use ($element) {
            $element = Element::lockForUpdate()->findOrFail($element->id);
            $files = $element->berkas()->pluck('file');
            $element->berkas()->delete();
            $element->update([
                'score_berkas' => 0,
                'score_hitung' => 0,
                'count_berkas' => 0,
                'min_akreditasi' => 0,
                'status_akreditasi' => "F",
                'min_unggul' => 0,
                'status_unggul' => "F",
                'min_baik' => 0,
                'status_baik' => "F",
            ]);

            return $files;
        });
        $files->each(function ($file) {
            Berkas::deleteUnusedFile($file);
        });

        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Direset</strong></div>');
        return redirect()->route('element.show', $prodi->kode);
    }

    public function konfirHapus(Element $element)
    {
        abort_unless($element->prodi, 404);
        $this->authorize('manage-prodi', $element->prodi);
        return view('element.konfirmasi', [
            'element' => $element,
            'prodi' => Prodi::where('id', $element->prodi_id)->first(),
        ]);
    }

    public function delete(Element $element)
    {
        abort_unless($element->prodi, 404);
        $this->authorize('manage-prodi', $element->prodi);
        $prodi = $element->prodi;
        $files = DB::transaction(function () use ($element) {
            $element = Element::lockForUpdate()->findOrFail($element->id);
            $files = $element->berkas()->pluck('file');
            $element->berkas()->delete();
            $element->delete();

            return $files;
        });
        $files->each(function ($file) {
            Berkas::deleteUnusedFile($file);
        });

        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Dihapus</strong></div>');
        return redirect()->route('element.show', $prodi->kode);
    }

    public function detailElement(Element $element)
    {
        abort_unless($element->prodi, 404);
        $this->authorize('view-prodi', $element->prodi);
        return view('element.detail', [
            'element' => $element,
            'prodi' => Prodi::where('id', $element->prodi_id)->first(),
        ]);
    }

    public function putBobot(Element $element, Request $request)
    {
        abort_unless($element->prodi, 404);
        $this->authorize('manage-prodi', $element->prodi);
        $validated = $request->validate(['bobot' => 'required|numeric|min:0|max:9.99']);

        DB::transaction(function () use ($element, $validated) {
            $element = Element::lockForUpdate()->findOrFail($element->id);
            $element->bobot = $validated['bobot'];
            $element->recalculateScore($element->count_berkas ? 0 : $element->score_berkas);
        });

        return redirect()->to('/element/detail/' . $element->id);
    }

    private function updateMinimum(Element $element, Request $request, $type, $label)
    {
        abort_unless($element->prodi, 404);
        $this->authorize('manage-prodi', $element->prodi);
        $data = $request->validate(['min' => 'required|numeric|min:0|max:9.99']);
        $minimum = round((float) $data['min'], 2);
        $status = DB::transaction(function () use ($element, $type, $minimum) {
            $element = Element::lockForUpdate()->findOrFail($element->id);
            $status = $minimum > 0 ? ($element->score_hitung >= $minimum ? 'Y' : 'N') : 'F';
            $element->update([
                'min_' . $type => $minimum,
                'status_' . $type => $status,
            ]);

            return $status;
        });

        $messages = [
            'F' => 'Ketentuan nilai dinonaktifkan.',
            'Y' => 'Nilai sudah mencukupi untuk ' . $label . '.',
            'N' => 'Nilai belum mencukupi untuk ' . $label . '.',
        ];
        $class = $status === 'N' ? 'danger' : 'info';
        session()->flash('pesan', '<div class="alert alert-' . $class . '" role="alert">' . e($messages[$status]) . '</div>');

        return redirect()->route('element.show', $element->prodi->kode);
    }
}
