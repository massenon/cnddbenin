# Guide : ajouter ou modifier un module d'administration

Tous les modules suivent le même schéma : un composant Livewire plein page, une vue, une route.

## 1. Composant (`app/Livewire/Admin/MonModule.php`)

```php
#[Title('Mon module - CNDD ONG')]
#[Layout('layouts.admin')]
class MonModule extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'itemId';          // propriété qui reçoit l'id à supprimer
    protected array $sortableFields = ['name', 'created_at'];   // liste blanche du tri

    #[Url] public string $search = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'created_at';  // #[Locked] : le navigateur ne peut pas les changer
    #[Locked] public string $sortDirection = 'desc';
    ...
    public function resetFields(): void { ... }          // appelée aussi à la fermeture de la modale
    public function delete(): void { ... }               // dispatch('hideDeleteModal') puis notify
}
```

| Trait | Rôle |
|---|---|
| `WithAdminTable` | Retour à la page 1 quand la recherche/un filtre change, `perPage` limité à 10/25/50/100, `sortBy()` limité à `$sortableFields`. |
| `WithDeleteConfirmation` | `confirmDelete($id)` : mémorise l'id dans `DELETE_PROPERTY` et ouvre la modale commune. |
| `NotifiesAdmin` | `notify('success'\|'error'\|'warning'\|'info', 'message')`, `notifySuccess()`, `notifyError()`. |
| `HandlesImageUpload` | `replaceUpload($fichier, $ancienChemin, 'dossier')`, `deleteUpload($chemin)`. |

Règles de recherche : toujours **grouper** les `orWhere` dans une closure (`->where(fn ($q) => $q->where(...)->orWhere(...))`), sinon ils court-circuitent les autres filtres.

## 2. Vue (`resources/views/livewire/admin/mon-module.blade.php`)

- Lignes de tableau : `<tr wire:key="items-{{ $item->id }}">`.
- En-tête triable : `<th class="sortable" wire:click="sortBy('name')">Nom @include('partials.admin.sort-icon', ['field' => 'name'])</th>`.
- Suppression : `@include('partials.admin.delete-modal', ['text' => '…'])` (identifiant `deleteConfirmModal`).
- **N'ajoutez aucun `@push('scripts')` pour les toasts ni les modales** : `partials/admin/scripts.blade.php` s'en charge pour toutes les pages (un second écouteur afficherait chaque toast en double).

## 3. Modale de formulaire

1. Ajouter dans `MODALS` (`partials/admin/scripts.blade.php`) la ligne `Nom: 'nomModal'`.
2. Dans la vue : `<div class="modal fade" id="nomModal" data-reset="resetFields" wire:ignore.self>` — `data-reset` fait appeler `resetFields()` quand la modale se ferme (croix, Échap, clic extérieur).
3. Dans le composant : `$this->dispatch('openNomModal')` / `$this->dispatch('closeNomModal')`.

## 4. Éditeur de texte (Quill)

```blade
@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    document.addEventListener('livewire:init', () => {
        const quill = adminQuill('#quill-editor', { prop: 'content', placeholder: '…', toolbar: [['bold', 'italic']] });
        Livewire.on('openNomModal', (e) => quill.setHtml((Array.isArray(e) ? e[0] : e).content || ''));
    });
</script>
@endpush
```

`adminQuill` synchronise l'éditeur avec la propriété Livewire et le vide à la fermeture de la modale.

## 5. Route et droits

```php
Route::get('/mon-module', MonModule::class)->name('mon-module.index')->middleware('role:admin,manager');
```

Sans `middleware('role:…')`, tout utilisateur connecté a accès. Masquez le lien correspondant dans `partials/admin/sidebar.blade.php` avec `@if(auth()->user()->hasRole('admin', 'manager'))`.

## 6. Audit

Ajoutez `use Auditable;` (`App\Traits\Auditable`) au modèle pour journaliser création, modification et suppression. Champs à ne jamais écrire : `protected array $auditExcept = [...]` ; à masquer : `protected array $auditRedact = [...]`.

## 7. Fichiers sensibles

Un fichier RH (CV, contrat, démission…) se stocke sur le disque privé via `App\Services\PrivateFileStorage` et se télécharge par la route `admin.files.private` ; jamais dans `public/storage`.
