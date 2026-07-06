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
            $table->string('permohonan_nama')->nullable()->change();
            $table->text('permohonan_uraian')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usulans', function (Blueprint $table) {
            $table->string('permohonan_nama')->nullable(false)->change();
            $table->text('permohonan_uraian')->nullable(false)->change();
        });
    }
};
