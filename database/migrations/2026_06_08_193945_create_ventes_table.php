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
        Schema::create('Ventes', function (Blueprint $table) {
            $table->id();
            $table->integer('quantite')->default(0);
            $table->timestamps();
            $table->float('prix_vente');
            $table->foreignId('produit_id')
            ->constrained('produits')
            ->onDelete('cascade');
             $table->foreignId('client_id')
            ->constrained('clients')
            ->onDelete('cascade');
            $table->date('date_vente');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventes');
    }
};
