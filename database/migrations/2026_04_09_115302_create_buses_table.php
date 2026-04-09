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
        Schema::create('buses', function (Blueprint $table) {
            $table->id();
            $table->string('matricule')->unique(); // immatriculation du bus
            $table->string('marque')->nullable(); // ex: Mercedes, Volvo
            $table->string('modele')->nullable();
            $table->integer('places')->default(0); // nombre de places
            $table->unsignedBigInteger('chauffeur_id')->nullable(); // id du chauffeur attribué
            $table->timestamps();

            // clé étrangère vers la table chauffeurs
            $table->foreign('chauffeur_id')
                  ->references('id')
                  ->on('chauffeurs')
                  ->onDelete('set null'); // si le chauffeur est supprimé, le bus devient libre
            });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buses');
    }
};
