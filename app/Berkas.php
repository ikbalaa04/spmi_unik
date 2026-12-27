<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class Berkas extends Model
{
    protected $fillable = ['element_id', 'prodi_id', 'l1_id', 'l2_id', 'l3_id', 'l4_id', 'file_name', 'file', 'dec', 'score'];
    public $timestamps = false;

    const FILE_RULE = 'nullable|file|mimes:pdf|max:10240';
    const SCORE_RULE = 'required|numeric|min:0|max:9.99';

    public static function storeFile(UploadedFile $file)
    {
        $path = $file->store('document', 'local');
        if (!$path) {
            throw ValidationException::withMessages(['file' => 'Berkas gagal disimpan.']);
        }

        return basename($path);
    }

    public static function deleteUnusedFile($filename)
    {
        if ($filename && preg_match('/^[a-zA-Z0-9]{40}\.pdf$/D', $filename)
            && !static::where('file', $filename)->exists()) {
            Storage::disk('local')->delete('document/' . $filename);
        }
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

    public function prodi()
    {
        return $this->belongsTo(Prodi::class);
    }

}
