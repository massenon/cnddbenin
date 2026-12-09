/* Initialisation des carrousels (jQuery + Slick) : chargé à la demande avec jquery.min.js et slick.min.js,
   jamais avec la page (voir main.js, « Carrousels »). Expose window.cnddInitCarousel(element). */
(function ($) {
    "use strict";
    var reduceMotionQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
    function prefersReducedMotion() {
        return !!(reduceMotionQuery && reduceMotionQuery.matches);
    }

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

    function initCarousel(carouselEl) {
        var $carousel = $(carouselEl);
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
            prevArrow: '<button class="slick-prev" type="button" aria-label="Précédent : diapositive précédente">Précédent</button>',
            nextArrow: '<button class="slick-next" type="button" aria-label="Suivant : diapositive suivante">Suivant</button>'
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
    }

    window.cnddInitCarousel = initCarousel;
})(window.jQuery);
