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
        Schema::create('produits', function (Blueprint $table) {
            $table->id('produit');
            $table->foreignId('categorie_id')
                ->constrained('categorie')
                ->onDelete('cascade');
            $table->String('code');
            $table->String('nom');
            $table->String('stock_minimum')->default;
            $table->String('stock_maximum')->default;
            $table->String('image');
            $table->String('description');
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
