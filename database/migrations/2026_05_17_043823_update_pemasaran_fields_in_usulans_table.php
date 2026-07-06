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
            $table->json('pemasaran_details')->nullable()->after('detail_jenis');
            $table->dropColumn([
                'pemasaran_sub_jenis',
                'pemasaran_nama',
                'pemasaran_daya_awal',
                'pemasaran_daya_akhir',
                'jumlah_pelanggan',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usulans', function (Blueprint $table) {
            $table->dropColumn('pemasaran_details');
            $table->string('pemasaran_sub_jenis')->nullable();
            $table->string('pemasaran_nama')->nullable();
            $table->integer('pemasaran_daya_awal')->nullable();
            $table->integer('pemasaran_daya_akhir')->nullable();
            $table->integer('jumlah_pelanggan')->nullable();
        });
    }
};