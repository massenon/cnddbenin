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
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('type', ['reunion_interne', 'webinar', 'ca']); 
            $table->dateTime('scheduled_at');
            $table->string('zoom_link')->nullable();
            $table->string('meeting_id')->nullable(); // Pour API Zoom
            $table->string('password')->nullable();
            $table->text('agenda')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};
