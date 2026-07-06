<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usulans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users'); 
            $table->string('ulp'); 

            $table->string('jenis_usulan'); 
            $table->string('detail_jenis')->nullable(); 
            $table->string('pemasaran_nama')->nullable();
            $table->string('pemasaran_daya_awal')->nullable();
            $table->string('pemasaran_daya_akhir')->nullable();
            $table->string('prioritas');

            $table->string('lokasi_jalan')->nullable();
            $table->string('lokasi_desa')->nullable();
            $table->string('lokasi_kelurahan')->nullable();
            $table->string('lokasi_perumahan')->nullable();
            $table->string('lokasi_kecamatan')->nullable();
            $table->string('lokasi_kabupaten_kota')->nullable();
            $table->json('volume_usulan');

            $table->string('path_gambar_usulan');
            $table->string('path_surat_pendukung')->nullable();
            $table->string('path_dokumentasi')->nullable();
            $table->string('permohonan_nama');
            $table->text('permohonan_uraian');
            $table->text('hasil_inspeksi');

            $table->string('status')->default('Baru');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usulans');
    }
};