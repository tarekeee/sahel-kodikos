<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('entities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained()->onDelete('cascade');
            $table->string('first_name');
            $table->string('familly_name');
            $table->string('phone_number')->nullable();
            $table->string('ccp')->nullable(); 
            $table->string('neighborhood')->nullable(); 
            $table->string('city')->nullable();         
            $table->string('postal_code')->nullable();
            $table->string('job_category')->nullable();
            $table->string('employer')->nullable();
            $table->decimal('salary', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entities');
    }
};
