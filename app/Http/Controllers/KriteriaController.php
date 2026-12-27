<?php

namespace App\Http\Controllers;

use App\Jenjang;
use App\L1;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index(Jenjang $jenjang)
    {
        $c = L1::where('jenjang_id', $jenjang->id)->orderBy('id', 'ASC')->get();

        return view('kriteria.index', [
            'j' => $jenjang,
            'c' => $c,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'jenjang' => 'required|integer|min:1|exists:jenjangs,id',
        ]);
        $jenjang = Jenjang::findOrFail($data['jenjang']);
        L1::create(['name' => $data['name'], 'jenjang_id' => $jenjang->id]);
        $url = route('kriteria.show', $jenjang->kode);
        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Ditambahkan</strong>
    </div>');
        return redirect()->to($url);
    }

    public function hapus(L1 $l1, Request $request)
    {
        $l1->delete();
        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Dihapus</strong>
    </div>');
        $url = $request->url;
        return redirect()->to($url);
    }

    public function put(L1 $l1, Request $request)
    {
        $l1->update($request->validate(['name' => 'required|string|max:255']));

        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Diperbaharui</strong>
    </div>');
        $url = $request->url;
        return redirect()->to($url);
    }
}
