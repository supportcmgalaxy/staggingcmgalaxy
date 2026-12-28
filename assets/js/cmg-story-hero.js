/**
 * CMGalaxy Story Hero ([cmg_story_hero])
 * Hightouch-inspired GSAP Pan/Zoom + Status Approval Morph + Radial Dissolve Timeline
 */
(function () {
	'use strict';

	function initStoryHero(root) {
		if (!root || root.dataset.cmgStoryInit === '1') {
			return;
		}
		root.dataset.cmgStoryInit = '1';

		if (typeof window.gsap === 'undefined') {
			return;
		}

		var gsap = window.gsap;
		var panStage = root.querySelector('[data-cmg-pan-stage]');
		var canvasLayer = root.querySelector('[data-cmg-story-canvas]');
		var pulseRing = root.querySelector('[data-cmg-pulse-ring]');
		var launchBtn = root.querySelector('[data-launch-button]');
		var stageLabel = root.querySelector('[data-story-stage-label]');
		var stepBtns = root.querySelectorAll('[data-story-step]');
		var toggleBtn = root.querySelector('[data-story-toggle]');
		var toggleLabel = root.querySelector('[data-story-toggle-label]');
		var replayBtn = root.querySelector('[data-story-replay]');

		var reviewBadges = root.querySelectorAll('[data-sh-status="review"]');
		var approvedBadges = root.querySelectorAll('[data-sh-status="approved"]');
		var spendLine = root.querySelector('[data-sh-line="spend"]');
		var clicksLine = root.querySelector('[data-sh-line="clicks"]');
		var tableRecs = root.querySelectorAll('[data-sh-table-rec]');
		tableRecs.forEach(function (el) {
			el.dataset.origClass = el.className;
			el.dataset.origHtml = el.innerHTML;
		});
		var kpis = root.querySelectorAll('[data-sh-kpi]');

		var isPaused = false;
		var tl = null;

		function setStepUi(activeIdx, labelText) {
			if (stageLabel && labelText) {
				stageLabel.textContent = labelText;
			}
			stepBtns.forEach(function (btn, idx) {
				if (idx === activeIdx) {
					btn.classList.add('bg-slate-900', 'text-white');
					btn.classList.remove('bg-white', 'text-slate-600');
				} else {
					btn.classList.remove('bg-slate-900', 'text-white');
					btn.classList.add('bg-white', 'text-slate-600');
				}
			});
		}

		function setApprovedState(isApproved, animatePop) {
			reviewBadges.forEach(function (el) {
				if (isApproved) {
					el.classList.add('hidden');
				} else {
					el.classList.remove('hidden');
				}
			});
			approvedBadges.forEach(function (el, idx) {
				if (isApproved) {
					el.classList.remove('hidden');
					if (animatePop) {
						gsap.fromTo(
							el,
							{ scale: 0.7, opacity: 0 },
							{ scale: 1, opacity: 1, duration: 0.32, delay: idx * 0.08, ease: 'back.out(2)' }
						);
					} else {
						gsap.set(el, { scale: 1, opacity: 1 });
					}
				} else {
					el.classList.add('hidden');
				}
			});
		}

		function resetLine(pathEl) {
			if (!pathEl || typeof pathEl.getTotalLength !== 'function') return 0;
			var len = pathEl.getTotalLength();
			pathEl.style.strokeDasharray = len;
			pathEl.style.strokeDashoffset = len;
			return len;
		}

		function buildTimeline() {
			if (tl) {
				tl.kill();
			}

			var winW = canvasLayer ? canvasLayer.getBoundingClientRect().width : 1000;
			var isDesktop = winW >= 768;
			var maxDissolve = Math.round(winW * 1.45) + 360;

			setApprovedState(false, false);
			if (canvasLayer) {
				canvasLayer.style.setProperty('--dissolve', '0px');
				canvasLayer.style.pointerEvents = 'auto';
			}

			tl = gsap.timeline({
				repeat: -1,
				repeatDelay: 0.8,
				paused: true
			});

			// STEP 0: Campaign Brief Overview
			tl.addLabel('step0')
				.call(function () {
					setStepUi(0, 'Brief & Creative Studio');
					setApprovedState(false, false);
					if (canvasLayer) canvasLayer.style.pointerEvents = 'auto';
					tableRecs.forEach(function (badge) {
						if (badge.dataset.origClass) badge.className = badge.dataset.origClass;
						if (badge.dataset.origHtml) badge.innerHTML = badge.dataset.origHtml;
					});
				})
				.set(canvasLayer, { '--dissolve': '0px', opacity: 1 })
				.to(panStage, { x: 0, y: 0, scale: 1, duration: 0.7, ease: 'power3.inOut' })
				.to({}, { duration: 1.5 });

			// STEP 1: Smooth Camera Zoom onto Ad / Email / Web Creatives
			tl.addLabel('step1')
				.call(function () {
					setStepUi(1, 'Reviewing Ad, Email & Web Assets');
				})
				.to(panStage, {
					x: isDesktop ? -Math.round(winW * 0.27) : 0,
					y: isDesktop ? -12 : 0,
					scale: isDesktop ? 1.32 : 1.03,
					duration: 1.0,
					ease: 'power3.inOut'
				})
				.to({}, { duration: 1.3 });

			// STEP 2: Morph Badges (In review -> Approved) + Launch Button Pulse
			tl.addLabel('step2')
				.call(function () {
					setStepUi(2, 'All Creatives Approved · Launching');
					setApprovedState(true, true);
				})
				.to({}, { duration: 1.1 })
				.to(panStage, {
					x: 0,
					y: 0,
					scale: 1,
					duration: 0.8,
					ease: 'power3.inOut'
				})
				.to(launchBtn, {
					scale: 1.07,
					duration: 0.22,
					yoyo: true,
					repeat: 1,
					ease: 'power2.inOut'
				});

			// STEP 3: Radial Dissolve Wave -> Reveal Live CMGalaxy Google Performance Dashboard
			tl.addLabel('step3')
				.call(function () {
					setStepUi(3, 'Live · Google Performance');
					if (canvasLayer) canvasLayer.style.pointerEvents = 'none';
					resetLine(spendLine);
					resetLine(clicksLine);
				})
				.fromTo(
					pulseRing,
					{ opacity: 0.85, scale: 0.2 },
					{ opacity: 0, scale: 26, duration: 1.25, ease: 'power2.out' },
					'step3'
				)
				.to(
					canvasLayer,
					{
						'--dissolve': maxDissolve + 'px',
						duration: 1.35,
						ease: 'power2.inOut'
					},
					'step3'
				)
				.fromTo(
					kpis,
					{ y: 10, opacity: 0.5 },
					{ y: 0, opacity: 1, duration: 0.45, stagger: 0.025, ease: 'power2.out' },
					'step3+=0.45'
				)
				.to(
					[spendLine, clicksLine],
					{
						strokeDashoffset: 0,
						duration: 1.0,
						stagger: 0.15,
						ease: 'power2.out'
					},
					'step3+=0.55'
				)
				.call(function () {
					tableRecs.forEach(function (badge) {
						if (badge.textContent.indexOf('New') !== -1) {
							badge.className = 'inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9.5px] font-medium bg-emerald-50 text-emerald-700';
							badge.innerHTML = '&#10003; Applied';
						}
					});
				})
				.to({}, { duration: 3.4 })
				// Fade canvas back cleanly before looping
				.set(canvasLayer, { opacity: 0, '--dissolve': '0px' })
				.to(canvasLayer, { opacity: 1, duration: 0.55, ease: 'power2.out' });
		}

		buildTimeline();

		// Controls
		stepBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var stepIdx = parseInt(btn.getAttribute('data-story-step'), 10);
				if (!tl) return;
				if (stepIdx === 0) tl.seek('step0');
				if (stepIdx === 1) tl.seek('step1');
				if (stepIdx === 2) tl.seek('step2');
				if (stepIdx === 3) tl.seek('step3');
				if (isPaused) {
					tl.pause();
				} else {
					tl.play();
				}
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

		// Start timeline when scrolled into view (or immediately if reduced motion off & autoplay=1)
		var autoplay = root.dataset.autoplay !== '0';
		var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		if (autoplay && !reduced) {
			if (typeof window.ScrollTrigger !== 'undefined') {
				gsap.registerPlugin(window.ScrollTrigger);
				window.ScrollTrigger.create({
					trigger: root,
					start: 'top 80%',
					once: true,
					onEnter: function () {
						if (tl && !isPaused) tl.play(0);
					}
				});
			} else if (tl) {
				tl.play(0);
			}
		} else if (tl) {
			tl.seek('step3');
		}
	}

	function boot() {
		document.querySelectorAll('[data-cmg-story-hero]').forEach(initStoryHero);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
