<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mission_orders', function (Blueprint $table) {
            // 1. On vérifie et on ajoute project_id si absent (essentiel pour le lien projet)
            if (!Schema::hasColumn('mission_orders', 'project_id')) {
                $table->foreignId('project_id')->nullable()->after('team_member_id')->constrained()->onDelete('set null');
            }

            // 2. On ajoute volunteer_id (pour les missions de bénévoles)
            if (!Schema::hasColumn('mission_orders', 'volunteer_id')) {
                $table->foreignId('volunteer_id')->nullable()->after('team_member_id')->constrained()->onDelete('cascade');
            }

            // 3. On ajoute workshop_id (pour les missions liées à un atelier)
            if (!Schema::hasColumn('mission_orders', 'workshop_id')) {
                // On ne met pas "after project_id" au cas où, on le place simplement
                $table->foreignId('workshop_id')->nullable()->constrained()->onDelete('set null');
            }
            
            // 4. On ajoute une colonne de description longue si elle manque (utile pour les rapports)
            if (!Schema::hasColumn('mission_orders', 'description')) {
                $table->text('description')->nullable()->after('purpose');
            }
        });
    }

    public function down(): void
    {
        Schema::table('mission_orders', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
            $table->dropColumn('project_id');
            $table->dropForeign(['volunteer_id']);
            $table->dropColumn('volunteer_id');
            $table->dropForeign(['workshop_id']);
            $table->dropColumn('workshop_id');
            $table->dropColumn('description');
        });
    }
};