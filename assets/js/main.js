/**
 * Fresh Consultant — front-end behaviour (vanilla JS, tanpa dependensi).
 */
(function () {
	'use strict';

	var $ = function (s, c) { return (c || document).querySelector(s); };
	var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
	var T = (window.fcData && window.fcData.i18n) || {};
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* ---------- Toast ---------- */
	var ICONS = {
		success: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>',
		error: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>'
	};

	function toast(message, type, ms) {
		var box = $('#fc-toasts');
		if (!box) { return; }
		type = type || 'success';
		var el = document.createElement('div');
		el.className = 'fc-toast fc-toast--' + type;
		el.setAttribute('role', type === 'error' ? 'alert' : 'status');
		el.innerHTML = '<span class="fc-toast__icon">' + ICONS[type] + '</span>' +
			'<span class="fc-toast__text"></span>' +
			'<button type="button" class="fc-toast__close" aria-label="Tutup notifikasi">&times;</button>';
		el.querySelector('.fc-toast__text').textContent = message;
		box.appendChild(el);

		var closed = false;
		function close() {
			if (closed) { return; }
			closed = true;
			el.classList.add('is-leaving');
			setTimeout(function () { el.remove(); }, 260);
		}
		el.querySelector('.fc-toast__close').addEventListener('click', close);
		setTimeout(close, ms || (type === 'error' ? 7000 : 5500));
	}
	window.fcToast = toast;

	/* ---------- Navigasi mobile & pencarian header ---------- */
	var nav = $('#primary-nav');
	var navBtn = $('.nav-toggle');
	var searchPanel = $('#header-search');
	var searchBtn = $('.search-toggle');

	function setNav(open) {
		if (!nav || !navBtn) { return; }
		nav.classList.toggle('is-open', open);
		navBtn.setAttribute('aria-expanded', String(open));
		navBtn.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
	}
	function setSearch(open) {
		if (!searchPanel || !searchBtn) { return; }
		searchPanel.hidden = !open;
		searchBtn.setAttribute('aria-expanded', String(open));
		if (open) { $('input', searchPanel).focus(); }
	}
	if (navBtn) {
		navBtn.addEventListener('click', function () {
			setNav(!nav.classList.contains('is-open'));
			setSearch(false);
		});
	}
	if (searchBtn) {
		searchBtn.addEventListener('click', function () {
			setSearch(searchPanel.hidden);
			setNav(false);
		});
	}
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') { setNav(false); setSearch(false); }
	});
	document.addEventListener('click', function (e) {
		if (!e.target.closest('.site-header')) { setNav(false); setSearch(false); }
	});

	/* ---------- Filter: kirim otomatis saat pilihan berubah ---------- */
	$$('select[data-autosubmit]').forEach(function (sel) {
		sel.addEventListener('change', function () { sel.form.submit(); });
	});

	/* ---------- Kartu muncul bertahap saat discroll ---------- */
	var cards = $$('.fc-grid .fc-card');
	if (cards.length) {
		if (!('IntersectionObserver' in window) || reduceMotion) {
			cards.forEach(function (c) { c.classList.add('is-in'); });
		} else {
			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (en) {
					if (en.isIntersecting) {
						en.target.classList.add('is-in');
						io.unobserve(en.target);
					}
				});
			}, { rootMargin: '0px 0px -8% 0px' });
			cards.forEach(function (c, i) {
				c.style.transitionDelay = ((i % 3) * 70) + 'ms';
				io.observe(c);
			});
		}
	}

	/* ---------- Halaman detail: tab aktif mengikuti scroll ---------- */
	var tabs = $$('.fc-tabs a[data-tab]');
	var sections = $$('[data-section]');
	if (tabs.length && sections.length) {
		var ticking = false;
		var setActive = function () {
			var line = (parseInt(getComputedStyle(document.documentElement).scrollPaddingTop, 10) || 0) + 140;
			var current = sections[0].id;
			sections.forEach(function (s) {
				if (s.getBoundingClientRect().top <= line) { current = s.id; }
			});
			if (window.innerHeight + window.scrollY >= document.body.scrollHeight - 4) {
				current = sections[sections.length - 1].id;
			}
			tabs.forEach(function (t) {
				var on = t.getAttribute('data-tab') === current;
				t.classList.toggle('is-active', on);
				if (on) { t.setAttribute('aria-current', 'true'); } else { t.removeAttribute('aria-current'); }
			});
			ticking = false;
		};
		window.addEventListener('scroll', function () {
			if (!ticking) { ticking = true; requestAnimationFrame(setActive); }
		}, { passive: true });
		setActive();
	}

	/* ---------- Akordeon modul ---------- */
	$$('.fc-acc__head').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var acc = btn.closest('.fc-acc');
			var open = !acc.classList.contains('is-open');
			acc.classList.toggle('is-open', open);
			btn.setAttribute('aria-expanded', String(open));
		});
	});

	/* ---------- Validasi form ---------- */
	function fieldWrap(el) { return el.closest('.fc-field'); }

	function setError(wrap, message) {
		if (!wrap) { return; }
		var err = $('.fc-error', wrap);
		wrap.classList.toggle('has-error', !!message);
		wrap.classList.toggle('is-valid', !message && wrap.dataset.touched === '1');
		if (err) { err.textContent = message || ''; }
		$$('input, textarea', wrap).forEach(function (i) {
			if (message) { i.setAttribute('aria-invalid', 'true'); } else { i.removeAttribute('aria-invalid'); }
		});
	}

	/** Mengembalikan pesan error, atau '' jika valid. */
	function check(wrap) {
		var inputs = $$('[data-rules]', wrap);
		if (!inputs.length) { return ''; }
		var rules = (inputs[0].getAttribute('data-rules') || '').split(',');
		var isRadio = inputs[0].type === 'radio';
		var value = isRadio
			? (inputs.filter(function (i) { return i.checked; })[0] || { value: '' }).value
			: inputs[0].value.trim();

		if (!value) {
			return rules.indexOf('required') > -1 ? (isRadio ? 'Pilih salah satu metode pelatihan.' : T.required) : '';
		}
		if (rules.indexOf('email') > -1 && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) { return T.email; }
		if (rules.indexOf('phone') > -1 && !/^[0-9+\-\s()]{8,20}$/.test(value)) { return T.phone; }
		if (rules.indexOf('number') > -1 && !/^[1-9][0-9]*$/.test(value)) { return T.number; }
		return '';
	}

	function validate(scope) {
		var firstBad = null;
		$$('.fc-field', scope).forEach(function (wrap) {
			if (!$('[data-rules]', wrap)) { return; }
			wrap.dataset.touched = '1';
			var msg = check(wrap);
			setError(wrap, msg);
			if (msg && !firstBad) { firstBad = $('input, textarea', wrap); }
		});
		if (firstBad) { firstBad.focus(); }
		return !firstBad;
	}

	// Validasi saat kolom ditinggalkan, dan perbarui langsung bila sudah ditandai salah.
	document.addEventListener('focusout', function (e) {
		var wrap = e.target.closest && e.target.closest('.fc-field');
		if (!wrap || !wrap.closest('[data-fc-form]') || !$('[data-rules]', wrap)) { return; }
		if (e.target.value === '' && !wrap.classList.contains('has-error') && wrap.dataset.touched !== '1') { return; }
		wrap.dataset.touched = '1';
		setError(wrap, check(wrap));
	});
	document.addEventListener('input', function (e) {
		var wrap = e.target.closest && e.target.closest('.fc-field');
		if (wrap && wrap.classList.contains('has-error')) { setError(wrap, check(wrap)); }
	});
	document.addEventListener('change', function (e) {
		if (e.target.type === 'radio') {
			var wrap = fieldWrap(e.target);
			wrap.dataset.touched = '1';
			setError(wrap, check(wrap));
		}
	});

	/* ---------- Kirim form lewat AJAX ---------- */
	function send(form, button) {
		var data = new FormData(form);
		data.append('nonce', window.fcData.nonce);

		button.disabled = true;
		button.classList.add('is-loading');
		var label = $('.btn__label', button);
		var oldText = label ? label.textContent : '';
		if (label) { label.textContent = T.sending || 'Mengirim…'; }

		return fetch(window.fcData.ajaxUrl, { method: 'POST', body: data, credentials: 'same-origin' })
			.then(function (res) {
				return res.json().catch(function () { return { success: false, data: {} }; });
			})
			.catch(function () {
				return { success: false, data: { message: T.netError } };
			})
			.then(function (json) {
				button.disabled = false;
				button.classList.remove('is-loading');
				if (label) { label.textContent = oldText; }
				return json;
			});
	}

	function showServerErrors(form, data) {
		var first = null;
		var fields = (data && data.fields) || {};
		Object.keys(fields).forEach(function (name) {
			var el = form.elements[name];
			var wrap = el && fieldWrap(el.length ? el[0] : el);
			if (wrap) { wrap.dataset.touched = '1'; setError(wrap, fields[name]); if (!first) { first = wrap; } }
		});
		return first;
	}

	$$('[data-fc-form]').forEach(function (form) {
		var isWizard = form.hasAttribute('data-wizard');
		var submitBtn = $('[type="submit"]', form);

		if (!isWizard) {
			form.addEventListener('submit', function (e) {
				e.preventDefault();
				if (!validate(form)) { toast(T.invalid, 'error'); return; }
				send(form, submitBtn).then(function (json) {
					if (json && json.success) {
						toast(json.data.message, 'success');
						form.reset();
						$$('.fc-field', form).forEach(function (w) { delete w.dataset.touched; setError(w, ''); w.classList.remove('is-valid'); });
					} else {
						showServerErrors(form, json && json.data);
						toast((json && json.data && json.data.message) || T.netError, 'error');
					}
				});
			});
			return;
		}

		/* ----- Wizard 3 langkah ----- */
		var steps = $$('.fc-step', form);
		var bars = $$('.fc-progress__bar');
		var progress = $('.fc-progress');
		var count = $('#fc-step-count');
		var name = $('#fc-step-name');
		var prev = $('[data-prev]', form);
		var next = $('[data-next]', form);
		var success = $('.fc-success');
		var heading = $('.fc-wizard__heading');
		var current = 0;

		function show(i, focus) {
			current = i;
			steps.forEach(function (s, idx) {
				var on = idx === i;
				s.hidden = !on;
				s.classList.toggle('is-active', on);
			});
			bars.forEach(function (b, idx) { b.classList.toggle('is-done', idx <= i); });
			progress.setAttribute('aria-valuenow', String(i + 1));
			count.textContent = 'Langkah ' + (i + 1) + ' dari ' + steps.length;
			name.textContent = steps[i].getAttribute('data-title');
			prev.hidden = i === 0;
			next.hidden = i === steps.length - 1;
			submitBtn.hidden = i !== steps.length - 1;
			if (focus) {
				var f = $('input:not([type="hidden"]), textarea', steps[i]);
				if (f && f.type !== 'radio') { f.focus({ preventScroll: true }); }
			}
		}

		function goNext() {
			if (!validate(steps[current])) { return; }
			if (current < steps.length - 1) { show(current + 1, true); }
		}

		next.addEventListener('click', goNext);
		prev.addEventListener('click', function () { if (current > 0) { show(current - 1, true); } });

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (current < steps.length - 1) { goNext(); return; } // Enter di langkah awal = lanjut
			if (!validate(steps[current])) { toast(T.invalid, 'error'); return; }

			send(form, submitBtn).then(function (json) {
				if (json && json.success) {
					form.hidden = true;
					progress.hidden = true;
					$('.fc-progress__labels').hidden = true;
					heading.hidden = true;
					$('[data-success-text]', success).textContent = json.data.message;
					success.hidden = false;
					success.focus();
					toast(json.data.message, 'success');
					return;
				}
				// Server menolak: kembali ke langkah pertama yang bermasalah.
				var firstWrap = showServerErrors(form, json && json.data);
				if (firstWrap) {
					var stepEl = firstWrap.closest('.fc-step');
					show(steps.indexOf(stepEl), false);
					var f = $('input, textarea', firstWrap);
					if (f) { f.focus(); }
				}
				toast((json && json.data && json.data.message) || T.netError, 'error');
			});
		});

		show(0, false);
	});

	document.addEventListener('DOMContentLoaded', () => {
		const scrollBtn = document.querySelector('.fc-hero__scroll');
		if (!scrollBtn) return;

		const downIcon = scrollBtn.querySelector('.is-down');
		const upIcon = scrollBtn.querySelector('.is-up');
		const scrollThreshold = 100;

		const updateScrollIcon = () => {
			const isScrolled = window.scrollY > scrollThreshold;

			if (downIcon) downIcon.style.display = isScrolled ? 'none' : '';
			if (upIcon) upIcon.style.display = isScrolled ? '' : 'none';

			if (isScrolled) {
				scrollBtn.setAttribute('href', '#top');
				scrollBtn.setAttribute('aria-label', 'Kembali ke atas');
			} else {
				scrollBtn.setAttribute('href', '#fc-filter');
				scrollBtn.setAttribute('aria-label', 'Lanjut ke pencarian pelatihan');
			}
		};

		window.addEventListener('scroll', updateScrollIcon, {
			passive: true
		});
		updateScrollIcon();

		const slides = document.querySelectorAll('.fc-hero .slide');
		const totalSlides = slides.length;
		let currentSlide = 0;

		if (totalSlides <= 1) return;

		const showSlide = (index) => {
			currentSlide = index;
			slides.forEach((slide, i) => {
				slide.style.opacity = i === currentSlide ? '1' : '0';
				slide.style.zIndex = i === currentSlide ? '10' : '0';
			});
		};

		const nextSlide = () => {
			currentSlide = (currentSlide + 1) % totalSlides;
			showSlide(currentSlide);
		};

		setInterval(nextSlide, 5000);
	});

	const headerBg = document.querySelector('.site-header__bg');
	if (headerBg) {
		const updateHeaderProgress = () => {
			const scrollTop = window.scrollY || document.documentElement.scrollTop;
			const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
			const progress = docHeight > 0 ? scrollTop / docHeight : 0;
			headerBg.style.transform = `scaleX(${progress})`;
		};
		window.addEventListener('scroll', updateHeaderProgress);
		window.addEventListener('resize', updateHeaderProgress);
		updateHeaderProgress();
	}

})();
