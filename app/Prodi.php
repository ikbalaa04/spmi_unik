<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $fillable = ['name', 'kode', 'jenjang_id'];
    public $timestamps = false;

    public function jenjang()
    {
        return $this->belongsTo(Jenjang::class);
    }

    public function berkas()
    {
        return $this->belongsTo(Berkas::class);
    }

    public function akreditasi()
    {
        return $this->hasOne(Akreditasi::class);
    }

    public function criteria()
    {
        return L1::where('jenjang_id', $this->jenjang_id)->where('id', '>', 0)->orderBy('id');
    }

    public function assessmentTargets()
    {
        return Target::with('l1')->where('prodi_id', $this->id)->orderBy('id');
    }

    public function assessmentChart()
    {
        $criteria = $this->criteria()->get();
        $targets = $this->assessmentTargets()->get();
        $scores = Element::where('prodi_id', $this->id)
            ->selectRaw('l1_id, SUM(score_hitung) AS score')
            ->groupBy('l1_id')
            ->pluck('score', 'l1_id');

        return $criteria->map(function (L1 $criterion) use ($targets, $scores) {
            $target = $targets->firstWhere('l1_id', $criterion->id)
                ?? $targets->first(function (Target $target) use ($criterion) {
                    return $target->l1 && (int) $target->l1->jenjang_id !== (int) $criterion->jenjang_id
                        && $target->l1->name === $criterion->name;
                });

            return [
                'label' => $criterion->name,
                'target' => isset($target->value) ? (float) $target->value : null,
                'score' => (float) ($scores[$criterion->id] ?? 0),
            ];
        });
    }

    public function scopeNotIn($query)
    {
        return $query->whereNotIn('id', [0])->orderBy('name', 'ASC')->get();
    }
}
