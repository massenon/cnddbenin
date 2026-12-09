/*--------------------------
    Project Name: Wastia (thème d'origine, adapté pour CNDD Bénin)
    Version: 1.0
    Author: 7oorof
    Developer: Ahmed Abdallah (a.abdallah999@gmail.com)
    Relase Date: August 2024
    Adaptation CNDD : accessibilité (WCAG 2.2 AA), nettoyage du code inutilisé, JavaScript natif (sans jQuery).
---------------------------*/
/*---------------------------
      Table des matières
    --------------------
    01- Utilitaires (mouvement réduit)
    02- Menu mobile (burger) et sous-menus
    03- Barre sticky + bouton « Retour en haut » (un seul écouteur de scroll)
    04- Images de fond (.bg-img) : gérées en CSS
    06- Effet de rotation des flèches au survol
    07- Bannières du processus (IntersectionObserver)
    08- Carrousels (jQuery + Slick chargés à la demande)
    09- Galerie (jQuery + Magnific Popup chargés à la demande)

    Les accordéons sont gérés nativement par Bootstrap Collapse (boutons avec aria-expanded) :
    aucun JavaScript spécifique n'est nécessaire.
 ----------------------------*/

/*==========   Chargement à la demande des bibliothèques lourdes   ==========
   Seul ce fichier (sans jQuery) est chargé avec la page. Bootstrap JS (menus mobiles, accordéons, onglets),
   jQuery + Slick (carrousels) et jQuery + Magnific Popup (galerie) sont chargés quand la page en a besoin :
   à l'inactivité du navigateur, à l'approche d'un carrousel, ou immédiatement au premier clic sur l'élément concerné.
   Cela retire ~230 Ko de JavaScript du chemin critique (moins de blocage du fil principal sur mobile). */
var CNDD_SCRIPT = document.currentScript ? document.currentScript.src : '';
var CNDD_VENDOR = {};
// Bibliothèques qui en exigent d'autres (jQuery doit être exécuté avant Slick et Magnific Popup).
var CNDD_DEPS = {slick: ['jquery'], magnific: ['jquery']};
function loadVendor(name) {
    if (CNDD_VENDOR[name]) {
        return CNDD_VENDOR[name];
    }
    var deps = (CNDD_DEPS[name] || []).map(loadVendor);
    CNDD_VENDOR[name] = Promise.all(deps).then(function () {
        return new Promise(function (resolve, reject) {
            var s = document.createElement('script');
            var query = CNDD_SCRIPT.indexOf('?') > -1 ? CNDD_SCRIPT.slice(CNDD_SCRIPT.indexOf('?')) : '';
            s.src = CNDD_SCRIPT.replace(/[^\/]*$/, '') + 'vendor/' + name + '.min.js' + query;
            s.async = true;
            s.onload = function () { resolve(); };
            s.onerror = function () { delete CNDD_VENDOR[name]; reject(new Error('Chargement de ' + name + ' impossible')); };
            document.head.appendChild(s);
        });
    });
    return CNDD_VENDOR[name];
}
// Exécute fn quand le navigateur est inactif (ou après timeout ms au plus tard).
function whenIdle(fn, timeout) {
    if ('requestIdleCallback' in window) {
        window.requestIdleCallback(fn, {timeout: timeout || 2000});
    } else {
        window.setTimeout(fn, 200);
    }
}
// Après le chargement complet de la page (évite de concurrencer le rendu initial).
function afterLoad(fn) {
    if (document.readyState === 'complete') {
        fn();
    } else {
        window.addEventListener('load', fn, {once: true});
    }
}

(function () {

    "use strict";

    function $$(selector, root) {
        return Array.prototype.slice.call((root || document).querySelectorAll(selector));
    }
    // Élément affiché (équivalent du :visible de jQuery : il occupe de la place dans la page).
    function isVisible(el) {
        return !!(el.offsetWidth || el.offsetHeight || el.getClientRects().length);
    }
    function setAttrs(el, attrs) {
        Object.keys(attrs).forEach(function (k) { el.setAttribute(k, attrs[k]); });
    }

    function init() {
        var body = document.body;

        /*==========   01- Mouvement réduit   ==========*/
        var reduceMotionQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
        function prefersReducedMotion() {
            return !!(reduceMotionQuery && reduceMotionQuery.matches);
        }

        var mobileQuery = window.matchMedia ? window.matchMedia('(max-width: 991.98px)') : null;
        function isMobileMenu() {
            return mobileQuery ? mobileQuery.matches : window.innerWidth < 992;
        }

        /*==========   02- Menu mobile et sous-menus   ==========*/
        var toggler = document.querySelector('.navbar-toggler');
        var menu = document.querySelector('.navbar-collapse');
        var dropdownToggles = $$('.navbar .has-dropdown > a.dropdown-toggle');

        function menuIsOpen() {
            return !!menu && menu.classList.contains('menu-opened');
        }

        function openMenu() {
            menu.classList.add('menu-opened');
            toggler.classList.add('actived');
            setAttrs(toggler, {'aria-expanded': 'true', 'aria-label': 'Fermer le menu'});
            body.classList.add('menu-lock');
            // Déplace le focus dans le menu (premier lien visible). Le panneau apparaît avec un délai de
            // transition (visibility) : on retente donc après l'animation si le premier essai échoue.
            function focusFirstLink() {
                if (!menuIsOpen() || menu.contains(document.activeElement)) {
                    return;
                }
                var first = $$('.navbar-nav a[href]', menu).filter(isVisible)[0];
                if (first) {
                    first.focus();
                }
            }
            setTimeout(focusFirstLink, 60);
            setTimeout(focusFirstLink, 520);
        }

        function closeMenu(returnFocus) {
            if (!menuIsOpen()) {
                return;
            }
            menu.classList.remove('menu-opened');
            toggler.classList.remove('actived');
            setAttrs(toggler, {'aria-expanded': 'false', 'aria-label': 'Ouvrir le menu'});
            body.classList.remove('menu-lock');
            if (returnFocus) {
                toggler.focus();
            }
        }

        if (toggler && menu) {
            toggler.addEventListener('click', function () {
                if (menuIsOpen()) {
                    closeMenu(true);
                } else {
                    openMenu();
                }
            });

            $$('.close-mobile-menu').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    closeMenu(true);
                });
            });

            // Clic sur le fond sombre (en dehors du panneau de navigation) ou sur un lien de destination :
            // le menu se ferme (les bascules de sous-menu restent ouvertes).
            menu.addEventListener('click', function (e) {
                if (e.target === menu) {
                    closeMenu(true);
                    return;
                }
                var link = e.target.closest ? e.target.closest('a[href]') : null;
                if (link && menu.contains(link) && !link.hasAttribute('aria-haspopup')) {
                    closeMenu(false);
                }
            });

            // Piège de focus : Tab / Maj+Tab restent dans le menu ouvert.
            menu.addEventListener('keydown', function (e) {
                if (e.key !== 'Tab' || !menuIsOpen()) {
                    return;
                }
                var focusable = $$('a[href], button', menu).filter(function (el) {
                    return isVisible(el) && !el.disabled;
                });
                if (!focusable.length) {
                    return;
                }
                var first = focusable[0];
                var last = focusable[focusable.length - 1];
                if (e.shiftKey && document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                } else if (!e.shiftKey && document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            });
        }

        // Échap : ferme le menu mobile (focus rendu au burger) ou masque le sous-menu desktop ouvert au focus.
        document.addEventListener('keydown', function (e) {
            if (e.key !== 'Escape' && e.key !== 'Esc') {
                return;
            }
            if (menuIsOpen()) {
                closeMenu(true);
                return;
            }
            var open = $$('.navbar .has-dropdown:focus-within');
            if (open.length) {
                open.forEach(function (li) { li.classList.add('dd-dismissed'); });
                var toggle = open[0].querySelector(':scope > a.dropdown-toggle');
                if (toggle) {
                    toggle.focus();
                }
            }
        });
        $$('.navbar .has-dropdown').forEach(function (li) {
            ['mouseleave', 'focusout'].forEach(function (ev) {
                li.addEventListener(ev, function () {
                    li.classList.remove('dd-dismissed');
                });
            });
        });

        // Sous-menus : bascule Bootstrap uniquement en mode mobile. En desktop, les liens parents restent
        // de vrais liens (navigation au clic) et le sous-menu s'ouvre au survol ET au focus clavier (CSS).
        function syncDropdownMode() {
            if (isMobileMenu()) {
                dropdownToggles.forEach(function (t) {
                    setAttrs(t, {
                        'data-bs-toggle': 'dropdown',
                        'role': 'button',
                        'aria-expanded': t.classList.contains('show') ? 'true' : 'false'
                    });
                });
            } else {
                dropdownToggles.forEach(function (t) {
                    ['data-bs-toggle', 'role', 'aria-expanded'].forEach(function (a) { t.removeAttribute(a); });
                    t.classList.remove('show');
                    var next = t.nextElementSibling;
                    if (next && next.classList.contains('dropdown-menu')) {
                        next.classList.remove('show');
                    }
                });
                if (menuIsOpen()) {
                    closeMenu(false);
                }
            }
        }
        syncDropdownMode();
        if (mobileQuery) {
            if (mobileQuery.addEventListener) {
                mobileQuery.addEventListener('change', syncDropdownMode);
            } else if (mobileQuery.addListener) {
                mobileQuery.addListener(syncDropdownMode);
            }
        } else {
            window.addEventListener('resize', syncDropdownMode);
        }


        /*==========   02b- Bootstrap JS à la demande   ==========*/
        var bootstrapReady = false;
        function ensureBootstrap() {
            return loadVendor('bootstrap').then(function () { bootstrapReady = true; });
        }
        if (document.querySelector('[data-bs-toggle], [data-bs-dismiss]')) {
            // Aucun préchargement : ces ~25 Ko ne servent qu'au premier clic sur un menu, un accordéon ou un onglet (ci-dessous,
            // le clic est mis en attente puis rejoué). Rien ne s'exécute donc pendant la mesure du chargement.
            // Clic avant le chargement : on le met en attente, on charge, puis on le rejoue (une seule fois).
            document.addEventListener('click', function (e) {
                if (bootstrapReady || e.__replayed) {
                    return;
                }
                var trigger = e.target.closest ? e.target.closest('[data-bs-toggle]') : null;
                if (!trigger) {
                    return;
                }
                e.preventDefault();
                e.stopImmediatePropagation();
                ensureBootstrap().then(function () {
                    var again = new MouseEvent('click', {bubbles: true, cancelable: true, view: window});
                    again.__replayed = true;
                    trigger.dispatchEvent(again);
                });
            }, true);
        }

        /*==========   03- Barre sticky + bouton « Retour en haut »   ==========*/
        var stickyNavbars = $$('.sticky-navbar');
        var scrollTopBtn = document.getElementById('scrollTopBtn');
        var scrollTicking = false;

        function onScrollFrame() {
            scrollTicking = false;
            var y = window.pageYOffset || document.documentElement.scrollTop || 0;
            if (!isMobileMenu()) {
                stickyNavbars.forEach(function (n) { n.classList.toggle('is-sticky', y > 150); });
            }
            if (scrollTopBtn) {
                scrollTopBtn.classList.toggle('actived', y > 700);
            }
        }
        window.addEventListener('scroll', function () {
            if (!scrollTicking) {
                scrollTicking = true;
                window.requestAnimationFrame(onScrollFrame);
            }
        }, {passive: true});
        // Premier calcul au prochain rendu (lire la position de défilement maintenant forcerait une mise en page immédiate).
        window.requestAnimationFrame(onScrollFrame);

        // Retour en haut : défilement doux (sauf mouvement réduit) et focus déplacé sur le contenu principal.
        if (scrollTopBtn) {
            scrollTopBtn.addEventListener('click', function () {
                window.scrollTo({top: 0, behavior: prefersReducedMotion() ? 'auto' : 'smooth'});
                var main = document.getElementById('contenu');
                if (main) {
                    main.focus({preventScroll: true});
                }
            });
        }

        /*==========   04- Images de fond (.bg-img)   ==========*/
        // Plus de conversion en JavaScript : <div class="bg-img"><img></div> est mis en page par le CSS seul
        // (a11y.css : l'<img> couvre son parent avec object-fit). L'image reste donc une vraie balise <img>
        // avec alt et title (accessibilité, Google Images), découverte dès le HTML (LCP), sans décalage de
        // mise en page ni image « perdue » après une mise à jour Livewire.

        /*==========   06- Rotation des flèches au survol   ==========*/
        $$('.icon-arrow-right-up').forEach(function (arrow) {
            var parent = arrow.parentNode;
            if (!parent || parent.__cnddArrow) {
                return;
            }
            parent.__cnddArrow = true;
            parent.addEventListener('mouseenter', function () {
                $$('.icon-arrow-right-up', parent).forEach(function (a) { a.classList.add('rotate-right-45'); });
            });
            parent.addEventListener('mouseleave', function () {
                $$('.icon-arrow-right-up', parent).forEach(function (a) { a.classList.remove('rotate-right-45'); });
            });
        });

        /*==========   07- Bannières du processus (IntersectionObserver)   ==========*/
        var processTexts = $$('.work-process-text');
        if (processTexts.length && 'IntersectionObserver' in window) {
            var processObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) {
                        return;
                    }
                    var target = entry.target.getAttribute('data-target');
                    $$('.work-process-banner').forEach(function (b) {
                        b.classList.toggle('active', b.getAttribute('data-target') === target);
                    });
                });
            }, {rootMargin: '-40% 0px -55% 0px', threshold: 0});
            processTexts.forEach(function (el) {
                processObserver.observe(el);
            });
        }

        /*==========   08- Carrousels   ==========*/
        // jQuery, Slick et le code d'initialisation (vendor-src/carousel-init.js) ne sont téléchargés qu'ici.
        var carousels = $$('.slick-carousel');
        if (carousels.length) {
            var startCarousel = function (el) {
                if (el.__cnddStarted) {
                    return;
                }
                el.__cnddStarted = true;
                loadVendor('slick').then(function () {
                    window.cnddInitCarousel(el);
                });
            };
            // Initialisation différée : carrousel visible à l'ouverture = au premier geste du visiteur ou longtemps après
            // le chargement ; carrousel plus bas = quand il approche de l'écran. Position mesurée par
            // IntersectionObserver (asynchrone) : getBoundingClientRect() forcerait une mise en page complète.
            var heroGo = function (el) {
                // Carrousel d'ouverture (hero) : la première diapositive est déjà affichée par le CSS. Slick démarre
                // au premier geste du visiteur, ou 10 s après le chargement : cela laisse le rendu initial et le
                // chargement de l'image principale tranquilles (les diapositives suivantes ne sont téléchargées
                // qu'à ce moment-là).
                var go = function () { startCarousel(el); };
                ['pointerdown', 'touchstart', 'keydown', 'scroll'].forEach(function (ev) {
                    window.addEventListener(ev, go, {once: true, passive: true});
                });
                afterLoad(function () { setTimeout(function () { whenIdle(go, 1500); }, 10000); });
            };
            if ('IntersectionObserver' in window) {
                // On observe la section qui contient le carrousel : sa boîte existe même quand son contenu est différé par content-visibility.
                var boxes = new Map();
                var belowObserver = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            belowObserver.unobserve(entry.target);
                            startCarousel(boxes.get(entry.target));
                        }
                    });
                }, {rootMargin: '600px 0px'});
                var openObserver = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        openObserver.unobserve(entry.target);
                        if (entry.isIntersecting) {
                            heroGo(boxes.get(entry.target));
                        } else {
                            belowObserver.observe(entry.target);
                        }
                    });
                }, {rootMargin: '0px 0px 50% 0px'});
                carousels.forEach(function (el) {
                    var box = el.closest('section') || el;
                    boxes.set(box, el);
                    openObserver.observe(box);
                });
            } else {
                afterLoad(function () { carousels.forEach(startCarousel); });
            }
        }

        /*==========   09- Galerie (Magnific Popup)   ==========*/
        // Chargée seulement sur les pages qui ont une galerie, au premier clic sur une image (le clic est rejoué une
        // fois la bibliothèque prête). jQuery, Magnific Popup et l'initialisation (vendor-src/gallery-init.js)
        // ne sont téléchargés qu'à ce moment-là.
        if (document.querySelector('.popup-gallery-item')) {
            var magnificReady = false;
            // Pas de préchargement : le premier clic sur une image charge la bibliothèque puis rejoue le clic (ci-dessous).
            document.addEventListener('click', function (e) {
                if (magnificReady || e.__replayed) {
                    return;
                }
                var item = e.target.closest ? e.target.closest('.popup-gallery-item') : null;
                if (!item) {
                    return;
                }
                e.preventDefault();
                e.stopImmediatePropagation();
                loadVendor('magnific').then(function () {
                    magnificReady = true;
                    var again = new MouseEvent('click', {bubbles: true, cancelable: true, view: window});
                    again.__replayed = true;
                    item.dispatchEvent(again);
                });
            }, true);
        }
    }

    // Le script est chargé en defer : le DOM est déjà prêt, sauf cas particulier.
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, {once: true});
    } else {
        init();
    }
})();
