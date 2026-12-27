<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlignLegacySpmiSchema extends Migration
{
    public function up()
    {
        $this->addMissing('users', 'prodi_kode', function (Blueprint $table) {
            $table->string('prodi_kode', 50)->nullable();
        });
        $this->addMissing('users', 'prodi_name', function (Blueprint $table) {
            $table->string('prodi_name')->nullable();
        });

        foreach (['l1_s', 'l2_s', 'l3_s', 'l4_s', 'indikators'] as $tableName) {
            $this->addMissing($tableName, 'jenjang_id', function (Blueprint $table) {
                $table->bigInteger('jenjang_id')->default(0);
            });
        }
        $this->addMissing('elements', 'prodi_id', function (Blueprint $table) {
            $table->bigInteger('prodi_id')->default(0);
        });
        $this->addMissing('elements', 'indikator_id', function (Blueprint $table) {
            $table->unsignedBigInteger('indikator_id')->nullable();
        });
        $this->addMissing('elements', 'count_berkas', function (Blueprint $table) {
            $table->bigInteger('count_berkas')->default(0);
        });
        foreach (['bobot', 'score_berkas', 'score_hitung', 'min_akreditasi', 'min_unggul', 'min_baik'] as $field) {
            $this->addMissing('elements', $field, function (Blueprint $table) use ($field) {
                $table->decimal($field, $field === 'score_hitung' ? 4 : 3, 2)->default(0);
            });
        }
        foreach (['status_akreditasi', 'status_unggul', 'status_baik'] as $field) {
            $this->addMissing('elements', $field, function (Blueprint $table) use ($field) {
                $table->enum($field, ['F', 'Y', 'N'])->default('F');
            });
        }

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `users` MODIFY `role` VARCHAR(50) NOT NULL, MODIFY `prodi_name` VARCHAR(255) NULL');
            if (Schema::hasColumn('elements', 'key')) {
                DB::statement('ALTER TABLE `elements` MODIFY `key` VARCHAR(255) NULL');
            }
            if (Schema::hasColumn('indikators', 'element_id')) {
                DB::statement('ALTER TABLE `indikators` MODIFY `element_id` BIGINT NULL');
            }
        }
    }

    public function down()
    {
        // Keep compatible columns and existing SPMI data when rolling back.
    }

    private function addMissing($tableName, $column, Closure $definition)
    {
        if (!Schema::hasColumn($tableName, $column)) {
            Schema::table($tableName, $definition);
        }
    }
}
