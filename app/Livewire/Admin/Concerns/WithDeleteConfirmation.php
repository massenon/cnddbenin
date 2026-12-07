<?php

declare(strict_types=1);

namespace App\Livewire\Admin\Concerns;

/**
 * Ouvre la modale commune de suppression (#deleteConfirmModal, voir partials/admin/scripts.blade.php).
 *
 * Le composant déclare la propriété qui reçoit l'identifiant à supprimer :
 *     protected const DELETE_PROPERTY = 'partnerId';
 * puis sa méthode delete() lit cette propriété.
 */
trait WithDeleteConfirmation
{
    public function confirmDelete(int $id): void
    {
        $property = static::DELETE_PROPERTY;
        $this->{$property} = $id;
        $this->dispatch('showDeleteModal');
    }
}
