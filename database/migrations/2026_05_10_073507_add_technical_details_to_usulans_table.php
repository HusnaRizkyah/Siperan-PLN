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
            $table->string('nama_penyulang')->nullable()->after('lokasi_jalan');
            $table->string('nama_gardu')->nullable()->after('nama_penyulang');
            $table->string('tegangan_tr_volt')->nullable()->after('nama_gardu');
            $table->string('tegangan_tr_kv')->nullable()->after('tegangan_tr_volt');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usulans', function (Blueprint $table) {
            $table->dropColumn(['nama_penyulang', 'nama_gardu', 'tegangan_tr_volt', 'tegangan_tr_kv']);
        });
    }
};
