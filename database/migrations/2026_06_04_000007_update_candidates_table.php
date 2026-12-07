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
        // database/migrations/xxxx_update_candidates_table.php
        Schema::table('candidates', function (Blueprint $table) {
            $table->string('surname')->after('full_name');
            $table->string('firstname')->after('surname');
            $table->integer('experience_total')->default(0);
            $table->json('skills_json')->nullable(); // Computer, Soft, Job skills
            // Chemins des fichiers
            $table->string('motivation_letter_path')->nullable();
            $table->string('diplomas_path')->nullable(); // ZIP ou PDF fusionné
            $table->string('id_card_path')->nullable(); 
        });

        // Nouvelles tables pour le détail
        Schema::create('candidate_educations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained()->onDelete('cascade');
            $table->string('diploma_title');
            $table->string('option');
            $table->year('year_start');
            $table->year('year_end')->nullable();
            $table->string('school_name');
            $table->timestamps();
        });

        Schema::create('candidate_experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained()->onDelete('cascade');
            $table->string('company');
            $table->string('post_title');
            $table->text('tasks');
            $table->text('results');
            $table->year('year_start');
            $table->year('year_end')->nullable();
            $table->boolean('is_current')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
        Schema::dropIfExists('candidate_educations');
        Schema::dropIfExists('candidate_experiences');
    }
};
