<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('announcements', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // creator
        $table->string('title');
        $table->text('content');
        $table->enum('target_role', [
            'all',
            'super_admin',
            'admin',
            'staff',
            'dept_head',
            'coordinator',
            'senior_high',
            'college',
            'teacher'
        ])->default('all');
        $table->timestamps();
        $table->softDeletes();
    });
}
};
