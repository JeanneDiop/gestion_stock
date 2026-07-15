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
        Schema::create('commandeproduits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commande_id')
          ->constrained('commandes')
          ->onDelete('cascade');

        $table->foreignId('produit_id')
          ->constrained('produits')
          ->onDelete('cascade');
        $table->integer('prix_vente')->nullable(); // prix au moment de la commande
        $table->integer('quantite_sortie');//quantité commandée
        $table->foreignId('stock_id')->constrained('stocks')->onDelete('cascade');
        $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandeproduits');
    }
};
