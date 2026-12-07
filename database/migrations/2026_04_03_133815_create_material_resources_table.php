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
        Schema::create('material_resources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('reference')->unique(); // Code inventaire unique CNDD-XXXX
            $table->string('category'); // ex: Informatique, Agricole, Véhicule
            $table->enum('source', ['propre', 'donation_projet'])->default('propre');
            $table->string('project_name')->nullable(); // Nom du projet si donation
            $table->integer('quantity')->default(1);
            $table->integer('stock_alert')->default(1); // Seuil d'alerte stock bas
            $table->enum('condition', ['neuf', 'bon', 'reparation', 'hors_service'])->default('neuf');
            
            // Affectation (Polymorphique pour Membre ou Volontaire)
            $table->nullableMorphs('assignee'); 
            $table->dateTime('assigned_at')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('material_resources');
    }
};
