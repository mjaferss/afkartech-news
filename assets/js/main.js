/* AfkarTech News: المزيد، ليلي/نهاري، تبويبات، أنيميشن ظهور */
(function () {
	'use strict';

	// قائمة المزيد للأقسام والفرعية.
	var more = document.querySelector('.afn-more');
	if (more) {
		var btn = more.querySelector('.afn-more-btn');
		btn.addEventListener('click', function (e) {
			e.stopPropagation();
			var open = more.classList.toggle('is-open');
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		document.addEventListener('click', function (e) {
			if (!more.contains(e.target)) {
				more.classList.remove('is-open');
				btn.setAttribute('aria-expanded', 'false');
			}
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') {
				more.classList.remove('is-open');
				btn.setAttribute('aria-expanded', 'false');
			}
		});
	}

	// قائمة الجوال.
	var burger = document.querySelector('.afn-burger');
	var navbar = document.querySelector('.afn-navbar');
	if (burger && navbar) {
		burger.addEventListener('click', function () {
			var open = navbar.classList.toggle('is-open');
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	// الوضع الليلي والنهاري.
	var toggle = document.querySelector('.afn-theme-toggle');
	if (toggle) {
		toggle.addEventListener('click', function () {
			var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
			document.documentElement.setAttribute('data-theme', next);
			try { localStorage.setItem('afn-theme', next); } catch (e) {}
		});
	}

	// تبويبات مكتوبة/مقروءة.
	document.querySelectorAll('[data-afn-tab]').forEach(function (tab) {
		tab.addEventListener('click', function () {
			var wrap = tab.closest('.afn-panel');
			wrap.querySelectorAll('[data-afn-tab]').forEach(function (t) { t.classList.remove('is-active'); });
			tab.classList.add('is-active');
			wrap.querySelectorAll('[data-afn-panel]').forEach(function (panel) {
				panel.hidden = panel.getAttribute('data-afn-panel') !== tab.getAttribute('data-afn-tab');
			});
		});
	});

	// تكرار شريط الأخبار لحركة متصلة.
	var track = document.querySelector('.afn-ticker-track');
	if (track) {
		track.innerHTML += track.innerHTML;
	}

	// أنيميشن ظهور البطاقات عند التمرير.
	var items = document.querySelectorAll('.afn-reveal');
	if ('IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					io.unobserve(entry.target);
				}
			});
		}, { threshold: 0.08 });
		items.forEach(function (item) { io.observe(item); });
	} else {
		items.forEach(function (item) { item.classList.add('is-visible'); });
	}
})();

/* تقدم القراءة وزر العودة للأعلى (Pro) */
(function () {
	'use strict';
	var bar = document.querySelector('.afn-progress span');
	var top = document.querySelector('.afn-to-top');
	if (!bar && !top) { return; }
	function onScroll() {
		var max = document.documentElement.scrollHeight - window.innerHeight;
		if (bar) { bar.style.width = (max > 0 ? Math.min(100, window.scrollY / max * 100) : 0) + '%'; }
		if (top) { top.classList.toggle('is-visible', window.scrollY > 600); }
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();
	if (top) {
		top.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
		});
	}
})();
