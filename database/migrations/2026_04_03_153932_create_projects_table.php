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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            
            // AJOUTEZ CETTE LIGNE ICI (après le id ou le titre)
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            
            $table->string('title');
            $table->string('project_number')->unique();
            $table->string('type');
            $table->decimal('amount_ht', 15, 2)->default(0);
            $table->decimal('amount_ttc', 15, 2)->default(0);
            $table->json('intervention_zones')->nullable();
            $table->text('description');
            $table->text('objectives');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('thumbnail')->nullable();
            $table->json('gallery')->nullable();
            $table->foreignId('partner_id')->nullable()->constrained('partners')->onDelete('set null');
            $table->string('status')->default('Plannifié');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
