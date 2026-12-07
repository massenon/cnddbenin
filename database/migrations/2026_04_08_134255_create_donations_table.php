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
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('donor_name');
            $table->string('donor_email');
            $table->decimal('amount', 15, 2);
            $table->string('currency')->default('XOF');
            $table->string('payment_method')->nullable(); 
            $table->string('transaction_id')->unique()->nullable();
            $table->foreignId('project_id')->nullable()->constrained()->onDelete('set null');
            $table->text('message')->nullable();
            $table->enum('status', ['en_attente', 'valide', 'echoue'])->default('en_attente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
