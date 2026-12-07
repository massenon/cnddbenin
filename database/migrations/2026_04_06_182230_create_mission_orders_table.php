<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('mission_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_member_id')->constrained()->onDelete('cascade');
            $table->string('destination');
            $table->text('purpose'); // Objet de la mission
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('budget_allocated', 15, 2)->default(0);
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed'])->default('pending');
            $table->string('report_path')->nullable(); // Rapport de mission PDF après retour
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('mission_orders');
    }
};