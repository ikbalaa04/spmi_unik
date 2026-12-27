<?php

namespace App\Http\Controllers;

use App\Berkas;
use App\Element;
use App\Prodi;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home.index');
    }

    public function tabel(Prodi $prodi)
    {
        $att = Element::where('prodi_id', $prodi->id)->get();
        return view('home.berkas.prodi', [
            'p' => $prodi,
            'e' => $att,
        ]);
    }

    public function berkas(Element $element)
    {
        $att = Berkas::where('element_id', $element->id)->get();
        return view('home.berkas.berkas', [
            'e' => $element,
            'b' => $att,
        ]);
    }

    public function view(Berkas $berkas)
    {
        return view('home.berkas.view', [
            'b' => $berkas,
        ]);
    }

    public function singleSearch()
    {
        return view('home.singleSearch.index');
    }

    public function hasilsingleSearch(Request $request)
    {
        $data = $request->validate(['filename' => 'nullable|string|max:255']);
        $file = Berkas::where('file_name', 'like', '%' . ($data['filename'] ?? '') . '%')->get();
        return view('home.singleSearch.hasil', [
            'berkas' => $file,
        ]);
    }

    public function multiSearch()
    {
        return view('home.multiSearch.index');
    }

    public function hasilmultiSearch(Request $request)
    {
        $data = $request->validate([
            'prodi_id' => 'required|integer|exists:prodis,id',
            'l1_id' => 'nullable|array',
            'l1_id.*' => 'nullable|integer',
            'l2_id' => 'nullable|array',
            'l2_id.*' => 'nullable|integer',
            'l3_id' => 'nullable|array',
            'l3_id.*' => 'nullable|integer',
            'l4_id' => 'nullable|array',
            'l4_id.*' => 'nullable|integer',
        ]);

        $query = Berkas::where('prodi_id', $data['prodi_id']);
        foreach (['l1_id', 'l2_id', 'l3_id', 'l4_id'] as $field) {
            $values = array_filter($data[$field] ?? []);
            if ($values) {
                $query->whereIn($field, $values);
            }
        }

        return view('home.multiSearch.hasil', ['berkas' => $query->get()]);
    }

    public function diagram()
    {
        $programs = Prodi::query()
            ->leftJoin('elements', 'elements.prodi_id', '=', 'prodis.id')
            ->select(
                'prodis.id',
                'prodis.name',
                'prodis.kode'
            )
            ->selectRaw('COALESCE(SUM(elements.score_hitung), 0) as score')
            ->selectRaw('COUNT(elements.id) as element_count')
            ->groupBy('prodis.id', 'prodis.name', 'prodis.kode')
            ->orderBy('prodis.name')
            ->get();

        return view('home.diagram.index', [
            'programs' => $programs,
        ]);
    }

    public function radarDiagram(Prodi $prodi)
    {
        $element = Element::where('prodi_id', $prodi->id);

        return view('home.diagram.radar', [
            'p' => $prodi,
            'e' => (clone $element)->with(['l1', 'l2', 'l3', 'l4', 'indikator'])->get(),
            'count_element' => $element->count(),
            'count_berkas' => $element->sum("count_berkas"),
            'score_hitung' => $element->sum("score_hitung"),
            'terakreditas' => (clone $element)->where('status_akreditasi', "Y")->get(),
            'unggul' => (clone $element)->where('status_unggul', "Y")->get(),
            'baik' => (clone $element)->where('status_baik', "Y")->get(),
            'chart' => $prodi->assessmentChart(),
        ]);
    }
}
