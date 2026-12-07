<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Ajoute l'adresse IP au journal d'audit (colonne déjà prévue dans AuditLog::$fillable). */
    public function up(): void
    {
        if (!Schema::hasColumn('audit_logs', 'ip_address')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                $table->string('ip_address', 45)->nullable()->after('new_values');
            });
        }

        // Index de consultation du journal par enregistrement.
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->index('model_id', 'audit_logs_model_id_index');
        });
    }

    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex('audit_logs_model_id_index');
            if (Schema::hasColumn('audit_logs', 'ip_address')) {
                $table->dropColumn('ip_address');
            }
        });
    }
};
