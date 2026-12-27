<?php

namespace App\Http\Controllers;

use App\Jenjang;
use App\L4;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class Level4Controller extends Controller
{
    public function index()
    {
        return view('sub-kriteria.l4', [
            'j' => Jenjang::NotIn(),
            'c' => L4::NotIn(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        L4::create($data);

        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Ditambahkan</strong>
    </div>');
            return redirect()->to('sub-kriteria/l4/' . Jenjang::findOrFail($data['jenjang_id'])->kode);
    }

    public function hapus(L4 $l4)
    {
        $l4->delete();
        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Dihapus</strong>
    </div>');
        return redirect()->route('level4');
    }

    public function put(L4 $l4, Request $request)
    {
        $data = $this->validateData($request);
        $l4->update($data);

        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Diperbaharui</strong>
    </div>');
            return redirect()->to('sub-kriteria/l4/' . Jenjang::findOrFail($data['jenjang_id'])->kode);
    }

    public function sort(Jenjang $jenjang)
    {
        $c = L4::where('jenjang_id', $jenjang->id)->orderBy('id', 'ASC')->get();

        return view('sub-kriteria.l4-sort', [
            'j' => Jenjang::NotIn(),
            'c' => $c,
        ]);
    }

    private function validateData(Request $request)
    {
        $jenjang = $request->validate(['jenjang_id' => 'required|integer|min:1|exists:jenjangs,id']);

        return $jenjang + $request->validate([
            'name' => 'required|string|max:255',
            'l3_id' => [
                'required', 'integer', 'min:1',
                Rule::exists('l3_s', 'id')->where('jenjang_id', $jenjang['jenjang_id']),
            ],
        ]);
    }
}
