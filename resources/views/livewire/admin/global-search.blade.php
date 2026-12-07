<div>
    {{-- Le champ déclencheur est dans partials/admin/topbar ; la modale reste hors de l'en-tête (contexte d'empilement) pour passer au-dessus de son fond. --}}
    <div class="modal fade" id="searchResultsModal" tabindex="-1" aria-labelledby="searchResultsTitle" aria-hidden="true" wire:ignore.self data-no-reset>
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header">
                    <h5 class="modal-title" id="searchResultsTitle">Recherche globale</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <input type="search" wire:model.live.debounce.300ms="term" class="form-control form-control-lg mb-3"
                           placeholder="Actualité, projet, personne, message…" aria-label="Terme à rechercher" autocomplete="off" id="globalSearchInput">

                    <div wire:loading wire:target="term" class="text-muted small mb-2"><i class="fi fi-rr-spinner animate-spin me-1"></i> Recherche…</div>

                    @if(mb_strlen(trim($term)) < 2)
                        <p class="text-muted small mb-0">Saisissez au moins 2 caractères.</p>
                    @elseif(empty($groups))
                        <p class="text-muted mb-0">Aucun résultat pour « {{ $term }} ».</p>
                    @else
                        @foreach($groups as $group)
                            <div class="mb-3" wire:key="gs-{{ $group['route'] }}">
                                <a href="{{ route($group['route'], ['search' => $term]) }}" class="fw-semibold text-decoration-none">
                                    <i class="fi {{ $group['icon'] }} me-1" aria-hidden="true"></i> {{ $group['label'] }}
                                    <span class="small text-muted">— voir tous les résultats</span>
                                </a>
                                <ul class="list-unstyled ms-4 mb-0 small">
                                    @foreach($group['items'] as $item)
                                        <li class="text-body">{{ $item }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
