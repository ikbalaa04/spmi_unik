<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstitutionAccreditationsTable extends Migration
{
    public function up()
    {
        Schema::create('institution_accreditations', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
            $table->string('nama_institusi', 150);
            $table->string('peringkat', 100);
            $table->text('sertifikat_url')->nullable();
            $table->string('nomor_sk', 255);
            $table->date('tanggal_akreditasi');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('institution_accreditations');
    }
}
