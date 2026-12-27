<?php

namespace App\Http\Controllers;

use App\Indikator;
use App\Jenjang;
use App\Score;
use Illuminate\Http\Request;

class IndikatorController extends Controller
{
    public function index(Jenjang $jenjang)
    {
        $indikator = Indikator::where('jenjang_id', $jenjang->id)->orderBy('id', 'ASC')->get();
        return view('indikator.index', [
            'd' => $indikator,
            'j' => $jenjang,
        ]);

    }

    public function store(Request $request)
    {
        $url = $request->url;

        $request->validate([
            'dec' => 'required|string',
            'jenjang' => 'required|integer|exists:jenjangs,id',
        ]);

        Indikator::create([
            'dec' => $request->dec,
            'jenjang_id' => $request->jenjang,
        ]);

        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Ditambahkan</strong>
    </div>');
        return redirect()->to($url);
    }

    public function konfirmasi(Indikator $indikator)
    {
        return view('indikator.konfirmasi', [
            'i' => $indikator,
            'j' => Jenjang::where('id', $indikator->jenjang_id)->firstOrFail(),
        ]);
    }

    public function hapusIndikator(Indikator $indikator)
    {
        $jenjang = Jenjang::where('id', $indikator->jenjang_id)->firstOrFail();
        Score::where('indikator_id', $indikator->id)->delete();
        $indikator->delete();

        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Dihapus</strong>
    </div>');
        return redirect()->route('indikator.show', $jenjang->kode);
    }

    public function editFormIndikator(Indikator $indikator)
    {
        return view('indikator.editIndikator', [
            'i' => $indikator,
            'j' => Jenjang::where('id', $indikator->jenjang_id)->firstOrFail(),
        ]);
    }

    public function putIndikator(Indikator $indikator, Request $request)
    {
        $jenjang = Jenjang::where('id', $indikator->jenjang_id)->firstOrFail();
        $indikator->update([
            'dec' => $request->dec,
        ]);
        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Diedit</strong>
    </div>');
        return redirect()->route('indikator.show', $jenjang->kode);
    }

    public function inputScore(Indikator $indikator)
    {
        return view('indikator.input-score', [
            'indikator' => $indikator,
        ]);
    }

    public function storeScore(Request $request)
    {
        $request->validate([
            'indikator_id' => 'required|integer|exists:indikators,id',
            'name' => 'required|string',
            'value' => 'required|numeric|min:0|max:9.99',
        ]);

        $ind = Indikator::findOrFail($request->indikator_id);
        $jenjang = Jenjang::findOrFail($ind->jenjang_id);

        Score::create([
            'name' => $request->name,
            'value' => floatval($request->value),
            'indikator_id' => $request->indikator_id,
        ]);

        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Ditambahkan</strong>
    </div>');
        return redirect()->route('indikator.show', $jenjang->kode);
        // return redirect()->to('indikator/' . $jenjang->kode);
    }

    public function cekScore(Indikator $indikator)
    {
        $att = Score::where('indikator_id', $indikator->id)->get();
        return view('indikator.cek-score', [
            's' => $att,
        ]);
    }

    public function konfirmasiScore(Score $score)
    {
        $i = Indikator::where('id', $score->indikator_id)->firstOrFail();
        $jenjang = Jenjang::where('id', $i->jenjang_id)->firstOrFail();

        return view('indikator.konfirmasiScore', [
            's' => $score,
            'j' => $jenjang,
        ]);
    }

    public function hapusScore(Score $score)
    {
        $i = Indikator::where('id', $score->indikator_id)->firstOrFail();
        $jenjang = Jenjang::where('id', $i->jenjang_id)->firstOrFail();
        $score->delete();
        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Dihapus</strong>
    </div>');
        return redirect()->route('indikator.show', $jenjang->kode);
    }

    public function editScore(Score $score)
    {

        return view('indikator.editScore', [
            's' => $score,
            'i' => Indikator::where('id', $score->indikator_id)->firstOrFail(),
        ]);
    }

    public function putScore(Score $score, Request $request)
    {
        $i = Indikator::where('id', $score->indikator_id)->firstOrFail();
        $score->update($request->validate([
            'name' => 'required|string',
            'value' => 'required|numeric|min:0|max:9.99',
        ]));
        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Diedit</strong>
    </div>');
        return redirect()->to('/indikator/cek-score/' . $i->id);
    }
}
