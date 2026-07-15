<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Categorie;
use App\Models\Fournisseur;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
        $table->id();
        $table->string('nomproduit');
        $table->string('description');
        $table->string('image')->nullable(); 
        $table->enum('etat', ['Disponible','Rupture'])->default('Disponible');
        $table->foreignIdFor(Categorie::class)->constrained()->cascadeOnDelete();
         $table->foreignIdFor(Fournisseur::class)->constrained()->cascadeOnDelete();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
