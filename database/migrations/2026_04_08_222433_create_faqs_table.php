<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Idempotente : la table `faqs` n'a jamais été créée en production (absente du dump),
     * mais on protège aussi les environnements où l'ancienne version (id + timestamps seuls)
     * aurait déjà été exécutée en complétant les colonnes manquantes.
     */
    public function up(): void
    {
        if (! Schema::hasTable('faqs')) {
            Schema::create('faqs', function (Blueprint $table) {
                $table->id();
                $table->string('question');
                $table->text('answer');
                $table->unsignedInteger('order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            return;
        }

        Schema::table('faqs', function (Blueprint $table) {
            if (! Schema::hasColumn('faqs', 'question')) {
                $table->string('question')->default('');
            }
            if (! Schema::hasColumn('faqs', 'answer')) {
                $table->text('answer')->nullable();
            }
            if (! Schema::hasColumn('faqs', 'order')) {
                $table->unsignedInteger('order')->default(0);
            }
            if (! Schema::hasColumn('faqs', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
