<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rka_anggaran', function (Blueprint $table) {
            $table->char('id', 26)->primary();
            $table->integer('tahun');
            $table->string('kode_program', 50);
            $table->string('nama_program', 200)->nullable();
            $table->timestampsTz();
            $table->unique(['tahun', 'kode_program']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rka_anggaran');
    }
};
