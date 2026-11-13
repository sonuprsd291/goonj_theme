/* Goonj Theme — vanilla JS, no dependencies. */
(function () {
	'use strict';

	var doc = document.documentElement;
	doc.classList.add('js');

	/* Conversion tracking: dataLayer always, gtag when GA4 is configured. */
	function track(name, params) {
		params = params || {};
		window.dataLayer = window.dataLayer || [];
		window.dataLayer.push(Object.assign({ event: name }, params));
		if (typeof window.gtag === 'function') window.gtag('event', name, params);
	}
	document.addEventListener('click', function (e) {
		var a = e.target.closest('a[href]');
		if (!a) return;
		var href = a.getAttribute('href');
		if (href.indexOf('tel:') === 0) track('call_click', { link_url: href });
		else if (href.indexOf('wa.me') !== -1) track('whatsapp_click', { link_url: href });
	});
	document.addEventListener('submit', function (e) {
		var f = e.target;
		if (!f.matches('form[data-wa-form]')) return;
		var type = f.querySelector('[name="type"]');
		var course = f.querySelector('[name="course"]');
		track('generate_lead', { form_type: type ? type.value : 'enquiry', course: course ? course.value : '' });
	});

	/* Header scroll state -------------------------------------------------- */
	var header = document.querySelector('[data-header]');
	var pill = document.querySelector('.instrument-pill');
	var onScroll = function () {
		var y = window.scrollY;
		if (header) header.classList.toggle('is-scrolled', y > 10);
		if (pill) pill.classList.toggle('is-visible', y > 400);
	};
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	/* Mobile nav ----------------------------------------------------------- */
	var toggle = document.querySelector('[data-nav-toggle]');
	if (toggle) {
		var setNav = function (open) {
			if (open && header) {
				// Start the menu right under the header, wherever it is (admin bar, scrolled, etc.).
				document.documentElement.style.setProperty('--nav-top', Math.max(0, header.getBoundingClientRect().bottom) + 'px');
			}
			document.body.classList.toggle('nav-open', open);
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		};
		toggle.addEventListener('click', function () {
			setNav(!document.body.classList.contains('nav-open'));
		});
		document.querySelectorAll('[data-nav] a').forEach(function (a) {
			a.addEventListener('click', function () { setNav(false); });
		});
		window.addEventListener('resize', function () {
			if (window.innerWidth > 900) setNav(false);
		});
	}

	/* Instrument modal ----------------------------------------------------- */
	var modal = document.querySelector('[data-modal]');
	var lastFocus = null;
	var storage = {
		get: function (k) { try { return window.sessionStorage.getItem(k); } catch (e) { return null; } },
		set: function (k, v) { try { window.sessionStorage.setItem(k, v); } catch (e) {} }
	};

	function focusables() {
		return Array.prototype.slice.call(modal.querySelectorAll('a[href], button:not([disabled]), input:not([type=hidden]):not([tabindex="-1"]), select, textarea'))
			.filter(function (el) { return el.offsetParent !== null; });
	}

	function openModal(instrument) {
		if (!modal || !modal.hidden) return;
		lastFocus = document.activeElement;
		if (instrument) {
			var sel = modal.querySelector('select[name="course"]');
			if (sel) {
				Array.prototype.forEach.call(sel.options, function (o) {
					if (o.text.trim() === instrument) sel.value = o.value;
				});
			}
		}
		modal.hidden = false;
		document.body.classList.add('modal-open');
		storage.set('goonj_popup_seen', '1');
		var f = focusables();
		var first = modal.querySelector('input[name="name"]') || f[0];
		if (first) setTimeout(function () { first.focus(); }, 50);
	}

	function closeModal() {
		if (!modal || modal.hidden) return;
		modal.hidden = true;
		document.body.classList.remove('modal-open');
		if (lastFocus && lastFocus.focus) lastFocus.focus();
	}

	if (modal) {
		document.addEventListener('click', function (e) {
			var opener = e.target.closest('[data-open-instrument]');
			if (opener) {
				e.preventDefault();
				openModal(opener.getAttribute('data-instrument'));
				track('instrument_popup_open');
				return;
			}
			if (e.target.closest('[data-close-modal]')) closeModal();
		});

		document.addEventListener('keydown', function (e) {
			if (modal.hidden) return;
			if (e.key === 'Escape') closeModal();
			if (e.key === 'Tab') {
				var f = focusables();
				if (!f.length) return;
				var first = f[0], last = f[f.length - 1];
				if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
				else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
			}
		});

		// Auto-open once per session: on exit intent (desktop) or after the delay.
		// Never while someone is filling a form, after a submission, or with the menu open.
		var auto = modal.getAttribute('data-auto') === 'true';
		var delay = parseInt(modal.getAttribute('data-delay'), 10) || 35;
		var hasNotice = /[?&]enquiry=/.test(window.location.search);
		var busy = false;
		document.addEventListener('focusin', function (e) { if (e.target.closest('form') && !e.target.closest('[data-modal]')) busy = true; });
		var tryAuto = function () {
			if (busy || storage.get('goonj_popup_seen') || document.body.classList.contains('nav-open')) return;
			openModal();
			track('instrument_popup_auto');
		};
		if (auto && !hasNotice && !storage.get('goonj_popup_seen')) {
			setTimeout(tryAuto, delay * 1000);
			if (window.matchMedia('(hover: hover) and (min-width: 900px)').matches) {
				document.addEventListener('mouseout', function onOut(e) {
					if (!e.relatedTarget && e.clientY <= 0 && performance.now() > 8000) {
						document.removeEventListener('mouseout', onOut);
						tryAuto();
					}
				});
			}
		}
	}

	/* "Send on WhatsApp" — builds a message from the form fields ---------- */
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-wa-submit]');
		if (!btn) return;
		var form = btn.closest('form');
		if (!form) return;
		var name = form.querySelector('[name="name"]');
		if (name && !name.value.trim()) { name.reportValidity ? name.reportValidity() : name.focus(); return; }

		var labels = { name: 'Name', phone: 'Phone', course: 'Course / instrument', mode: 'Mode', format: 'Format', budget: 'Budget', message: 'Message' };
		var lines = [btn.getAttribute('data-wa-intro') || 'Hi Goonj!'];
		var data = new FormData(form);
		Object.keys(labels).forEach(function (k) {
			var v = data.get(k);
			if (v && String(v).trim()) lines.push(labels[k] + ': ' + String(v).trim());
		});
		var num = (btn.getAttribute('data-wa-number') || '').replace(/\D/g, '');
		track('whatsapp_form', { form_type: (form.querySelector('[name="type"]') || {}).value || '' });
		window.open('https://wa.me/' + num + '?text=' + encodeURIComponent(lines.join('\n')), '_blank', 'noopener');
	});

	/* Map facade: load Google Maps only when asked ---------------------- */
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-map-load]');
		if (!btn) return;
		var box = btn.closest('[data-map]');
		if (!box || box.classList.contains('is-loaded') || box.querySelector('iframe')) return;
		box.classList.add('is-loaded');
		btn.disabled = true;
		var f = document.createElement('iframe');
		f.src = box.getAttribute('data-map');
		f.title = 'Map to the Goonj studio';
		f.referrerPolicy = 'no-referrer-when-downgrade';
		f.allowFullscreen = true;
		box.appendChild(f);
		track('map_open');
	});

	/* YouTube tiles: swap thumbnail for the player on first press -------- */
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-video-play]');
		if (!btn) return;
		var tile = btn.closest('[data-video]');
		if (!tile || tile.classList.contains('is-playing')) return;
		tile.classList.add('is-playing');
		var f = document.createElement('iframe');
		f.src = 'https://www.youtube-nocookie.com/embed/' + tile.getAttribute('data-video') + '?autoplay=1&rel=0&modestbranding=1&playsinline=1';
		f.title = btn.getAttribute('aria-label') || 'YouTube video';
		f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
		f.allowFullscreen = true;
		btn.replaceWith(f);
		track('video_play', { video_id: tile.getAttribute('data-video') });
	});
	document.addEventListener('click', function (e) {
		var t = e.target.closest('[data-vtab]');
		if (!t) return;
		var wrap = t.closest('[data-vtabs]');
		var f = t.getAttribute('data-vtab');
		wrap.querySelectorAll('[data-vtab]').forEach(function (b) { b.setAttribute('aria-selected', b === t ? 'true' : 'false'); });
		var panel = wrap.parentNode.querySelector('[data-vpanel]');
		panel.querySelectorAll('[data-video]').forEach(function (v) { v.hidden = !(f === 'all' || v.getAttribute('data-type') === f); });
	});

	/* Copy link ----------------------------------------------------------- */
	document.addEventListener('click', function (e) {
		var b = e.target.closest('[data-copy]');
		if (!b || !navigator.clipboard) return;
		navigator.clipboard.writeText(b.getAttribute('data-copy')).then(function () {
			b.classList.add('is-copied');
			setTimeout(function () { b.classList.remove('is-copied'); }, 1600);
		});
	});

	/* Course filter -------------------------------------------------------- */
	var filters = document.querySelector('[data-filters]');
	var grid = document.querySelector('[data-filter-grid]');
	if (filters && grid) {
		filters.addEventListener('click', function (e) {
			var chip = e.target.closest('[data-filter]');
			if (!chip) return;
			var f = chip.getAttribute('data-filter');
			filters.querySelectorAll('[data-filter]').forEach(function (c) {
				var on = c === chip;
				c.classList.toggle('is-active', on);
				c.setAttribute('aria-pressed', on ? 'true' : 'false');
			});
			grid.querySelectorAll('.course-card').forEach(function (card) {
				var cats = (card.getAttribute('data-cats') || '').split(' ');
				card.hidden = !(f === 'all' || cats.indexOf(f) !== -1);
			});
		});
	}

	/* Reveal on scroll ----------------------------------------------------- */
	var items = document.querySelectorAll('.reveal');
	if ('IntersectionObserver' in window && items.length) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting) {
					en.target.classList.add('is-in');
					io.unobserve(en.target);
				}
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
		items.forEach(function (el) { io.observe(el); });
	} else {
		items.forEach(function (el) { el.classList.add('is-in'); });
	}
})();
