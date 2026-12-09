/* Initialisation de la galerie (Magnific Popup) : chargé à la demande avec jquery.min.js et magnific.min.js,
   jamais avec la page (voir main.js, « Galerie »). */
(function ($) {
    "use strict";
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
})(window.jQuery);
