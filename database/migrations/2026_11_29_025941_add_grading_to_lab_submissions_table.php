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
    Schema::table('lab_submissions', function (Blueprint $table) {
        $table->integer('score')->nullable()->after('output');
        $table->text('feedback')->nullable()->after('score');
    });
}

public function down(): void
{
    Schema::table('lab_submissions', function (Blueprint $table) {
        $table->dropColumn(['score', 'feedback']);
    });
}
};
