<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no')->unique();
            $table->string('student_name');
            $table->string('student_email');
            $table->enum('level', ['senior_high', 'college']);
            $table->decimal('amount', 10, 2);
            $table->string('receipt_path');
            $table->enum('status', ['Pending', 'Verified', 'Rejected'])->default('Pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
