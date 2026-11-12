/* Goonj Theme — vanilla JS, no dependencies. */
(function () {
	'use strict';

	var doc = document.documentElement;
	doc.classList.add('js');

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

		// Auto-open once per browser session, after a delay, never over a form status message.
		var auto = modal.getAttribute('data-auto') === 'true';
		var delay = parseInt(modal.getAttribute('data-delay'), 10) || 15;
		var hasNotice = /[?&]enquiry=/.test(window.location.search);
		if (auto && !hasNotice && !storage.get('goonj_popup_seen')) {
			setTimeout(function () {
				if (!document.body.classList.contains('nav-open')) openModal();
			}, delay * 1000);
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
		window.open('https://wa.me/' + num + '?text=' + encodeURIComponent(lines.join('\n')), '_blank', 'noopener');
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
