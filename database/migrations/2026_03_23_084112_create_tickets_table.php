<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('tickets', function (Blueprint $table) {
        $table->id();
        $table->string('titre');
        $table->unsignedBigInteger('projet_id')->nullable();
        $table->enum('priorite', ['BASSE', 'MOYENNE', 'HAUTE']);
        $table->enum('statut', ['A FAIRE', 'EN COURS', 'TERMINE'])->default('A FAIRE');
        $table->text('description');

        // Gestion du temps
        $table->integer('temps_estime')->default(0);   // en heures
        $table->integer('temps_passe')->default(0);    // en heures

        $table->timestamps();

        // Clé étrangère
        $table->foreign('projet_id')
              ->references('id')
              ->on('projets')
              ->onDelete('set null');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
