{{-- Honeypot anti-spam : invisible pour les humains, ignoré des lecteurs d'écran (voir .hp-field dans a11y.css).
     Variable attendue : $id (identifiant unique du champ dans la page). --}}
<div class="hp-field" aria-hidden="true">
    <label for="{{ $id }}">Ne pas remplir ce champ</label>
    <input type="text" id="{{ $id }}" wire:model="website" tabindex="-1" autocomplete="off">
</div>
