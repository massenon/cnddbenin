<?php

declare(strict_types=1);

namespace App\Livewire\Admin\Concerns;

/**
 * Toasts SweetAlert2 de l'admin. Le rendu est fait une seule fois, par partials/admin/scripts.blade.php.
 */
trait NotifiesAdmin
{
    protected function notify(string $type, string $message): void
    {
        $this->dispatch('notify', ['type' => $type, 'message' => $message]);
    }

    protected function notifySuccess(string $message): void
    {
        $this->notify('success', $message);
    }

    protected function notifyError(string $message): void
    {
        $this->notify('error', $message);
    }
}
