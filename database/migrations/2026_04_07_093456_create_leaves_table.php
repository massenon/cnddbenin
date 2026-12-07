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
        Schema::create('leaves', function (Blueprint $table) {
            $table->id();
            // La colonne manquante est ici :
            $table->foreignId('team_member_id')->constrained('team_members')->onDelete('cascade');
            
            $table->string('leave_type'); // Annuel, Maladie, etc.
            $table->date('start_date');
            $table->date('end_date');
            $table->text('reason');
            $table->enum('status', ['en_attente', 'approuve', 'rejete'])->default('en_attente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaves');
    }
};
