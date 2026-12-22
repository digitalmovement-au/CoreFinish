/* Core Finish static homepage: menu, reveals, house drawing, map and quote form. */
(() => {
	const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
	const root = document.documentElement;

	const nav = $('#nav'), burger = $('.burger');
	if (nav && burger) {
		const menu = (open) => { nav.classList.toggle('open', open); burger.setAttribute('aria-expanded', open); burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu'); };
		burger.addEventListener('click', () => menu(!nav.classList.contains('open')));
		const subs = $$('.has', nav);
		const sub = (li, open) => { li.classList.toggle('open', open); $('.sub-t', li).setAttribute('aria-expanded', open); };
		subs.forEach((li) => $('.sub-t', li).addEventListener('click', () => { const open = !li.classList.contains('open'); subs.forEach((x) => sub(x, x === li && open)); }));
		document.addEventListener('click', (e) => { if (!nav.contains(e.target)) subs.forEach((x) => sub(x, false)); });
		document.addEventListener('keydown', (e) => { if (e.key !== 'Escape') return; const li = subs.find((x) => x.classList.contains('open')); if (li) { sub(li, false); $('.sub-t', li).focus(); } else if (nav.classList.contains('open')) { menu(false); burger.focus(); } });
	}

	/* Scroll progress and back to top */
	const up = $('.up');
	let waiting = false;
	const onScroll = () => {
		waiting = false;
		root.style.setProperty('--p', Math.min(1, scrollY / Math.max(1, root.scrollHeight - innerHeight)).toFixed(4));
		up.classList.toggle('on', scrollY > 700);
	};
	addEventListener('scroll', () => { if (!waiting) { waiting = true; requestAnimationFrame(onScroll); } }, { passive: true });
	addEventListener('resize', onScroll);
	onScroll();

	const seen = (els, cls, threshold) => {
		if (!('IntersectionObserver' in window)) { els.forEach((x) => x.classList.add(cls)); return; }
		const io = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { e.target.classList.add(cls); io.unobserve(e.target); } }), { threshold });
		els.forEach((x) => io.observe(x));
	};
	/* On phones the floating button steps aside at the footer, and back-to-top at the copyright row */
	if ('IntersectionObserver' in window) [['.foot', 'at-foot'], ['.legal', 'at-end']].forEach(([s, cls]) => {
		const el = $(s);
		if (el) new IntersectionObserver(([e]) => root.classList.toggle(cls, e.isIntersecting)).observe(el);
	});

	seen($$('.rv'), 'in', .08);
	seen($$('.steps'), 'on', .35);

	/* Queenslander drawing */
	$$('[data-house]').forEach((box) => {
		const pick = (p) => { box.dataset.house = p; $$('[data-pick]', box).forEach((b) => b.setAttribute('aria-expanded', b.dataset.pick === p)); };
		$$('[data-pick]', box).forEach((b) => b.addEventListener('click', () => pick(b.dataset.pick)));
		$$('[data-part]', box).forEach((g) => g.addEventListener('click', () => pick(g.dataset.part)));
	});

	/* Map */
	const spots = { sunshine: [-26.68, 153.07, 10], brisbane: [-27.47, 153.03, 11], logan: [-27.69, 153.13, 11], gold: [-28.02, 153.4, 10] };
	const names = { sunshine: 'Sunshine Coast', brisbane: 'Brisbane', logan: 'Our base', gold: 'Gold Coast' };
	const box = $('#map');
	if (box && window.L) {
		const map = L.map(box, { scrollWheelZoom: false }), spot = box.dataset.spot && box.dataset.spot.split(',').map(Number), focus = spot ? [...spot, 13] : spots[box.dataset.focus];
		if (focus) map.setView(focus.slice(0, 2), focus[2]);
		else map.fitBounds(L.latLngBounds(Object.values(spots).map((s) => s.slice(0, 2))), { padding: [50, 50] });
		L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 17, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors' }).addTo(map);
		if (spot) L.marker(spot, { title: box.dataset.name, alt: box.dataset.name, interactive: false, keyboard: false, icon: L.divIcon({ className: 'pin', iconSize: [28, 28] }) }).addTo(map).bindTooltip(box.dataset.name, { permanent: true, direction: 'right', offset: [16, 0], className: 'lab' });
		else Object.entries(spots).forEach(([k, s]) => {
			const n = k === 'logan' ? 30 : 24, link = $(`[data-area="${k}"]`);
			const m = L.marker(s.slice(0, 2), { title: names[k], alt: names[k], interactive: !!link, keyboard: !!link, icon: L.divIcon({ className: 'pin' + (k === 'logan' ? ' base' : ''), iconSize: [n, n] }) })
				.addTo(map).bindTooltip(names[k], { permanent: true, direction: k === 'logan' ? 'left' : 'right', offset: k === 'logan' ? [-16, 0] : [14, 0], className: 'lab' });
			if (link) m.on('click', () => { location.href = link.href; });
		});
	} else if (box) {
		root.classList.add('no-map');
	}

	/* Ads page: drag the roller to repaint the house, and choose its colour */
	const paint = $('.pt');
	if (paint) {
		const range = $('.pt-range', paint);
		let touched = false;
		const set = (v) => paint.style.setProperty('--x', v + '%');
		range.addEventListener('input', () => { touched = true; set(range.value); });
		$$('.sw input').forEach((r) => r.addEventListener('change', () => { paint.style.setProperty('--c', r.value); if (+range.value < 60) { range.value = 100; set(100); } }));
		if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion:reduce)').matches) {
			range.value = 4; set(4);
			const io = new IntersectionObserver(([e]) => {
				if (!e.isIntersecting) return;
				io.disconnect();
				const from = performance.now();
				const step = (now) => {
					if (touched) return;
					const t = Math.min(1, Math.max(0, (now - from) / 1900)), v = 4 + 58 * (1 - Math.pow(1 - t, 3));
					range.value = v; set(v.toFixed(1));
					if (t < 1) requestAnimationFrame(step);
				};
				requestAnimationFrame(step);
			}, { threshold: .55 });
			io.observe(paint);
		}
	}

	/* Offer countdown. It runs to one fixed date for everyone, and the offer disappears when that passes. */
	const clocks = $$('[data-deadline]');
	if (clocks.length) {
		const end = new Date(clocks[0].dataset.deadline).getTime();
		const tick = () => {
			const left = Math.floor((end - Date.now()) / 1000);
			if (left <= 0) { $$('[data-offer]').forEach((x) => { x.hidden = true; }); clearInterval(timer); return; }
			const v = { d: Math.floor(left / 86400), h: Math.floor(left / 3600) % 24, m: Math.floor(left / 60) % 60, s: left % 60 };
			clocks.forEach((c) => $$('[data-u]', c).forEach((b) => { b.textContent = String(v[b.dataset.u]).padStart(2, '0'); }));
		};
		const timer = setInterval(tick, 1000);
		tick();
	}

	/* Quote forms. There is no server on GitHub Pages, so this writes the email for the visitor. */
	$$('[data-qf]').forEach((form) => {
		const errs = $('.errs', form), note = $('.qf-note', form), name = $('[name=Name]', form), phone = $('[name=Phone]', form), email = $('[name=Email]', form);
		form.noValidate = true;
		form.addEventListener('submit', (e) => {
			e.preventDefault();
			const bad = [];
			if (!name.value.trim()) bad.push([name, 'Enter your name.']);
			if (phone.value.replace(/\D/g, '').length < 8) bad.push([phone, 'Enter a phone number with at least 8 digits.']);
			if (email.value.trim() && !email.validity.valid) bad.push([email, 'Check the email address. It should look like name@example.com.']);
			[name, phone, email].forEach((x) => { x.removeAttribute('aria-invalid'); x.removeAttribute('aria-describedby'); });
			errs.replaceChildren(...bad.map((b) => Object.assign(document.createElement('p'), { textContent: b[1] })));
			errs.hidden = !bad.length;
			if (bad.length) {
				bad.forEach(([x]) => { x.setAttribute('aria-invalid', 'true'); x.setAttribute('aria-describedby', errs.id); });
				bad[0][0].focus();
				return;
			}
			const body = [...new FormData(form)].filter((f) => f[1].trim()).map((f) => f[0] + ': ' + f[1].trim()).join('\r\n');
			const suburb = form.elements.Suburb.value.trim();
			note.textContent = 'Your email app should now be open. Press send there to finish. Nothing opened? Call 0401 836 379.';
			location.href = 'mailto:martonemil86@gmail.com?subject=' + encodeURIComponent('Quote request' + (suburb ? ', ' + suburb : '')) + '&body=' + encodeURIComponent(body);
		});
	});
})();
