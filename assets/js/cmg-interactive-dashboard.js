/**
 * CMGalaxy Interactive Overall Dashboard ([cmg_interactive_dashboard])
 * - Live channel switching & GSAP KPI counters
 * - Interactive Platform Comparison, Attribution Gap Orders/Revenue, Top 10 Products
 * - Integrated Ads & Creatives studio inside the same dashboard
 * - Auto Demo & Product Tour spotlighting inside the dashboard + Scroll-to-Fullscreen
 */
(function () {
	'use strict';

	var CHANNEL_DATA = {
		overall: {
			title: 'Overall Dashboard',
			spends: 815988.88,
			impressions: 130708848,
			clicks: 462243,
			ctr: 0.35,
			cpc: 1.77,
			cpm: 6.24,
			orders: 1854,
			ordersValue: 1352933.26
		},
		google: {
			title: 'Google Performance',
			spends: 246879.44,
			impressions: 11081600,
			clicks: 126800,
			ctr: 1.14,
			cpc: 22.28,
			cpm: 1.95,
			orders: 408,
			ordersValue: 1038098.41
		},
		meta: {
			title: 'Meta Performance',
			spends: 294120.50,
			impressions: 54210000,
			clicks: 198420,
			ctr: 0.37,
			cpc: 1.48,
			cpm: 5.42,
			orders: 842,
			ordersValue: 194210.00
		},
		linkedin: {
			title: 'Linkedin Performance',
			spends: 142310.00,
			impressions: 18420100,
			clicks: 64120,
			ctr: 0.35,
			cpc: 2.22,
			cpm: 7.72,
			orders: 214,
			ordersValue: 64120.00
		}
	};

	CHANNEL_DATA.funnel = CHANNEL_DATA.overall;
	CHANNEL_DATA.recs = CHANNEL_DATA.google;
	CHANNEL_DATA.icp = CHANNEL_DATA.meta;
	CHANNEL_DATA.dv360 = CHANNEL_DATA.linkedin;
	CHANNEL_DATA.amazon = CHANNEL_DATA.google;
	CHANNEL_DATA.x = CHANNEL_DATA.meta;
	CHANNEL_DATA.pinterest = CHANNEL_DATA.meta;
	CHANNEL_DATA.teads = CHANNEL_DATA.linkedin;
	CHANNEL_DATA.pretture = CHANNEL_DATA.google;

	var TOP_PRODUCTS = [
		{ name: 'Solitaire Ring', share: '17.70%', rev: '$110.00', orders: '2', color: '#4B7BF5', val: 17.7 },
		{ name: 'The Koko Runway', share: '15.20%', rev: '$94.50', orders: '3', color: '#4FD1EB', val: 15.2 },
		{ name: 'The Midi Gold', share: '13.40%', rev: '$83.20', orders: '2', color: '#8CE99A', val: 13.4 },
		{ name: 'Silver Siren', share: '12.10%', rev: '$75.00', orders: '1', color: '#69DB7C', val: 12.1 },
		{ name: 'The Scarlet Mini', share: '10.80%', rev: '$67.10', orders: '2', color: '#FDE047', val: 10.8 },
		{ name: 'Siren Black', share: '9.40%', rev: '$58.40', orders: '1', color: '#F59E0B', val: 9.4 },
		{ name: 'Leopard Temptress', share: '8.20%', rev: '$51.00', orders: '1', color: '#A855F7', val: 8.2 },
		{ name: 'OH V Furbie', share: '7.10%', rev: '$44.10', orders: '1', color: '#7C3AED', val: 7.1 },
		{ name: 'KOKO Alphabet', share: '6.10%', rev: '$37.90', orders: '1', color: '#C084FC', val: 6.1 }
	];

	function fmtMoney(v) {
		return '$' + Number(v).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
	}

	function fmtInt(v) {
		return Math.round(v).toLocaleString('en-US');
	}

	function initDashboard(root) {
		if (!root || root.dataset.cmgInit === '1') return;
		root.dataset.cmgInit = '1';

		var hasGsap = typeof window.gsap !== 'undefined';
		var state = { channel: 'overall', multiplier: 1 };
		var currentVals = Object.assign({}, CHANNEL_DATA.overall);

		var viewTitleEl = root.querySelector('[data-cmg-view-title]');
		var navBtns = root.querySelectorAll('[data-cmg-channel]');
		var filterSelects = root.querySelectorAll('[data-cmg-filter]');
		var searchBtn = root.querySelector('[data-cmg-search]');

		var analyticsView = root.querySelector('[data-cmg-view="analytics"]');
		var adsView = root.querySelector('[data-cmg-view="ads"]');
		var openAdsBtn = root.querySelector('[data-cmg-open-ads]');
		var backOverallBtn = root.querySelector('[data-cmg-back-overall]');
		var approveAllBtn = root.querySelector('[data-cmg-approve-all]');
		var reviewBadges = root.querySelectorAll('[data-sh-status="review"]');
		var approvedBadges = root.querySelectorAll('[data-sh-status="approved"]');

		var autoDemoBtn = root.querySelector('[data-cmg-auto-demo]');
		var demoLabelEl = root.querySelector('[data-cmg-demo-label]');
		var tourBtn = root.querySelector('[data-cmg-tour-btn]');

		var kpiEls = {
			spends: root.querySelector('[data-kpi="spends"]'),
			impressions: root.querySelector('[data-kpi="impressions"]'),
			clicks: root.querySelector('[data-kpi="clicks"]'),
			ctr: root.querySelector('[data-kpi="ctr"]'),
			cpc: root.querySelector('[data-kpi="cpc"]'),
			cpm: root.querySelector('[data-kpi="cpm"]'),
			orders: root.querySelector('[data-kpi="orders"]'),
			ordersValue: root.querySelector('[data-kpi="ordersValue"]')
		};

		function paintKpis(v) {
			if (kpiEls.spends) kpiEls.spends.textContent = fmtMoney(v.spends);
			if (kpiEls.impressions) kpiEls.impressions.textContent = fmtInt(v.impressions);
			if (kpiEls.clicks) kpiEls.clicks.textContent = fmtInt(v.clicks);
			if (kpiEls.ctr) kpiEls.ctr.textContent = Number(v.ctr).toFixed(2) + '%';
			if (kpiEls.cpc) kpiEls.cpc.textContent = fmtMoney(v.cpc);
			if (kpiEls.cpm) kpiEls.cpm.textContent = fmtMoney(v.cpm);
			if (kpiEls.orders) kpiEls.orders.textContent = fmtInt(v.orders);
			if (kpiEls.ordersValue) kpiEls.ordersValue.textContent = fmtMoney(v.ordersValue);
		}

		function showView(viewName) {
			if (!analyticsView || !adsView) return;
			if (viewName === 'ads') {
				analyticsView.classList.add('hidden');
				adsView.classList.remove('hidden');
				adsView.classList.add('flex');
			} else {
				adsView.classList.add('hidden');
				adsView.classList.remove('flex');
				analyticsView.classList.remove('hidden');
			}
		}

		function setApprovedState(isApproved, animatePop) {
			reviewBadges.forEach(function (el) { el.classList.toggle('hidden', isApproved); });
			approvedBadges.forEach(function (el, idx) {
				if (isApproved) {
					el.classList.remove('hidden');
					if (animatePop && hasGsap) {
						window.gsap.fromTo(el, { scale: 0.7, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.3, delay: idx * 0.08, ease: 'back.out(2)' });
					}
				} else {
					el.classList.add('hidden');
				}
			});
		}

		function setChannel(key, animate) {
			state.channel = key;

			navBtns.forEach(function (btn) {
				var active = btn.getAttribute('data-cmg-channel') === key;
				if (active) {
					btn.classList.add('bg-[#1D6BFF]', 'text-white', 'font-medium');
					btn.classList.remove('bg-transparent', 'text-[#475569]', 'hover:bg-slate-50');
				} else {
					btn.classList.remove('bg-[#1D6BFF]', 'text-white', 'font-medium');
					btn.classList.add('bg-transparent', 'text-[#475569]', 'hover:bg-slate-50');
				}
			});

			if (key === 'ads') {
				showView('ads');
				return;
			}

			showView('analytics');
			var base = CHANNEL_DATA[key] || CHANNEL_DATA.overall;
			if (viewTitleEl) viewTitleEl.textContent = base.title;

			var m = state.multiplier;
			var target = {
				spends: base.spends * m,
				impressions: base.impressions * m,
				clicks: base.clicks * m,
				ctr: base.ctr,
				cpc: base.cpc,
				cpm: base.cpm,
				orders: base.orders * m,
				ordersValue: base.ordersValue * m
			};

			if (animate && hasGsap) {
				var proxy = Object.assign({}, currentVals);
				window.gsap.to(proxy, {
					duration: 0.45,
					ease: 'power2.out',
					spends: target.spends,
					impressions: target.impressions,
					clicks: target.clicks,
					ctr: target.ctr,
					cpc: target.cpc,
					cpm: target.cpm,
					orders: target.orders,
					ordersValue: target.ordersValue,
					onUpdate: function () { paintKpis(proxy); },
					onComplete: function () { currentVals = target; paintKpis(target); }
				});
			} else {
				currentVals = target;
				paintKpis(target);
			}
		}

		navBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				stopAutoDemo();
				setChannel(btn.getAttribute('data-cmg-channel'), true);
			});
		});

		if (openAdsBtn) openAdsBtn.addEventListener('click', function () { stopAutoDemo(); setChannel('ads', true); });
		if (backOverallBtn) backOverallBtn.addEventListener('click', function () { stopAutoDemo(); setChannel('overall', true); });
		if (approveAllBtn) approveAllBtn.addEventListener('click', function () { setApprovedState(true, true); });

		function applyFilters() {
			var score = 1;
			filterSelects.forEach(function (sel) {
				if (sel.value && sel.value !== 'all') score *= 0.84;
			});
			state.multiplier = Math.max(0.45, Math.min(1.15, score));
			setChannel(state.channel === 'ads' ? 'overall' : state.channel, true);
		}
		filterSelects.forEach(function (sel) { sel.addEventListener('change', applyFilters); });
		if (searchBtn) searchBtn.addEventListener('click', applyFilters);

		// Platform Comparison hover popover
		var pcDot = root.querySelector('[data-cmg-pc-dot]');
		var pcPlat = root.querySelector('[data-cmg-pc-platform]');
		var pcMetric = root.querySelector('[data-cmg-pc-metric]');
		var pcVal = root.querySelector('[data-cmg-pc-val]');
		root.querySelectorAll('[data-pc-seg]').forEach(function (seg) {
			seg.addEventListener('mouseenter', function () {
				if (pcDot) pcDot.style.backgroundColor = seg.getAttribute('data-pc-color');
				if (pcPlat) pcPlat.textContent = seg.getAttribute('data-pc-name');
				if (pcMetric) pcMetric.textContent = seg.getAttribute('data-pc-metric');
				if (pcVal) pcVal.textContent = seg.getAttribute('data-pc-val');
			});
		});

		// Attribution Gap Orders / Revenue toggle
		var gapTabs = root.querySelectorAll('[data-cmg-gap-tab]');
		var gapVals = {
			google: root.querySelector('[data-gap-val="google"]'),
			meta: root.querySelector('[data-gap-val="meta"]'),
			agg: root.querySelector('[data-gap-val="agg"]'),
			last: root.querySelector('[data-gap-val="last"]'),
			total: root.querySelector('[data-gap-val="total"]')
		};
		function setGapMode(mode) {
			gapTabs.forEach(function (t) {
				var on = t.getAttribute('data-cmg-gap-tab') === mode;
				t.classList.toggle('bg-white', on);
				t.classList.toggle('text-slate-900', on);
				t.classList.toggle('font-medium', on);
				t.classList.toggle('shadow-sm', on);
				t.classList.toggle('bg-transparent', !on);
				t.classList.toggle('text-slate-500', !on);
			});
			if (mode === 'revenue') {
				if (gapVals.google) gapVals.google.textContent = '$118,400';
				if (gapVals.meta) gapVals.meta.textContent = '$264,120';
				if (gapVals.agg) gapVals.agg.textContent = '$382,520';
				if (gapVals.last) gapVals.last.textContent = '$314,900';
				if (gapVals.total) gapVals.total.textContent = '$1,079,940';
			} else {
				if (gapVals.google) gapVals.google.textContent = '80 Orders';
				if (gapVals.meta) gapVals.meta.textContent = '178 Orders';
				if (gapVals.agg) gapVals.agg.textContent = '250 Orders';
				if (gapVals.last) gapVals.last.textContent = '212 Orders';
				if (gapVals.total) gapVals.total.textContent = '720 Orders';
			}
		}
		gapTabs.forEach(function (tab) {
			tab.addEventListener('click', function () {
				setGapMode(tab.getAttribute('data-cmg-gap-tab'));
			});
		});

		// Top 10 Products SVG Donut
		var prodSvg = root.querySelector('[data-cmg-prod-donut]');
		var prodName = root.querySelector('[data-prod-name]');
		var prodShare = root.querySelector('[data-prod-share]');
		var prodRev = root.querySelector('[data-prod-rev]');
		var prodOrd = root.querySelector('[data-prod-ord]');
		if (prodSvg) {
			var r = 54;
			var c = 2 * Math.PI * r;
			var total = TOP_PRODUCTS.reduce(function (a, p) { return a + p.val; }, 0);
			var off = 0;
			TOP_PRODUCTS.forEach(function (p) {
				var len = (p.val / total) * c;
				var circle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
				circle.setAttribute('cx', '80');
				circle.setAttribute('cy', '80');
				circle.setAttribute('r', String(r));
				circle.setAttribute('fill', 'none');
				circle.setAttribute('stroke', p.color);
				circle.setAttribute('stroke-width', '26');
				circle.setAttribute('stroke-dasharray', len + ' ' + c);
				circle.setAttribute('stroke-dashoffset', String(-off));
				circle.style.cursor = 'pointer';
				circle.addEventListener('mouseenter', function () {
					if (prodName) prodName.textContent = p.name;
					if (prodShare) prodShare.textContent = p.share;
					if (prodRev) prodRev.textContent = p.rev;
					if (prodOrd) prodOrd.textContent = p.orders;
				});
				prodSvg.appendChild(circle);
				off += len;
			});
		}

		// Built-in Auto Demo / Product Tour (Camera Pan/Zoom + Spotlights + Ads & Creatives inside Dashboard)
		var demoTimer = null;
		var demoRunning = false;
		var panStage = root.querySelector('[data-cmg-pan-stage]');
		var spotEls = {
			kpis: root.querySelector('[data-cmg-spot="kpis"]'),
			comparison: root.querySelector('[data-cmg-spot="comparison"]'),
			gap: root.querySelector('[data-cmg-spot="gap"]'),
			donuts: root.querySelector('[data-cmg-spot="donuts"]')
		};

		function zoomTo(x, y, scale) {
			if (!panStage || !hasGsap) return;
			var isDesktop = (window.innerWidth || document.documentElement.clientWidth) >= 768;
			if (!isDesktop) {
				window.gsap.to(panStage, { x: 0, y: 0, scale: 1, duration: 0.5, ease: 'power2.out', overwrite: 'auto' });
				return;
			}
			window.gsap.to(panStage, {
				x: x,
				y: y,
				scale: scale,
				duration: 0.95,
				ease: 'power3.inOut',
				overwrite: 'auto'
			});
		}

		function clearSpots() {
			Object.keys(spotEls).forEach(function (k) {
				if (spotEls[k]) spotEls[k].classList.remove('cmg-id-focus-ring');
			});
		}

		function stopAutoDemo() {
			demoRunning = false;
			if (demoTimer) {
				clearTimeout(demoTimer);
				demoTimer = null;
			}
			clearSpots();
			zoomTo(0, 0, 1);
			if (demoLabelEl) demoLabelEl.textContent = 'Auto Demo';
		}

		function startAutoDemo() {
			stopAutoDemo();
			demoRunning = true;
			if (demoLabelEl) demoLabelEl.textContent = 'Demo Running';

			var step = 0;
			function runNext() {
				if (!demoRunning) return;
				clearSpots();
				var stageW = panStage ? panStage.getBoundingClientRect().width : 900;

				if (step === 0) {
					setChannel('overall', true);
					zoomTo(0, 0, 1);
					if (spotEls.kpis) spotEls.kpis.classList.add('cmg-id-focus-ring');
				} else if (step === 1) {
					if (spotEls.comparison) spotEls.comparison.classList.add('cmg-id-focus-ring');
					setGapMode('revenue');
					zoomTo(-12, -145, 1.24);
				} else if (step === 2) {
					if (spotEls.gap) spotEls.gap.classList.add('cmg-id-focus-ring');
					setGapMode('orders');
					zoomTo(-Math.round(stageW * 0.22), -145, 1.25);
				} else if (step === 3) {
					if (spotEls.donuts) spotEls.donuts.classList.add('cmg-id-focus-ring');
					zoomTo(-Math.round(stageW * 0.12), -290, 1.2);
				} else if (step === 4) {
					setApprovedState(false, false);
					setChannel('ads', true);
					zoomTo(0, 0, 1);
				} else if (step === 5) {
					setApprovedState(true, true);
					zoomTo(-Math.round(stageW * 0.18), -45, 1.22);
				} else {
					setChannel('google', true);
					zoomTo(0, 0, 1);
				}

				step = (step + 1) % 7;
				demoTimer = setTimeout(runNext, 2600);
			}

			runNext();
		}

		if (autoDemoBtn) {
			autoDemoBtn.addEventListener('click', function () {
				if (demoRunning) stopAutoDemo();
				else startAutoDemo();
			});
		}
		if (tourBtn) {
			tourBtn.addEventListener('click', function () {
				startAutoDemo();
			});
		}

		// Scroll-to-Fullscreen Expand (GSAP ScrollTrigger)
		if (hasGsap && typeof window.ScrollTrigger !== 'undefined') {
			window.gsap.registerPlugin(window.ScrollTrigger);
			var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			var expandStage = root.querySelector('[data-cmg-expand-stage]');

			if (expandStage && root.dataset.scrollExpand !== '0' && !reducedMotion) {
				function getWinW() {
					return document.documentElement.clientWidth || window.innerWidth;
				}

				function getStartScale() {
					var winW = getWinW();
					var rect = root.getBoundingClientRect();
					if (winW <= 767) return 0.96;
					return (rect.width > 0 && rect.width < winW - 20)
						? Math.max(0.76, Math.min(0.95, rect.width / winW))
						: 0.84;
				}

				function syncExpandBounds() {
					var winW = getWinW();
					expandStage.style.willChange = 'transform, border-radius';
					expandStage.style.backfaceVisibility = 'hidden';

					if (winW <= 767) {
						expandStage.style.width = '100%';
						expandStage.style.maxWidth = '100%';
						expandStage.style.marginLeft = '0px';
						expandStage.style.marginRight = '0px';
						return;
					}

					expandStage.style.width = winW + 'px';
					expandStage.style.maxWidth = winW + 'px';
					expandStage.style.marginLeft = '0px';
					expandStage.style.marginRight = '0px';
					var leftOffset = root.getBoundingClientRect().left;
					expandStage.style.marginLeft = (-leftOffset) + 'px';
				}

				syncExpandBounds();
				window.ScrollTrigger.addEventListener('refreshInit', syncExpandBounds);

				window.gsap.fromTo(
					expandStage,
					{
						scale: getStartScale,
						borderRadius: '20px',
						transformOrigin: 'center center'
					},
					{
						scale: 1,
						borderRadius: '0px',
						force3D: true,
						ease: 'none',
						scrollTrigger: {
							trigger: root,
							start: 'top 90%',
							end: 'top 15%',
							scrub: 0.35,
							refreshPriority: -40,
							invalidateOnRefresh: true
						}
					}
				);

				var resizeTimer = null;
				window.addEventListener('resize', function () {
					if (resizeTimer) clearTimeout(resizeTimer);
					resizeTimer = setTimeout(function () {
						zoomTo(0, 0, 1);
						syncExpandBounds();
						if (typeof window.ScrollTrigger !== 'undefined') {
							window.ScrollTrigger.refresh();
						}
					}, 140);
				});
			}

			if (root.dataset.autoDemo !== '0' && !reducedMotion) {
				if ('IntersectionObserver' in window) {
					var demoObs = new IntersectionObserver(function (entries) {
						entries.forEach(function (entry) {
							if (entry.isIntersecting) {
								if (!demoRunning) startAutoDemo();
							} else if (demoRunning) {
								stopAutoDemo();
							}
						});
					}, { threshold: 0.15 });
					demoObs.observe(root);
				} else {
					window.ScrollTrigger.create({
						trigger: root,
						start: 'top 75%',
						once: true,
						onEnter: startAutoDemo
					});
				}
			}
		}
	}

	function boot() {
		document.querySelectorAll('[data-cmg-interactive-dashboard]').forEach(initDashboard);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
