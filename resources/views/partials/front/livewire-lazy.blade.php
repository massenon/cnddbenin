{{--
    Livewire (et Alpine, embarqué dedans) pèse ~150 Ko de JavaScript. Les pages publiques sont rendues côté serveur :
    elles s'affichent sans lui. On ne le charge donc que lorsqu'il sert :
      - au premier geste du visiteur (toucher, clic, clavier, focus d'un champ) ;
      - quand un formulaire Livewire approche de l'écran (il est alors prêt avant la saisie) ;
      - si un clic ou un envoi tombe avant la fin du chargement, il est mis en attente puis rejoué.
    Un téléchargement discret (prefetch) est lancé à l'inactivité pour que le démarrage soit rapide.
    La page n'a plus de balise <script> Livewire : on appelle scripts() pour que Livewire n'en injecte pas
    lui-même, puis on réutilise l'adresse du fichier.
--}}
@php
    $livewireTag = \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts();
    preg_match('/<script[^>]*\ssrc="([^"]+)"/', $livewireTag, $livewireMatch);
    $livewireSrc = html_entity_decode($livewireMatch[1] ?? '');
@endphp
@livewireScriptConfig
@if($livewireSrc !== '')
<script>
(function () {
    var SRC = @json($livewireSrc);
    var promise = null;
    var ready = false;

    function load() {
        if (promise) { return promise; }
        promise = new Promise(function (resolve, reject) {
            var s = document.createElement('script');
            s.src = SRC;
            s.onload = function () {
                if (window.Livewire && typeof window.Livewire.start === 'function') { window.Livewire.start(); }
                ready = true;
                // Livewire hydrate les champs au démarrage : on remet la saisie du visiteur juste après.
                recordUntil = Date.now() + 500;
                setTimeout(restoreTyped, 0);
                setTimeout(restoreTyped, 150);
                setTimeout(function () { typed.length = 0; }, 600);
                resolve();
            };
            s.onerror = function () { promise = null; reject(new Error('Livewire indisponible')); };
            document.head.appendChild(s);
        });
        return promise;
    }

    // Saisie faite pendant le chargement : Livewire réécrit les champs avec l'état du serveur au démarrage, ce qui
    // effacerait ce que le visiteur vient de taper. On la mémorise, puis on la remet (et on la lui signale) une fois prêt.
    var typed = [];
    var recordUntil = 0; // la saisie continue d'être mémorisée un court instant après le démarrage
    document.addEventListener('input', function (e) {
        if (ready && Date.now() > recordUntil) { return; }
        var el = e.target;
        if (!el || !el.tagName || ['INPUT', 'TEXTAREA', 'SELECT'].indexOf(el.tagName) === -1 || !hasAttr(el, ['wire:model'])) { return; }
        for (var i = 0; i < typed.length; i++) {
            if (typed[i].el === el) { typed[i].value = el.value; return; }
        }
        typed.push({el: el, value: el.value});
    }, true);
    function restoreTyped() {
        typed.forEach(function (t) {
            if (!document.contains(t.el) || t.el.value === t.value) { return; }
            t.el.value = t.value;
            t.el.dispatchEvent(new Event('input', {bubbles: true}));
            t.el.dispatchEvent(new Event('change', {bubbles: true}));
        });
    }

    // Gestes qui annoncent une interaction : on charge tout de suite.
    ['pointerdown', 'touchstart', 'keydown', 'focusin'].forEach(function (ev) {
        document.addEventListener(ev, load, {once: true, passive: true, capture: true});
    });

    // Clic ou envoi arrivés avant la fin du chargement : mis en attente, puis rejoués.
    function hasAttr(el, prefixes) {
        for (var i = 0; i < el.attributes.length; i++) {
            var n = el.attributes[i].name;
            for (var j = 0; j < prefixes.length; j++) {
                if (n.indexOf(prefixes[j]) === 0) { return true; }
            }
        }
        return false;
    }
    document.addEventListener('submit', function (e) {
        if (ready || e.__replayed || !hasAttr(e.target, ['wire:submit'])) { return; }
        e.preventDefault();
        e.stopImmediatePropagation();
        var form = e.target;
        load().then(function () {
            setTimeout(function () { if (form.requestSubmit) { form.requestSubmit(); } }, 0);
        });
    }, true);
    document.addEventListener('click', function (e) {
        if (ready || e.__replayed || !e.target.closest) { return; }
        var el = e.target.closest('button, a, input, [role="button"]');
        if (!el || !hasAttr(el, ['wire:click', 'x-on:click', '@click'])) { return; }
        e.preventDefault();
        e.stopImmediatePropagation();
        load().then(function () {
            setTimeout(function () {
                var again = new MouseEvent('click', {bubbles: true, cancelable: true, view: window});
                again.__replayed = true;
                el.dispatchEvent(again);
            }, 0);
        });
    }, true);

    // Prêt avant la saisie : les formulaires Livewire qui approchent de l'écran déclenchent le chargement.
    function insideComponent(el) {
        for (var n = el; n && n.nodeType === 1; n = n.parentNode) {
            if (n.hasAttribute('wire:id')) { return true; }
        }
        return false;
    }
    var targets = Array.prototype.filter.call(document.querySelectorAll('form'), function (f) {
        return hasAttr(f, ['wire:submit']) || insideComponent(f);
    });
    if (targets.length && 'IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            if (entries.some(function (en) { return en.isIntersecting; })) {
                io.disconnect();
                // Petit délai : un formulaire déjà visible à l'ouverture ne doit pas concurrencer le rendu initial.
                // Un geste du visiteur (focus, toucher, clic) charge Livewire immédiatement, sans attendre.
                setTimeout(load, 2500);
            }
        }, {rootMargin: '400px 0px'});
        // On observe la section (ou le pied de page) qui contient le formulaire : son contenu peut être différé
        // par content-visibility, mais sa boîte existe toujours.
        targets.forEach(function (t) { io.observe(t.closest('section, footer') || t); });
    }

    // Téléchargement discret (sans exécution) 4 s après le chargement, à l'inactivité : le démarrage sera quasi
    // immédiat au premier geste, sans concurrencer le rendu initial.
    window.addEventListener('load', function () {
        setTimeout(function () {
            var idle = window.requestIdleCallback || function (fn) { return setTimeout(fn, 500); };
            idle(function () {
                if (promise) { return; }
                var l = document.createElement('link');
                l.rel = 'prefetch';
                l.as = 'script';
                l.href = SRC;
                document.head.appendChild(l);
            }, {timeout: 3000});
        }, 4000);
    }, {once: true});
})();
</script>
@endif
