<?php

declare(strict_types=1);

namespace App\Livewire\Admin\Concerns;

/**
 * Comportements communs des tableaux d'administration (recherche, pagination, tri).
 *
 * Le composant doit utiliser WithPagination et déclarer :
 *   - #[Url] public string $search ; public int $perPage ;
 *   - (tri) #[Locked] public string $sortField / $sortDirection et protected array $sortableFields = [...].
 * Les propriétés publiques Livewire sont modifiables depuis le navigateur : #[Locked] interdit au client
 * de choisir lui-même la colonne ou le sens du tri, et la liste blanche limite sortBy() aux colonnes prévues.
 */
trait WithAdminTable
{
    /** Valeurs autorisées pour « Afficher N entrées » (évite un perPage=1000000 envoyé par le client). */
    protected array $perPageOptions = [10, 25, 50, 100];

    /** Propriétés « filtre » dont le changement ramène la liste à la page 1. */
    protected array $pageResetters = [
        'search', 'perPage', 'filter', 'filterStatus', 'filterType', 'department_id', 'branch_id',
        'source', 'assignee_type', 'target_type', 'galleryable_type', 'status',
    ];

    public function updating(string $name, mixed $value): void
    {
        if (in_array($name, $this->pageResetters, true)) {
            $this->resetPage();
        }
    }

    public function updatedPerPage(): void
    {
        if (!in_array((int) $this->perPage, $this->perPageOptions, true)) {
            $this->perPage = $this->perPageOptions[0];
        }
    }

    public function sortBy(string $field): void
    {
        $allowed = property_exists($this, 'sortableFields') ? $this->sortableFields : [];

        if (!in_array($field, $allowed, true)) {
            return; // colonne inconnue : on ignore silencieusement
        }

        $this->sortDirection = $this->sortField === $field && $this->sortDirection === 'asc' ? 'desc' : 'asc';
        $this->sortField = $field;
        $this->resetPage();
    }
}
