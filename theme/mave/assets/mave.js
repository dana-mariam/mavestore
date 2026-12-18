/* MAVE theme: small behaviours the design needs (no frameworks). */
(function () {
	var $ = function (s, r) { return (r || document).querySelector(s); };
	var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

	// Sections fade in as they scroll into view (same as the design)
	var sections = $$('.reveal-section');
	if ('IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
			});
		}, { threshold: 0.12 });
		sections.forEach(function (s) { io.observe(s); });
	} else {
		sections.forEach(function (s) { s.classList.add('is-visible'); });
	}

	// Mobile menu
	var menu = $('#mave-menu'), openBtn = $('.mave-menu-open');
	function setMenu(open) {
		if (!menu) return;
		menu.classList.toggle('is-open', open);
		if (openBtn) openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
		document.documentElement.style.overflow = open ? 'hidden' : '';
		if (open) { var c = $('.mave-menu-close'); if (c) c.focus(); } else if (openBtn) { openBtn.focus(); }
	}
	if (openBtn) openBtn.addEventListener('click', function () { setMenu(true); });
	$$('.mave-menu-close').forEach(function (b) { b.addEventListener('click', function () { setMenu(false); }); });
	if (menu) menu.addEventListener('click', function (e) { if (e.target === menu) setMenu(false); });

	// Search bar under the header
	var search = $('#mave-search'), searchBtn = $('.mave-search-open');
	if (searchBtn && search) {
		searchBtn.addEventListener('click', function () {
			var open = !search.classList.contains('is-open');
			search.classList.toggle('is-open', open);
			searchBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (open) $('input[type=search]', search).focus();
		});
	}

	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') return;
		if (menu && menu.classList.contains('is-open')) setMenu(false);
		if (search && search.classList.contains('is-open')) { search.classList.remove('is-open'); searchBtn.focus(); }
		$$('.mave-dropdown[open]').forEach(function (d) { d.removeAttribute('open'); });
	});
	// Close the categories dropdown when clicking elsewhere
	document.addEventListener('click', function (e) {
		$$('.mave-dropdown[open]').forEach(function (d) { if (!d.contains(e.target)) d.removeAttribute('open'); });
	});

	// Product gallery thumbnails
	var main = $('.mave-main-image');
	$$('.mave-thumb').forEach(function (t) {
		t.addEventListener('click', function () {
			if (main) main.src = t.getAttribute('data-full');
			$$('.mave-thumb').forEach(function (o) {
				var on = o === t;
				o.classList.toggle('border-champagne', on);
				o.classList.toggle('border-transparent', !on);
				o.setAttribute('aria-pressed', on ? 'true' : 'false');
			});
		});
	});

	// − / + buttons around WooCommerce quantity inputs (product page and cart)
	function addQtyButtons(root) {
		$$('.quantity', root).forEach(function (q) {
			var input = $('input.qty', q);
			if (!input || input.type === 'hidden' || q.querySelector('.mave-qty-btn')) return;
			function step(dir) {
				var v = parseFloat(input.value) || 0, st = parseFloat(input.step) || 1;
				var min = input.min === '' ? 0 : parseFloat(input.min), max = input.max === '' ? Infinity : parseFloat(input.max);
				input.value = Math.min(max, Math.max(min, v + dir * st));
				input.dispatchEvent(new Event('change', { bubbles: true }));
			}
			var minus = document.createElement('button'), plus = document.createElement('button');
			minus.type = plus.type = 'button';
			minus.className = plus.className = 'mave-qty-btn';
			minus.setAttribute('aria-label', 'إنقاص الكمية'); minus.textContent = '−';
			plus.setAttribute('aria-label', 'زيادة الكمية'); plus.textContent = '+';
			minus.addEventListener('click', function () { step(-1); });
			plus.addEventListener('click', function () { step(1); });
			q.insertBefore(minus, input);
			q.appendChild(plus);
		});
	}
	addQtyButtons($('.mave-buy'));
	addQtyButtons($('.mave-wc'));
	if (window.jQuery) {
		// the cart table is redrawn after updates
		window.jQuery(document.body).on('updated_wc_div', function () { addQtyButtons($('.mave-wc')); });
	}
})();
