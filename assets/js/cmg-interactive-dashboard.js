/**
 * CMGalaxy Interactive Overall Dashboard + Hightouch Story Overlay ([cmg_interactive_dashboard])
 * Powers channel switching, live KPI counters, interactive Platform Comparison,
 * Attribution Gap Orders/Revenue toggle, Top 10 Products SVG donut, Scroll-to-Fullscreen,
 * and Hightouch-style GSAP Pan/Zoom + Approval Morph + Radial Dissolve.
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

		// Paint KPI text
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

		function setChannel(key, animate) {
			var base = CHANNEL_DATA[key] || CHANNEL_DATA.overall;
			state.channel = key;
			if (viewTitleEl) viewTitleEl.textContent = base.title;

			navBtns.forEach(function (btn) {
				var active = btn.getAttribute('data-cmg-channel') === key;
				if (active) {
					btn.classList.add('bg-[#3A7DFF]', 'text-white', 'font-medium');
					btn.classList.remove('bg-transparent', 'text-[#475569]', 'hover:bg-slate-50');
				} else {
					btn.classList.remove('bg-[#3A7DFF]', 'text-white', 'font-medium');
					btn.classList.add('bg-transparent', 'text-[#475569]', 'hover:bg-slate-50');
				}
			});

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
				setChannel(btn.getAttribute('data-cmg-channel'), true);
			});
		});

		function applyFilters() {
			var score = 1;
			filterSelects.forEach(function (sel) {
				if (sel.value && sel.value !== 'all') score *= 0.84;
			});
			state.multiplier = Math.max(0.45, Math.min(1.15, score));
			setChannel(state.channel, true);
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
		gapTabs.forEach(function (tab) {
			tab.addEventListener('click', function () {
				var mode = tab.getAttribute('data-cmg-gap-tab');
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

		// Scroll-to-Fullscreen Expand (GSAP ScrollTrigger)
		if (hasGsap && typeof window.ScrollTrigger !== 'undefined') {
			window.gsap.registerPlugin(window.ScrollTrigger);
			var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			var expandStage = root.querySelector('[data-cmg-expand-stage]');

			if (expandStage && root.dataset.scrollExpand !== '0' && !reducedMotion) {
				var rect = root.getBoundingClientRect();
				var winW = document.documentElement.clientWidth || window.innerWidth;
				var startScale = (rect.width > 0 && rect.width < winW - 20)
					? Math.max(0.76, Math.min(0.95, rect.width / winW))
					: (winW <= 767 ? 0.92 : 0.84);

				expandStage.style.width = winW + 'px';
				expandStage.style.maxWidth = winW + 'px';
				expandStage.style.marginLeft = 'calc(50% - ' + (winW / 2) + 'px)';
				expandStage.style.marginRight = 'calc(50% - ' + (winW / 2) + 'px)';
				expandStage.style.willChange = 'transform, border-radius';
				expandStage.style.backfaceVisibility = 'hidden';

				window.gsap.fromTo(
					expandStage,
					{ scale: startScale, borderRadius: '22px', transformOrigin: 'center center' },
					{
						scale: 1,
						borderRadius: '0px',
						force3D: true,
						ease: 'none',
						scrollTrigger: {
							trigger: root,
							start: 'top 90%',
							end: 'top 15%',
							scrub: 0.6,
							refreshPriority: -40,
							invalidateOnRefresh: true
						}
					}
				);
			}
		}

		// Hightouch-style Story Overlay (Pan/Zoom + Approval Morph + Radial Dissolve)
		if (hasGsap && root.dataset.story !== '0') {
			initStoryOverlay(root);
		}
	}

	function initStoryOverlay(root) {
		var gsap = window.gsap;
		var canvasLayer = root.querySelector('[data-cmg-story-canvas]');
		var panStage = root.querySelector('[data-cmg-pan-stage]');
		var pulseRing = root.querySelector('[data-cmg-pulse-ring]');
		var launchBtn = root.querySelector('[data-launch-button]');
		var stepBtns = root.querySelectorAll('[data-story-step]');
		var toggleBtn = root.querySelector('[data-story-toggle]');
		var toggleLabel = root.querySelector('[data-story-toggle-label]');
		var replayBtn = root.querySelector('[data-story-replay]');
		var reviewBadges = root.querySelectorAll('[data-sh-status="review"]');
		var approvedBadges = root.querySelectorAll('[data-sh-status="approved"]');

		if (!canvasLayer || !panStage) return;

		var isPaused = false;
		var tl = null;

		function setStepUi(activeIdx) {
			stepBtns.forEach(function (btn, idx) {
				if (idx === activeIdx) {
					btn.classList.add('bg-white', 'text-slate-900');
					btn.classList.remove('bg-white/10', 'text-white');
				} else {
					btn.classList.remove('bg-white', 'text-slate-900');
					btn.classList.add('bg-white/10', 'text-white');
				}
			});
		}

		function setApprovedState(isApproved, animatePop) {
			reviewBadges.forEach(function (el) { el.classList.toggle('hidden', isApproved); });
			approvedBadges.forEach(function (el, idx) {
				if (isApproved) {
					el.classList.remove('hidden');
					if (animatePop) {
						gsap.fromTo(el, { scale: 0.7, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.3, delay: idx * 0.08, ease: 'back.out(2)' });
					} else {
						gsap.set(el, { scale: 1, opacity: 1 });
					}
				} else {
					el.classList.add('hidden');
				}
			});
		}

		function buildTimeline() {
			if (tl) tl.kill();
			var winW = canvasLayer.getBoundingClientRect().width || 1000;
			var isDesktop = winW >= 768;
			var maxDissolve = Math.round(winW * 1.45) + 360;

			setApprovedState(false, false);
			canvasLayer.style.setProperty('--dissolve', '0px');
			canvasLayer.style.pointerEvents = 'auto';

			tl = gsap.timeline({ repeat: -1, repeatDelay: 0.8, paused: true });

			tl.addLabel('step0')
				.call(function () {
					setStepUi(0);
					setApprovedState(false, false);
					canvasLayer.style.pointerEvents = 'auto';
				})
				.set(canvasLayer, { '--dissolve': '0px', opacity: 1 })
				.to(panStage, { x: 0, y: 0, scale: 1, duration: 0.65, ease: 'power3.inOut' })
				.to({}, { duration: 1.4 })

				.addLabel('step1')
				.call(function () { setStepUi(1); })
				.to(panStage, {
					x: isDesktop ? -Math.round(winW * 0.27) : 0,
					y: isDesktop ? -10 : 0,
					scale: isDesktop ? 1.32 : 1.03,
					duration: 0.95,
					ease: 'power3.inOut'
				})
				.to({}, { duration: 1.2 })

				.addLabel('step2')
				.call(function () {
					setStepUi(2);
					setApprovedState(true, true);
				})
				.to({}, { duration: 1.0 })
				.to(panStage, { x: 0, y: 0, scale: 1, duration: 0.75, ease: 'power3.inOut' })
				.to(launchBtn, { scale: 1.07, duration: 0.2, yoyo: true, repeat: 1, ease: 'power2.inOut' })

				.addLabel('step3')
				.call(function () {
					setStepUi(3);
					canvasLayer.style.pointerEvents = 'none';
				})
				.fromTo(pulseRing, { opacity: 0.85, scale: 0.2 }, { opacity: 0, scale: 26, duration: 1.25, ease: 'power2.out' }, 'step3')
				.to(canvasLayer, { '--dissolve': maxDissolve + 'px', duration: 1.35, ease: 'power2.inOut' }, 'step3')
				.to({}, { duration: 3.8 })
				.set(canvasLayer, { opacity: 0, '--dissolve': '0px' })
				.to(canvasLayer, { opacity: 1, duration: 0.55, ease: 'power2.out' });
		}

		buildTimeline();

		stepBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var idx = parseInt(btn.getAttribute('data-story-step'), 10);
				if (!tl) return;
				tl.seek('step' + idx);
				if (isPaused) tl.pause();
				else tl.play();
			});
		});

		if (toggleBtn) {
			toggleBtn.addEventListener('click', function () {
				if (!tl) return;
				isPaused = !isPaused;
				if (isPaused) {
					tl.pause();
					if (toggleLabel) toggleLabel.textContent = 'Play';
				} else {
					tl.play();
					if (toggleLabel) toggleLabel.textContent = 'Pause';
				}
			});
		}

		if (replayBtn) {
			replayBtn.addEventListener('click', function () {
				isPaused = false;
				if (toggleLabel) toggleLabel.textContent = 'Pause';
				buildTimeline();
				if (tl) tl.play(0);
			});
		}

		if (launchBtn) {
			launchBtn.addEventListener('click', function () {
				if (!tl) return;
				isPaused = false;
				if (toggleLabel) toggleLabel.textContent = 'Pause';
				tl.play('step2');
			});
		}

		var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		if (!reduced) {
			if (typeof window.ScrollTrigger !== 'undefined') {
				gsap.registerPlugin(window.ScrollTrigger);
				window.ScrollTrigger.create({
					trigger: root,
					start: 'top 82%',
					once: true,
					onEnter: function () { if (tl && !isPaused) tl.play(0); }
				});
			} else if (tl) {
				tl.play(0);
			}
		} else if (tl) {
			tl.seek('step3');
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
