<?php

namespace App\Http\Controllers;

use App\Jenjang;
use App\L2;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class Level2Controller extends Controller
{
    public function index()
    {
        return view('sub-kriteria.l2', [
            'j' => Jenjang::NotIn(),
            'c' => L2::NotIn(),
        ]);
    }

    public function sort(Jenjang $jenjang)
    {
        $c = L2::where('jenjang_id', $jenjang->id)->orderBy('id', 'ASC')->get();

        return view('sub-kriteria.l2-sort', [
            'j' => Jenjang::NotIn(),
            'c' => $c,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        L2::create($data);

        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Ditambahkan</strong>
    </div>');
        return redirect()->to('sub-kriteria/l2/' . Jenjang::findOrFail($data['jenjang_id'])->kode);
    }

    public function hapus(L2 $l2)
    {
        $l2->delete();
        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Dihapus</strong>
    </div>');
        return redirect()->route('level2');
    }

    public function put(L2 $l2, Request $request)
    {
        $data = $this->validateData($request);
        $l2->update($data);

        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Diperbaharui</strong>
    </div>');
        return redirect()->to('sub-kriteria/l2/' . Jenjang::findOrFail($data['jenjang_id'])->kode);
    }

    private function validateData(Request $request)
    {
        $jenjang = $request->validate(['jenjang_id' => 'required|integer|min:1|exists:jenjangs,id']);

        return $jenjang + $request->validate([
            'name' => 'required|string|max:255',
            'l1_id' => [
                'required', 'integer', 'min:1',
                Rule::exists('l1_s', 'id')->where('jenjang_id', $jenjang['jenjang_id']),
            ],
        ]);
    }
}
