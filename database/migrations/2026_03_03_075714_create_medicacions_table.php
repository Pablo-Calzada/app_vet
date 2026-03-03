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
        Schema::create('medicacions', function (Blueprint $table) {
            $table->increments('id_medicacion'); // Equivale al integer autoincremental
            $table->integer('id_animal');
            $table->string('medicacion', 150);
            $table->text('dosis');
            $table->string('notas', 120)->nullable(); // Asumo que puede estar vacío
            $table->timestamp('created_at')->nullable(); // En tu captura no hay updated_at
            $table->boolean('activa')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicacions');
    }
};
