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
            $table->id();
            $table->string('nom');
            $table->string('code');
            $table->integer('stock_min')->default(5);
            $table->integer('stock_max')->default(5);
            $table->string('image');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->foreignId('categorie_id')
            ->constrained('categories')
            ->onDelete('cascade');
            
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
