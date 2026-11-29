<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->dropColumn([
                'is_locked',
                'presensi_dibuka',
                'presensi_closed_at',
                'presensi_dibuka_at',
                'waktu_mulai',
                'tanggal_pertemuan',
                'urutan'
            ]);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
