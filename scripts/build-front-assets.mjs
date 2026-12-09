// Construit les bundles du front public (CSS + JS minifiés).
// Sources conservées : public/assets/css/{fonts,libraries,style,icons,a11y}.css, public/assets/js/{jquery-3.7.1.min,main}.js
// et public/assets/js/vendor-src/{bootstrap,slick,magnific}.js.
// Sorties : public/assets/css/app.min.css et public/assets/js/app.min.js (référencés par layouts/app.blade.php, main.js seul),
// plus public/assets/js/vendor/{jquery,bootstrap,slick,magnific}.min.js, chargés à la demande par main.js (voir « Chargement à la demande »).
// Usage : npm install && npm run build   (à relancer après toute modification d'un fichier source).
import { transform } from 'esbuild';
import { readFileSync, writeFileSync, mkdirSync } from 'node:fs';
import { PurgeCSS } from 'purgecss';

let css = ['fonts', 'libraries', 'style', 'icons', 'a11y']
    .map((n) => readFileSync(`public/assets/css/${n}.css`, 'utf8'))
    .join('\n');
// Purge prudente : on ne garde que les sélecteurs retrouvés dans les vues, les composants Livewire et les scripts du front.
// La liste blanche couvre les classes posées dynamiquement (Slick, Magnific Popup, Bootstrap JS, éditeur Quill du contenu en base, icônes saisies en admin).
const [purged] = await new PurgeCSS().purge({
    content: ['resources/views/**/*.php', 'app/**/*.php', 'public/assets/js/main.js', 'public/assets/js/vendor-src/slick.js', 'public/assets/js/vendor-src/magnific.js', 'public/assets/js/vendor-src/bootstrap.js'],
    css: [{ raw: css }],
    keyframes: false,
    fontFace: false,
    variables: false,
    safelist: {
        standard: ['html', 'body', /^(slick|mfp|modal|show|fade|collapse|collapsing|active|open|opened|scrolled|sticky|is-|has-|was-|wire|ql-|icon-|fa-|swal|offcanvas|dropdown|tooltip|popover|carousel|alert|toast|spinner|placeholder|invalid|valid|disabled|gallery|nice-select|fixed|affix|header|nav|navbar|menu|sub-menu|mobile|rotate|animate|visually|skip|bg-|text-|btn-|d-|align|justify|flex|order|col|row|g-|m[tbxylrs]?-|p[tbxylrs]?-|w-|h-|float|position|overflow|rounded|border|shadow|lazy|loaded|loading)/],
        deep: [/slick/, /mfp/, /nice-select/],
        greedy: [/^ql-/, /^mfp-/, /^slick-/],
    },
});
css = purged.css;
const outCss = await transform(css, { loader: 'css', minify: true, legalComments: 'none' });
writeFileSync('public/assets/css/app.min.css', outCss.code);

const minify = async (src) => (await transform(src, { minify: true, legalComments: 'none', target: 'es2017' })).code;

// Bundle chargé avec la page : main.js seul (JavaScript natif, sans jQuery).
const pageJs = await minify(readFileSync('public/assets/js/main.js', 'utf8'));
writeFileSync('public/assets/js/app.min.js', pageJs);

// Bibliothèques chargées à la demande (main.js, loadVendor) : jQuery n'est téléchargé que pour les carrousels (Slick) et
// la galerie (Magnific Popup), jamais pour afficher la page. Slick et Magnific sont livrés avec leur code d'initialisation.
mkdirSync('public/assets/js/vendor', { recursive: true });
let vendorBytes = 0;
const vendor = {
    bootstrap: ['bootstrap'],
    slick: ['slick', 'carousel-init'],
    magnific: ['magnific', 'gallery-init'],
};
for (const [name, sources] of Object.entries(vendor)) {
    const code = (await Promise.all(sources.map((n) => minify(readFileSync(`public/assets/js/vendor-src/${n}.js`, 'utf8'))))).join(';' + String.fromCharCode(10));
    vendorBytes += code.length;
    writeFileSync(`public/assets/js/vendor/${name}.min.js`, code);
}
const jquery = readFileSync('public/assets/js/jquery-3.7.1.min.js', 'utf8');
vendorBytes += jquery.length;
writeFileSync('public/assets/js/vendor/jquery.min.js', jquery);
console.log('OK', outCss.code.length, 'octets CSS /', pageJs.length, 'octets JS (page) /', vendorBytes, 'octets JS (à la demande)');
