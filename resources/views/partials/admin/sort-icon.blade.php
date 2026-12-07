{{-- Indicateur de tri d'une colonne : @include('partials.admin.sort-icon', ['field' => 'title']) --}}
@if ($sortField !== $field)
    <i class="fi fi-rr-sort small text-muted ms-1" aria-hidden="true"></i>
@elseif ($sortDirection === 'asc')
    <i class="fi fi-rr-arrow-small-up ms-1 text-primary" aria-hidden="true"></i><span class="visually-hidden">(tri croissant)</span>
@else
    <i class="fi fi-rr-arrow-small-down ms-1 text-primary" aria-hidden="true"></i><span class="visually-hidden">(tri décroissant)</span>
@endif
