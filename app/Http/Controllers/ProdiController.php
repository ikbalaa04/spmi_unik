<?php

namespace App\Http\Controllers;

use App\Element;
use App\Prodi;

class ProdiController extends Controller
{
    public function index(Prodi $prodi)
    {
        $this->authorize('view-prodi', $prodi);

        $element = Element::where('prodi_id', $prodi->id);
        $rendah = Element::where('prodi_id', $prodi->id)->where('score_hitung', '<', 0.5)->get();

        return view('penilaian.index', [
            'p' => $prodi,
            'e' => (clone $element)->with(['l1', 'l2', 'l3', 'l4', 'indikator'])->get(),
            'count_element' => $element->count(),
            'count_berkas' => $element->sum("count_berkas"),
            'score_hitung' => $element->sum("score_hitung"),
            'alert' => $rendah,
            'terakreditas' => (clone $element)->where('status_akreditasi', "Y")->get(),
            'unggul' => (clone $element)->where('status_unggul', "Y")->get(),
            'baik' => (clone $element)->where('status_baik', "Y")->get(),
            'chart' => $prodi->assessmentChart(),
        ]);
    }
    public function butir(Prodi $prodi, $label)
    {
        $this->authorize('view-prodi', $prodi);

        $butir = $prodi->criteria()->where('name', $label)->firstOrFail();
        $element = Element::with(['l1', 'l2', 'l3', 'l4', 'indikator'])
            ->where('prodi_id', $prodi->id)
            ->where('l1_id', $butir->id)
            ->get();
        $target = $prodi->assessmentChart()->firstWhere('label', $label)['target'] ?? null;
        $avg = $target !== null && $element->isNotEmpty() ? $target / $element->count() : null;

        return view('penilaian.informasi', [
            'p' => $prodi,
            'e' => $element,
            'label' => $label,
            'target' => $target,
            'avg' => $avg,
        ]);
    }
}
