<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InstitutionAccreditation extends Model
{
    const RECORD_ID = 1;

    public $incrementing = false;

    protected $fillable = [
        'nama_institusi',
        'peringkat',
        'sertifikat_url',
        'nomor_sk',
        'tanggal_akreditasi',
    ];

    protected $dates = ['tanggal_akreditasi'];
}
