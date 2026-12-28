/**
 * Interactive CMGalaxy Dashboard + Lex AI Assistant ([cmg_interactive_dashboard])
 * Powers channel switching, live KPI counters, interactive SVG donut & ROAS charts,
 * filter bar updates, Lex AI chat/prompts, and GSAP entrance/transition animations.
 */
(function () {
	'use strict';

	var CHANNEL_DATA = {
		dashboard: {
			label: 'All Channels',
			spends: 212728,
			impression: 816992,
			clicks: 30964,
			ctr: 3.79,
			cpc: 6.87,
			orders: 2189,
			cpm: 260,
			ordersValue: 794607,
			donutFocus: 'Google',
			donutSegments: [
				{ name: 'Google', value: 65.4, display: '$65.4K', color: '#3A7DFF' },
				{ name: 'Meta', value: 52.8, display: '$52.8K', color: '#36D462' },
				{ name: 'DV360', value: 38.2, display: '$38.2K', color: '#00B4FF' },
				{ name: 'LinkedIn', value: 26.5, display: '$26.5K', color: '#5FE9F8' },
				{ name: 'Amazon', value: 18.4, display: '$18.4K', color: '#AFF4FB' },
				{ name: 'X', value: 11.4, display: '$11.4K', color: '#6DFACD' }
			],
			roasMonths: [
				{ month: 'Jan', label: 'JAN 2025', values: { Google: 4, Meta: 2, DV360: 3, LinkedIn: 2 }, heights: [22, 18, 28, 34] },
				{ month: 'Feb', label: 'FEB 2025', values: { Google: 4, Meta: 3, DV360: 4, LinkedIn: 2 }, heights: [26, 22, 32, 38] },
				{ month: 'Mar', label: 'MAR 2025', values: { Google: 3, Meta: 3, DV360: 2, LinkedIn: 2 }, heights: [18, 16, 24, 28] },
				{ month: 'Apr', label: 'APR 2025', values: { Google: 4, Meta: 3, DV360: 3, LinkedIn: 2 }, heights: [24, 20, 26, 30] },
				{ month: 'May', label: 'MAY 2025', values: { Google: 5, Meta: 4, DV360: 3, LinkedIn: 3 }, heights: [30, 24, 34, 42] },
				{ month: 'Jun', label: 'JUN 2025', values: { Google: 4, Meta: 3, DV360: 3, LinkedIn: 2 }, heights: [20, 18, 26, 32] }
			]
		},
		funnel: {
			label: 'Funnel Attribution',
			spends: 184320,
			impression: 694120,
			clicks: 26410,
			ctr: 3.80,
			cpc: 6.98,
			orders: 1940,
			cpm: 265,
			ordersValue: 712480,
			donutFocus: 'Google',
			donutSegments: [
				{ name: 'Google', value: 58.2, display: '$58.2K', color: '#3A7DFF' },
				{ name: 'Meta', value: 49.4, display: '$49.4K', color: '#36D462' },
				{ name: 'DV360', value: 31.0, display: '$31.0K', color: '#00B4FF' },
				{ name: 'LinkedIn', value: 22.8, display: '$22.8K', color: '#5FE9F8' },
				{ name: 'Amazon', value: 14.1, display: '$14.1K', color: '#AFF4FB' },
				{ name: 'X', value: 8.8, display: '$8.8K', color: '#6DFACD' }
			],
			roasMonths: [
				{ month: 'Jan', label: 'JAN 2025', values: { Google: 3, Meta: 3, DV360: 2, LinkedIn: 2 }, heights: [18, 20, 22, 26] },
				{ month: 'Feb', label: 'FEB 2025', values: { Google: 4, Meta: 4, DV360: 3, LinkedIn: 2 }, heights: [24, 24, 28, 34] },
				{ month: 'Mar', label: 'MAR 2025', values: { Google: 4, Meta: 3, DV360: 3, LinkedIn: 2 }, heights: [22, 18, 24, 30] },
				{ month: 'Apr', label: 'APR 2025', values: { Google: 3, Meta: 4, DV360: 3, LinkedIn: 2 }, heights: [20, 24, 26, 28] },
				{ month: 'May', label: 'MAY 2025', values: { Google: 4, Meta: 4, DV360: 4, LinkedIn: 3 }, heights: [28, 26, 30, 38] },
				{ month: 'Jun', label: 'JUN 2025', values: { Google: 4, Meta: 3, DV360: 3, LinkedIn: 2 }, heights: [22, 20, 26, 30] }
			]
		},
		google: {
			label: 'Google Ads',
			spends: 65400,
			impression: 312450,
			clicks: 14280,
			ctr: 4.57,
			cpc: 4.58,
			orders: 984,
			cpm: 209,
			ordersValue: 348900,
			donutFocus: 'Search',
			donutSegments: [
				{ name: 'Search', value: 32.4, display: '$32.4K', color: '#3A7DFF' },
				{ name: 'PMax', value: 18.6, display: '$18.6K', color: '#36D462' },
				{ name: 'YouTube', value: 8.9, display: '$8.9K', color: '#00B4FF' },
				{ name: 'Display', value: 3.5, display: '$3.5K', color: '#5FE9F8' },
				{ name: 'Shopping', value: 2.0, display: '$2.0K', color: '#AFF4FB' }
			],
			roasMonths: [
				{ month: 'Jan', label: 'JAN 2025', values: { Google: 5, Meta: 3, DV360: 3, LinkedIn: 2 }, heights: [28, 20, 24, 26] },
				{ month: 'Feb', label: 'FEB 2025', values: { Google: 5, Meta: 4, DV360: 4, LinkedIn: 3 }, heights: [32, 24, 30, 38] },
				{ month: 'Mar', label: 'MAR 2025', values: { Google: 4, Meta: 3, DV360: 3, LinkedIn: 2 }, heights: [24, 18, 22, 28] },
				{ month: 'Apr', label: 'APR 2025', values: { Google: 5, Meta: 3, DV360: 3, LinkedIn: 3 }, heights: [28, 22, 26, 32] },
				{ month: 'May', label: 'MAY 2025', values: { Google: 6, Meta: 4, DV360: 4, LinkedIn: 3 }, heights: [34, 26, 32, 42] },
				{ month: 'Jun', label: 'JUN 2025', values: { Google: 5, Meta: 4, DV360: 3, LinkedIn: 2 }, heights: [26, 22, 26, 34] }
			]
		},
		meta: {
			label: 'Meta Ads',
			spends: 52800,
			impression: 268120,
			clicks: 8920,
			ctr: 3.33,
			cpc: 5.92,
			orders: 642,
			cpm: 197,
			ordersValue: 218400,
			donutFocus: 'Reels',
			donutSegments: [
				{ name: 'Reels', value: 21.8, display: '$21.8K', color: '#3A7DFF' },
				{ name: 'Feed', value: 16.4, display: '$16.4K', color: '#36D462' },
				{ name: 'Stories', value: 9.2, display: '$9.2K', color: '#00B4FF' },
				{ name: 'Catalog', value: 5.4, display: '$5.4K', color: '#5FE9F8' }
			],
			roasMonths: [
				{ month: 'Jan', label: 'JAN 2025', values: { Google: 3, Meta: 4, DV360: 2, LinkedIn: 2 }, heights: [20, 26, 20, 24] },
				{ month: 'Feb', label: 'FEB 2025', values: { Google: 4, Meta: 5, DV360: 3, LinkedIn: 2 }, heights: [24, 30, 26, 32] },
				{ month: 'Mar', label: 'MAR 2025', values: { Google: 3, Meta: 4, DV360: 3, LinkedIn: 2 }, heights: [20, 24, 22, 28] },
				{ month: 'Apr', label: 'APR 2025', values: { Google: 4, Meta: 4, DV360: 3, LinkedIn: 2 }, heights: [22, 26, 24, 30] },
				{ month: 'May', label: 'MAY 2025', values: { Google: 4, Meta: 5, DV360: 3, LinkedIn: 3 }, heights: [26, 32, 28, 38] },
				{ month: 'Jun', label: 'JUN 2025', values: { Google: 4, Meta: 4, DV360: 3, LinkedIn: 2 }, heights: [22, 24, 24, 30] }
			]
		},
		linkedin: {
			label: 'LinkedIn Ads',
			spends: 26500,
			impression: 74200,
			clicks: 2490,
			ctr: 3.36,
			cpc: 10.64,
			orders: 164,
			cpm: 357,
			ordersValue: 96400,
			donutFocus: 'Sponsored',
			donutSegments: [
				{ name: 'Sponsored', value: 14.2, display: '$14.2K', color: '#3A7DFF' },
				{ name: 'Lead Gen', value: 7.8, display: '$7.8K', color: '#36D462' },
				{ name: 'InMail', value: 4.5, display: '$4.5K', color: '#00B4FF' }
			],
			roasMonths: [
				{ month: 'Jan', label: 'JAN 2025', values: { Google: 3, Meta: 2, DV360: 2, LinkedIn: 4 }, heights: [18, 16, 20, 32] },
				{ month: 'Feb', label: 'FEB 2025', values: { Google: 3, Meta: 3, DV360: 3, LinkedIn: 4 }, heights: [20, 20, 24, 36] },
				{ month: 'Mar', label: 'MAR 2025', values: { Google: 3, Meta: 2, DV360: 2, LinkedIn: 3 }, heights: [16, 18, 20, 28] },
				{ month: 'Apr', label: 'APR 2025', values: { Google: 3, Meta: 3, DV360: 2, LinkedIn: 4 }, heights: [20, 18, 22, 34] },
				{ month: 'May', label: 'MAY 2025', values: { Google: 4, Meta: 3, DV360: 3, LinkedIn: 5 }, heights: [24, 22, 26, 40] },
				{ month: 'Jun', label: 'JUN 2025', values: { Google: 3, Meta: 3, DV360: 2, LinkedIn: 4 }, heights: [20, 18, 22, 32] }
			]
		},
		amazon: {
			label: 'Amazon Ads',
			spends: 18400,
			impression: 68900,
			clicks: 2110,
			ctr: 3.06,
			cpc: 8.72,
			orders: 212,
			cpm: 267,
			ordersValue: 74200,
			donutFocus: 'Products',
			donutSegments: [
				{ name: 'Products', value: 10.6, display: '$10.6K', color: '#3A7DFF' },
				{ name: 'Brands', value: 5.1, display: '$5.1K', color: '#36D462' },
				{ name: 'DSP', value: 2.7, display: '$2.7K', color: '#00B4FF' }
			],
			roasMonths: [
				{ month: 'Jan', label: 'JAN 2025', values: { Google: 3, Meta: 3, DV360: 3, LinkedIn: 2 }, heights: [22, 20, 24, 26] },
				{ month: 'Feb', label: 'FEB 2025', values: { Google: 4, Meta: 3, DV360: 4, LinkedIn: 2 }, heights: [26, 22, 30, 32] },
				{ month: 'Mar', label: 'MAR 2025', values: { Google: 4, Meta: 3, DV360: 3, LinkedIn: 2 }, heights: [22, 20, 24, 28] },
				{ month: 'Apr', label: 'APR 2025', values: { Google: 4, Meta: 3, DV360: 3, LinkedIn: 2 }, heights: [24, 22, 26, 30] },
				{ month: 'May', label: 'MAY 2025', values: { Google: 5, Meta: 4, DV360: 4, LinkedIn: 3 }, heights: [28, 24, 30, 36] },
				{ month: 'Jun', label: 'JUN 2025', values: { Google: 4, Meta: 3, DV360: 3, LinkedIn: 2 }, heights: [22, 20, 26, 30] }
			]
		},
		x: {
			label: 'X / Twitter',
			spends: 11400,
			impression: 41200,
			clicks: 1190,
			ctr: 2.89,
			cpc: 9.58,
			orders: 69,
			cpm: 277,
			ordersValue: 21800,
			donutFocus: 'Promoted',
			donutSegments: [
				{ name: 'Promoted', value: 7.4, display: '$7.4K', color: '#3A7DFF' },
				{ name: 'Takeover', value: 4.0, display: '$4.0K', color: '#36D462' }
			],
			roasMonths: [
				{ month: 'Jan', label: 'JAN 2025', values: { Google: 2, Meta: 2, DV360: 2, LinkedIn: 2 }, heights: [16, 16, 18, 22] },
				{ month: 'Feb', label: 'FEB 2025', values: { Google: 3, Meta: 2, DV360: 3, LinkedIn: 2 }, heights: [20, 18, 24, 26] },
				{ month: 'Mar', label: 'MAR 2025', values: { Google: 2, Meta: 2, DV360: 2, LinkedIn: 1 }, heights: [16, 16, 18, 22] },
				{ month: 'Apr', label: 'APR 2025', values: { Google: 3, Meta: 2, DV360: 2, LinkedIn: 2 }, heights: [18, 18, 22, 24] },
				{ month: 'May', label: 'MAY 2025', values: { Google: 3, Meta: 3, DV360: 3, LinkedIn: 2 }, heights: [22, 20, 26, 30] },
				{ month: 'Jun', label: 'JUN 2025', values: { Google: 3, Meta: 2, DV360: 2, LinkedIn: 2 }, heights: [18, 18, 20, 24] }
			]
		},
		dv360: {
			label: 'DV360',
			spends: 38200,
			impression: 52122,
			clicks: 1974,
			ctr: 3.79,
			cpc: 6.10,
			orders: 118,
			cpm: 240,
			ordersValue: 35307,
			donutFocus: 'Video',
			donutSegments: [
				{ name: 'Video', value: 22.1, display: '$22.1K', color: '#3A7DFF' },
				{ name: 'Display', value: 16.1, display: '$16.1K', color: '#00B4FF' }
			],
			roasMonths: [
				{ month: 'Jan', label: 'JAN 2025', values: { Google: 3, Meta: 2, DV360: 4, LinkedIn: 2 }, heights: [18, 18, 28, 28] },
				{ month: 'Feb', label: 'FEB 2025', values: { Google: 3, Meta: 3, DV360: 4, LinkedIn: 3 }, heights: [22, 20, 32, 34] },
				{ month: 'Mar', label: 'MAR 2025', values: { Google: 3, Meta: 2, DV360: 3, LinkedIn: 2 }, heights: [18, 18, 26, 26] },
				{ month: 'Apr', label: 'APR 2025', values: { Google: 3, Meta: 3, DV360: 4, LinkedIn: 2 }, heights: [20, 20, 28, 30] },
				{ month: 'May', label: 'MAY 2025', values: { Google: 4, Meta: 3, DV360: 5, LinkedIn: 3 }, heights: [24, 22, 36, 38] },
				{ month: 'Jun', label: 'JUN 2025', values: { Google: 3, Meta: 3, DV360: 4, LinkedIn: 2 }, heights: [20, 18, 28, 30] }
			]
		}
	};

	CHANNEL_DATA.pinterest = CHANNEL_DATA.x;
	CHANNEL_DATA.push = CHANNEL_DATA.dv360;

	function formatCurrency(val) {
		return '$' + Math.round(val).toLocaleString('en-US');
	}

	function formatInt(val) {
		return Math.round(val).toLocaleString('en-US');
	}

	function initDashboard(root) {
		if (!root || root.dataset.cmgInit === '1') {
			return;
		}
		root.dataset.cmgInit = '1';

		var hasGsap = typeof window.gsap !== 'undefined';
		var state = {
			channel: 'dashboard',
			selectedMonthIdx: 1,
			multiplier: 1,
			contexts: []
		};

		var navItems = root.querySelectorAll('[data-cmg-channel]');
		var kpiEls = {
			spends: root.querySelector('[data-kpi="spends"]'),
			impression: root.querySelector('[data-kpi="impression"]'),
			clicks: root.querySelector('[data-kpi="clicks"]'),
			ctr: root.querySelector('[data-kpi="ctr"]'),
			cpc: root.querySelector('[data-kpi="cpc"]'),
			orders: root.querySelector('[data-kpi="orders"]'),
			cpm: root.querySelector('[data-kpi="cpm"]'),
			ordersValue: root.querySelector('[data-kpi="ordersValue"]')
		};

		var donutSvg = root.querySelector('[data-cmg-donut]');
		var donutValueEl = root.querySelector('[data-cmg-donut-value]');
		var donutLabelEl = root.querySelector('[data-cmg-donut-label]');
		var donutLegendEl = root.querySelector('[data-cmg-donut-legend]');

		var barCols = root.querySelectorAll('[data-cmg-month-idx]');
		var popoverEl = root.querySelector('[data-cmg-roas-popover]');
		var popoverMonthEl = root.querySelector('[data-cmg-popover-month]');
		var popoverMetricsEl = root.querySelector('[data-cmg-popover-metrics]');

		var searchBtn = root.querySelector('[data-cmg-search]');
		var filterSelects = root.querySelectorAll('[data-cmg-filter]');

		// Lex elements
		var lexWelcomeEl = root.querySelector('[data-cmg-lex-welcome]');
		var lexChatEl = root.querySelector('[data-cmg-lex-chat]');
		var lexMessagesEl = root.querySelector('[data-cmg-lex-messages]');
		var lexInputEl = root.querySelector('[data-cmg-lex-input]');
		var lexSendEl = root.querySelector('[data-cmg-lex-send]');
		var lexResetEls = root.querySelectorAll('[data-cmg-lex-reset]');
		var lexContextBtn = root.querySelector('[data-cmg-context-btn]');
		var lexContextRow = root.querySelector('[data-cmg-context-row]');
		var lexChannelSelect = root.querySelector('[data-cmg-lex-channel]');
		var lexPromptBtns = root.querySelectorAll('[data-cmg-prompt]');
		var lexOrb = root.querySelector('[data-cmg-lex-orb]');

		var currentVals = Object.assign({}, CHANNEL_DATA.dashboard);

		function getScaledData() {
			var base = CHANNEL_DATA[state.channel] || CHANNEL_DATA.dashboard;
			var m = state.multiplier;
			return {
				label: base.label,
				spends: base.spends * m,
				impression: base.impression * m,
				clicks: base.clicks * m,
				ctr: base.ctr,
				cpc: base.cpc,
				orders: base.orders * m,
				cpm: base.cpm,
				ordersValue: base.ordersValue * m,
				donutFocus: base.donutFocus,
				donutSegments: base.donutSegments.map(function (seg) {
					var v = seg.value * m;
					return {
						name: seg.name,
						value: v,
						display: '$' + v.toFixed(1) + 'K',
						color: seg.color
					};
				}),
				roasMonths: base.roasMonths
			};
		}

		function renderKpis(data, animate) {
			var targets = {
				spends: data.spends,
				impression: data.impression,
				clicks: data.clicks,
				ctr: data.ctr,
				cpc: data.cpc,
				orders: data.orders,
				cpm: data.cpm,
				ordersValue: data.ordersValue
			};

			if (animate && hasGsap) {
				var proxy = {
					spends: currentVals.spends,
					impression: currentVals.impression,
					clicks: currentVals.clicks,
					ctr: currentVals.ctr,
					cpc: currentVals.cpc,
					orders: currentVals.orders,
					cpm: currentVals.cpm,
					ordersValue: currentVals.ordersValue
				};
				window.gsap.to(proxy, {
					duration: 0.5,
					ease: 'power2.out',
					spends: targets.spends,
					impression: targets.impression,
					clicks: targets.clicks,
					ctr: targets.ctr,
					cpc: targets.cpc,
					orders: targets.orders,
					cpm: targets.cpm,
					ordersValue: targets.ordersValue,
					onUpdate: function () {
						paintKpiText(proxy);
					},
					onComplete: function () {
						currentVals = Object.assign({}, targets);
						paintKpiText(targets);
					}
				});
			} else {
				currentVals = Object.assign({}, targets);
				paintKpiText(targets);
			}
		}

		function paintKpiText(v) {
			if (kpiEls.spends) kpiEls.spends.textContent = formatCurrency(v.spends);
			if (kpiEls.impression) kpiEls.impression.textContent = formatInt(v.impression);
			if (kpiEls.clicks) kpiEls.clicks.textContent = formatInt(v.clicks);
			if (kpiEls.ctr) kpiEls.ctr.textContent = v.ctr.toFixed(2) + '%';
			if (kpiEls.cpc) kpiEls.cpc.textContent = '$' + v.cpc.toFixed(2);
			if (kpiEls.orders) kpiEls.orders.textContent = formatInt(v.orders);
			if (kpiEls.cpm) kpiEls.cpm.textContent = formatCurrency(v.cpm);
			if (kpiEls.ordersValue) kpiEls.ordersValue.textContent = formatCurrency(v.ordersValue);
		}

		function renderDonut(data, activeSegName) {
			if (!donutSvg) return;
			var total = data.donutSegments.reduce(function (acc, s) { return acc + s.value; }, 0) || 1;
			var radius = 56;
			var circumference = 2 * Math.PI * radius;
			var offsetAcc = 0;

			donutSvg.innerHTML = '';

			data.donutSegments.forEach(function (seg) {
				var frac = seg.value / total;
				var len = Math.max(0, frac * circumference - 3);
				var circle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
				circle.setAttribute('cx', '75');
				circle.setAttribute('cy', '75');
				circle.setAttribute('r', String(radius));
				circle.setAttribute('fill', 'none');
				circle.setAttribute('stroke', seg.color);
				circle.setAttribute('stroke-width', seg.name === (activeSegName || data.donutFocus) ? '22' : '18');
				circle.setAttribute('stroke-dasharray', len + ' ' + circumference);
				circle.setAttribute('stroke-dashoffset', String(-offsetAcc));
				circle.style.cursor = 'pointer';
				circle.style.transition = 'stroke-width 0.2s ease, opacity 0.2s ease';

				circle.addEventListener('mouseenter', function () {
					setDonutFocus(data, seg);
				});
				circle.addEventListener('click', function () {
					setDonutFocus(data, seg);
				});

				donutSvg.appendChild(circle);
				offsetAcc += frac * circumference;
			});

			var focused = data.donutSegments.find(function (s) {
				return s.name === (activeSegName || data.donutFocus);
			}) || data.donutSegments[0];

			setDonutFocus(data, focused);

			if (donutLegendEl) {
				donutLegendEl.innerHTML = '';
				data.donutSegments.forEach(function (seg) {
					var btn = document.createElement('button');
					btn.type = 'button';
					btn.className = 'inline-flex items-center gap-1 text-[10px] text-[#484A61] hover:text-[#041543] bg-transparent border-0 p-0 cursor-pointer';
					btn.innerHTML = '<span class="w-1.5 h-1.5 rounded-full inline-block" style="background:' + seg.color + '"></span><span>' + seg.name + '</span>';
					btn.addEventListener('click', function () {
						renderDonut(data, seg.name);
					});
					donutLegendEl.appendChild(btn);
				});
			}
		}

		function setDonutFocus(data, seg) {
			if (donutValueEl && seg) donutValueEl.textContent = seg.display;
			if (donutLabelEl && seg) donutLabelEl.textContent = seg.name;
		}

		function renderRoasBars(data) {
			var colors = ['#AFF4FB', '#5FE9F8', '#3A7DFF', '#36D462'];
			barCols.forEach(function (col, idx) {
				var mData = data.roasMonths[idx];
				if (!mData) return;

				var isSelected = idx === state.selectedMonthIdx;
				var stackEl = col.querySelector('[data-cmg-bar-stack]');
				var guideEl = col.querySelector('[data-cmg-bar-guide]');
				if (guideEl) {
					guideEl.style.opacity = isSelected ? '1' : '0';
				}
				if (!stackEl) return;

				stackEl.innerHTML = '';
				mData.heights.forEach(function (h, segIdx) {
					var seg = document.createElement('span');
					seg.className = 'block w-full transition-all duration-300';
					seg.style.height = h + 'px';
					seg.style.backgroundColor = isSelected ? colors[segIdx] : (segIdx === 3 ? '#B9F4F9' : '#CBEFF7');
					if (segIdx === 0) seg.style.borderRadius = '4px 4px 0 0';
					if (segIdx === mData.heights.length - 1) seg.style.borderRadius = '0 0 2px 2px';
					if (segIdx === 0 && mData.heights.length === 1) seg.style.borderRadius = '4px';
					stackEl.appendChild(seg);
				});

				if (hasGsap) {
					window.gsap.fromTo(
						stackEl,
						{ scaleY: 0.72, transformOrigin: 'bottom center' },
						{ scaleY: 1, duration: 0.4, ease: 'power2.out' }
					);
				}
			});

			updateRoasPopover(data);
		}

		function updateRoasPopover(data) {
			if (!popoverEl) return;
			var mData = data.roasMonths[state.selectedMonthIdx] || data.roasMonths[1];
			if (popoverMonthEl) popoverMonthEl.textContent = mData.label;
			if (popoverMetricsEl) {
				var defs = [
					{ key: 'Google', color: '#36D462' },
					{ key: 'Meta', color: '#3A7DFF' },
					{ key: 'DV360', color: '#00B4FF' },
					{ key: 'LinkedIn', color: '#5FE9F8' }
				];
				popoverMetricsEl.innerHTML = defs.map(function (d) {
					return '<span class="inline-flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-[1px] inline-block" style="background:' + d.color + '"></span><span>' + mData.values[d.key] + 'x</span></span>';
				}).join('');
			}

			// Position popover horizontally aligned roughly over selected month column
			var pct = ((state.selectedMonthIdx + 0.5) / 6) * 100;
			var clamped = Math.max(22, Math.min(78, pct));
			popoverEl.style.left = clamped + '%';
		}

		function setChannel(chKey, animate) {
			if (!CHANNEL_DATA[chKey]) return;
			state.channel = chKey;
			navItems.forEach(function (btn) {
				var active = btn.getAttribute('data-cmg-channel') === chKey;
				if (active) {
					btn.classList.add('bg-[#EEF4FF]', 'text-[#3A7DFF]', 'font-medium');
					btn.classList.remove('text-[#6B7280]', 'hover:bg-slate-50');
				} else {
					btn.classList.remove('bg-[#EEF4FF]', 'text-[#3A7DFF]', 'font-medium');
					btn.classList.add('text-[#6B7280]', 'hover:bg-slate-50');
				}
			});
			var data = getScaledData();
			renderKpis(data, animate);
			renderDonut(data);
			renderRoasBars(data);
		}

		// Wire sidebar channel clicks
		navItems.forEach(function (btn) {
			btn.addEventListener('click', function () {
				setChannel(btn.getAttribute('data-cmg-channel'), true);
			});
		});

		// Wire ROAS month hover/click
		barCols.forEach(function (col) {
			var idx = parseInt(col.getAttribute('data-cmg-month-idx'), 10);
			col.addEventListener('click', function () {
				state.selectedMonthIdx = idx;
				renderRoasBars(getScaledData());
			});
			col.addEventListener('mouseenter', function () {
				state.selectedMonthIdx = idx;
				renderRoasBars(getScaledData());
			});
		});

		// Wire Filters & Search button
		function applyFilters() {
			var score = 1;
			filterSelects.forEach(function (sel) {
				if (sel.value && sel.value !== 'all') {
					score *= 0.82;
				}
			});
			state.multiplier = Math.max(0.45, Math.min(1.25, score + (Math.random() * 0.08 - 0.04)));
			var data = getScaledData();
			renderKpis(data, true);
			renderDonut(data);
		}

		filterSelects.forEach(function (sel) {
			sel.addEventListener('change', applyFilters);
		});
		if (searchBtn) {
			searchBtn.addEventListener('click', applyFilters);
		}

		// Lex AI Chat & Prompts
		function appendLexExchange(userPrompt) {
			if (!lexWelcomeEl || !lexChatEl || !lexMessagesEl) return;
			lexWelcomeEl.classList.add('hidden');
			lexChatEl.classList.remove('hidden');

			var data = getScaledData();
			var userBubble = document.createElement('div');
			userBubble.className = 'self-end max-w-[88%] rounded-2xl rounded-br-sm bg-[#3A7DFF] text-white px-3 py-2 text-[11px] leading-relaxed';
			userBubble.textContent = userPrompt;
			lexMessagesEl.appendChild(userBubble);

			var typing = document.createElement('div');
			typing.className = 'self-start rounded-2xl rounded-bl-sm bg-[#F1F5FF] text-[#484A61] px-3 py-2 text-[11px]';
			typing.textContent = 'Lex is analyzing ' + data.label + '...';
			lexMessagesEl.appendChild(typing);
			lexMessagesEl.scrollTop = lexMessagesEl.scrollHeight;

			setTimeout(function () {
				typing.remove();
				var reply = document.createElement('div');
				reply.className = 'self-start max-w-[95%] rounded-2xl rounded-bl-sm border border-solid border-[#E0E9F9] bg-white p-3 text-[11px] leading-relaxed text-[#1E293B] shadow-sm';
				reply.innerHTML = buildLexReplyHtml(userPrompt, data);
				lexMessagesEl.appendChild(reply);
				lexMessagesEl.scrollTop = lexMessagesEl.scrollHeight;
				if (hasGsap) {
					window.gsap.fromTo(reply, { opacity: 0, y: 8 }, { opacity: 1, y: 0, duration: 0.3, ease: 'power2.out' });
				}
			}, 380);
		}

		function buildLexReplyHtml(q, data) {
			var lower = q.toLowerCase();
			var channelTag = lexChannelSelect ? lexChannelSelect.value : 'Google';
			if (lower.indexOf('roas') !== -1) {
				return '<strong class="text-[#041543]">ROAS Insight (' + channelTag + '):</strong><br/>February peaked at <span class="text-[#36D462] font-semibold">4.0x</span> ROAS across ' + data.label + '. Orders value reached <span class="font-semibold">' + formatCurrency(data.ordersValue) + '</span> on <span class="font-semibold">' + formatCurrency(data.spends) + '</span> spend.';
			}
			if (lower.indexOf('spend') !== -1 || lower.indexOf('budget') !== -1) {
				return '<strong class="text-[#041543]">Spend Summary:</strong><br/>Total spend is <span class="text-[#3A7DFF] font-semibold">' + formatCurrency(data.spends) + '</span> with <span class="font-semibold">' + formatCurrency(data.cpc) + '</span> Avg. CPC. Shifting 12% budget toward ' + data.donutFocus + ' can boost orders by ~18%.';
			}
			if (lower.indexOf('click') !== -1 || lower.indexOf('trend') !== -1) {
				return '<strong class="text-[#041543]">Clicks &amp; CTR Trend:</strong><br/>You generated <span class="text-[#3A7DFF] font-semibold">' + formatInt(data.clicks) + ' clicks</span> from ' + formatInt(data.impression) + ' impressions (<span class="font-semibold">' + data.ctr.toFixed(2) + '% CTR</span>).';
			}
			if (lower.indexOf('order') !== -1 || lower.indexOf('report') !== -1) {
				return '<strong class="text-[#041543]">Orders Report:</strong><br/>Attributed <span class="text-[#36D462] font-semibold">' + formatInt(data.orders) + ' orders</span> totaling <span class="font-semibold">' + formatCurrency(data.ordersValue) + '</span> at <span class="font-semibold">' + formatCurrency(data.cpm) + '</span> Avg CPM.';
			}
			return '<strong class="text-[#041543]">' + data.label + ' Snapshot:</strong><br/>Spend: <strong>' + formatCurrency(data.spends) + '</strong> &middot; Orders: <strong>' + formatInt(data.orders) + '</strong> &middot; Revenue: <strong>' + formatCurrency(data.ordersValue) + '</strong>. Ask about ROAS, CPC, or channel attribution for deeper breakdown.';
		}

		lexPromptBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var q = btn.getAttribute('data-cmg-prompt');
				if (q) appendLexExchange(q);
			});
		});

		function submitLexInput() {
			if (!lexInputEl) return;
			var val = lexInputEl.value.trim();
			if (!val) return;
			lexInputEl.value = '';
			appendLexExchange(val);
		}

		if (lexSendEl) lexSendEl.addEventListener('click', submitLexInput);
		if (lexInputEl) {
			lexInputEl.addEventListener('keydown', function (e) {
				if (e.key === 'Enter') {
					e.preventDefault();
					submitLexInput();
				}
			});
		}

		lexResetEls.forEach(function (btn) {
			btn.addEventListener('click', function () {
				if (lexMessagesEl) lexMessagesEl.innerHTML = '';
				if (lexChatEl) lexChatEl.classList.add('hidden');
				if (lexWelcomeEl) lexWelcomeEl.classList.remove('hidden');
			});
		});

		if (lexContextBtn && lexContextRow) {
			lexContextBtn.addEventListener('click', function () {
				lexContextRow.classList.toggle('hidden');
			});
			lexContextRow.querySelectorAll('[data-cmg-ctx]').forEach(function (chip) {
				chip.addEventListener('click', function () {
					if (lexInputEl) {
						var tag = chip.getAttribute('data-cmg-ctx');
						lexInputEl.value = tag + ' ' + lexInputEl.value;
						lexInputEl.focus();
					}
				});
			});
		}

		// Initial render
		setChannel('dashboard', false);

		// GSAP entrance & subtle Lex orb pulse
		if (hasGsap) {
			if (lexOrb) {
				window.gsap.to(lexOrb, {
					y: -3,
					duration: 2.1,
					repeat: -1,
					yoyo: true,
					ease: 'sine.inOut'
				});
			}

			if (typeof window.ScrollTrigger !== 'undefined') {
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
						{
							scale: startScale,
							borderRadius: '22px',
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
								scrub: 0.6,
								refreshPriority: -40,
								invalidateOnRefresh: true
							}
						}
					);
				}

				var kpis = root.querySelectorAll('[data-cmg-kpi-card]');
				if (kpis.length) {
					window.gsap.from(kpis, {
						y: 12,
						opacity: 0,
						duration: 0.45,
						stagger: 0.04,
						ease: 'power2.out',
						clearProps: 'transform,opacity',
						scrollTrigger: {
							trigger: root,
							start: 'top 85%',
							once: true
						}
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
