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
        Schema::create('livres', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('auteur')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_gratuit')->default(true);
            $table->decimal('prix', 10, 2)->nullable()->default(0); // ou prix en XOF
            $table->string('pdf_gratuit')->nullable();  // pour les livres gratuits
            $table->string('pdf_payant')->nullable();   // pour les livres payants
            $table->decimal('prix_promo', 10, 2)->nullable()->default(null); // Prix promotionnel (nullable)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('livres');
    }
};
