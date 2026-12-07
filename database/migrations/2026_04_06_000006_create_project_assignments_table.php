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
        Schema::create('project_assignments', function (Blueprint $table) {
		    $table->id();
		    $table->foreignId('team_member_id')->constrained();
		    $table->foreignId('project_id')->constrained();
		    $table->string('role_in_project')->nullable(); // ex: Superviseur, Comptable
		    $table->integer('allocation_percentage')->default(100); // Temps passé sur ce projet
		    $table->timestamps();
		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_assignments');
    }
};
