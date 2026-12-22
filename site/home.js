/* Core Finish static homepage: menu, reveals, house drawing, map and quote form. */
(() => {
	const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
	const root = document.documentElement;

	const nav = $('#nav'), burger = $('.burger');
	const menu = (open) => { nav.classList.toggle('open', open); burger.setAttribute('aria-expanded', open); burger.textContent = open ? 'Close' : 'Menu'; };
	burger.addEventListener('click', () => menu(!nav.classList.contains('open')));
	nav.addEventListener('click', (e) => { if (e.target.closest('a')) menu(false); });
	document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && nav.classList.contains('open')) { menu(false); burger.focus(); } });

	/* Scroll progress, back to top and the current menu item */
	const up = $('.up'), links = $$('a', nav).map((a) => [a, $(a.hash)]);
	let waiting = false;
	const onScroll = () => {
		waiting = false;
		root.style.setProperty('--p', Math.min(1, scrollY / Math.max(1, root.scrollHeight - innerHeight)).toFixed(4));
		up.classList.toggle('on', scrollY > 700);
		const now = links.filter(([, s]) => { const r = s.getBoundingClientRect(); return r.top < innerHeight * .4 && r.bottom > innerHeight * .4; })[0];
		links.forEach(([a]) => (now && now[0] === a ? a.setAttribute('aria-current', 'true') : a.removeAttribute('aria-current')));
	};
	addEventListener('scroll', () => { if (!waiting) { waiting = true; requestAnimationFrame(onScroll); } }, { passive: true });
	addEventListener('resize', onScroll);
	onScroll();

	const seen = (els, cls, threshold) => {
		if (!('IntersectionObserver' in window)) { els.forEach((x) => x.classList.add(cls)); return; }
		const io = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { e.target.classList.add(cls); io.unobserve(e.target); } }), { threshold });
		els.forEach((x) => io.observe(x));
	};
	seen($$('.rv'), 'in', .08);
	seen($$('.steps'), 'on', .4);

	/* Queenslander drawing */
	$$('[data-house]').forEach((box) => {
		const pick = (p) => { box.dataset.house = p; $$('[data-pick]', box).forEach((b) => b.setAttribute('aria-expanded', b.dataset.pick === p)); };
		$$('[data-pick]', box).forEach((b) => b.addEventListener('click', () => pick(b.dataset.pick)));
		$$('[data-part]', box).forEach((g) => g.addEventListener('click', () => pick(g.dataset.part)));
	});

	/* Service tiles choose the matching option in the form */
	$$('[data-pick-service]').forEach((a) => a.addEventListener('click', () => {
		const r = $$('#quote [name=Service]').find((x) => x.value === a.dataset.pickService);
		if (r) r.checked = true;
	}));

	/* Map */
	const spots = { sunshine: [-26.68, 153.07, 10], brisbane: [-27.47, 153.03, 11], logan: [-27.69, 153.13, 11], gold: [-28.02, 153.4, 10] };
	const names = { sunshine: 'Sunshine Coast', brisbane: 'Brisbane', logan: 'Our base', gold: 'Gold Coast' };
	if (window.L) {
		const map = L.map('map', { scrollWheelZoom: false });
		const all = L.latLngBounds(Object.values(spots).map((s) => s.slice(0, 2)));
		map.fitBounds(all, { padding: [50, 50] });
		L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 17, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors' }).addTo(map);
		const go = (k) => {
			$$('[data-area]').forEach((b) => b.setAttribute('aria-pressed', b.dataset.area === k));
			map.setView(spots[k].slice(0, 2), spots[k][2], { animate: !matchMedia('(prefers-reduced-motion:reduce)').matches });
		};
		Object.entries(spots).forEach(([k, s]) => {
			const n = k === 'logan' ? 30 : 24;
			L.marker(s.slice(0, 2), { title: names[k], alt: names[k], icon: L.divIcon({ className: 'pin' + (k === 'logan' ? ' base' : ''), iconSize: [n, n] }) })
				.addTo(map).on('click', () => go(k)).bindTooltip(names[k], { permanent: true, direction: k === 'logan' ? 'left' : 'right', offset: k === 'logan' ? [-16, 0] : [14, 0], className: 'lab' });
		});
		$$('[data-area]').forEach((b) => { b.setAttribute('aria-pressed', 'false'); b.addEventListener('click', () => go(b.dataset.area)); });
	} else {
		root.classList.add('no-map');
	}

	/* Quote forms. There is no server on GitHub Pages, so this writes the email for the visitor. */
	$$('[data-qf]').forEach((form) => {
		const errs = $('.errs', form), note = $('.qf-note', form), name = $('[name=Name]', form), phone = $('[name=Phone]', form);
		form.noValidate = true;
		form.addEventListener('submit', (e) => {
			e.preventDefault();
			const bad = [];
			if (!name.value.trim()) bad.push([name, 'Enter your name.']);
			if (phone.value.replace(/\D/g, '').length < 8) bad.push([phone, 'Enter a phone number with at least 8 digits.']);
			[name, phone].forEach((x) => { x.removeAttribute('aria-invalid'); x.removeAttribute('aria-describedby'); });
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
