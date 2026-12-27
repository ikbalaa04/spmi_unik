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
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

class BerkasController extends Controller
{
    public function cari()
    {
        return view('berkas.cari');
    }

    public function hasil(Request $request)
    {
        $request->validate([
            'jenjang_id' => 'required|exists:jenjangs,id',
            'prodi_id' => 'required|exists:prodis,id',
            'l1_id' => 'nullable|array',
            'l1_id.*' => 'nullable|integer',
            'l2_id' => 'nullable|array',
            'l2_id.*' => 'nullable|integer',
            'l3_id' => 'nullable|array',
            'l3_id.*' => 'nullable|integer',
            'l4_id' => 'nullable|array',
            'l4_id.*' => 'nullable|integer',
        ]);

        $prodi = Prodi::findOrFail($request->prodi_id);
        $this->authorize('view-prodi', $prodi);
        $query = Berkas::where('prodi_id', $prodi->id);

        foreach (['l1_id', 'l2_id', 'l3_id', 'l4_id'] as $field) {
            $values = array_filter($request->input($field) ?? []);

            if (!empty($values)) {
                $query->whereIn($field, $values);
            }
        }

        $b = $query->get();

        return view('berkas.index', [
            'berkas' => $b,
        ]);

    }

    public function detail(Berkas $berkas)
    {
        abort_unless($berkas->prodi, 404);
        $this->authorize('view-prodi', $berkas->prodi);

        return view('berkas.detail', ['berkas' => $berkas]);
    }

    public function file(Berkas $berkas)
    {
        abort_unless($berkas->prodi, 404);
        $this->authorize('view-prodi', $berkas->prodi);
        abort_unless(preg_match('/^[a-zA-Z0-9]+\.pdf$/Di', $berkas->file), 404);

        $path = Storage::disk('local')->path('document/' . $berkas->file);
        if (!is_file($path)) {
            $path = resource_path('documents/' . $berkas->file);
        }
        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ])->setContentDisposition(ResponseHeaderBag::DISPOSITION_INLINE, $berkas->file);
    }

    public function edit(Berkas $berkas)
    {
        $element = Element::findOrFail($berkas->element_id);
        abort_unless($element->prodi, 404);
        $this->authorize('manage-prodi', $element->prodi);
        return view('berkas.edit', [
            'berkas' => $berkas,
            'element' => $element,
            'score' => Score::where('indikator_id', $element->indikator_id)->get(),
            'indikator' => Indikator::where('id', $element->indikator_id)->first(),
        ]);
    }

    public function put(Berkas $berkas, Request $request)
    {

        $element = Element::findOrFail($berkas->element_id);
        abort_unless($element->prodi, 404);
        $this->authorize('manage-prodi', $element->prodi);
        $prodi = $element->prodi;
        $data = $request->validate([
            'file' => Berkas::FILE_RULE,
            'file_name' => 'required|string|max:255',
            'dec' => 'nullable|string',
            'score' => Berkas::SCORE_RULE,
        ]);
        $filename = $request->hasFile('file') ? Berkas::storeFile($request->file('file')) : null;

        try {
            $previousFile = DB::transaction(function () use ($element, $berkas, $data, $filename) {
                $element = Element::lockForUpdate()->findOrFail($element->id);
                $berkas = $element->berkas()->findOrFail($berkas->id);
                $previousFile = $berkas->file;

                $berkas->update([
                    'file_name' => $data['file_name'],
                    'file' => $filename ?? $previousFile,
                    'dec' => $data['dec'] ?? null,
                    'score' => $data['score'],
                ]);
                $element->recalculateScore();

                return $previousFile;
            });
        } catch (\Throwable $exception) {
            if ($filename) {
                Storage::disk('local')->delete('document/' . $filename);
            }
            throw $exception;
        }

        if ($filename) {
            Berkas::deleteUnusedFile($previousFile);
        }

        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Berkas Berhasil Dibaharui <a href="/berkas/cari">Klik disini untuk mencari
                file</a></strong></div>');
        return redirect()->route('element.show', $prodi->kode);
    }

    public function hapus(Berkas $berkas)
    {
        $element = Element::findOrFail($berkas->element_id);
        abort_unless($element->prodi, 404);
        $this->authorize('manage-prodi', $element->prodi);
        $prodi = $element->prodi;
        $filename = DB::transaction(function () use ($element, $berkas) {
            $element = Element::lockForUpdate()->findOrFail($element->id);
            $berkas = $element->berkas()->findOrFail($berkas->id);
            $berkas->delete();
            $element->recalculateScore();

            return $berkas->file;
        });
        Berkas::deleteUnusedFile($filename);

        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Berkas Berhasil Dihapus</strong></div>');
        return redirect()->route('element.show', $prodi->kode);
    }
}
