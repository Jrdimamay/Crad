<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('research_defenses', function (Blueprint $table) {
            $table->id();
              $table->string('research_title');
              $table->string('member1')->nullable(); 
              $table->string('member2')->nullable();
             $table->string('member3')->nullable();
            $table->string('member4')->nullable();
            $table->string('member5')->nullable();  
            $table->string('group_number')->nullable();
            $table->string('program'); 
            $table->enum('phase', ['Oral Defense','Final Defense','Redefense'])->nullable();  ; 
            $table->dateTime('defense_date');
            $table->enum('status', ['Pending','Approved', 'Completed'])->default('Pending');
            $table->string('coordinator')->nullable();
            $table->enum('year', ['College','Senior High']);
            $table->softDeletes(); // magdadagdag ng deleted_at column
            $table->timestamps(); 
            
        });
    }



    public function down(): void
    {
        Schema::dropIfExists('research_defenses');
    }
};
