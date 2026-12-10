/* Carrousels en JavaScript natif (remplacent jQuery + Slick) : chargé à la demande par main.js (« Carrousels »),
   jamais avec la page. Expose window.cnddInitCarousel(element).
   Même balisage et mêmes classes que Slick (.slick-list, .slick-track, .slick-slide, .slick-active, .slick-current,
   .slick-cloned, .slick-dots, .slick-arrow.slick-prev/.slick-next) : les feuilles de style restent valables.
   Options lues dans data-slick : slidesToShow, slidesToScroll, responsive (breakpoint exclusif, comme Slick), arrows, dots,
   autoplay, autoplaySpeed, infinite, fade, speed, cssEase. Boucle infinie par clones (inertes), balayage au doigt ou à la
   souris, flèches du clavier. Accessibilité : région « carrousel », diapositives « n sur N » (inactives et clones masqués
   et inertes), points = boutons avec aria-current, pause/lecture (WCAG 2.2.2), annonces désactivées pendant le défilement
   automatique, pas de défilement automatique ni d'animation si l'utilisateur demande moins de mouvement (WCAG 2.3.3). */
(function () {
    "use strict";
    var doc = document;
    var reduceMotionQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
    function reduceMotion() { return !!(reduceMotionQuery && reduceMotionQuery.matches); }

    var PAUSE_ICON = '<svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><rect x="3" y="2" width="3.5" height="12" fill="currentColor"/><rect x="9.5" y="2" width="3.5" height="12" fill="currentColor"/></svg>';
    var PLAY_ICON = '<svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M4 2l10 6-10 6z" fill="currentColor"/></svg>';

    function make(tag, cls, attrs) {
        var e = doc.createElement(tag);
        if (cls) { e.className = cls; }
        if (attrs) { Object.keys(attrs).forEach(function (k) { e.setAttribute(k, attrs[k]); }); }
        return e;
    }

    function initCarousel(el) {
        if (el.classList.contains('slick-initialized')) { return; }
        var cfg = {};
        try { cfg = JSON.parse(el.getAttribute('data-slick') || '{}'); } catch (e) { cfg = {}; }
        var items = Array.prototype.slice.call(el.children);
        var count = items.length;
        if (!count) { return; }

        var fade = cfg.fade === true;
        var infinite = cfg.infinite !== false;
        var wantsAuto = cfg.autoplay === true;
        var auto = wantsAuto && !reduceMotion();
        var delay = cfg.autoplaySpeed || 3000;
        var speed = cfg.speed || 500;
        var ease = cfg.cssEase || 'ease';
        var animated = !reduceMotion();

        var list = make('div', 'slick-list');
        var track = make('div', 'slick-track');
        list.appendChild(track);
        items.forEach(function (it, i) {
            it.classList.add('slick-slide');
            it.setAttribute('data-slick-index', i);
            track.appendChild(it);
        });
        el.appendChild(list);
        el.classList.add('slick-initialized', 'slick-slider');
        el.setAttribute('role', 'region');
        el.setAttribute('aria-roledescription', 'carrousel');
        el.setAttribute('aria-label', el.getAttribute('data-carousel-label') || 'Carrousel');
        list.setAttribute('aria-live', auto ? 'off' : 'polite');

        var n = 0, scroll = 1, idx = 0, step = 0, slider = false, pages = 0;
        var all = items.slice(), clones = [];
        var prev = null, next = null, dots = null, pauseBtn = null;
        var timer = 0, userPaused = false, hovered = false, focused = false, visible = true;

        function settings() {
            var s = {show: cfg.slidesToShow || 1, scroll: cfg.slidesToScroll || 1}, w = window.innerWidth, best = null;
            (cfg.responsive || []).forEach(function (r) {
                if (w < r.breakpoint && r.settings && (!best || r.breakpoint < best.breakpoint)) { best = r; }
            });
            if (best) {
                if (best.settings.slidesToShow) { s.show = best.settings.slidesToShow; }
                if (best.settings.slidesToScroll) { s.scroll = best.settings.slidesToScroll; }
            }
            if (fade) { s.show = 1; s.scroll = 1; }
            s.scroll = Math.max(1, Math.min(s.scroll, s.show));
            return s;
        }

        function lastIndex() { return infinite ? (pages - 1) * scroll : count - n; }

        // Position (translation ou fondu) sans animation ni écouteur : état « au repos »
        function place(i, withTransition) {
            idx = i;
            if (fade) {
                all.forEach(function (s, p) {
                    s.style.transition = withTransition && animated ? 'opacity ' + speed + 'ms ' + ease : 'none';
                    s.style.opacity = p === idx ? '1' : '0';
                    s.style.zIndex = p === idx ? '999' : '998';
                });
            } else {
                track.style.transition = withTransition && animated ? 'transform ' + speed + 'ms ' + ease : 'none';
                track.style.transform = 'translate3d(' + (-idx * step) + 'px,0,0)';
            }
            render();
        }

        function render() {
            var logical = infinite ? idx % count : idx;
            all.forEach(function (s, p) {
                var on = p >= idx && p < idx + n && !(fade && p !== idx);
                var isClone = s.classList.contains('slick-cloned');
                s.classList.toggle('slick-active', on);
                s.classList.toggle('slick-current', p === idx);
                if (on && !isClone) {
                    s.removeAttribute('aria-hidden');
                    s.inert = false;
                } else {
                    s.setAttribute('aria-hidden', 'true');
                    s.inert = true;
                }
            });
            if (dots) {
                var page = infinite ? Math.floor(logical / scroll) : Math.min(Math.ceil(idx / scroll), pages - 1);
                Array.prototype.forEach.call(dots.children, function (li, i) {
                    var active = i === page;
                    li.classList.toggle('slick-active', active);
                    if (active) { li.firstChild.setAttribute('aria-current', 'true'); } else { li.firstChild.removeAttribute('aria-current'); }
                });
            }
            if (!infinite && prev) {
                var atStart = idx <= 0, atEnd = idx >= count - n;
                prev.classList.toggle('slick-disabled', atStart);
                next.classList.toggle('slick-disabled', atEnd);
                prev.setAttribute('aria-disabled', atStart ? 'true' : 'false');
                next.setAttribute('aria-disabled', atEnd ? 'true' : 'false');
            }
        }

        function afterRest(fn) {
            // Fin de transition : évènement transitionend, avec filet de sécurité si l'évènement n'arrive pas
            var done = false;
            var finish = function () {
                if (done) { return; }
                done = true;
                track.removeEventListener('transitionend', onEnd);
                fn();
            };
            var onEnd = function (e) { if (e.target === track) { finish(); } };
            track.addEventListener('transitionend', onEnd);
            if (animated) { window.setTimeout(finish, speed + 100); } else { finish(); }
        }

        function go(dir) {
            if (!slider) { return; }
            if (fade) {
                place((idx + dir + count) % count, true);
                return;
            }
            if (infinite) {
                if (dir < 0) {
                    if (idx <= 0) {
                        place(count, false);
                        track.getBoundingClientRect();
                        place(lastIndex(), true);
                    } else {
                        place(Math.max(0, idx - scroll), true);
                    }
                } else {
                    var to = idx + scroll;
                    if (to >= count) {
                        place(count, true);
                        afterRest(function () { if (idx === count) { place(0, false); } });
                    } else {
                        place(to, true);
                    }
                }
            } else {
                place(Math.max(0, Math.min(idx + dir * scroll, count - n)), true);
            }
        }

        function goToPage(p) {
            if (!slider || fade && p === idx) { return; }
            place(fade ? p : Math.min(p * scroll, infinite ? (pages - 1) * scroll : count - n), true);
        }

        function restart() {
            window.clearTimeout(timer);
            timer = 0;
            if (auto && slider && !userPaused && !hovered && !focused && visible && !doc.hidden) {
                timer = window.setTimeout(function () { timer = 0; go(1); restart(); }, delay);
            }
        }

        function rebuild(s) {
            n = s.show;
            scroll = s.scroll;
            clones.forEach(function (c) { c.remove(); });
            clones = [];
            all = items.slice();
            slider = count > n;
            pages = infinite ? Math.ceil(count / scroll) : Math.ceil((count - n) / scroll) + 1;
            el.classList.toggle('slick-dotted', slider && cfg.dots === true);
            if (!slider || idx > lastIndex()) { idx = 0; }
            items.forEach(function (s2, i) {
                s2.setAttribute('role', 'group');
                s2.setAttribute('aria-roledescription', 'diapositive');
                s2.setAttribute('aria-label', (i + 1) + ' sur ' + count);
            });
            if (slider && infinite && !fade) {
                for (var i = 0; i < n; i++) {
                    var c = items[i].cloneNode(true);
                    c.classList.add('slick-cloned');
                    ['data-slick-index', 'role', 'aria-roledescription', 'aria-label', 'id'].forEach(function (a) { c.removeAttribute(a); });
                    c.setAttribute('aria-hidden', 'true');
                    c.inert = true;
                    track.appendChild(c);
                    clones.push(c);
                    all.push(c);
                }
            }
            if (slider && cfg.arrows !== false) {
                if (!prev) {
                    prev = make('button', 'slick-prev slick-arrow', {type: 'button', 'aria-label': 'Précédent : diapositive précédente'});
                    next = make('button', 'slick-next slick-arrow', {type: 'button', 'aria-label': 'Suivant : diapositive suivante'});
                    prev.textContent = 'Précédent';
                    next.textContent = 'Suivant';
                    prev.addEventListener('click', function () { go(-1); restart(); });
                    next.addEventListener('click', function () { go(1); restart(); });
                    el.insertBefore(prev, list);
                    el.appendChild(next);
                }
            } else if (prev) {
                prev.remove();
                next.remove();
                prev = next = null;
            }
            if (dots) { dots.remove(); dots = null; }
            if (slider && cfg.dots === true) {
                dots = make('ul', 'slick-dots');
                for (var d = 0; d < pages; d++) {
                    var li = doc.createElement('li');
                    var b = make('button', '', {type: 'button', 'aria-label': 'Aller à la diapositive ' + (d + 1) + ' sur ' + pages});
                    b.textContent = d + 1;
                    b.addEventListener('click', goToPage.bind(null, d));
                    li.appendChild(b);
                    dots.appendChild(li);
                }
                el.appendChild(dots);
            }
        }

        function layout() {
            var s = settings();
            if (s.show !== n || s.scroll !== scroll || !all.length) { rebuild(s); }
            step = Math.ceil(list.clientWidth / n);
            var cs = window.getComputedStyle(items[0]);
            var m = (parseFloat(cs.marginLeft) || 0) + (parseFloat(cs.marginRight) || 0);
            all.forEach(function (sl, p) {
                sl.style.width = (step - m) + 'px';
                if (fade) { sl.style.position = 'relative'; sl.style.left = (-p * step) + 'px'; }
            });
            track.style.width = Math.ceil(step * all.length) + 'px';
            place(idx, false);
        }

        // Pause / lecture (WCAG 2.2.2) : bouton sur le diaporama d'ouverture, sous les autres carrousels
        if (auto && count > 1) {
            pauseBtn = make('button', 'carousel-pause', {type: 'button', 'aria-pressed': 'false', 'aria-label': 'Mettre le défilement automatique en pause'});
            pauseBtn.innerHTML = PAUSE_ICON;
            pauseBtn.addEventListener('click', function () {
                userPaused = !userPaused;
                list.setAttribute('aria-live', userPaused || !auto ? 'polite' : 'off');
                pauseBtn.setAttribute('aria-pressed', userPaused ? 'true' : 'false');
                pauseBtn.setAttribute('aria-label', userPaused ? 'Reprendre le défilement automatique' : 'Mettre le défilement automatique en pause');
                pauseBtn.innerHTML = userPaused ? PLAY_ICON : PAUSE_ICON;
                restart();
            });
            if (el.closest('.slider')) {
                pauseBtn.classList.add('carousel-pause-overlay');
                el.appendChild(pauseBtn);
            } else {
                pauseBtn.classList.add('carousel-pause-inline');
                el.parentNode.insertBefore(pauseBtn, el.nextSibling);
            }
        }

        layout();

        var raf = 0;
        window.addEventListener('resize', function () {
            if (!raf) { raf = window.requestAnimationFrame(function () { raf = 0; layout(); restart(); }); }
        });

        // Balayage au doigt ou à la souris : la piste suit le doigt (translation), le fondu réagit au geste terminé.
        var x0 = null, dx = 0, moved = false, pid = null;
        list.addEventListener('pointerdown', function (e) {
            if (!slider || (e.pointerType === 'mouse' && e.button !== 0)) { return; }
            x0 = e.clientX;
            dx = 0;
            moved = false;
            pid = e.pointerId;
        });
        list.addEventListener('pointermove', function (e) {
            if (x0 === null || e.pointerId !== pid) { return; }
            dx = e.clientX - x0;
            if (!moved && Math.abs(dx) > 6) {
                moved = true;
                list.classList.add('dragging');
                try { list.setPointerCapture(pid); } catch (err) { /* sans objet */ }
            }
            if (moved && !fade) {
                var resist = (idx === 0 && dx > 0) || (!infinite && idx >= count - n && dx < 0) ? 0.3 : 1;
                track.style.transition = 'none';
                track.style.transform = 'translate3d(' + (-idx * step + dx * resist) + 'px,0,0)';
            }
        });
        function endDrag(e, cancelled) {
            if (x0 === null || (e && e.pointerId !== pid)) { return; }
            var d = dx, was = moved;
            x0 = null;
            moved = false;
            list.classList.remove('dragging');
            if (was) {
                try { list.releasePointerCapture(pid); } catch (err) { /* sans objet */ }
                if (!cancelled && Math.abs(d) > Math.min(60, step / 4)) { go(d < 0 ? 1 : -1); restart(); } else { place(idx, true); }
                // Un glissement ne doit pas activer le lien sous le doigt
                var block = function (ev) { ev.preventDefault(); ev.stopPropagation(); };
                list.addEventListener('click', block, {capture: true, once: true});
                window.setTimeout(function () { list.removeEventListener('click', block, true); }, 0);
            }
        }
        list.addEventListener('pointerup', function (e) { endDrag(e, false); });
        list.addEventListener('pointercancel', function (e) { endDrag(e, true); });
        list.addEventListener('dragstart', function (e) { e.preventDefault(); });

        el.addEventListener('keydown', function (e) {
            if (e.altKey || e.ctrlKey || e.metaKey || e.shiftKey) { return; }
            if (e.key === 'ArrowLeft') { go(-1); restart(); } else if (e.key === 'ArrowRight') { go(1); restart(); }
        });

        // Défilement automatique : suspendu au survol, au focus, onglet masqué, carrousel hors écran et après pause
        if (auto) {
            // Survol à la souris seulement : un toucher ne doit pas figer le défilement
            el.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') { hovered = true; restart(); } });
            el.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') { hovered = false; restart(); } });
            el.addEventListener('focusin', function () { focused = true; restart(); });
            el.addEventListener('focusout', function () { focused = false; restart(); });
            doc.addEventListener('visibilitychange', restart);
            if ('IntersectionObserver' in window) {
                new IntersectionObserver(function (entries) {
                    visible = entries[entries.length - 1].isIntersecting;
                    restart();
                }).observe(el);
            }
            restart();
        }
    }

    window.cnddInitCarousel = initCarousel;
})();
