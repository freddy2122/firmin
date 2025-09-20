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
        Schema::create('coaching_reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coaching_offer_id')->constrained()->onDelete('cascade');
            $table->string('nom');
            $table->string('email');
            $table->text('objectif'); // Objectif de la séance
            $table->string('status')->default('en_attente'); // en_attente, payé, annulé
            $table->string('transaction_id')->nullable(); // FedaPay
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coaching_reservations');
    }
};
