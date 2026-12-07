<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Téléphone (WhatsApp) du donateur : collecté par le formulaire public mais jamais enregistré jusqu'ici.
 * Migration additive et idempotente.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('donations') && ! Schema::hasColumn('donations', 'donor_phone')) {
            Schema::table('donations', function (Blueprint $table) {
                $table->string('donor_phone', 40)->nullable()->after('donor_email');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('donations', 'donor_phone')) {
            Schema::table('donations', function (Blueprint $table) {
                $table->dropColumn('donor_phone');
            });
        }
    }
};
