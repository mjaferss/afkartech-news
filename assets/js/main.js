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
			if (e.key === 'Escape' && more.classList.contains('is-open')) {
				more.classList.remove('is-open');
				btn.setAttribute('aria-expanded', 'false');
				btn.focus();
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
			toggle.setAttribute('aria-pressed', next === 'dark' ? 'true' : 'false');
			try { localStorage.setItem('afn-theme', next); } catch (e) {}
		});
	}

	// تبويبات مكتوبة/مقروءة.
	document.querySelectorAll('[data-afn-tab]').forEach(function (tab) {
		tab.addEventListener('click', function () {
			var wrap = tab.closest('.afn-panel');
			wrap.querySelectorAll('[data-afn-tab]').forEach(function (t) { t.classList.remove('is-active'); t.setAttribute('aria-selected', 'false'); });
			tab.classList.add('is-active'); tab.setAttribute('aria-selected', 'true');
			wrap.querySelectorAll('[data-afn-panel]').forEach(function (panel) {
				panel.hidden = panel.getAttribute('data-afn-panel') !== tab.getAttribute('data-afn-tab');
			});
		});
	});

	// تكرار شريط الأخبار لحركة متصلة.
	var track = document.querySelector('.afn-ticker-track');
	if (track && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		Array.prototype.slice.call(track.children).forEach(function (child) {
			var copy = child.cloneNode(true);
			copy.setAttribute('aria-hidden', 'true');
			if (copy.tagName === 'A') { copy.setAttribute('tabindex', '-1'); }
			track.appendChild(copy);
		});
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

/* تنقل الأكثر قراءة في نفس المكان دون إعادة تحميل */
(function () {
	'use strict';
	function init(wrap) {
		var pages = Array.prototype.slice.call(wrap.querySelectorAll('[data-afn-page]'));
		if (!pages.length) { return; }
		var btns = Array.prototype.slice.call(wrap.querySelectorAll('[data-afn-goto]'));
		var prev = wrap.querySelector('[data-afn-prev]');
		var next = wrap.querySelector('[data-afn-next]');
		var current = 1;
		function show(n) {
			current = Math.max(1, Math.min(pages.length, parseInt(n, 10) || 1));
			pages.forEach(function (page) {
				var active = parseInt(page.getAttribute('data-afn-page'), 10) === current;
				page.hidden = !active;
				page.style.display = active ? '' : 'none';
				page.setAttribute('aria-hidden', active ? 'false' : 'true');
			});
			btns.forEach(function (b) {
				var active = parseInt(b.getAttribute('data-afn-goto'), 10) === current;
				b.classList.toggle('is-active', active);
				b.setAttribute('aria-current', active ? 'page' : 'false');
			});
			if (prev) { prev.disabled = current === 1; }
			if (next) { next.disabled = current === pages.length; }
			wrap.setAttribute('data-afn-current-page', String(current));
		}
		wrap.addEventListener('click', function (event) {
			var gotoBtn = event.target.closest('[data-afn-goto]');
			if (gotoBtn && wrap.contains(gotoBtn)) { event.preventDefault(); show(gotoBtn.getAttribute('data-afn-goto')); return; }
			if (event.target.closest('[data-afn-prev]')) { event.preventDefault(); show(current - 1); return; }
			if (event.target.closest('[data-afn-next]')) { event.preventDefault(); show(current + 1); }
		});
		show(1);
	}
	function boot() { document.querySelectorAll('[data-afn-mostread]').forEach(init); }
	if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', boot); } else { boot(); }
})();
