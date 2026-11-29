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
        Schema::table('praktikum_sessions', function (Blueprint $table) {

            if (Schema::hasColumn('praktikum_sessions', 'access_token')) {
                $table->dropColumn('access_token');
            }

        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('praktikum_sessions', function (Blueprint $table) {
            $table->string('access_token')->nullable();
        });
    }

};
