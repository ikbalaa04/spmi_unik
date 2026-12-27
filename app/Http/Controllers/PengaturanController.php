<?php

namespace App\Http\Controllers;

use App\Jenjang;
use App\Prodi;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PengaturanController extends Controller
{
    public function jenjang()
    {
        return view('jenjang.index', [
            'jenjang' => Jenjang::NotIn(),
        ]);
    }

    public function jenjangPost(Request $request, Jenjang $jenjang)
    {
        $jenjang->create($this->validateJenjang($request));
        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data ' . e($request->name) . ' Berhasil Ditambahkan</strong>
    </div>');
        return redirect()->route('jenjang');
    }

    public function jenjangDelete(Jenjang $jenjang)
    {

        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data ' . e($jenjang->name) . ' Berhasil Dihapus</strong>
    </div>');
        $jenjang->delete();
        return redirect()->route('jenjang');
    }

    public function jenjangPut(Request $request, Jenjang $jenjang)
    {

        $jenjang->update($this->validateJenjang($request, $jenjang));

        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Diedit</strong>
    </div>');
        return redirect()->route('jenjang');
    }

    public function prodi()
    {
        return view('prodi.index', [
            'prodi' => Prodi::NotIn(),
            'jenjang' => Jenjang::NotIn(),
        ]);
    }

    public function prodiPost(Request $request, Prodi $prodi)
    {
        $prodi->create($this->validateProdi($request));
        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data ' . e($request->name) . ' Berhasil Ditambahkan</strong>
    </div>');
        return redirect()->route('prodi');

    }

    public function prodiDelete(Prodi $prodi)
    {

        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data ' . e($prodi->name) . ' Berhasil Dihapus</strong>
    </div>');
        $prodi->delete();
        return redirect()->route('prodi');
    }

    public function prodiPut(Request $request, Prodi $prodi)
    {

        $data = $this->validateProdi($request, $prodi);
        $previousCode = $prodi->kode;
        DB::transaction(function () use ($prodi, $data, $previousCode) {
            $prodi->update($data);
            User::where('prodi_kode', $previousCode)->update([
                'prodi_kode' => $prodi->kode,
                'prodi_name' => $prodi->name,
            ]);
        });

        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Diedit</strong>
    </div>');
        return redirect()->route('prodi');
    }
    private function validateJenjang(Request $request, Jenjang $jenjang = null)
    {
        $uniqueCode = Rule::unique('jenjangs', 'kode');
        if ($jenjang) {
            $uniqueCode->ignore($jenjang->id);
        }

        return $request->validate([
            'name' => 'required|string|max:255',
            'kode' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z0-9_-]+$/D', $uniqueCode],
        ]);
    }

    private function validateProdi(Request $request, Prodi $prodi = null)
    {
        $uniqueCode = Rule::unique('prodis', 'kode');
        if ($prodi) {
            $uniqueCode->ignore($prodi->id);
        }

        return $request->validate([
            'name' => 'required|string|max:255',
            'kode' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z0-9_-]+$/D', 'not_in:tambah,store', $uniqueCode],
            'jenjang_id' => 'required|integer|min:1|exists:jenjangs,id',
        ]);
    }
}
