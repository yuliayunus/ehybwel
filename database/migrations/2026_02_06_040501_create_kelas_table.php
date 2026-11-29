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
        Schema::create('kelas', function (Blueprint $table) {
            $table->id(); 

            $table->foreignId('mata_kuliah_id')
                    ->constrained('mata_kuliah')
                    ->cascadeOnDelete();

            $table->string('nama_kelas');
            $table->string('program_studi');
            $table->string('semester');
            $table->string('tahun_ajaran');
            $table->timestamps();
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
