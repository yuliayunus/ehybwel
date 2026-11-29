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
        Schema::table('sections', function (Blueprint $table) {

            // 🔥 SCHEDULE SYSTEM
            $table->timestamp('open_at')->nullable()->after('kelas_id');
            $table->timestamp('close_at')->nullable()->after('open_at');
            $table->boolean('is_locked')->default(true);

        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sections', function (Blueprint $table) {

            $table->dropColumn([
                'open_at',
                'close_at',
                'is_locked'
            ]);

        });
    }

};
