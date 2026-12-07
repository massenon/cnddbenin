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
        Schema::create('resignations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_member_id')->constrained();
            $table->date('resignation_date');
            $table->date('last_working_day');
            $table->string('notice_period')->nullable();
            $table->text('reason')->nullable();
            $table->string('document')->nullable();
            $table->timestamps();
        });

        Schema::create('terminations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_member_id')->constrained();
            $table->string('termination_type');
            $table->date('notice_date');
            $table->date('termination_date');
            $table->text('reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resignations');
        Schema::dropIfExists('terminations');
    }
};
