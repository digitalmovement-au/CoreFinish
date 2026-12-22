/* Core Finish: menu, house drawing, gallery, quote form, tracking. No dependencies. */
(() => {
	const $ = (s, r = document) => r.querySelector(s);
	const $$ = (s, r = document) => [...r.querySelectorAll(s)];
	const root = document.documentElement;
	root.classList.add('js');
	const push = (o) => (window.dataLayer = window.dataLayer || []).push(o);
	const store = {
		get(k) { try { return sessionStorage.getItem(k); } catch { return null; } },
		set(k, v) { try { sessionStorage.setItem(k, v); } catch { /* private mode */ } },
	};

	/* Menu */
	const nav = $('#nav'), burger = $('.burger');
	if (nav && burger) {
		const toggle = (open) => {
			nav.classList.toggle('open', open);
			burger.setAttribute('aria-expanded', open);
			burger.textContent = open ? 'Close' : 'Menu';
		};
		burger.addEventListener('click', () => toggle(!nav.classList.contains('open')));
		$$('.menu-item-has-children', nav).forEach((li) => {
			const b = document.createElement('button');
			b.type = 'button';
			b.className = 'sub-toggle';
			b.setAttribute('aria-expanded', 'false');
			b.setAttribute('aria-label', `Show ${$('a', li).textContent.trim()} pages`);
			b.addEventListener('click', () => {
				const open = !li.classList.contains('open');
				$$('.open', nav).forEach((o) => { o.classList.remove('open'); $('.sub-toggle', o).setAttribute('aria-expanded', 'false'); });
				li.classList.toggle('open', open);
				b.setAttribute('aria-expanded', open);
			});
			$('a', li).after(b);
		});
		const closeSubs = () => $$('li.open', nav).forEach((o) => { o.classList.remove('open'); $('.sub-toggle', o).setAttribute('aria-expanded', 'false'); });
		document.addEventListener('keydown', (e) => {
			if (e.key !== 'Escape') return;
			const li = $('li.open', nav);
			if (li) { closeSubs(); $('.sub-toggle', li).focus(); }
			else if (nav.classList.contains('open')) { toggle(false); burger.focus(); }
		});
		document.addEventListener('click', (e) => { if (!nav.contains(e.target)) closeSubs(); });
	}

	/* Queenslander drawing */
	$$('[data-house]').forEach((box) => {
		const pick = (part) => {
			box.dataset.house = part;
			$$('[data-pick]', box).forEach((b) => b.setAttribute('aria-expanded', b.dataset.pick === part));
		};
		$$('[data-pick]', box).forEach((b) => b.addEventListener('click', () => pick(b.dataset.pick)));
		$$('[data-part]', box).forEach((g) => g.addEventListener('click', () => pick(g.dataset.part)));
	});

	/* Gallery filter */
	const filters = $$('[data-filter]');
	filters.forEach((b) => b.addEventListener('click', () => {
		filters.forEach((x) => x.setAttribute('aria-pressed', x === b));
		let n = 0;
		$$('[data-gallery] figure').forEach((f) => {
			f.hidden = !!b.dataset.filter && !f.dataset.type.split(' ').includes(b.dataset.filter);
			if (!f.hidden) n++;
		});
		$('.empty').hidden = n > 0;
	}));

	/* Larger photos */
	const zooms = $$('[data-zoom]');
	if (zooms.length && window.HTMLDialogElement) {
		const d = document.createElement('dialog');
		d.className = 'zoom';
		d.setAttribute('aria-label', 'Photo');
		d.innerHTML = '<img alt=""><p></p><div><button type="button">Previous</button><button type="button">Next</button><button type="button">Close</button></div>';
		document.body.append(d);
		let list = [], i = 0;
		const [prev, next, close] = $$('button', d);
		const show = (n) => {
			i = (n + list.length) % list.length;
			const a = list[i];
			$('img', d).src = a.href;
			$('img', d).alt = $('img', a).alt;
			$('p', d).textContent = $('figcaption', a.closest('figure')).textContent.trim().replace(/\s+/g, ' ');
			prev.hidden = next.hidden = list.length < 2;
		};
		zooms.forEach((a) => a.addEventListener('click', (e) => {
			e.preventDefault();
			list = $$('[data-zoom]', a.closest('[data-gallery]')).filter((x) => !x.closest('figure').hidden);
			show(list.indexOf(a));
			d.showModal();
		}));
		prev.addEventListener('click', () => show(i - 1));
		next.addEventListener('click', () => show(i + 1));
		close.addEventListener('click', () => d.close());
		d.addEventListener('click', (e) => { if (e.target === d) d.close(); });
		d.addEventListener('keydown', (e) => {
			if (e.key === 'ArrowLeft') show(i - 1);
			if (e.key === 'ArrowRight') show(i + 1);
		});
	}

	/* Which ad or campaign brought the visitor: kept for this visit so it survives moving between pages */
	const params = new URLSearchParams(location.search);
	$$('[data-src]').forEach((f) => {
		const k = f.dataset.src, now = params.get(k);
		if (now) store.set('cf_' + k, now);
		f.value = now || store.get('cf_' + k) || '';
	});
	// Pages without a form still need to remember the source.
	['gclid', 'gbraid', 'wbraid', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'].forEach((k) => {
		if (params.get(k)) store.set('cf_' + k, params.get(k));
	});

	/* Quote form */
	const form = $('[data-quote]');
	if (form) {
		const born = Date.now(), errs = $('.errors', form), files = $('input[type=file]', form), thumbs = $('.thumbs', form), send = $('[type=submit]', form);
		const f = (n) => form.elements['cf_' + n];
		const say = (msgs, bad = []) => {
			errs.replaceChildren(...msgs.map((m) => Object.assign(document.createElement('p'), { textContent: m })));
			errs.hidden = !msgs.length;
			$$('[aria-invalid]', form).forEach((x) => x.removeAttribute('aria-invalid'));
			bad.forEach((x) => x.setAttribute('aria-invalid', 'true'));
			if (bad[0]) bad[0].focus();
		};
		const photoError = () => {
			const list = [...files.files], mb = +files.dataset.mb, max = +files.dataset.max, total = +files.dataset.total;
			if (list.length > max) return `Choose up to ${max} photos. You have picked ${list.length}.`;
			const big = list.find((x) => x.size > mb * 1048576);
			if (big) return `${big.name} is over ${mb} MB. Choose a smaller version.`;
			if (total && list.reduce((a, x) => a + x.size, 0) > total * 0.95) return 'Those photos are too large to send together. Remove a few.';
			return '';
		};
		files.addEventListener('change', () => {
			$$('img', thumbs).forEach((im) => URL.revokeObjectURL(im.src));
			thumbs.replaceChildren(...[...files.files].map((x) => {
				const li = document.createElement('li');
				const im = document.createElement('img');
				im.alt = x.name;
				im.onerror = () => { li.textContent = x.name; };
				im.src = URL.createObjectURL(x);
				li.append(im);
				return li;
			}));
			thumbs.hidden = !files.files.length;
			const e = photoError();
			say(e ? [e] : [], e ? [files] : []);
		});
		form.noValidate = true;
		form.addEventListener('submit', (e) => {
			const msgs = [], bad = [];
			const add = (m, x) => { msgs.push(m); bad.push(x); };
			if (!f('name').value.trim()) add('Enter your name.', f('name'));
			const ph = f('phone').value.trim(), em = f('email').value.trim();
			if (!ph && !em) add('Enter a phone number or an email address so we can reply.', f('phone'));
			if (ph && ph.replace(/\D/g, '').length < 8) add('Check the phone number. It should have at least 8 digits.', f('phone'));
			if (em && !f('email').validity.valid) add('Check the email address. It should look like name@example.com.', f('email'));
			const p = photoError();
			if (p) add(p, files);
			if (msgs.length) { e.preventDefault(); say(msgs, bad); return; }
			if (send.getAttribute('aria-disabled')) { e.preventDefault(); return; }
			f('t').value = Math.round((Date.now() - born) / 1000);
			send.setAttribute('aria-disabled', 'true');
			send.textContent = files.files.length ? 'Sending your photos' : 'Sending';
		});
		window.addEventListener('pageshow', () => { send.removeAttribute('aria-disabled'); send.textContent = 'Get a free quote'; });
	}

	/* Tracking events for Tag Manager */
	document.addEventListener('click', (e) => {
		const a = e.target.closest('a[href^="tel:"],a[href^="mailto:"]');
		if (a) push({ event: a.href.startsWith('tel:') ? 'phone_click' : 'email_click', page_path: location.pathname });
	});
	const ref = params.get('ref');
	if (document.body.classList.contains('page') && /\/thank-you\/?$/.test(location.pathname) && ref && store.get('cf_sent') !== ref) {
		store.set('cf_sent', ref);
		push({ event: 'generate_lead', lead_id: ref });
	}
})();
