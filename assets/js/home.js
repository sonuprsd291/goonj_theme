/* Home: playable fretboard. Hover/drag across strings to strum, tap to pluck. Sound is opt-in. */
(function () {
	'use strict';

	var board = document.querySelector('[data-fretboard]');
	if (!board) return;
	var svg = board.querySelector('[data-strings]');
	var paths = Array.prototype.slice.call(svg.querySelectorAll('path'));
	var soundBtn = document.querySelector('[data-sound]');
	var soundLabel = document.querySelector('[data-sound-label]');
	var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// Open-string frequencies, top (high E) to bottom (low E) as drawn.
	var FREQ = [329.63, 246.94, 196.0, 146.83, 110.0, 82.41];
	var W = 1000;

	var state = paths.map(function (p) {
		return { el: p, y: +p.getAttribute('data-y'), x: 500, amp: 0, t0: 0, active: false };
	});

	function draw(s, now) {
		var t = (now - s.t0) / 1000;
		var d = s.amp * Math.exp(-t * 3.2) * Math.cos(t * 2 * Math.PI * 14);
		if (Math.abs(s.amp * Math.exp(-t * 3.2)) < 0.15) {
			s.active = false;
			d = 0;
		}
		s.el.setAttribute('d', 'M0 ' + s.y + ' Q' + s.x.toFixed(1) + ' ' + (s.y + d * 2).toFixed(2) + ' ' + W + ' ' + s.y);
	}

	var running = false;
	function loop(now) {
		var any = false;
		state.forEach(function (s) {
			if (s.active) { draw(s, now); any = true; }
		});
		running = any;
		if (any) requestAnimationFrame(loop);
	}

	/* Audio: Karplus–Strong plucked string ------------------------------- */
	var ctx = null;
	var soundOn = false;
	function pluckSound(i, pos) {
		if (!soundOn || !ctx) return;
		var f = FREQ[i];
		var sr = ctx.sampleRate;
		var dur = 2.2;
		var len = Math.floor(sr * dur);
		var buf = ctx.createBuffer(1, len, sr);
		var data = buf.getChannelData(0);
		var period = Math.round(sr / f);
		var ring = new Float32Array(period);
		for (var k = 0; k < period; k++) ring[k] = Math.random() * 2 - 1;
		var idx = 0;
		var damp = 0.996 - (5 - i) * 0.0004;
		for (var n = 0; n < len; n++) {
			var next = (idx + 1) % period;
			var v = ring[idx];
			ring[idx] = damp * 0.5 * (v + ring[next]);
			data[n] = v;
			idx = next;
		}
		var src = ctx.createBufferSource();
		src.buffer = buf;
		var gain = ctx.createGain();
		gain.gain.value = 0.22;
		var pan = ctx.createStereoPanner ? ctx.createStereoPanner() : null;
		src.connect(gain);
		if (pan) {
			pan.pan.value = Math.max(-0.6, Math.min(0.6, (pos / W) * 1.2 - 0.6));
			gain.connect(pan);
			pan.connect(ctx.destination);
		} else {
			gain.connect(ctx.destination);
		}
		src.start();
	}

	function pluck(i, xRatio, strength) {
		var s = state[i];
		if (!s) return;
		var now = performance.now();
		if (s.active && now - s.t0 < 70) return; // debounce while already ringing hard
		s.x = Math.max(60, Math.min(940, xRatio * W));
		s.amp = (reduced ? 2 : 9) * (strength || 1);
		s.t0 = now;
		s.active = true;
		pluckSound(i, s.x);
		if (!running) { running = true; requestAnimationFrame(loop); }
	}

	/* Pointer handling ---------------------------------------------------- */
	function stringAt(clientY) {
		var r = svg.getBoundingClientRect();
		var y = ((clientY - r.top) / r.height) * 300;
		return y;
	}
	var lastY = null;

	board.addEventListener('pointermove', function (e) {
		if (e.pointerType === 'touch') return;
		var r = svg.getBoundingClientRect();
		var y = stringAt(e.clientY);
		var xr = (e.clientX - r.left) / r.width;
		if (lastY !== null) {
			var lo = Math.min(lastY, y), hi = Math.max(lastY, y);
			state.forEach(function (s, i) {
				if (s.y > lo && s.y <= hi) pluck(i, xr, 1);
			});
		}
		lastY = y;
	});
	board.addEventListener('pointerleave', function () { lastY = null; });

	board.addEventListener('pointerdown', function (e) {
		if (e.target.closest('[data-sound]')) return;
		var r = svg.getBoundingClientRect();
		var y = stringAt(e.clientY);
		var best = 0, dist = Infinity;
		state.forEach(function (s, i) {
			var d = Math.abs(s.y - y);
			if (d < dist) { dist = d; best = i; }
		});
		pluck(best, (e.clientX - r.left) / r.width, 1.3);
	});

	/* Sound toggle -------------------------------------------------------- */
	if (soundBtn) {
		soundBtn.addEventListener('click', function () {
			var AC = window.AudioContext || window.webkitAudioContext;
			if (!AC) return;
			if (!ctx) ctx = new AC();
			if (ctx.state === 'suspended') ctx.resume();
			soundOn = !soundOn;
			soundBtn.setAttribute('aria-pressed', soundOn ? 'true' : 'false');
			if (soundLabel) soundLabel.textContent = soundOn ? 'Sound on' : 'Sound off';
			if (soundOn) {
				// A quick open-string strum so people hear it worked.
				[5, 4, 3, 2, 1, 0].forEach(function (i, n) { setTimeout(function () { pluck(i, 0.62, 0.9); }, n * 38); });
			}
		});
	}

	/* Course tabs --------------------------------------------------------- */
	var tabs = document.querySelector('[data-tabs]');
	var panel = document.querySelector('[data-tab-panel]');
	if (tabs && panel) {
		tabs.addEventListener('click', function (e) {
			var t = e.target.closest('[data-tab]');
			if (!t) return;
			var f = t.getAttribute('data-tab');
			tabs.querySelectorAll('[data-tab]').forEach(function (b) { b.setAttribute('aria-selected', b === t ? 'true' : 'false'); });
			panel.querySelectorAll('[data-cats]').forEach(function (c) {
				c.hidden = !(f === 'all' || (' ' + c.getAttribute('data-cats') + ' ').indexOf(' ' + f + ' ') !== -1);
			});
		});
	}

	/* One strum on load --------------------------------------------------- */
	if (!reduced) {
		setTimeout(function () {
			[5, 4, 3, 2, 1, 0].forEach(function (i, n) {
				setTimeout(function () { pluck(i, 0.55, 0.8); }, n * 55);
			});
		}, 450);
	}
})();
