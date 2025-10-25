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
    Schema::table('published_researches', function (Blueprint $table) {
        $table->string('pdf_file')->nullable()->after('abstract');
        $table->string('dataset_file')->nullable()->after('pdf_file');
    });
}

public function down(): void
{
    Schema::table('published_researches', function (Blueprint $table) {
        $table->dropColumn(['pdf_file', 'dataset_file']);
    });
}
};
