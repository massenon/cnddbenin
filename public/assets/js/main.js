/*--------------------------
    Project Name: Wastia (thème d'origine, adapté pour CNDD Bénin)
    Version: 1.0
    Author: 7oorof
    Developer: Ahmed Abdallah (a.abdallah999@gmail.com)
    Relase Date: August 2024
    Adaptation CNDD : accessibilité (WCAG 2.2 AA), nettoyage du code inutilisé.
---------------------------*/
/*---------------------------
      Table des matières
    --------------------
    01- Utilitaires (mouvement réduit)
    02- Menu mobile (burger) et sous-menus
    03- Barre sticky + bouton « Retour en haut » (un seul écouteur de scroll)
    04- Images de fond (.bg-img)
    05- « Voir plus » de la galerie
    06- Effet de rotation des flèches au survol
    07- Bannières du processus (IntersectionObserver)
    08- Carrousels Slick (pause, libellés, mouvement réduit)
    09- Magnific Popup (galerie)
    10- NiceSelect

    Les accordéons sont gérés nativement par Bootstrap Collapse (boutons avec aria-expanded) :
    aucun JavaScript spécifique n'est nécessaire.
 ----------------------------*/

$(function () {

    "use strict";

    // Variables globales
    var $win = $(window);
    var $doc = $(document);
    var $body = $('body');

    /*==========   01- Mouvement réduit   ==========*/
    var reduceMotionQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
    function prefersReducedMotion() {
        return !!(reduceMotionQuery && reduceMotionQuery.matches);
    }

    var mobileQuery = window.matchMedia ? window.matchMedia('(max-width: 991.98px)') : null;
    function isMobileMenu() {
        return mobileQuery ? mobileQuery.matches : $win.width() < 992;
    }

    /*==========   02- Menu mobile et sous-menus   ==========*/
    var $toggler = $('.navbar-toggler');
    var $menu = $('.navbar-collapse');
    var $dropdownToggles = $('.navbar .has-dropdown > a.dropdown-toggle');

    function menuIsOpen() {
        return $menu.hasClass('menu-opened');
    }

    function openMenu() {
        $menu.addClass('menu-opened');
        $toggler.addClass('actived').attr({'aria-expanded': 'true', 'aria-label': 'Fermer le menu'});
        $body.addClass('menu-lock');
        // Déplace le focus dans le menu (premier lien visible). Le panneau apparaît avec un délai de
        // transition (visibility) : on retente donc après l'animation si le premier essai échoue.
        function focusFirstLink() {
            if (!menuIsOpen() || $.contains($menu.get(0), document.activeElement)) {
                return;
            }
            var $first = $menu.find('.navbar-nav a[href]:visible').first();
            if ($first.length) {
                $first.get(0).focus();
            }
        }
        setTimeout(focusFirstLink, 60);
        setTimeout(focusFirstLink, 520);
    }

    function closeMenu(returnFocus) {
        if (!menuIsOpen()) {
            return;
        }
        $menu.removeClass('menu-opened');
        $toggler.removeClass('actived').attr({'aria-expanded': 'false', 'aria-label': 'Ouvrir le menu'});
        $body.removeClass('menu-lock');
        if (returnFocus) {
            $toggler.trigger('focus');
        }
    }

    $toggler.on('click', function () {
        if (menuIsOpen()) {
            closeMenu(true);
        } else {
            openMenu();
        }
    });

    $('.close-mobile-menu').on('click', function () {
        closeMenu(true);
    });

    // Clic sur le fond sombre (en dehors du panneau de navigation).
    $menu.on('click', function (e) {
        if (e.target === this) {
            closeMenu(true);
        }
    });

    // Clic sur un lien de destination : le menu se ferme (les bascules de sous-menu restent ouvertes).
    $menu.on('click', 'a[href]', function () {
        if (!$(this).is('[aria-haspopup]')) {
            closeMenu(false);
        }
    });

    // Piège de focus : Tab / Maj+Tab restent dans le menu ouvert.
    $menu.on('keydown', function (e) {
        if (e.key !== 'Tab' || !menuIsOpen()) {
            return;
        }
        var $focusable = $menu.find('a[href]:visible, button:visible').filter(function () {
            return !this.disabled;
        });
        if (!$focusable.length) {
            return;
        }
        var first = $focusable.get(0);
        var last = $focusable.get($focusable.length - 1);
        if (e.shiftKey && document.activeElement === first) {
            e.preventDefault();
            last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
            e.preventDefault();
            first.focus();
        }
    });

    // Échap : ferme le menu mobile (focus rendu au burger) ou masque le sous-menu desktop ouvert au focus.
    $doc.on('keydown', function (e) {
        if (e.key !== 'Escape' && e.key !== 'Esc') {
            return;
        }
        if (menuIsOpen()) {
            closeMenu(true);
            return;
        }
        var $open = $('.navbar .has-dropdown:focus-within');
        if ($open.length) {
            $open.addClass('dd-dismissed');
            $open.children('a.dropdown-toggle').first().trigger('focus');
        }
    });
    $('.navbar .has-dropdown').on('mouseleave focusout', function () {
        $(this).removeClass('dd-dismissed');
    });

    // Sous-menus : bascule Bootstrap uniquement en mode mobile. En desktop, les liens parents restent
    // de vrais liens (navigation au clic) et le sous-menu s'ouvre au survol ET au focus clavier (CSS).
    function syncDropdownMode() {
        if (isMobileMenu()) {
            $dropdownToggles.each(function () {
                var $t = $(this);
                $t.attr({
                    'data-bs-toggle': 'dropdown',
                    'role': 'button',
                    'aria-expanded': $t.hasClass('show') ? 'true' : 'false'
                });
            });
        } else {
            $dropdownToggles.each(function () {
                var $t = $(this);
                $t.removeAttr('data-bs-toggle role aria-expanded').removeClass('show');
                $t.next('.dropdown-menu').removeClass('show');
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
        $win.on('resize', syncDropdownMode);
    }

    /*==========   03- Barre sticky + bouton « Retour en haut »   ==========*/
    var $stickyNavbar = $('.sticky-navbar');
    var $scrollTopBtn = $('#scrollTopBtn');
    var scrollTicking = false;

    function onScrollFrame() {
        scrollTicking = false;
        var y = window.pageYOffset || document.documentElement.scrollTop || 0;
        if ($win.width() >= 992) {
            $stickyNavbar.toggleClass('is-sticky', y > 150);
        }
        $scrollTopBtn.toggleClass('actived', y > 700);
    }
    window.addEventListener('scroll', function () {
        if (!scrollTicking) {
            scrollTicking = true;
            window.requestAnimationFrame(onScrollFrame);
        }
    }, {passive: true});
    onScrollFrame();

    // Retour en haut : défilement doux (sauf mouvement réduit) et focus déplacé sur le contenu principal.
    $scrollTopBtn.on('click', function () {
        window.scrollTo({top: 0, behavior: prefersReducedMotion() ? 'auto' : 'smooth'});
        var main = document.getElementById('contenu');
        if (main) {
            main.focus({preventScroll: true});
        }
    });

    /*==========   04- Images de fond (.bg-img)   ==========*/
    // La conversion <div class="bg-img"><img></div> -> background-image du parent est idempotente
    // (seuls les .bg-img qui contiennent encore un <img> sont traités) et rejouée après chaque
    // mise à jour Livewire : le morph de Livewire réinjecte le HTML serveur (avec l'<img>) et retire
    // le style/la classe posés ici, ce qui cassait les bannières après pagination, envoi de formulaire, etc.
    // Sans JavaScript, l'<img> reste affichée normalement (repli visible).
    function applyBgImages() {
        $('.bg-img').has('> img').each(function () {
            var $img = $(this).children('img').first();
            var imgSrc = $img.attr('src');
            if (!imgSrc) {
                return;
            }
            $(this).parent().css({
                'background-image': 'url("' + imgSrc + '")',
                'background-size': 'cover',
                'background-position': 'center',
            });
            $(this).parent().addClass('bg-img');
            if ($(this).hasClass('background-size-auto')) {
                $(this).parent().addClass('background-size-auto');
            }
            $(this).remove();
        });
    }
    window.cnddApplyBgImages = applyBgImages;
    applyBgImages();

    // Rejoue la conversion après chaque morph Livewire (avec repli si Livewire n'est pas encore défini).
    function hookLivewireBgImages() {
        if (window.Livewire && typeof window.Livewire.hook === 'function') {
            window.Livewire.hook('morphed', function () {
                applyBgImages();
            });
        }
    }
    if (window.Livewire) {
        hookLivewireBgImages();
    } else {
        document.addEventListener('livewire:init', hookLivewireBgImages);
    }
    document.addEventListener('livewire:navigated', applyBgImages);

    /*==========   06- Rotation des flèches au survol   ==========*/
    $('.icon-arrow-right-up').parent().hover(
        function () {
            $(this).find('.icon-arrow-right-up').addClass('rotate-right-45');
        },
        function () {
            $(this).find('.icon-arrow-right-up').removeClass('rotate-right-45');
        }
    );

    /*==========   07- Bannières du processus (IntersectionObserver)   ==========*/
    var processTexts = document.querySelectorAll('.work-process-text');
    if (processTexts.length && 'IntersectionObserver' in window) {
        var processObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) {
                    return;
                }
                var target = entry.target.getAttribute('data-target');
                $('.work-process-banner').removeClass('active');
                $('.work-process-banner[data-target="' + target + '"]').addClass('active');
            });
        }, {rootMargin: '-40% 0px -55% 0px', threshold: 0});
        processTexts.forEach(function (el) {
            processObserver.observe(el);
        });
    }

    /*==========   08- Carrousels Slick   ==========*/
    var PAUSE_ICON = '<svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><rect x="3" y="2" width="3.5" height="12" fill="currentColor"/><rect x="9.5" y="2" width="3.5" height="12" fill="currentColor"/></svg>';
    var PLAY_ICON = '<svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M4 2l10 6-10 6z" fill="currentColor"/></svg>';

    /**
     * Slick génère des rôles ARIA (listbox / option / tabpanel / tablist / presentation) que les outils
     * d'audit jugent invalides (axe-core : aria-required-children, aria-allowed-attr, nested-interactive...).
     * On les remplace par un schéma simple et valide : région > diapositives « n sur N » ;
     * diapositives inactives et clones masqués ET inertes (leurs liens ne sont plus focusables) ;
     * points = boutons étiquetés avec aria-current sur le point actif.
     */
    function normalizeCarouselA11y($carousel) {
        var $track = $carousel.find('.slick-track').first();
        $track.removeAttr('role');

        var $slides = $track.children('.slick-slide');
        var $real = $slides.not('.slick-cloned');
        var total = $real.length;

        $slides.each(function () {
            var $slide = $(this);
            var isClone = $slide.hasClass('slick-cloned');
            var isActive = $slide.hasClass('slick-active') && !isClone;

            $slide.removeAttr('role tabindex aria-describedby id');
            if (!isClone) {
                $slide.attr({
                    'role': 'group',
                    'aria-roledescription': 'diapositive',
                    'aria-label': ($real.index(this) + 1) + ' sur ' + total
                });
            }
            if (isActive) {
                $slide.removeAttr('aria-hidden');
                this.inert = false;
            } else {
                $slide.attr('aria-hidden', 'true');
                this.inert = true;
            }
        });

        var $dots = $carousel.find('.slick-dots').first();
        $dots.removeAttr('role');
        var $items = $dots.children('li');
        $items.removeAttr('role aria-hidden aria-selected aria-controls id').each(function (i) {
            var $button = $(this).children('button');
            $button.removeAttr('role aria-controls aria-selected tabindex id');
            $button.attr('aria-label', 'Aller à la diapositive ' + (i + 1) + ' sur ' + $items.length);
            if ($(this).hasClass('slick-active')) {
                $button.attr('aria-current', 'true');
            } else {
                $button.removeAttr('aria-current');
            }
        });
    }

    /** Annonce des changements de diapositive : désactivée pendant le défilement automatique (WAI-ARIA APG). */
    function setCarouselLive($carousel, playing) {
        $carousel.find('.slick-list').first().attr('aria-live', playing ? 'off' : 'polite');
    }

    function addPauseControl($carousel) {
        var playing = true;
        var $btn = $('<button type="button" class="carousel-pause" aria-pressed="false" aria-label="Mettre le défilement automatique en pause"></button>').html(PAUSE_ICON);
        $btn.on('click', function () {
            playing = !playing;
            setCarouselLive($carousel, playing);
            if (playing) {
                $carousel.slick('slickPlay');
                $btn.attr({'aria-pressed': 'false', 'aria-label': 'Mettre le défilement automatique en pause'}).html(PAUSE_ICON);
            } else {
                $carousel.slick('slickPause');
                $btn.attr({'aria-pressed': 'true', 'aria-label': 'Reprendre le défilement automatique'}).html(PLAY_ICON);
            }
        });
        // Hero : bouton posé sur le diaporama. Autres carrousels : bouton sous le carrousel, pour ne pas
        // recouvrir les points de navigation ni les logos.
        if ($carousel.closest('.slider').length) {
            $carousel.append($btn.addClass('carousel-pause-overlay'));
        } else {
            $carousel.after($btn.addClass('carousel-pause-inline'));
        }
    }

    $('.slick-carousel').each(function () {
        var $carousel = $(this);
        var opts = $carousel.data('slick') || {};
        var wantsAutoplay = !!opts.autoplay;

        // WCAG 2.2.2 / 2.3.3 : pas de défilement automatique si l'utilisateur demande moins de mouvement.
        if (wantsAutoplay && prefersReducedMotion()) {
            opts.autoplay = false;
            wantsAutoplay = false;
        }
        opts.pauseOnFocus = true;
        opts.pauseOnHover = true;
        opts.pauseOnDotsHover = true;

        // Slick applique ses attributs ARIA après l'évènement « init » : on normalise juste après (setTimeout 0).
        $carousel.on('init reInit afterChange breakpoint setPosition', function () {
            setTimeout(function () {
                normalizeCarouselA11y($carousel);
            }, 0);
        });

        $carousel.slick({
            prevArrow: '<button class="slick-prev" type="button" aria-label="Diapositive précédente">Précédent</button>',
            nextArrow: '<button class="slick-next" type="button" aria-label="Diapositive suivante">Suivant</button>'
        });

        $carousel.attr({
            'role': 'region',
            'aria-roledescription': 'carrousel',
            'aria-label': $carousel.attr('data-carousel-label') || 'Carrousel'
        });

        normalizeCarouselA11y($carousel);
        setCarouselLive($carousel, wantsAutoplay);

        // Slick réécrit ses attributs ARIA à chaque changement de diapositive (y compris pendant la transition) :
        // un MutationObserver remet notre schéma valide à la frame suivante, sans boucle (observation suspendue
        // pendant la normalisation).
        if (window.MutationObserver) {
            var normalizing = false;
            var observer = new MutationObserver(function () {
                if (normalizing) {
                    return;
                }
                normalizing = true;
                window.requestAnimationFrame(function () {
                    observer.disconnect();
                    normalizeCarouselA11y($carousel);
                    normalizing = false;
                    watchCarousel();
                });
            });
            var watchCarousel = function () {
                observer.observe($carousel.get(0), {
                    subtree: true,
                    attributes: true,
                    attributeFilter: ['role', 'id', 'aria-selected', 'aria-controls', 'aria-hidden', 'aria-describedby', 'tabindex', 'class']
                });
            };
            watchCarousel();
        }

        if (wantsAutoplay) {
            addPauseControl($carousel);
        }
    });

    /*==========   09- Magnific Popup (galerie)   ==========*/
    $('.popup-gallery-item').magnificPopup({
        type: 'image',
        tLoading: 'Chargement de l’image n°%curr%…',
        tClose: 'Fermer (Échap)',
        mainClass: 'mfp-img-mobile',
        gallery: {
            enabled: true,
            navigateByImgClick: true,
            preload: [0, 1],
            tPrev: 'Précédent (flèche gauche)',
            tNext: 'Suivant (flèche droite)',
            tCounter: '%curr% sur %total%'
        },
        image: {
            tError: '<a href="%url%">L’image n°%curr%</a> n’a pas pu être chargée.'
        }
    });

    /*==========   10- NiceSelect   ==========*/
    // Les <select> pilotés par Livewire (attributs wire:*) restent natifs : nice-select masque le <select>
    // et déclenche "change" via jQuery, évènement que Livewire n'écoute pas (valeur jamais transmise).
    // Le <select> natif est de toute façon plus accessible (clavier, lecteurs d'écran).
    $('select').filter(function () {
        for (var i = 0; i < this.attributes.length; i++) {
            if (this.attributes[i].name.indexOf('wire:') === 0) {
                return false;
            }
        }
        return true;
    }).niceSelect();
});
