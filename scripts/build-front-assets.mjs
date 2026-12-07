// Construit les bundles du front public (CSS + JS minifiés).
// Sources conservées : public/assets/css/{fonts,libraries,style,icons,a11y}.css, public/assets/js/{jquery-3.7.1.min,main}.js
// et public/assets/js/vendor-src/{bootstrap,slick,magnific}.js.
// Sorties : public/assets/css/app.min.css et public/assets/js/app.min.js (référencés par layouts/app.blade.php, jQuery + main.js),
// plus public/assets/js/vendor/{bootstrap,slick,magnific}.min.js, chargés à la demande par main.js (voir « Chargement à la demande »).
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

// Bundle chargé avec la page : jQuery + main.js.
const parts = [];
for (const n of ['jquery-3.7.1.min', 'main']) {
    const src = readFileSync(`public/assets/js/${n}.js`, 'utf8');
    parts.push(n.includes('.min') ? src : await minify(src));
}
writeFileSync('public/assets/js/app.min.js', parts.join(';' + String.fromCharCode(10)));

// Bibliothèques chargées à la demande.
mkdirSync('public/assets/js/vendor', { recursive: true });
let vendorBytes = 0;
for (const n of ['bootstrap', 'slick', 'magnific']) {
    const code = await minify(readFileSync(`public/assets/js/vendor-src/${n}.js`, 'utf8'));
    vendorBytes += code.length;
    writeFileSync(`public/assets/js/vendor/${n}.min.js`, code);
}
console.log('OK', outCss.code.length, 'octets CSS /', parts.join('').length, 'octets JS (page) /', vendorBytes, 'octets JS (à la demande)');
