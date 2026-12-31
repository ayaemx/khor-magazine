// Browser checks: accessibility rules (axe), the finder with and without scripts, direction, menu, both looks.
const { chromium } = require(process.env.PLAYWRIGHT || 'playwright');
const axe = require('fs').readFileSync(process.env.AXE || require.resolve('axe-core/axe.min.js'), 'utf8');
const base = process.env.BASE || 'http://localhost:8899';
let pass = 0, fail = 0;
const check = (n, ok, d = '') => { ok ? pass++ : fail++; console.log((ok ? 'PASS  ' : 'FAIL  ') + n + (ok ? '' : '  ' + d)); };
(async () => {
	const browser = await chromium.launch({ executablePath: process.env.CHROME, args: ['--no-proxy-server'] });
	for (const [w, h] of [[1440, 900], [390, 844]]) for (const look of ['new', 'classic']) for (const path of ['/', '/wind-tower/', '/ar-wind-tower/', '/ar/', '/topic/design/', '/redesign/', '/?s=boat', '/?s=zzzz', '/missing/']) {
		const ctx = await browser.newContext({ viewport: { width: w, height: h } });
		await ctx.addCookies([{ name: 'khor_look', value: look, url: base }]);
		const page = await ctx.newPage(); const errors = [];
		page.on('pageerror', e => errors.push(e.message));
		page.on('response', r => r.status() >= 400 && !r.url().includes('/missing/') && errors.push(r.status() + ' ' + r.url()));
		await page.goto(base + path, { waitUntil: 'load' }); await page.evaluate(axe);
		const v = (await page.evaluate(() => axe.run(document, { runOnly: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa', 'best-practice'] }))).violations;
		const over = await page.evaluate(() => document.documentElement.scrollWidth - innerWidth);
		const h1 = await page.locator('h1').count();
		check(`${path} ${w}px ${look}`, !v.length && !errors.length && over <= 0 && h1 === 1, JSON.stringify({ v: v.map(x => [x.id, x.nodes.slice(0,3).map(n => n.html.slice(0, 120)+' '+(n.any[0]?.message||'').slice(0,120))]), errors, over, h1 }));
		await ctx.close();
	}
	const page = await browser.newPage(); await page.goto(base + '/');
	await page.selectOption('[name=topic]', 'technology'); await page.waitForFunction(() => document.querySelector('[data-count]').textContent === '2 stories');
	check('finder filters in place', await page.locator('[data-results] li').count() === 2 && page.url().includes('topic=technology'));
	await page.reload(); check('a filtered address can be shared', await page.locator('[data-results] li').count() === 2);
	await page.selectOption('[name=topic]', 'design'); await page.selectOption('[name=length]', 'long'); await page.waitForFunction(() => document.querySelector('[data-count]').textContent.startsWith('No stories'));
	check('empty result says what to do', await page.locator('[data-results] li').count() === 0);
	await page.goto(base + '/'); await page.route('**/khor/v1/stories*', r => r.abort()); await Promise.all([page.waitForNavigation(), page.selectOption('[name=topic]', 'places')]);
	check('if the request fails, the form still answers', await page.locator('[data-results] li').count() === 2);
	const plain = await (await browser.newContext({ javaScriptEnabled: false })).newPage(); await plain.goto(base + '/?topic=technology&length=short');
	check('finder works with scripts off', (await plain.locator('[data-results] li').count()) === 1);
	await plain.goto(base + '/ar-wind-tower/');
	const html = await plain.content();
	check('Arabic page: lang, dir, hreflang pair, structured data', /<html lang="ar" dir="rtl"/.test(html) && (html.match(/hreflang="(ar|en)" href/g) || []).length >= 2 && JSON.parse(html.match(/application\/ld\+json">([\s\S]*?)<\/script>/)[1]).inLanguage === 'ar');
	await page.goto(base + '/redesign/'); const r = page.locator('.khor-compare-range'); await r.focus(); await page.keyboard.press('Home');
	check('slider works from the keyboard', await page.evaluate(() => getComputedStyle(document.querySelector('.khor-compare')).getPropertyValue('--khor-split')) === '0%');
	const phone = await (await browser.newContext({ viewport: { width: 390, height: 844 } })).newPage(); await phone.goto(base + '/');
	await phone.locator('.wp-block-navigation__responsive-container-open').click();
	const places = phone.getByRole('link', { name: 'Places' }).first();
	check('phone menu opens', await places.waitFor({ timeout: 3000 }).then(() => true, () => false));
	await page.goto(base + '/', { waitUntil: 'load' }); await page.locator('.khor-row').last().scrollIntoViewIfNeeded(); await page.waitForTimeout(1500);
	check('every picture loads', (await page.evaluate(async () => { const o = []; for (const i of document.images) { i.scrollIntoView(); await i.decode().catch(() => {}); if (!i.naturalWidth) o.push(i.src); } return o; })).length === 0);
	console.log(`\n${pass} passed, ${fail} failed`); await browser.close(); process.exit(fail ? 1 : 0);
})();
