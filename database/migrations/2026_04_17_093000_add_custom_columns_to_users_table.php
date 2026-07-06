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
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'name')) {
                $table->renameColumn('name', 'nama');
            }

            if (Schema::hasColumn('users', 'unit')) {
                $table->dropColumn('unit');
            }
            if (Schema::hasColumn('users', 'bidang_jabatan')) {
                $table->dropColumn('bidang_jabatan');
            }

            if (!Schema::hasColumn('users', 'nip')) {
                $table->string('nip')->unique()->after('nama');
            }

            // Tambahkan kolom foreign key baru
            if (!Schema::hasColumn('users', 'unit_id')) {
                $table->foreignId('unit_id')->nullable()->after('nip')->constrained('units');
            }
            if (!Schema::hasColumn('users', 'jabatan_id')) {
                $table->foreignId('jabatan_id')->nullable()->after('unit_id')->constrained('jabatans');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
