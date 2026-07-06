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
            $table->timestamp('perencanaan_start_time')->nullable()->after('status');
            $table->timestamp('perencanaan_end_time')->nullable()->after('perencanaan_start_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usulans', function (Blueprint $table) {
            $table->dropColumn(['perencanaan_start_time', 'perencanaan_end_time']);
        });
    }
};
