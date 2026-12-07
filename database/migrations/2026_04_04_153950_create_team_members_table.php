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
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            // Identifiants
            $table->string('employee_id')->unique(); // ID Interne ex: CNDD-2024-001
            $table->string('employee_code')->nullable(); // Code Biométrique
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('password'); // Pour accès portail employé
            $table->string('phone')->nullable();
            
            // Profil
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('photo')->nullable();
            
            // Affectation RH
            $table->foreignId('branch_id')->nullable()->constrained();
            $table->foreignId('department_id')->nullable()->constrained();
            $table->foreignId('designation_id')->nullable()->constrained();
            $table->date('date_of_joining')->nullable();
            $table->enum('employment_type', ['full-time', 'part-time', 'contract', 'internship'])->default('full-time');
            $table->string('status')->default('Active'); // Active, Inactive, Probation
            
            // Sécurité Sociale & Fiscalité (Spécifique Bénin)
            $table->string('cnss_number')->nullable();
            $table->string('ifu_number')->nullable(); // Tax Payer ID
            
            // Informations Bancaires (JSON pour simplifier)
            $table->json('bank_info')->nullable(); // {bank_name, account_num, swift, etc.}
            
            // Adresse & Contact d'urgence
            $table->text('address_info')->nullable(); // JSON {line1, city, country, zip}
            $table->json('emergency_contact')->nullable(); // {name, relationship, phone}
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
