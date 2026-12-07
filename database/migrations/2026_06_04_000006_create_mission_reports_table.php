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
        Schema::create('mission_reports', function (Blueprint $table) {
		    $table->id();
		    $table->foreignId('mission_order_id')->constrained()->onDelete('cascade');
		    $table->text('summary'); // Résumé exécutif
		    $table->string('file_path'); // Document scanné
		    $table->enum('status', ['brouillon', 'validee', 'approuvee'])->default('brouillon');
		    $table->dateTime('submitted_at')->nullable();
		    $table->timestamps();
		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mission_reports');
    }
};
