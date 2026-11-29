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
        if (!Schema::hasColumn('materi', 'file_name')) {
            Schema::table('materi', function ($table) {
                $table->string('file_name')->nullable()->after('file_path');
            });
        }

        if (!Schema::hasColumn('tugas', 'file_name')) {
            Schema::table('tugas', function ($table) {
                $table->string('file_name')->nullable()->after('file_path');
            });
        }

        if (!Schema::hasColumn('pengumpulan_tugas', 'file_name')) {
            Schema::table('pengumpulan_tugas', function ($table) {
                $table->string('file_name')->nullable()->after('file_path');
            });
        }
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
