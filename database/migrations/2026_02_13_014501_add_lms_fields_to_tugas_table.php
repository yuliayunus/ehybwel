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
        Schema::table('tugas', function (Blueprint $table) {
            $table->string('file_path')->nullable()->after('deskripsi');
            $table->integer('max_nilai')->default(100)->after('deadline');
            $table->boolean('allow_late')->default(false)->after('max_nilai');
            $table->string('tipe_pengumpulan')->default('file')->after('allow_late');
            $table->integer('max_file_size')->default(2048)->after('tipe_pengumpulan');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            //
        });
    }
};
