<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category'); // Mie, Dimsum, Minuman
            $table->string('badge')->nullable(); // Paling Diminati, Best Seller, Pedas Mantap
            $table->json('tags')->nullable(); // ["Level 0-8", "Pangsit Goreng", "Halal"]
            $table->integer('price');
            $table->string('status')->default('Tersedia'); // Tersedia / Habis
            $table->text('description');
            $table->string('image');
            $table->string('gofood_url')->nullable();
            $table->string('grabfood_url')->nullable();
            $table->string('shopeefood_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};