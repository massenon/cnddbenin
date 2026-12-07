<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('job_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('department_id')->constrained()->onDelete('cascade');
            $table->enum('job_type', ['full-time', 'part-time', 'contract', 'internship']);
            $table->string('location');
            $table->longText('description');
            $table->enum('status', ['published', 'draft', 'closed'])->default('draft');
            $table->date('deadline');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('job_posts');
    }
};