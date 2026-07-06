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
            $table->string('path_gambar_gis')->nullable()->after('path_dokumentasi');
            $table->string('path_gambar_sincal')->nullable()->after('path_gambar_gis');
            $table->string('path_gambar_visio')->nullable()->after('path_gambar_sincal');
            
            if (Schema::hasColumn('usulans', 'path_gambar_usulan')) {
                $table->dropColumn('path_gambar_usulan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usulans', function (Blueprint $table) {
            $table->dropColumn(['path_gambar_gis', 'path_gambar_sincal', 'path_gambar_visio']);
            $table->string('path_gambar_usulan')->nullable();
        });
    }
};