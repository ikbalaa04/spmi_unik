<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Element extends Model
{
    protected $fillable = ['prodi_id', 'l1_id', 'l2_id', 'l3_id', 'l4_id', 'bobot', 'indikator_id', 'score_berkas', 'score_hitung', 'count_berkas', 'min_akreditasi', 'status_akreditasi', 'min_unggul', 'status_unggul', 'min_baik', 'status_baik'];
    public $timestamps = false;

    public function berkas()
    {
        return $this->hasMany(Berkas::class);
    }

    public function recalculateScore($scoreWithoutBerkas = 0)
    {
        $totals = $this->berkas()->selectRaw('COUNT(*) AS total, AVG(score) AS average')->first();
        $score = round((float) ($totals->total ? $totals->average : $scoreWithoutBerkas), 2);
        $weightedScore = round($score * (float) $this->bobot, 2);

        $this->fill([
            'count_berkas' => $totals->total,
            'score_berkas' => $score,
            'score_hitung' => $weightedScore,
        ]);

        foreach (['akreditasi', 'unggul', 'baik'] as $type) {
            $minimum = (float) $this->{'min_' . $type};
            $this->{'status_' . $type} = $minimum > 0
                ? ($weightedScore >= $minimum ? 'Y' : 'N')
                : 'F';
        }

        $this->save();
    }

    public function l1()
    {
        return $this->belongsTo(L1::class);
    }

    public function l2()
    {
        return $this->belongsTo(L2::class);
    }

    public function l3()
    {
        return $this->belongsTo(L3::class);
    }

    public function l4()
    {
        return $this->belongsTo(L4::class);
    }

    public function indikator()
    {
        return $this->belongsTo(Indikator::class);
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class);
    }

}
