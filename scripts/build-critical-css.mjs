// Génère, pour chaque page publique nommée, une feuille de style « sur mesure » : les règles de app.min.css dont au moins
// un élément existe dans cette page (états :hover et :focus et pseudo-éléments compris), plus celles des classes posées par
// les scripts (menus, carrousels, fenêtres d'images) et celles dont toutes les classes figurent dans le gabarit Blade de la
// page (éléments conditionnels : message de validation, pagination, état vide...).
// Le layout (resources/views/layouts/app.blade.php) insère ce fichier en ligne dans le <head> : plus de feuille de style
// bloquante de 300 Ko, donc une mise en page/style plus courte et une première peinture plus rapide.
// Une page sans fichier (erreurs, page d'offre d'emploi sans offre en base...) et toute page affichée avec un message
// (erreur de validation, confirmation) ou avec une version personnalisée gardent la feuille complète app.min.css.
//
// Prérequis : un site local qui répond (php -S depuis public/ avec le server.php de Laravel) et le paquet « puppeteer-core »
//             (npm i --no-save puppeteer-core) avec un Chrome installé (variable CHROME_PATH, sinon chemins usuels).
// Usage     : npm run build            (app.min.css) puis, site local lancé :
//             node scripts/build-critical-css.mjs http://127.0.0.1:8000
// À relancer après toute modification de app.min.css ou de la mise en page d'une page (voir docs/PERFORMANCE.md).
import puppeteer from 'puppeteer-core';
import { readFileSync, writeFileSync, mkdirSync, existsSync, readdirSync, unlinkSync } from 'node:fs';
import { createHash } from 'node:crypto';
import postcss from 'postcss';

const base = (process.argv[2] || 'http://127.0.0.1:8000').replace(/\/$/, '');
const only = process.argv[3] ? new Set(process.argv[3].split(',')) : null;
const chromePath = process.env.CHROME_PATH || [
    'C:/Program Files/Google/Chrome/Application/chrome.exe',
    '/usr/bin/google-chrome', '/usr/bin/chromium', '/usr/bin/chromium-browser',
].find((p) => existsSync(p));

// nom de route => { path, view, detail? }. « detail » : début des liens vers les pages de détail, trouvés dans la page
// (au plus trois par type) ; leurs règles sont réunies dans la feuille de la route de détail.
const PAGES = {
    'front.home': { path: '/', view: 'livewire/front/home' },
    'front.about': { path: '/notre-ong', view: 'livewire/front/about' },
    'front.team': { path: '/notre-equipe', view: 'livewire/front/team' },
    'front.objectives': { path: '/nos-objectifs', view: 'livewire/front/objectives-page' },
    'front.domains.index': { path: '/nos-domaines', view: 'livewire/front/domains/index' },
    'front.domains.show': { path: '/nos-domaines', view: 'livewire/front/domains/show', detail: '/domaine/' },
    'front.projects.index': { path: '/nos-projets', view: 'livewire/front/projects/index' },
    'front.projects.show': { path: '/nos-projets', view: 'livewire/front/projects/show', detail: '/projet/' },
    'front.blog.index': { path: '/actualites', view: 'livewire/front/blog/index' },
    'front.blog.show': { path: '/actualites', view: 'livewire/front/blog/show', detail: '/actualite/' },
    'front.gallery': { path: '/mediatheque', view: 'livewire/front/gallery' },
    'front.testimonials': { path: '/avis-communautaires', view: 'livewire/front/testimonials' },
    'front.contact': { path: '/contactez-nous', view: 'livewire/front/contact-form' },
    'front.donations': { path: '/nous-soutenir', view: 'livewire/front/support-page' },
    'front.events.index': { path: '/evenements', view: 'livewire/front/events-index' },
    'front.reports': { path: '/rapports-activites', view: 'livewire/front/documents-page' },
    'front.legal': { path: '/documents-legaux', view: 'livewire/front/documents-page' },
    'front.partners': { path: '/nos-partenaires', view: 'livewire/front/partner-page' },
    'front.jobs.index': { path: '/recrutement', view: 'livewire/front/jobs-index' },
    'front.jobs.show': { path: '/recrutement', view: 'livewire/front/job-details', detail: '/recrutement/offre/' },
    'front.faq': { path: '/foire-aux-questions', view: 'livewire/front/faq-page' },
    'front.page.show': { path: '/plan-du-site', view: 'livewire/front/static-page', detail: '/p/' },
    'front.sitemap': { path: '/plan-du-site', view: 'livewire/front/sitemap-page' },
};

// États posés ou retirés par les scripts ou affichés selon une action : ils n'existent pas dans la page au moment de la
// mesure, leurs règles sont donc conservées d'office (menu mobile, sous-menus, barre collante, carrousels, validation).
const DYNAMIC = /\.(show|collapsing|collapsed?|opened?|active|actived|inActive|menu-opened|menu-lock|is-[a-z]+|was-validated|alert|spinner|invalid|valid|disabled|dd-dismissed|rotate-right-45|carousel-pause[\w-]*)\b/;
// Composants initialisés après le chargement (Slick, Magnific Popup) : toutes leurs règles sont gardées dès que la page
// contient un carrousel ou un déclencheur de fenêtre d'images, même si Slick n'a pas encore posé ses classes. Sans elles la
// piste du carrousel déborde et la page défile horizontalement.
// Les règles du carrousel Bootstrap (.carousel-item, .carousel-control-*, .carousel-indicators...) ne servent à rien : le site n'utilise
// que les carrousels natifs au balisage Slick (voir vendor-src/carousel.js), elles ne sont donc pas gardées.
const CAROUSEL = /\.slick-|carousel-(?!item|inner|control|indicators|caption|fade|dark)/;
const POPUP = /\.mfp-/;

// Largeurs d'écran d'un téléphone, d'une tablette et d'un ordinateur : le DOM est le même, seules les requêtes média changent.
const VIEWPORTS = [[390, 844], [768, 1024], [1350, 940]];
const CSS_FILE = 'public/assets/css/app.min.css';
const fullCss = readFileSync(CSS_FILE, 'utf8');
const cssHash = createHash('sha1').update(fullCss).digest('hex').slice(0, 12);
// esbuild minifie le résultat ; sans lui, le fichier reste simplement non minifié.
const minify = await import('esbuild').then((m) => m.transform).catch(() => null);

/* ---- Découpage du CSS source (texte d'origine, sans passer par le CSSOM qui altère les raccourcis contenant var()) ---- */
function skipString(css, i) { const q = css[i]; i++; while (i < css.length && css[i] !== q) { if (css[i] === '\\') i++; i++; } return i; }
function parseRules(css) {
    const items = [];
    let i = 0;
    while (i < css.length) {
        while (i < css.length && /\s/.test(css[i])) i++;
        if (i >= css.length) break;
        if (css.startsWith('/*', i)) { i = css.indexOf('*/', i) + 2; continue; }
        const start = i;
        let paren = 0;
        while (i < css.length && !((css[i] === '{' || css[i] === ';') && paren === 0)) {
            if (css[i] === '"' || css[i] === "'") i = skipString(css, i);
            else if (css[i] === '(') paren++;
            else if (css[i] === ')') paren--;
            i++;
        }
        const prelude = css.slice(start, i).trim();
        if (css[i] === ';') { items.push({ kind: 'aux', text: prelude + ';' }); i++; continue; }
        let depth = 1; const bodyStart = ++i;
        while (i < css.length && depth > 0) {
            if (css[i] === '"' || css[i] === "'") i = skipString(css, i);
            else if (css[i] === '{') depth++;
            else if (css[i] === '}') depth--;
            i++;
        }
        const body = css.slice(bodyStart, i - 1);
        if (/^@(media|supports|layer|container)\b/.test(prelude)) items.push({ kind: 'group', prelude, inner: parseRules(body) });
        else if (prelude.startsWith('@')) items.push({ kind: 'aux', text: `${prelude}{${body}}` });
        else items.push({ kind: 'rule', prelude, text: `${prelude}{${body}}` });
    }
    return items;
}
function splitSelectors(s) {
    const out = []; let depth = 0; let cur = '';
    for (const ch of s) {
        if (ch === '(' || ch === '[') depth++;
        if (ch === ')' || ch === ']') depth--;
        if (ch === ',' && depth === 0) { out.push(cur.trim()); cur = ''; } else cur += ch;
    }
    out.push(cur.trim());
    return out;
}
const tree = parseRules(fullCss);
const allSelectors = new Set();
(function collectSel(items) { for (const it of items) { if (it.kind === 'rule') splitSelectors(it.prelude).forEach((s) => allSelectors.add(s)); else if (it.kind === 'group') collectSel(it.inner); } })(tree);
const selectorList = [...allSelectors];

/* ---- Gabarits Blade : classes citées dans la vue de la page, la mise en page et les partiels / composants inclus ---- */
const VIEWS = 'resources/views/';
const viewFile = (dotted) => { const f = VIEWS + dotted.replace(/\./g, '/') + '.blade.php'; return existsSync(f) ? f : null; };
function classesOf(view) {
    const seen = new Set();
    const classes = new Set();
    const visit = (file) => {
        if (!file || seen.has(file)) return;
        seen.add(file);
        const src = readFileSync(file, 'utf8');
        for (const m of src.matchAll(/class\s*=\s*(?:"([^"]*)"|'([^']*)')/g)) {
            for (const t of (m[1] ?? m[2]).split(/[^\w-]+/)) { if (t) classes.add(t); }
        }
        for (const m of src.matchAll(/@(?:include|extends|includeIf|includeWhen|each)\(\s*(?:[^'"]*,\s*)?['"]([\w.-]+)['"]/g)) visit(viewFile(m[1]));
        // Composants Livewire imbriqués : @livewire('front.newsletter-form') et <livewire:front.comment-form />
        for (const m of src.matchAll(/@livewire\(\s*['"]([\w.-]+)['"]|<livewire:([\w.-]+)/g)) visit(viewFile('livewire.' + (m[1] ?? m[2])));
        // Pagination : les liens générés par Laravel/Livewire viennent des vues « vendor/pagination » (pas des gabarits).
        if (/->links\(/.test(src)) for (const v of ['tailwind', 'bootstrap-5', 'simple-tailwind']) visit(viewFile('vendor.pagination.' + v));
    };
    visit(viewFile('layouts.app'));
    visit(VIEWS + view + '.blade.php');
    return [...classes];
}

// Exécuté dans la page : renvoie les sélecteurs (de la liste reçue) qui concernent au moins un élément de la page.
function matchSelectors(selectors, templateClasses, dynamicSource, carouselSource, popupSource) {
    const dynamic = new RegExp(dynamicSource);
    const hasCarousel = document.querySelector('[class*="carousel"], .slick-slider, [data-slick]') !== null || templateClasses.some((c) => /carousel|slick/.test(c));
    const hasPopup = document.querySelector('.popup-video, .popup-gallery-item') !== null || templateClasses.some((c) => /^popup-/.test(c));
    const carousel = new RegExp(carouselSource);
    const popup = new RegExp(popupSource);
    const inTemplate = new Set(templateClasses);
    const templateHas = (sel) => { const c = sel.match(/\.-?[_a-zA-Z][\w-]*/g); return Boolean(c) && c.every((x) => inTemplate.has(x.slice(1))); };
    const used = [];
    for (const sel of selectors) {
        const clean = sel
            .replace(/::?(before|after|first-line|first-letter|placeholder|selection|marker|backdrop|file-selector-button|-webkit-[\w-]+|-moz-[\w-]+|-ms-[\w-]+)/gi, '')
            .replace(/:(hover|focus|focus-visible|focus-within|active|visited|target|link|any-link)\b/gi, '')
            .trim();
        // Classes d'état retirées : `.form-select.is-invalid` n'est gardé que si `.form-select` existe (ou figure dans le gabarit).
        const stripped = clean.replace(new RegExp(dynamic.source, 'g'), '').replace(/:not\(\s*\)/g, '').trim();
        let ok;
        try {
            ok = (hasCarousel && carousel.test(sel)) || (hasPopup && popup.test(sel)) || !clean || templateHas(clean) || document.querySelector(clean) !== null
                || (dynamic.test(sel) && (!/[\w\]\)-]/.test(stripped) || templateHas(stripped) || document.querySelector(stripped) !== null));
        } catch (e) { ok = true; }
        if (ok) used.push(sel);
    }
    return used;
}

// Polices préchargées par le layout (Fira Sans 500/700, Roboto variable) : font-display: optional. Elles arrivent en même temps
// que la feuille en ligne ; si l'une manque la courte période d'attente, la page garde la police de repli au lieu de se remettre en
// page au remplacement (une mise en page complète de plus, et un saut visuel). Les autres graisses gardent swap.
// Garder cette liste identique aux <link rel="preload" as="font"> de layouts/app.blade.php.
const PRELOADED_FONTS = ['FiraSans-500', 'FiraSans-700', 'Roboto-var'];
const optionalForPreloaded = (css) => css.replace(/@font-face{[^}]*}/g, (face) => (PRELOADED_FONTS.some((f) => face.includes(f + '.woff2')) ? face.replace('font-display:swap', 'font-display:optional') : face));


// Propriétés personnalisées (--bs-*, ...) déclarées mais jamais lues par un var() : le thème Bootstrap en déclare plus de 300,
// la plupart ne servent à aucun composant du site. Les retirer allège la feuille et le calcul de style de chaque élément.
// Une propriété est « lue » si un var(--nom) figure dans une feuille, une vue, un composant PHP ou un script du front.
function listFiles(dir, ext, out = []) {
    for (const e of readdirSync(dir, { withFileTypes: true })) {
        const p = `${dir}/${e.name}`;
        if (e.isDirectory()) listFiles(p, ext, out); else if (ext.test(e.name)) out.push(p);
    }
    return out;
}
const outsideReads = new Set();
for (const f of [...listFiles('resources/views', /\.php$/), ...listFiles('app', /\.php$/), 'public/assets/js/main.js', ...listFiles('public/assets/js/vendor-src', /-init\.js$/)]) {
    for (const m of readFileSync(f, 'utf8').matchAll(/var\(\s*(--[\w-]+)/g)) outsideReads.add(m[1]);
}
function dropUnreadCustomProperties(css) {
    const root = postcss.parse(css);
    for (let pass = 0; pass < 5; pass++) {
        const read = new Set(outsideReads);
        root.walkDecls((d) => { for (const m of d.value.matchAll(/var\(\s*(--[\w-]+)/g)) read.add(m[1]); });
        let removed = 0;
        root.walkDecls((d) => { if (d.prop.startsWith('--') && !read.has(d.prop)) { d.remove(); removed++; } });
        if (!removed) break;
    }
    root.walkRules((r) => { if (!r.nodes || !r.nodes.length) r.remove(); });
    root.walkAtRules((a) => { if (['media', 'supports', 'layer'].includes(a.name) && (!a.nodes || !a.nodes.length)) a.remove(); });
    return root.toString();
}

const launch = () => puppeteer.launch({ executablePath: chromePath, headless: true, args: ['--no-sandbox'] });
let browser = await launch();
const outDir = 'public/assets/css/pages';
mkdirSync(outDir, { recursive: true });
let total = 0;
const written = new Set();

async function visit(path, w, h, name, matched, templateClasses) {
    let page; let resp;
    for (let essai = 0; ; essai++) { // une nouvelle tentative (et un nouveau navigateur) si Chrome a été interrompu
        try {
            page = await browser.newPage();
            await page.setViewport({ width: w, height: h });
            resp = await page.goto(base + path, { waitUntil: 'load', timeout: 60000 });
            break;
        } catch (e) {
            if (essai >= 2) { throw e; }
            try { await browser.close(); } catch (_) { /* déjà fermé */ }
            browser = await launch();
        }
    }
    if (!resp || resp.status() !== 200) { console.warn('IGNOREE', name, path, resp && resp.status()); await page.close(); return false; }
    await page.evaluate(() => document.fonts.ready);
    // Parcourt la page : les carrousels et les listes se préparent à l'approche (modules chargés à la demande).
    await page.evaluate(async () => {
        for (let y = 0; y < document.body.scrollHeight; y += 500) { window.scrollTo(0, y); await new Promise((r) => setTimeout(r, 80)); }
        window.scrollTo(0, 0);
    });
    await new Promise((r) => setTimeout(r, 1500));
    // Menu mobile ouvert : ses règles sont conservées (états posés par le script, mais aussi éléments créés à l'ouverture).
    for (const sel of await page.evaluate(matchSelectors, selectorList, templateClasses, DYNAMIC.source, CAROUSEL.source, POPUP.source)) matched.add(sel);
    await page.close();
    return true;
}

// Liens vers des pages de détail, lus dans la page d'index.
async function detailPaths(path, prefix) {
    const page = await browser.newPage();
    await page.goto(base + path, { waitUntil: 'load', timeout: 60000 });
    const hrefs = await page.evaluate((p) => [...new Set([...document.querySelectorAll('a[href]')].map((a) => new URL(a.href).pathname).filter((h) => h.startsWith(p) && h.length > p.length))], prefix);
    await page.close();
    return hrefs.slice(0, 3);
}

for (const [name, cfg] of Object.entries(PAGES)) {
    if (only && !only.has(name)) continue;
    const templateClasses = classesOf(cfg.view);
    const matched = new Set();
    let paths = [cfg.path];
    if (cfg.detail) {
        paths = await detailPaths(cfg.path, cfg.detail);
        if (!paths.length) { console.warn('IGNOREE', name, 'aucune page de détail trouvée'); continue; }
    }
    let ok = true;
    for (const p of paths) {
        for (const [w, h] of VIEWPORTS) {
            if (!(await visit(p, w, h, name, matched, templateClasses))) { ok = false; break; }
        }
        if (!ok) break;
    }
    if (!ok) continue;

    // Les règles réservées aux balises seules (h1, ul, table, blockquote...) sont toujours gardées : le contenu riche saisi
    // en administration (actualités, pages, offres) peut en contenir que la page mesurée n'a pas.
    const tagOnly = (prelude) => splitSelectors(prelude).every((s) => !/[.#\[]/.test(s));
    const ruleUsed = (it) => tagOnly(it.prelude) || splitSelectors(it.prelude).some((s) => matched.has(s));
    const filter = (items) => {
        const kept = [];
        for (const it of items) {
            if (it.kind === 'rule') { if (ruleUsed(it)) kept.push(it.text); }
            else if (it.kind === 'group') {
                const inner = filter(it.inner).map((r) => (typeof r === 'string' ? r : r.text)).join('');
                if (inner) kept.push(`${it.prelude}{${inner}}`);
            } else kept.push(it);
        }
        return kept;
    };
    const kept = filter(tree);
    const rulesText = kept.filter((k) => typeof k === 'string').join('');
    // Les @font-face, @keyframes et @property ne sont gardés que s'ils servent aux règles retenues.
    const auxUsed = (t) => {
        if (t.startsWith('@font-face')) {
            const m = t.match(/font-family:\s*["']?([^;"'}]+)/i);
            return Boolean(m) && rulesText.includes(m[1].trim());
        }
        if (t.startsWith('@keyframes') || t.startsWith('@-webkit-keyframes')) return rulesText.includes(t.split(/[\s{]+/)[1]);
        const prop = (t.match(/@property\s+(--[\w-]+)/) || [])[1];
        if (prop) return rulesText.includes(prop);
        return false;
    };
    // Adresses des polices : absolues depuis la racine du site (le CSS est en ligne dans la page, plus de chemin relatif).
    let css = kept.map((k) => (typeof k === 'string' ? k : (auxUsed(k.text) ? k.text : ''))).join('')
        .replace(/url\((["']?)\.\.\//g, 'url($1/assets/');
    css = optionalForPreloaded(css);
    css = dropUnreadCustomProperties(css);
    if (minify) { css = (await minify(css, { loader: 'css', minify: true, legalComments: 'none' })).code; }
    // L'empreinte de app.min.css permet à un test de détecter une feuille sur mesure restée en retard après `npm run build`.
    css = `/*h:${cssHash}*/` + css;
    writeFileSync(`${outDir}/${name}.css`, css);
    written.add(`${name}.css`);
    total += css.length;
    console.log(name.padEnd(28), String(css.length).padStart(7), 'octets', `(${paths.length} page${paths.length > 1 ? 's' : ''})`);
}
await browser.close();
// Une route retirée de la liste ne doit pas laisser de feuille périmée.
if (!only) for (const f of readdirSync(outDir)) if (f.endsWith('.css') && !written.has(f)) { unlinkSync(`${outDir}/${f}`); console.log('supprimée', f); }
console.log('Total', total, 'octets');
