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
        Schema::table('usulans', function (Blueprint $table) {
            $table->text('verifikasi_catatan')->nullable()->after('hasil_inspeksi');
            $table->string('verifikasi_path_nota_dinas')->nullable()->after('verifikasi_catatan');

            $table->string('perencanaan_sumber_anggaran')->nullable()->after('verifikasi_path_nota_dinas');
            $table->decimal('perencanaan_nilai_rab', 15, 2)->nullable()->after('perencanaan_sumber_anggaran');
            $table->string('perencanaan_path_rab')->nullable()->after('perencanaan_nilai_rab');
            $table->string('perencanaan_path_kajian')->nullable()->after('perencanaan_path_rab');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usulans', function (Blueprint $table) {
            //
        });
    }
};
