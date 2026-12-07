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
        Schema::create('staff_performances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_member_id')->constrained()->onDelete('cascade');
            $table->string('goal_title');
            $table->text('description')->nullable();
            $table->integer('progress')->default(0); // 0 à 100%
            $table->integer('rating')->default(0);   // Note de 1 à 5
            $table->string('status')->default('En cours'); // En cours, Atteint, Non atteint
            $table->date('review_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_performances');
    }
};
