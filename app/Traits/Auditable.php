<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

/**
 * Journal d'audit (table audit_logs) : créations, modifications et suppressions d'un modèle.
 *
 * Options, à déclarer sur le modèle :
 *   protected array $auditExcept = ['colonne'];   // jamais journalisée
 *   protected array $auditRedact = ['colonne'];   // journalisée comme « [masqué] » (valeur non enregistrée)
 * Les champs sensibles courants (mot de passe, jetons) sont toujours retirés ou masqués.
 */
trait Auditable
{
    /** Champs jamais enregistrés dans le journal, quel que soit le modèle. */
    private static array $auditAlwaysExcept = ['updated_at', 'created_at', 'remember_token'];

    /** Champs toujours masqués : le journal dit qu'ils ont changé, jamais leur valeur. */
    private static array $auditAlwaysRedact = ['password', 'token', 'smtp_pass', 'api_key', 'secret'];

    protected static function bootAuditable(): void
    {
        static::created(fn (Model $model) => self::logAudit($model, 'create', [], $model->getAttributes()));

        static::updated(function (Model $model) {
            $changes = $model->getChanges();
            if ($changes === []) {
                return;
            }
            $old = array_intersect_key($model->getOriginal(), $changes);
            self::logAudit($model, 'update', $old, $changes);
        });

        static::deleted(fn (Model $model) => self::logAudit($model, 'delete', $model->getOriginal(), []));
    }

    /**
     * @param  array<string, mixed>  $old
     * @param  array<string, mixed>  $new
     */
    protected static function logAudit(Model $model, string $action, array $old, array $new): void
    {
        try {
            $except = array_merge(self::$auditAlwaysExcept, property_exists($model, 'auditExcept') ? $model->auditExcept : []);
            $redact = array_merge(self::$auditAlwaysRedact, property_exists($model, 'auditRedact') ? $model->auditRedact : []);

            $clean = function (array $values) use ($except, $redact): array {
                $values = array_diff_key($values, array_flip($except));
                foreach ($redact as $field) {
                    if (array_key_exists($field, $values)) {
                        $values[$field] = '[masqué]';
                    }
                }

                return $values;
            };

            AuditLog::create([
                'user_id' => Auth::id(),
                'model' => get_class($model),
                'model_id' => $model->getKey(),
                'action' => $action,
                'old_values' => $clean($old) ?: null,
                'new_values' => $clean($new) ?: null,
                'ip_address' => request()?->ip(),
            ]);
        } catch (\Throwable $e) {
            // Le journal ne doit jamais empêcher l'action métier.
            report($e);
        }
    }
}
