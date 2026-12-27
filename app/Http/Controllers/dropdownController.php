<?php

namespace App\Http\Controllers;

use App\Berkas;
use App\Indikator as Ind;
use App\Jenjang;
use App\L1;
use App\L2;
use App\L3;
use App\L4;
use App\Prodi;
use App\Score;
use Illuminate\Http\Request;

class dropdownController extends Controller
{

    public function getJen()
    {
        return $this->options(Jenjang::NotIn(), '=== SILAHKAN PILIH JENJANG STUDI ===');
    }

    public function getPro(Request $request)
    {
        $programs = Prodi::whereIn('jenjang_id', $this->ids($request, 'jenjang_id'))->get();

        return $this->options($programs, '=== SILAHKAN PILIH PRODI ===');
    }

    public function getIndikator(Request $request)
    {
        $indicators = Ind::whereIn('jenjang_id', $this->ids($request, 'jenjang_id'))->get();

        return $this->options($indicators, '=== SILAHKAN PILIH INDIKATOR ===', 'dec');
    }

    public function getScore(Request $request)
    {
        $scores = Score::whereIn('indikator_id', $this->ids($request, 'ind_id'))->get();

        return $scores->map(function ($score) {
            return '<div class="form-check"><input class="form-check-input" type="radio" name="score" value="'
                . e($score->value) . '"><label class="form-check-label">' . e(strip_tags($score->name))
                . '</label></div>';
        })->implode('');
    }

    public function getjn()
    {
        return $this->options(Jenjang::NotIn(), '=== Pilih Jenjang Dahulu ===');
    }

    public function getjnu()
    {
        return $this->getjn();
    }

    public function getL1(Request $request)
    {
        return $this->options(L1::whereIn('jenjang_id', $this->ids($request, 'jenjang_id'))->get());
    }

    public function getL1n(Request $request)
    {
        return $this->options(
            L1::whereIn('jenjang_id', $this->ids($request, 'jenjang_id'))->get(),
            '=== Pilih Level 1 ==='
        );
    }

    public function getL1nu(Request $request)
    {
        return $this->getL1n($request);
    }

    public function getL1ne(Request $request)
    {
        return $this->evidenceOptions($request, 'l1');
    }

    public function getL2(Request $request)
    {
        return $this->options(L2::whereIn('l1_id', $this->ids($request, 'l1_id'))->get());
    }

    public function getL2n(Request $request)
    {
        return $this->options(
            L2::whereIn('l1_id', $this->ids($request, 'l1_id'))->get(),
            '=== Pilih Level 2 ==='
        );
    }

    public function getL2u(Request $request)
    {
        return $this->getL2n($request);
    }

    public function getL2ne(Request $request)
    {
        return $this->evidenceOptions($request, 'l2');
    }

    public function getL3(Request $request)
    {
        return $this->options(L3::whereIn('l2_id', $this->ids($request, 'l2_id'))->get());
    }

    public function getL3n(Request $request)
    {
        return $this->options(
            L3::whereIn('l2_id', $this->ids($request, 'l2_id'))->get(),
            '=== Pilih Level 3 ==='
        );
    }

    public function getL3u(Request $request)
    {
        return $this->getL3n($request);
    }

    public function getL3ne(Request $request)
    {
        return $this->evidenceOptions($request, 'l3');
    }

    public function getL4(Request $request)
    {
        return $this->options(L4::whereIn('l3_id', $this->ids($request, 'l3_id'))->get());
    }

    public function getL4n(Request $request)
    {
        return $this->options(
            L4::whereIn('l3_id', $this->ids($request, 'l3_id'))->get(),
            '=== Pilih Level 4 ==='
        );
    }

    public function getL4u(Request $request)
    {
        return $this->getL4n($request);
    }

    public function getL4ne(Request $request)
    {
        return $this->evidenceOptions($request, 'l4');
    }

    private function evidenceOptions(Request $request, $relation)
    {
        $validated = $request->validate(['id' => 'required|integer']);
        $evidence = Berkas::findOrFail($validated['id']);
        abort_unless($evidence->prodi, 404);
        $this->authorize('manage-prodi', $evidence->prodi);
        $current = $evidence->{$relation};

        if ($relation === 'l1') {
            $criteria = $evidence->prodi->criteria()->get();
            if ($current) {
                $criteria = $criteria->reject(function ($item) use ($current) {
                    return $item->id === $current->id;
                })->prepend($current);
            }

            return $this->options($criteria);
        }

        return $this->options(collect($current ? [$current] : []))
            . '<option value="">=== FILE DAPAT DI UBAH SETELAH LEVEL ATAS DI ISI ===</option>';
    }

    private function options($items, $placeholder = null, $label = 'name')
    {
        $html = $placeholder ? '<option value="">' . e($placeholder) . '</option>' : '';

        return $html . $items->map(function ($item) use ($label) {
            return '<option value="' . e($item->id) . '">' . e(strip_tags($item->{$label} ?? '')) . '</option>';
        })->implode('');
    }

    private function ids(Request $request, $field)
    {
        $value = $request->input($field, '');
        $values = is_array($value) ? $value : explode(',', (string) $value);

        return array_values(array_filter($values, function ($id) {
            return (is_string($id) || is_int($id)) && ctype_digit((string) $id) && (int) $id > 0;
        }));
    }
}
