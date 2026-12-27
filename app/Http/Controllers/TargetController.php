<?php

namespace App\Http\Controllers;

use App\Prodi;
use App\Target;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TargetController extends Controller
{
    public function index()
    {
        return view('target.index', [
            'p' => Prodi::NotIn()->filter(function (Prodi $prodi) {
                return auth()->user()->can('view-prodi', $prodi);
            }),
        ]);
    }

    public function detail(Prodi $prodi)
    {
        $this->authorize('view-prodi', $prodi);

        return view('target.detail', [
            'target' => $prodi->assessmentTargets()->get()->unique('l1_id'),
            'prodi' => $prodi,
        ]);
    }

    public function createTarget(Prodi $prodi)
    {
        $this->authorize('manage-prodi', $prodi);

        $created = DB::transaction(function () use ($prodi) {
            $prodi = Prodi::lockForUpdate()->findOrFail($prodi->id);
            $criteria = $prodi->criteria()->get();
            $targets = $prodi->assessmentTargets()->get();
            $criteriaWithTargets = $targets->pluck('l1_id');
            $legacyNames = $targets->filter(function (Target $target) use ($prodi) {
                return $target->l1 && (int) $target->l1->jenjang_id !== (int) $prodi->jenjang_id;
            })->pluck('l1.name')->filter();

            $missing = $criteria->reject(function ($criterion) use ($criteriaWithTargets, $legacyNames) {
                return $criteriaWithTargets->contains($criterion->id) || $legacyNames->contains($criterion->name);
            })->map(function ($criterion) use ($prodi) {
                return ['l1_id' => $criterion->id, 'prodi_id' => $prodi->id, 'value' => 0];
            })->all();

            if ($missing) {
                Target::insert($missing);
            }

            return count($missing);
        });

        return redirect()->to('target/' . $prodi->kode)
            ->with('pesan', $created ? 'Target pencapaian ditambahkan.' : 'Tidak ada target baru untuk ditambahkan.');
    }

    public function update(Target $target, Request $request)
    {
        abort_unless($target->prodi, 404);
        $this->authorize('manage-prodi', $target->prodi);
        $data = $request->validate(['value' => 'required|numeric|min:0|max:99.99']);
        $target->update($data);

        return redirect()->to('target/' . $target->prodi->kode)
            ->with('pesan', 'Target pencapaian telah diperbarui.');
    }
}
