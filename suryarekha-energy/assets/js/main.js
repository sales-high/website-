(function () {
	'use strict';
	var root = document.documentElement;

	// Theme: stored choice, else system preference.
	function applyTheme(t) {
		root.setAttribute('data-theme', t);
		try { localStorage.setItem('surya-theme', t); } catch (e) {}
	}
	var stored = null;
	try { stored = localStorage.getItem('surya-theme'); } catch (e) {}
	if (!stored && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
		root.setAttribute('data-theme', 'dark');
	}
	var tt = document.querySelector('[data-theme-toggle]');
	if (tt) {
		tt.addEventListener('click', function () {
			applyTheme(root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
		});
	}

	// Mobile nav.
	var nt = document.querySelector('[data-nav-toggle]');
	var nav = document.getElementById('primary-nav');
	if (nt && nav) {
		nt.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			nt.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	// Solar calculator (indicative).
	var cfg = window.SURYA || { tariff: 8, yield: 1450, cost: 55000, subsidy: true };
	var inr = function (n) { return '₹' + Math.round(n).toLocaleString('en-IN'); };
	function residentialSubsidy(kw) {
		// Indicative PM Surya Ghar style subsidy: 30,000/kW for first 2 kW, 18,000 for the 3rd kW, capped at 78,000.
		var k = Math.min(kw, 3), s = 0;
		s += Math.min(k, 2) * 30000;
		if (k > 2) { s += (k - 2) * 18000; }
		return s;
	}
	document.querySelectorAll('[data-calc]').forEach(function (el) {
		var bill = el.querySelector('[data-calc-bill]');
		var out = el.querySelector('[data-calc-bill-out]');
		var type = el.querySelector('[data-calc-type]');
		var o = function (k) { return el.querySelector('[data-out="' + k + '"]'); };
		function run() {
			var b = +bill.value;
			out.textContent = inr(b);
			var units = b / cfg.tariff;                 // kWh per month
			var kw = Math.max(1, Math.round((units * 12 / cfg.yield) * 2) / 2);
			var saving = kw * cfg.yield * cfg.tariff;   // rupees per year
			var gross = kw * cfg.cost;
			var sub = (cfg.subsidy && type.value === 'home') ? residentialSubsidy(kw) : 0;
			var net = Math.max(gross - sub, 0);
			o('kw').textContent = kw.toFixed(1);
			o('saving').textContent = inr(saving);
			o('payback').textContent = (net / saving).toFixed(1);
			o('cost').textContent = inr(net);
		}
		bill.addEventListener('input', run);
		type.addEventListener('change', run);
		run();
	});
})();
