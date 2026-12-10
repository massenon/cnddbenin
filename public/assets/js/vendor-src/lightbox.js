/* Visionneuse d'images en JavaScript natif (remplace jQuery + Magnific Popup) : chargée à la demande par main.js
   (« Galerie »), au premier clic sur une image. Expose window.cnddLightbox(lien) : ouvre la galerie formée par tous les
   liens .popup-gallery-item de la page, à partir du lien cliqué.
   Même balisage et mêmes classes que Magnific Popup (.mfp-*) : les feuilles de style restent valables.
   Clavier : Échap ferme, flèches gauche/droite changent d'image, Tab reste dans la boîte de dialogue ; le focus revient
   sur le lien d'origine à la fermeture. Clic sur l'image = image suivante ; balayage horizontal au doigt. */
(function () {
    "use strict";
    var doc = document;
    var state = null;

    function make(tag, cls, attrs) {
        var e = doc.createElement(tag);
        if (cls) { e.className = cls; }
        if (attrs) { Object.keys(attrs).forEach(function (k) { e.setAttribute(k, attrs[k]); }); }
        return e;
    }

    function open(link) {
        if (state) { return; }
        var links = Array.prototype.slice.call(doc.querySelectorAll('.popup-gallery-item'));
        var total = links.length;
        var cur = Math.max(0, links.indexOf(link));
        var origin = doc.activeElement && doc.activeElement !== doc.body ? doc.activeElement : link;

        var bg = make('div', 'mfp-bg mfp-img-mobile mfp-ready');
        var wrap = make('div', 'mfp-wrap mfp-gallery mfp-close-btn-in mfp-auto-cursor mfp-img-mobile mfp-ready', {role: 'dialog', 'aria-modal': 'true', 'aria-label': 'Galerie de photos', tabindex: '-1'});
        var container = make('div', 'mfp-container mfp-image-holder mfp-s-loading');
        var content = make('div', 'mfp-content');
        var figure = make('div', 'mfp-figure');
        var close = make('button', 'mfp-close', {type: 'button', 'aria-label': 'Fermer (Échap)'});
        close.textContent = '×';
        var fig = make('figure');
        var img = make('img', 'mfp-img');
        var legend = make('figcaption');
        var bar = make('div', 'mfp-bottom-bar');
        var counter = make('div', 'mfp-counter', {'aria-live': 'polite'});
        var status = make('div', 'mfp-preloader', {role: 'status'});
        var prev = null, next = null;

        bar.appendChild(counter);
        legend.appendChild(bar);
        fig.appendChild(img);
        fig.appendChild(legend);
        figure.appendChild(fig);
        content.appendChild(figure);
        content.appendChild(close);
        container.appendChild(status);
        container.appendChild(content);
        if (total > 1) {
            prev = make('button', 'mfp-arrow mfp-arrow-left mfp-prev', {type: 'button', 'aria-label': 'Précédent (flèche gauche)'});
            next = make('button', 'mfp-arrow mfp-arrow-right mfp-next', {type: 'button', 'aria-label': 'Suivant (flèche droite)'});
            container.appendChild(prev);
            container.appendChild(next);
        }
        wrap.appendChild(container);

        // Page figée derrière la visionneuse, sans décalage dû à la barre de défilement
        var html = doc.documentElement;
        var before = {overflow: html.style.overflow, margin: html.style.marginRight};
        var bar2 = window.innerWidth - html.clientWidth;
        html.style.overflow = 'hidden';
        if (bar2 > 0) { html.style.marginRight = bar2 + 'px'; }
        doc.body.appendChild(bg);
        doc.body.appendChild(wrap);

        function show(i) {
            cur = (i + total) % total;
            var a = links[cur];
            var thumb = a.querySelector('img');
            container.classList.add('mfp-s-loading');
            container.classList.remove('mfp-s-error');
            figure.hidden = false;
            status.textContent = 'Chargement de l’image n°' + (cur + 1) + '…';
            img.alt = a.getAttribute('aria-label') || (thumb && thumb.alt) || '';
            img.onload = function () {
                container.classList.remove('mfp-s-loading');
                container.classList.add('mfp-s-ready');
                status.textContent = '';
            };
            img.onerror = function () {
                container.classList.remove('mfp-s-loading');
                container.classList.add('mfp-s-error');
                status.innerHTML = '';
                var l = make('a', '', {href: a.href});
                l.textContent = 'L’image n°' + (cur + 1);
                status.appendChild(l);
                status.appendChild(doc.createTextNode(' n’a pas pu être chargée.'));
                figure.hidden = true;
            };
            img.src = a.href;
            counter.textContent = total > 1 ? (cur + 1) + ' sur ' + total : '';
            if (total > 1) {
                // Préchargement des images voisines
                [links[(cur + 1) % total], links[(cur - 1 + total) % total]].forEach(function (n2) { new Image().src = n2.href; });
            }
        }

        function closeBox() {
            if (!state) { return; }
            state = null;
            doc.removeEventListener('keydown', onKey, true);
            doc.removeEventListener('focusin', onFocus, true);
            bg.remove();
            wrap.remove();
            html.style.overflow = before.overflow;
            html.style.marginRight = before.margin;
            if (origin && origin.focus) { origin.focus({preventScroll: true}); }
        }

        function focusables() {
            return Array.prototype.slice.call(wrap.querySelectorAll('button')).filter(function (b) { return !b.hidden && b.offsetParent !== null; });
        }
        function onKey(e) {
            if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); closeBox(); }
            else if (e.key === 'ArrowLeft' && total > 1) { e.preventDefault(); show(cur - 1); }
            else if (e.key === 'ArrowRight' && total > 1) { e.preventDefault(); show(cur + 1); }
            else if (e.key === 'Tab') {
                var f = focusables();
                if (!f.length) { e.preventDefault(); wrap.focus(); return; }
                var first = f[0], last = f[f.length - 1];
                if (e.shiftKey && (doc.activeElement === first || doc.activeElement === wrap)) { e.preventDefault(); last.focus(); }
                else if (!e.shiftKey && doc.activeElement === last) { e.preventDefault(); first.focus(); }
            }
        }
        function onFocus(e) {
            if (!wrap.contains(e.target)) { close.focus(); }
        }

        close.addEventListener('click', closeBox);
        if (prev) {
            prev.addEventListener('click', function () { show(cur - 1); });
            next.addEventListener('click', function () { show(cur + 1); });
        }
        // Clic hors de l'image = fermeture ; clic sur l'image = image suivante
        container.addEventListener('click', function (e) {
            if (e.target === container || e.target === content) { closeBox(); }
        });
        img.addEventListener('click', function () { if (total > 1) { show(cur + 1); } else { closeBox(); } });
        // Balayage horizontal au doigt
        var x0 = null;
        container.addEventListener('pointerdown', function (e) { if (e.pointerType === 'touch') { x0 = e.clientX; } });
        container.addEventListener('pointerup', function (e) {
            if (x0 !== null && total > 1 && Math.abs(e.clientX - x0) > 50) { show(cur + (e.clientX < x0 ? 1 : -1)); }
            x0 = null;
        });
        container.addEventListener('pointercancel', function () { x0 = null; });
        doc.addEventListener('keydown', onKey, true);
        doc.addEventListener('focusin', onFocus, true);

        state = true;
        show(cur);
        close.focus({preventScroll: true});
    }

    window.cnddLightbox = open;
})();
