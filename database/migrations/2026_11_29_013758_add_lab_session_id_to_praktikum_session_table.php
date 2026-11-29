<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('praktikum_sessions', function (Blueprint $table) {
            $table->foreignId('lab_session_id')->nullable()->after('section_id')->constrained('lab_sessions')->nullOnDelete();
            $table->string('colab_url')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('praktikum_sessions', function (Blueprint $table) {
            $table->dropForeign(['lab_session_id']);
            $table->dropColumn('lab_session_id');
        });
    }
};