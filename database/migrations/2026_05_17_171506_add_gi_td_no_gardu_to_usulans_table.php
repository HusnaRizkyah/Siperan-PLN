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
            $table->string('gi')->nullable()->after('tegangan_tr_kv');
            $table->string('td')->nullable()->after('gi');
            $table->string('no_gardu')->nullable()->after('td');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usulans', function (Blueprint $table) {
            $table->dropColumn(['gi', 'td', 'no_gardu']);
        });
    }
};
