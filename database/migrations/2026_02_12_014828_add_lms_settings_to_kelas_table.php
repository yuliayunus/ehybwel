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
        Schema::table('kelas', function (Blueprint $table) {

            // 🔥 PRODUCTION SETTINGS
            $table->integer('max_pertemuan')->nullable()->after('tahun_ajaran');
            $table->boolean('allow_custom_meeting')->default(true)->after('max_pertemuan');

        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {

            $table->dropColumn([
                'max_pertemuan',
                'allow_custom_meeting'
            ]);

        });
    }

};
