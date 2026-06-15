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
    {Schema::create('achats', function (Blueprint $table) {
            $table->id();
            $table->integer('quantite')->default(0);
            $table->timestamps();
            $table->date('date_achat');
            $table->float('prix_unitaire');
            $table->string('statut');
            $table->foreignId('produit_id')
            ->constrained('produits')
            ->onDelete('cascade');
             $table->foreignId('fournisseur_id')
            ->constrained('fournisseurs')
            ->onDelete('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('achats');
    }
};
