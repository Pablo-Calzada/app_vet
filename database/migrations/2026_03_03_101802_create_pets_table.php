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
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinic_id')->constrained(); 
            $table->foreignId('client_id')->constrained(); 
            $table->string('name'); 
            $table->string('species');
            $table->string('breed')->nullable(); 
            $table->date('birth_date')->nullable(); 
            $table->string('sex')->nullable(); 
            // Usamos decimal para el peso, asegurando precisión
            $table->decimal('weight', 5, 2)->nullable(); 
            $table->boolean('sterilized')->default(false); 
            $table->text('notes')->nullable(); 
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
