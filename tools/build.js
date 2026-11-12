/**
 * Build minified assets: purge unused CSS, minify CSS + JS.
 * Usage (needs purgecss, clean-css, terser installed somewhere on NODE_PATH):
 *   NODE_PATH=/path/to/node_modules node tools/build.js
 * Commit the generated *.min.* files — the theme serves them automatically.
 */
const fs = require('fs');
const path = require('path');
const { PurgeCSS } = require('purgecss');
const CleanCSS = require('clean-css');
const { minify } = require('terser');

const root = path.resolve(__dirname, '..');
const content = [`${root}/**/*.php`, `${root}/assets/js/*.js`].map((g) => ({ raw: undefined, glob: g }));

const safelist = {
	standard: [/^is-/, /^has-/, /^js$/, /^nav-open$/, /^modal-open$/, /^admin-bar$/, /^current/, /^page-numbers$/, /^nav-links$/, /^screen-reader-text$/, /^align/, /^wp-/, /^menu-item/, /^sub-menu$/, /^home$/],
	greedy: [/--/],
};

(async () => {
	const cssFiles = fs.readdirSync(`${root}/assets/css`).filter((f) => f.endsWith('.css') && !f.endsWith('.min.css'));
	for (const f of cssFiles) {
		const src = `${root}/assets/css/${f}`;
		const [res] = await new PurgeCSS().purge({
			content: [`${root}/**/*.php`, `${root}/assets/js/*.js`].filter(Boolean),
			css: [src],
			safelist,
			fontFace: false,
			keyframes: true,
			variables: false,
		});
		const out = new CleanCSS({ level: 1 }).minify(res.css);
		if (out.errors.length) throw new Error(out.errors.join('\n'));
		const dest = src.replace(/\.css$/, '.min.css');
		fs.writeFileSync(dest, out.styles);
		console.log(`${f}: ${fs.statSync(src).size} -> ${out.styles.length} bytes`);
	}
	const jsFiles = fs.readdirSync(`${root}/assets/js`).filter((f) => f.endsWith('.js') && !f.endsWith('.min.js'));
	for (const f of jsFiles) {
		const src = `${root}/assets/js/${f}`;
		const out = await minify(fs.readFileSync(src, 'utf8'), { compress: true, mangle: true });
		fs.writeFileSync(src.replace(/\.js$/, '.min.js'), out.code);
		console.log(`${f}: ${fs.statSync(src).size} -> ${out.code.length} bytes`);
	}
})().catch((e) => { console.error(e); process.exit(1); });
