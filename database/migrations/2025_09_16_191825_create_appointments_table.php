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
        // Siguraduhin na hindi pa nage-exist ang table bago gumawa
        if (!Schema::hasTable('appointments')) {
            Schema::create('appointments', function (Blueprint $table) {
                $table->id();
                $table->string('student_num', 255); // FK sa users.num
                $table->string('student_name');
                $table->string('research_title')->nullable();
                $table->string('phase')->nullable();
                $table->string('gender')->nullable();
                $table->string('program_level')->nullable();
                $table->string('program')->nullable();
                $table->date('date_of_appointment')->nullable();
                $table->string('status')->default('Pending');
                $table->string('or_number')->nullable();
                $table->string('group_number')->nullable();
                $table->timestamps();

                // Foreign key optional: kung gusto mong i-link sa users.num
                $table->foreign('student_num')
                      ->references('num')
                      ->on('users')
                      ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Safe drop lang kung gusto mong tanggalin
        if (Schema::hasTable('appointments')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->dropForeign(['student_num']); // Drop FK bago drop table
            });
            Schema::dropIfExists('appointments');
        }
    }
};
