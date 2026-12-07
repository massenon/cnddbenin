<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained()->onDelete('cascade');
            $table->foreignId('interviewer_id')->constrained('team_members'); // Membre du staff qui fait passer l'entretien
            $table->dateTime('scheduled_at');
            $table->string('round_name')->nullable(); // ex: Technique, RH, Final
            $table->string('status')->default('scheduled'); // scheduled, completed, cancelled
            $table->text('feedback')->nullable();
            $table->integer('score')->nullable(); // Score sur 100
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('interviews');
    }
};