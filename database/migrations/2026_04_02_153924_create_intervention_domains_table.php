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
        Schema::create('intervention_domains', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // ex: Agriculture Durable
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('image'); // Illustration du domaine
            $table->string('icon')->nullable(); // Icône FontAwesome ou SVG
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intervention_domains');
    }
};
