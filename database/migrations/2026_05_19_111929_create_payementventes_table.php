<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Vente;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payementventes', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Vente::class)->constrained()->onDelete('cascade');
            $table->string('montant_payement');
            $table->string('montant_restant');
            $table->enum('etat', ['acompte', 'comptant'])->default('comptant');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payementventes');
    }
};
