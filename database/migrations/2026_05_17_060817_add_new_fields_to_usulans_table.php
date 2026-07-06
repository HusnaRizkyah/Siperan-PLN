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
                $table->string('beban_tm_existing')->nullable()->after('tegangan_tr_kv');
                $table->string('beban_tr_existing')->nullable()->after('beban_tm_existing');
                $table->string('koordinat_lokasi')->nullable()->after('beban_tr_existing');
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::table('usulans', function (Blueprint $table) {
                $table->dropColumn(['beban_tm_existing', 'beban_tr_existing', 'koordinat_lokasi']);
            });
        }
    };
