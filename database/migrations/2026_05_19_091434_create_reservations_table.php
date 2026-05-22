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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('trip_id')->constrained('trips')->onDelete('cascade');
            $table->integer('seat_number');
            $table->decimal('prix_total', 10, 2);
            $table->decimal('frais_service', 10, 2)->default(0);
            $table->string('methode_paiement')->default('mobile_money'); // mobile_money | stripe
            $table->string('reseau_mobile')->nullable(); // MTN, Moov, Orange
            $table->string('numero_billet')->unique();
            $table->enum('statut', ['confirmé', 'annulé', 'en_attente'])->default('confirmé');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
