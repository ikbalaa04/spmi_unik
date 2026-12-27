<?php

namespace App\Http\Controllers;

use App\Akreditasi;
use App\InstitutionAccreditation;
use App\Prodi;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AkreditasiController extends Controller
{
    public function publicIndex()
    {
        $akreditasis = Akreditasi::with(['prodi.jenjang'])
            ->whereHas('prodi')
            ->get()
            ->sortBy(function ($akreditasi) {
                return strtolower($akreditasi->prodi->name);
            })
            ->values();

        return view('home.akreditasi.index', [
            'institution' => InstitutionAccreditation::find(InstitutionAccreditation::RECORD_ID),
            'akreditasis' => $akreditasis,
        ]);
    }

    public function index()
    {
        return view('akreditasi.index', [
            'institution' => InstitutionAccreditation::find(InstitutionAccreditation::RECORD_ID),
            'akreditasis' => Akreditasi::with(['prodi.jenjang'])
                ->whereHas('prodi')
                ->orderBy('prodi_id')
                ->get(),
            'prodis' => Prodi::with(['jenjang', 'akreditasi'])
                ->whereNotIn('id', [0])
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        Akreditasi::create($data);

        return redirect()
            ->route('akreditasi.admin.index')
            ->with('pesan', 'Data akreditasi berhasil ditambahkan.');
    }

    public function update(Request $request, Akreditasi $akreditasi)
    {
        $data = $this->validateData($request, $akreditasi);
        $akreditasi->update($data);

        return redirect()
            ->route('akreditasi.admin.index')
            ->with('pesan', 'Data akreditasi berhasil diperbarui.');
    }

    public function destroy(Akreditasi $akreditasi)
    {
        $akreditasi->delete();

        return redirect()
            ->route('akreditasi.admin.index')
            ->with('pesan', 'Data akreditasi berhasil dihapus.');
    }

    public function storeInstitution(Request $request)
    {
        $data = $this->validateInstitution($request);
        $institution = new InstitutionAccreditation($data);
        $institution->id = InstitutionAccreditation::RECORD_ID;

        try {
            $institution->save();
        } catch (QueryException $exception) {
            if (!InstitutionAccreditation::find(InstitutionAccreditation::RECORD_ID)) {
                throw $exception;
            }

            return redirect()->route('akreditasi.admin.index')
                ->withErrors(['nama_institusi' => 'Akreditasi institusi sudah tersedia. Gunakan formulir edit.']);
        }

        return redirect()->route('akreditasi.admin.index')
            ->with('pesan', 'Akreditasi institusi berhasil ditambahkan.');
    }

    public function updateInstitution(Request $request)
    {
        $institution = InstitutionAccreditation::findOrFail(InstitutionAccreditation::RECORD_ID);
        $institution->update($this->validateInstitution($request));

        return redirect()->route('akreditasi.admin.index')
            ->with('pesan', 'Akreditasi institusi berhasil diperbarui.');
    }

    public function destroyInstitution()
    {
        InstitutionAccreditation::findOrFail(InstitutionAccreditation::RECORD_ID)->delete();

        return redirect()->route('akreditasi.admin.index')
            ->with('pesan', 'Akreditasi institusi berhasil dihapus.');
    }

    private function validateInstitution(Request $request)
    {
        return $request->validate([
            'nama_institusi' => 'required|string|max:150',
        ] + $this->accreditationRules());
    }

    private function accreditationRules()
    {
        return [
            'peringkat' => 'required|string|max:100',
            'sertifikat_url' => ['nullable', 'url', 'max:2000', 'regex:/^https?:\/\//i'],
            'nomor_sk' => 'required|string|max:255',
            'tanggal_akreditasi' => 'required|date_format:Y-m-d',
        ];
    }

    private function validateData(Request $request, Akreditasi $akreditasi = null)
    {
        $uniqueProdi = Rule::unique('akreditasis', 'prodi_id');

        if ($akreditasi) {
            $uniqueProdi->ignore($akreditasi->id);
        }

        return $request->validate([
            'prodi_id' => ['required', 'integer', 'min:1', 'exists:prodis,id', $uniqueProdi],
            'fakultas' => 'required|string|max:150',
        ] + $this->accreditationRules(), [
            'prodi_id.unique' => 'Program studi tersebut sudah memiliki data akreditasi.',
            'sertifikat_url.url' => 'Link sertifikat harus berupa URL yang valid.',
        ]);
    }
}
