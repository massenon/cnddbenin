// Construit les bundles du front public (CSS + JS minifiés).
// Sources conservées : public/assets/css/{fonts,libraries,style,icons,a11y}.css et public/assets/js/{jquery-3.7.1.min,plugins,main}.js
// Sorties : public/assets/css/app.min.css et public/assets/js/app.min.js (référencés par layouts/app.blade.php).
// Usage : npm install && npm run build   (à relancer après toute modification d'un fichier source).
import { transform } from 'esbuild';
import { readFileSync, writeFileSync } from 'node:fs';
import { PurgeCSS } from 'purgecss';

let css = ['fonts', 'libraries', 'style', 'icons', 'a11y']
    .map((n) => readFileSync(`public/assets/css/${n}.css`, 'utf8'))
    .join('\n');
// Purge prudente : on ne garde que les sélecteurs retrouvés dans les vues, les composants Livewire et les scripts du front.
// La liste blanche couvre les classes posées dynamiquement (Slick, Magnific Popup, Bootstrap JS, éditeur Quill du contenu en base, icônes saisies en admin).
const [purged] = await new PurgeCSS().purge({
    content: ['resources/views/**/*.php', 'app/**/*.php', 'public/assets/js/main.js', 'public/assets/js/plugins.js'],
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

const parts = [];
for (const n of ['jquery-3.7.1.min', 'plugins', 'main']) {
    const src = readFileSync(`public/assets/js/${n}.js`, 'utf8');
    parts.push(n.includes('.min') ? src : (await transform(src, { minify: true, legalComments: 'none', target: 'es2017' })).code);
}
writeFileSync('public/assets/js/app.min.js', parts.join(';\n'));
console.log('OK', outCss.code.length, 'octets CSS /', parts.join('').length, 'octets JS');
