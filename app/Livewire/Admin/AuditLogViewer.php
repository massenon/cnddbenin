<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\WithAdminTable;
use App\Models\AuditLog;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Journal d'audit en lecture seule (créations, modifications, suppressions des données sensibles).
 */
#[Title("Journal d'audit - CNDD ONG")]
#[Layout('layouts.admin')]
class AuditLogViewer extends Component
{
    use WithPagination;
    use WithAdminTable;

    protected $paginationTheme = 'bootstrap';

    /** Colonnes triables (liste blanche utilisée par sortBy()). */
    protected array $sortableFields = ['created_at', 'action', 'model'];

    #[Url] public string $search = '';
    #[Url] public string $filter = '';
    public int $perPage = 25;
    #[Locked] public string $sortField = 'created_at';
    #[Locked] public string $sortDirection = 'desc';

    public function boot(): void
    {
        abort_unless(auth()->user()?->hasRole('admin'), 403);
    }

    /** Libellé court d'un nom de classe : App\Models\TeamMember → TeamMember. */
    public static function shortModel(string $class): string
    {
        return class_basename($class);
    }

    public function render()
    {
        $term = trim($this->search);

        return view('livewire.admin.audit-log-viewer', [
            'logs' => AuditLog::with('user:id,name')
                ->when(in_array($this->filter, ['create', 'update', 'delete', 'login'], true), fn ($q) => $q->where('action', $this->filter))
                ->when($term !== '', fn ($q) => $q->where(fn ($w) => $w
                    ->where('model', 'like', "%{$term}%")
                    ->orWhere('model_id', is_numeric($term) ? (int) $term : 0)
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$term}%"))))
                ->orderBy($this->sortField, $this->sortDirection)
                ->orderByDesc('id')
                ->paginate($this->perPage),
        ])->layout('layouts.admin');
    }
}
