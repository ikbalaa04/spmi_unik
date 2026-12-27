<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateBerkasTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('berkas')) {
            return;
        }

        Schema::create('berkas', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('element_id')->default(0)->index();
            $table->bigInteger('prodi_id')->default(0)->index();
            $table->integer('l1_id')->default(0);
            $table->integer('l2_id')->nullable()->default(0);
            $table->integer('l3_id')->nullable()->default(0);
            $table->integer('l4_id')->nullable()->default(0);
            $table->string('file_name');
            $table->string('file');
            $table->text('dec')->nullable();
            $table->decimal('score', 3, 2)->default(0);
        });

        if (Schema::hasTable('files')) {
            DB::table('files')->leftJoin('elements', 'files.element_id', '=', 'elements.id')
                ->select('files.id', 'files.element_id', 'files.file_name', 'files.file',
                    'elements.prodi_id', 'elements.l1_id', 'elements.l2_id', 'elements.l3_id', 'elements.l4_id')
                ->chunkById(200, function ($files) {
                    $rows = $files->map(function ($file) {
                        $row = (array) $file;
                        foreach (['prodi_id', 'l1_id', 'l2_id', 'l3_id', 'l4_id'] as $field) {
                            $row[$field] = $row[$field] ?? 0;
                        }
                        return $row;
                    })->all();
                    DB::table('berkas')->insert($rows);
                }, 'files.id', 'id');
        }
    }

    public function down()
    {
        // The imported SQL dump can own this table and its existing records.
    }
}
