/* Tech Store — scripts du thème (sans dépendance). */
(function () {
	'use strict';
	var TS = window.TechStore || { i18n: {} };
	var $ = function (s, r) { return (r || document).querySelector(s); };
	var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

	/* Toast */
	var toastEl = $('.toast'), toastT;
	function toast(msg) {
		if (!toastEl) return;
		toastEl.textContent = msg;
		toastEl.classList.add('show');
		clearTimeout(toastT);
		toastT = setTimeout(function () { toastEl.classList.remove('show'); }, 2200);
	}

	/* Menu mobile */
	var burger = $('.burger'), nav = $('#site-nav');
	if (burger && nav) {
		burger.addEventListener('click', function () {
			var open = nav.classList.toggle('open');
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	/* Méga-menu des catégories */
	var mw = $('.mega-wrap');
	if (mw) {
		var cb = $('.cat-btn', mw);
		cb.addEventListener('click', function (e) {
			e.stopPropagation();
			var open = mw.classList.toggle('open');
			cb.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		document.addEventListener('click', function (e) {
			if (!mw.contains(e.target)) { mw.classList.remove('open'); cb.setAttribute('aria-expanded', 'false'); }
		});
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape') mw.classList.remove('open'); });
		$$('.mega-l > li', mw).forEach(function (li) {
			li.addEventListener('mouseenter', function () {
				if (window.matchMedia('(max-width: 860px)').matches) return;
				$$('.mega-l > li', mw).forEach(function (x) { x.classList.toggle('on', x === li); });
			});
		});
	}

	/* Rangées défilantes (produits, catégories, marques) */
	$$('[data-rail]').forEach(function (rail) {
		var track = $('.rail-track', rail);
		if (!track) return;
		function upd() {
			var max = track.scrollWidth - track.clientWidth - 2;
			rail.classList.toggle('at-start', track.scrollLeft <= 2);
			rail.classList.toggle('at-end', track.scrollLeft >= max);
			rail.classList.toggle('no-scroll', max <= 0);
		}
		$$('.rail-btn', rail).forEach(function (b) {
			b.addEventListener('click', function () {
				track.scrollBy({ left: Number(b.dataset.dir) * track.clientWidth * 0.9, behavior: 'smooth' });
			});
		});
		track.addEventListener('scroll', upd, { passive: true });
		window.addEventListener('resize', upd);
		upd();
	});

	/* Boutique : affichage grille / liste */
	var VKEY = 'techstore-view', plist = $('.shop-main ul.products');
	if (plist) {
		var saved = null;
		try { saved = localStorage.getItem(VKEY); } catch (e) {}
		var view = saved || (window.matchMedia('(min-width: 1081px)').matches ? 'list' : 'grid');
		var setView = function (v) {
			plist.classList.toggle('as-list', v === 'list');
			$$('[data-view]').forEach(function (b) { b.classList.toggle('on', b.dataset.view === v); b.setAttribute('aria-pressed', b.dataset.view === v ? 'true' : 'false'); });
		};
		setView(view);
		$$('[data-view]').forEach(function (b) {
			b.addEventListener('click', function () {
				setView(b.dataset.view);
				try { localStorage.setItem(VKEY, b.dataset.view); } catch (e) {}
			});
		});
	}

	/* Page produit : partager, aller aux onglets */
	document.addEventListener('click', function (e) {
		var sh = e.target.closest('[data-share]');
		if (sh) {
			e.preventDefault();
			if (navigator.share) { navigator.share({ title: sh.dataset.title, url: sh.dataset.share }).catch(function () {}); }
			else if (navigator.clipboard) { navigator.clipboard.writeText(sh.dataset.share).then(function () { toast(TS.i18n.copied || 'Lien copié'); }); }
			return;
		}
		var gt = e.target.closest('[data-goto-tabs]');
		if (gt) {
			var tabs = $('.woocommerce-tabs');
			if (tabs) {
				e.preventDefault();
				var t = $('.woocommerce-tabs .additional_information_tab a') || $('.woocommerce-tabs .description_tab a');
				if (t) t.click();
				tabs.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
		}
	});

	/* Filtres boutique (mobile) */
	var ft = $('.filter-toggle'), side = $('#shop-side');
	if (ft && side) {
		ft.addEventListener('click', function () {
			var open = side.classList.toggle('open');
			ft.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	/* Accordéon des catégories */
	document.addEventListener('click', function (e) {
		var b = e.target.closest('[data-acc]');
		if (!b) return;
		var acc = b.closest('.acc');
		var open = acc.classList.toggle('open');
		b.textContent = open ? '−' : '+';
		b.setAttribute('aria-expanded', open ? 'true' : 'false');
	});

	/* Slider de l'accueil (défilement natif) */
	$$('[data-hero]').forEach(function (hero) {
		var track = $('.slides', hero), dots = $$('[data-slide]', hero), i = 0, n = $$('.slide', hero).length, timer;
		if (n < 2) return;
		function go(k) { i = (k + n) % n; track.scrollTo({ left: track.clientWidth * i, behavior: 'smooth' }); }
		track.addEventListener('scroll', function () {
			i = Math.round(track.scrollLeft / track.clientWidth);
			dots.forEach(function (d, k) { d.classList.toggle('on', k === i); });
		}, { passive: true });
		$$('[data-step]', hero).forEach(function (b) { b.addEventListener('click', function () { go(i + Number(b.dataset.step)); restart(); }); });
		dots.forEach(function (d) { d.addEventListener('click', function () { go(Number(d.dataset.slide)); restart(); }); });
		track.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowRight') { go(i + 1); restart(); }
			if (e.key === 'ArrowLeft') { go(i - 1); restart(); }
		});
		function restart() {
			clearInterval(timer);
			if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(function () { go(i + 1); }, 6000);
		}
		hero.addEventListener('mouseenter', function () { clearInterval(timer); });
		hero.addEventListener('mouseleave', restart);
		restart();
	});

	/* Onglets « Nos produits » */
	$$('[data-tabs]').forEach(function (box) {
		var tabs = $$('[data-tab]', box), panels = $$('[data-panel]', box);
		tabs.forEach(function (t) {
			t.addEventListener('click', function () {
				tabs.forEach(function (x) { var on = x === t; x.classList.toggle('on', on); x.setAttribute('aria-selected', on ? 'true' : 'false'); });
				panels.forEach(function (p) { p.hidden = p.dataset.panel !== t.dataset.tab; });
			});
		});
	});

	/* Compte à rebours (fin de promo, sinon minuit) */
	$$('.timer').forEach(function (el) {
		var L = TS.i18n;
		function end() {
			var d = Number(el.dataset.end);
			if (d && d > Date.now()) return d;
			var m = new Date(); m.setHours(24, 0, 0, 0); return m.getTime();
		}
		function tick() {
			var s = Math.max(0, Math.floor((end() - Date.now()) / 1000));
			var parts = [[Math.floor(s / 86400), L.days || 'Jours'], [Math.floor(s % 86400 / 3600), L.hours || 'Heures'], [Math.floor(s % 3600 / 60), L.min || 'Min'], [s % 60, L.sec || 'Sec']];
			if (!parts[0][0]) parts.shift();
			el.innerHTML = parts.map(function (p) { return '<div><b>' + String(p[0]).padStart(2, '0') + '</b><small>' + p[1] + '</small></div>'; }).join('');
		}
		tick(); setInterval(tick, 1000);
	});

	/* Quantité : boutons − / + autour des champs WooCommerce */
	function addQtyButtons(root) {
		$$('.quantity input.qty:not([type=hidden])', root).forEach(function (inp) {
			if (inp.dataset.tsQty) return;
			inp.dataset.tsQty = '1';
			var wrap = inp.parentElement;
			wrap.classList.add('ts-qty');
			['-', '+'].forEach(function (sign) {
				var b = document.createElement('button');
				b.type = 'button'; b.className = 'q-btn'; b.textContent = sign === '-' ? '−' : '+';
				b.setAttribute('aria-label', sign === '-' ? 'Moins' : 'Plus');
				b.addEventListener('click', function () {
					var step = Number(inp.step) || 1, min = inp.min !== '' ? Number(inp.min) : 1, max = inp.max !== '' ? Number(inp.max) : Infinity;
					var v = (Number(inp.value) || 0) + (sign === '-' ? -step : step);
					inp.value = Math.min(max, Math.max(min, v));
					inp.dispatchEvent(new Event('change', { bubbles: true }));
					var upd = $('button[name="update_cart"]'); if (upd) upd.disabled = false;
				});
				sign === '-' ? wrap.insertBefore(b, inp) : wrap.appendChild(b);
			});
		});
	}
	addQtyButtons(document);
	if (window.jQuery) {
		window.jQuery(document.body).on('updated_cart_totals updated_wc_div', function () { addQtyButtons(document); });
		window.jQuery(document.body).on('added_to_cart', function () { toast(TS.i18n.added || 'Ajouté au panier'); });
	}

	/* Favoris (stockés dans le navigateur) */
	var KEY = 'techstore-wishlist';
	function getWish() { try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { return []; } }
	function setWish(a) { try { localStorage.setItem(KEY, JSON.stringify(a)); } catch (e) {} paintWish(); }
	function paintWish() {
		var w = getWish();
		$$('.wish-count').forEach(function (c) { c.textContent = w.length ? w.length : ''; });
		$$('[data-wish]').forEach(function (b) {
			var on = w.indexOf(Number(b.dataset.wish)) > -1;
			b.classList.toggle('on', on);
			b.setAttribute('aria-pressed', on ? 'true' : 'false');
			var label = $('span', b);
			if (label) label.textContent = on ? 'Dans vos favoris' : 'Ajouter aux favoris';
		});
	}
	document.addEventListener('click', function (e) {
		var b = e.target.closest('[data-wish]');
		if (!b) return;
		e.preventDefault();
		var id = Number(b.dataset.wish), w = getWish(), at = w.indexOf(id);
		if (at > -1) { w.splice(at, 1); toast(TS.i18n.wishRemove || 'Retiré des favoris'); }
		else { w.push(id); toast(TS.i18n.wishAdd || 'Ajouté aux favoris'); }
		setWish(w);
		var list = $('[data-wishlist]');
		if (list) loadWishlist(list);
	});
	function loadWishlist(box) {
		var ids = getWish().join(',');
		fetch(TS.ajax + '?action=ts_wishlist&ids=' + encodeURIComponent(ids), { credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (r) { if (r && r.success) { box.innerHTML = r.data.html; paintWish(); } });
	}
	var wl = $('[data-wishlist]');
	if (wl) loadWishlist(wl);
	paintWish();
})();
