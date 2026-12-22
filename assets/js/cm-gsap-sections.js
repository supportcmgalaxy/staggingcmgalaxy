if (!window.__cmGsapSectionsLoaded) { window.__cmGsapSectionsLoaded = true;
(function () {
    "use strict";

    var instances = [];
    var resizeTimer = null;

    function parseCssPx(value, fallback) {
        var num = parseFloat(value);
        return isNaN(num) ? fallback : num;
    }

    function isElementorEditor() {
        return Boolean(
            window.elementorFrontend &&
            typeof window.elementorFrontend.isEditMode === "function" &&
            window.elementorFrontend.isEditMode()
        );
    }

    function setActiveTab(tabs, targetIndex) {
        if (!tabs || !tabs.length) return;
        tabs.forEach(function (tab, i) {
            var active = i === targetIndex;
            tab.classList.toggle("is-active", active);
            tab.setAttribute("aria-selected", active ? "true" : "false");
            if (active && window.innerWidth <= 767) {
                var nav = tab.parentElement;
                if (nav && nav.scrollWidth > nav.clientWidth) {
                    var leftPos = tab.offsetLeft - (nav.clientWidth - tab.offsetWidth) / 2;
                    nav.scrollTo({ left: Math.max(0, leftPos), behavior: "smooth" });
                }
            }
        });
    }

    function destroyInstances() {
        instances.forEach(function (inst) {
            if (inst.ctx) {
                inst.ctx.revert();
            }
        });
        instances = [];
    }

    function resetLayout(wrapper, deck, cards) {
        wrapper.classList.remove("cm-sd-pinned", "cm-sd-mobile-flow");
        deck.style.height = "";
        deck.style.marginTop = "";
        cards.forEach(function (card) {
            gsap.set(card, { clearProps: "all" });
            card.style.height = "";
            card.style.zIndex = "";
        });
    }

    function setupWrapper(wrapper) {
        var stage = wrapper.querySelector(".cm-sd-stage");
        var deck = wrapper.querySelector(".cm-sd-deck");
        var tabsBar = wrapper.querySelector(".cm-sd-tabs-wrap");
        var cards = Array.prototype.slice.call(wrapper.querySelectorAll(".cm-sd-card"));
        var tabs = Array.prototype.slice.call(wrapper.querySelectorAll(".cm-sd-tab"));

        if (!stage || !deck || !cards.length) return;

        resetLayout(wrapper, deck, cards);

        if (cards.length === 1 || isElementorEditor()) {
            setActiveTab(tabs, 0);
            tabs.forEach(function (tab, idx) {
                tab.onclick = function (e) {
                    e.preventDefault();
                    setActiveTab(tabs, idx);
                    if (cards[idx]) {
                        cards[idx].scrollIntoView({ behavior: "smooth", block: "center" });
                    }
                };
            });
            return;
        }

        var styles = window.getComputedStyle(wrapper);
        var configuredTop = parseCssPx(styles.getPropertyValue("--cm-sd-top"), 84);
        var adminBar = document.getElementById("wpadminbar");
        var adminBarH = adminBar ? Math.ceil(adminBar.getBoundingClientRect().height) : 0;
        var effectiveTop = Math.max(20, Math.min(configuredTop, 36) + adminBarH);
        var stackStep = parseCssPx(styles.getPropertyValue("--cm-sd-step"), 14);
        var scrollPerCard = parseInt(wrapper.getAttribute("data-scroll-per-card"), 10) || 420;
        if (window.innerWidth <= 767) {
            scrollPerCard = Math.min(scrollPerCard, 320);
        }

        var maxCardHeight = 0;
        cards.forEach(function (card) {
            var h = card.getBoundingClientRect().height;
            if (h > maxCardHeight) {
                maxCardHeight = h;
            }
        });
        maxCardHeight = Math.ceil(maxCardHeight);

        var tabsHeight = tabsBar ? Math.ceil(tabsBar.getBoundingClientRect().height) : 0;
        var tabsMargin = tabsBar ? parseCssPx(window.getComputedStyle(tabsBar).marginBottom, 24) : 0;
        var stackHeadroom = (cards.length - 1) * stackStep;
        var requiredStageHeight = tabsHeight + tabsMargin + stackHeadroom + maxCardHeight;
        var viewportH = window.innerHeight || document.documentElement.clientHeight;

        var canPin = (requiredStageHeight + effectiveTop + 12) <= viewportH;

        var ctx = gsap.context(function () {
            if (!canPin) {
                wrapper.classList.add("cm-sd-mobile-flow");
                cards.forEach(function (card, index) {
                    ScrollTrigger.create({
                        trigger: card,
                        start: "top 45%",
                        end: "bottom 45%",
                        onEnter: function () { setActiveTab(tabs, index); },
                        onEnterBack: function () { setActiveTab(tabs, index); }
                    });
                });

                tabs.forEach(function (tab, idx) {
                    tab.onclick = function (e) {
                        e.preventDefault();
                        var targetCard = cards[idx];
                        if (!targetCard) return;
                        setActiveTab(tabs, idx);
                        var offset = configuredTop + tabsHeight + 16;
                        var y = targetCard.getBoundingClientRect().top + window.pageYOffset - offset;
                        window.scrollTo({ top: Math.max(0, y), behavior: "smooth" });
                    };
                });
                return;
            }

            wrapper.classList.add("cm-sd-pinned");
            deck.style.marginTop = (stackHeadroom + 18) + "px";
            deck.style.height = maxCardHeight + "px";

            var entryOffset = Math.max(maxCardHeight + 60, Math.round(viewportH * 0.75));

            cards.forEach(function (card, index) {
                card.style.height = maxCardHeight + "px";
                card.style.zIndex = String(index + 1);

                if (index === 0) {
                    gsap.set(card, { y: 0, scale: 1, autoAlpha: 1 });
                } else {
                    gsap.set(card, { y: entryOffset, scale: 1, autoAlpha: 0 });
                }
            });

            var tl = gsap.timeline({ defaults: { ease: "none" } });
            tl.addLabel("card-0", 0);

            for (var i = 1; i < cards.length; i++) {
                var stepStart = i - 1;

                tl.fromTo(
                    cards[i],
                    { y: entryOffset, scale: 1 },
                    { y: 0, scale: 1, duration: 1 },
                    stepStart
                );
                tl.fromTo(
                    cards[i],
                    { autoAlpha: 0 },
                    { autoAlpha: 1, duration: 0.12, ease: "power1.out" },
                    stepStart
                );

                for (var p = 0; p < i; p++) {
                    var depth = i - p;
                    var targetY = -(depth * stackStep);
                    var targetScale = Math.max(0.86, 1 - depth * 0.032);

                    tl.to(
                        cards[p],
                        {
                            y: targetY,
                            scale: targetScale,
                            autoAlpha: 1,
                            duration: 1
                        },
                        stepStart
                    );
                }

                tl.addLabel("card-" + i, i);
            }

            tl.to({}, { duration: 0.35 });

            var totalScroll = Math.max(360, (cards.length - 1) * scrollPerCard + Math.round(scrollPerCard * 0.35));

            var pinParent = wrapper.getAttribute("data-pin-parent") === "yes";
            var pinTarget = stage;
            if (pinParent) {
                var parentSection = wrapper.closest(".e-con, .elementor-section");
                if (parentSection) {
                    pinTarget = parentSection;
                }
            }

            var st = ScrollTrigger.create({
                trigger: pinTarget,
                start: "top " + effectiveTop + "px",
                end: "+=" + totalScroll,
                pin: pinTarget,
                pinSpacing: true,
                refreshPriority: 10,
                scrub: 0.45,
                animation: tl,
                invalidateOnRefresh: true,
                onUpdate: function () {
                    var currentTime = tl.time();
                    var activeIdx = Math.min(cards.length - 1, Math.max(0, Math.round(currentTime)));
                    setActiveTab(tabs, activeIdx);
                }
            });

            tabs.forEach(function (tab, idx) {
                tab.onclick = function (e) {
                    e.preventDefault();
                    setActiveTab(tabs, idx);
                    var targetY = typeof st.labelToScroll === "function"
                        ? st.labelToScroll("card-" + idx)
                        : st.start + (idx / Math.max(0.01, tl.duration())) * (st.end - st.start);
                    window.scrollTo({
                        top: Math.max(0, Math.round(targetY)),
                        behavior: "smooth"
                    });
                };
            });
        }, wrapper);

        instances.push({ wrapper: wrapper, ctx: ctx });
    }

    function initStickyDeck() {
        if (typeof gsap === "undefined" || typeof ScrollTrigger === "undefined") {
            return;
        }

        gsap.registerPlugin(ScrollTrigger);
        destroyInstances();

        var wrappers = document.querySelectorAll(".cm-sd-wrapper");
        if (!wrappers.length) return;

        wrappers.forEach(function (wrapper) {
            setupWrapper(wrapper);

            var imgs = wrapper.querySelectorAll("img");
            imgs.forEach(function (img) {
                if (!img.complete) {
                    img.addEventListener("load", function () {
                        scheduleReinit();
                    }, { once: true });
                }
            });
        });

        if (typeof ScrollTrigger.sort === "function") {
            ScrollTrigger.sort();
        }
        ScrollTrigger.refresh();
    }

    function scheduleReinit() {
        if (resizeTimer) clearTimeout(resizeTimer);
        resizeTimer = setTimeout(initStickyDeck, 180);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", function () {
            initStickyDeck();
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(scheduleReinit);
            }
        });
    } else {
        initStickyDeck();
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(scheduleReinit);
        }
    }

    var lastWidth = window.innerWidth;
    var lastHeight = window.innerHeight;
    window.addEventListener("resize", function () {
        if (window.innerWidth !== lastWidth || Math.abs(window.innerHeight - lastHeight) > 80) {
            lastWidth = window.innerWidth;
            lastHeight = window.innerHeight;
            scheduleReinit();
        }
    });

    if (window.elementorFrontend && window.elementorFrontend.hooks) {
        window.elementorFrontend.hooks.addAction("frontend/element_ready/cm_sticky_deck.default", function () {
            setTimeout(initStickyDeck, 150);
        });
    }
})();

(function () {
    "use strict";

    var PAUSE_SVG = '<svg viewBox="0 0 12 12" aria-hidden="true"><rect x="2" y="1.5" width="2.8" height="9" rx="0.8"/><rect x="7.2" y="1.5" width="2.8" height="9" rx="0.8"/></svg>';
    var PLAY_SVG = '<svg viewBox="0 0 12 12" aria-hidden="true"><path d="M2.5 1.8a.6.6 0 0 1 .9-.52l7 4.2a.6.6 0 0 1 0 1.04l-7 4.2a.6.6 0 0 1-.9-.52V1.8z"/></svg>';

    function initCarousel(section) {
        if (!section || section.dataset.cmCcInit === "1") return;
        section.dataset.cmCcInit = "1";

        var viewport = section.querySelector(".cm-cc-viewport");
        var track = section.querySelector(".cm-cc-track");
        var originalSlides = Array.prototype.slice.call(section.querySelectorAll(".cm-cc-card"));
        var dots = Array.prototype.slice.call(section.querySelectorAll(".cm-cc-dot"));
        var playToggle = section.querySelector(".cm-cc-play-toggle");

        if (!viewport || !track || !originalSlides.length) return;

        var total = originalSlides.length;
        if (total === 1) {
            section.classList.add("cm-cc-single");
            originalSlides[0].classList.add("is-active");
            return;
        }

        // Clone 2 slides on each end so left & right peeks stay filled during infinite loop
        var prefixCount = 2;
        var allSlides = [];
        var firstOriginal = originalSlides[0];

        for (var p = total - prefixCount; p < total; p++) {
            var idxLeft = ((p % total) + total) % total;
            var cloneLeft = originalSlides[idxLeft].cloneNode(true);
            cloneLeft.classList.remove("is-active");
            cloneLeft.classList.add("is-clone");
            cloneLeft.setAttribute("aria-hidden", "true");
            cloneLeft.dataset.realIndex = String(idxLeft);
            track.insertBefore(cloneLeft, firstOriginal);
        }

        for (var s = 0; s < prefixCount; s++) {
            var idxRight = s % total;
            var cloneRight = originalSlides[idxRight].cloneNode(true);
            cloneRight.classList.remove("is-active");
            cloneRight.classList.add("is-clone");
            cloneRight.setAttribute("aria-hidden", "true");
            cloneRight.dataset.realIndex = String(idxRight);
            track.appendChild(cloneRight);
        }

        allSlides = Array.prototype.slice.call(track.querySelectorAll(".cm-cc-card"));
        allSlides.forEach(function (slide, dIdx) {
            slide.dataset.domIndex = String(dIdx);
            if (typeof slide.dataset.realIndex === "undefined") {
                slide.dataset.realIndex = String(dIdx - prefixCount);
            }
        });

        var currentDomIndex = prefixCount;
        var currentRealIndex = 0;
        var isTransitioning = false;
        var snapTimer = null;

        var autoplayEnabled = false;
        var autoplaySpeed = parseInt(section.getAttribute("data-speed"), 10) || 4500;
        if (autoplaySpeed < 1500) autoplaySpeed = 4500;
        var isManuallyPaused = !autoplayEnabled;
        var isHovered = false;
        var autoplayTimer = null;

        function updateDots(realIdx) {
            dots.forEach(function (dot, i) {
                var active = i === realIdx;
                dot.classList.toggle("is-active", active);
                dot.setAttribute("aria-selected", active ? "true" : "false");
            });
        }

        function updateSlideActiveState(domIdx) {
            allSlides.forEach(function (slide, i) {
                slide.classList.toggle("is-active", i === domIdx);
            });
        }

        function applyCenterPosition(domIdx, animate) {
            var slide = allSlides[domIdx];
            if (!slide) return;

            var vpWidth = viewport.clientWidth;
            var slideCenter = slide.offsetLeft + slide.offsetWidth / 2;
            var tx = vpWidth / 2 - slideCenter;

            if (!animate) {
                track.classList.add("is-instant");
                track.style.transform = "translate3d(" + tx + "px, 0, 0)";
                void track.offsetHeight;
                track.classList.remove("is-instant");
            } else {
                track.style.transform = "translate3d(" + tx + "px, 0, 0)";
            }
        }

        function settleWrapIfNeeded() {
            if (snapTimer) {
                clearTimeout(snapTimer);
                snapTimer = null;
            }
            if (currentDomIndex < prefixCount) {
                currentDomIndex += total;
                updateSlideActiveState(currentDomIndex);
                applyCenterPosition(currentDomIndex, false);
            } else if (currentDomIndex >= prefixCount + total) {
                currentDomIndex -= total;
                updateSlideActiveState(currentDomIndex);
                applyCenterPosition(currentDomIndex, false);
            }
            isTransitioning = false;
        }

        function goToDomIndex(targetDomIndex, animate) {
            if (typeof animate === "undefined") animate = true;

            // Clamp within cloned bounds
            if (targetDomIndex < 0) targetDomIndex = 0;
            if (targetDomIndex >= allSlides.length) targetDomIndex = allSlides.length - 1;

            currentDomIndex = targetDomIndex;
            currentRealIndex = ((currentDomIndex - prefixCount) % total + total) % total;

            updateSlideActiveState(currentDomIndex);
            updateDots(currentRealIndex);

            if (!animate) {
                settleWrapIfNeeded();
                applyCenterPosition(currentDomIndex, false);
                return;
            }

            isTransitioning = true;
            applyCenterPosition(currentDomIndex, true);

            if (snapTimer) clearTimeout(snapTimer);
            snapTimer = setTimeout(settleWrapIfNeeded, 640);
        }

        function goNext() {
            if (isTransitioning) {
                settleWrapIfNeeded();
            }
            goToDomIndex(currentDomIndex + 1, true);
        }

        function goPrev() {
            if (isTransitioning) {
                settleWrapIfNeeded();
            }
            goToDomIndex(currentDomIndex - 1, true);
        }

        track.addEventListener("transitionend", function (e) {
            if (e.target === track && e.propertyName === "transform") {
                settleWrapIfNeeded();
            }
        });

        // Click on peeking left/right slides
        allSlides.forEach(function (slide) {
            slide.addEventListener("click", function (e) {
                if (e.target.closest("a, button")) return;
                var clickedDom = parseInt(slide.dataset.domIndex, 10);
                if (isNaN(clickedDom) || clickedDom === currentDomIndex) return;
                if (isTransitioning) settleWrapIfNeeded();
                goToDomIndex(clickedDom, true);
                restartAutoplay();
            });
        });

        // Dots click
        dots.forEach(function (dot, idx) {
            dot.addEventListener("click", function () {
                if (isTransitioning) settleWrapIfNeeded();
                goToDomIndex(prefixCount + idx, true);
                restartAutoplay();
            });
        });

        // Pause / Play toggle
        function updateToggleUI() {
            if (!playToggle) return;
            playToggle.innerHTML = isManuallyPaused ? PLAY_SVG : PAUSE_SVG;
            playToggle.setAttribute("aria-pressed", isManuallyPaused ? "true" : "false");
            playToggle.setAttribute("aria-label", isManuallyPaused ? "Play carousel" : "Pause carousel");
        }

        function startAutoplay() {
            stopAutoplay();
            if (isManuallyPaused || isHovered) return;
            autoplayTimer = setInterval(goNext, autoplaySpeed);
        }

        function stopAutoplay() {
            if (autoplayTimer) {
                clearInterval(autoplayTimer);
                autoplayTimer = null;
            }
        }

        function restartAutoplay() {
            stopAutoplay();
            startAutoplay();
        }

        if (playToggle) {
            updateToggleUI();
            playToggle.addEventListener("click", function () {
                isManuallyPaused = !isManuallyPaused;
                updateToggleUI();
                if (isManuallyPaused) {
                    stopAutoplay();
                } else {
                    startAutoplay();
                }
            });
        }

        section.addEventListener("mouseenter", function () {
            isHovered = true;
            stopAutoplay();
        });

        section.addEventListener("mouseleave", function () {
            isHovered = false;
            startAutoplay();
        });

        // Keyboard navigation
        section.addEventListener("keydown", function (e) {
            if (e.key === "ArrowRight") {
                e.preventDefault();
                goNext();
                restartAutoplay();
            } else if (e.key === "ArrowLeft") {
                e.preventDefault();
                goPrev();
                restartAutoplay();
            }
        });

        // Touch / Pointer swipe
        var pointerStartX = 0;
        var pointerStartY = 0;
        var isSwiping = false;

        viewport.addEventListener("pointerdown", function (e) {
            if (e.target.closest("a, button")) return;
            pointerStartX = e.clientX;
            pointerStartY = e.clientY;
            isSwiping = true;
        });

        viewport.addEventListener("pointerup", function (e) {
            if (!isSwiping) return;
            isSwiping = false;
            var dx = e.clientX - pointerStartX;
            var dy = e.clientY - pointerStartY;
            if (Math.abs(dx) > 42 && Math.abs(dx) > Math.abs(dy)) {
                if (dx < 0) {
                    goNext();
                } else {
                    goPrev();
                }
                restartAutoplay();
            }
        });

        viewport.addEventListener("pointercancel", function () {
            isSwiping = false;
        });

        // Re-center on resize and image load
        var resizeDebounce = null;
        window.addEventListener("resize", function () {
            if (resizeDebounce) clearTimeout(resizeDebounce);
            resizeDebounce = setTimeout(function () {
                applyCenterPosition(currentDomIndex, false);
            }, 80);
        });

        section.querySelectorAll("img").forEach(function (img) {
            if (!img.complete) {
                img.addEventListener("load", function () {
                    applyCenterPosition(currentDomIndex, false);
                }, { once: true });
            }
        });

        // Initial center & GSAP ScrollTrigger / Autoplay
        goToDomIndex(prefixCount, false);

        var scrollEnabled = section.getAttribute("data-scroll") !== "false";
        var stInstance = null;

        if (scrollEnabled && typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {
            gsap.registerPlugin(ScrollTrigger);

            var scrollDistance = Math.max(450, (total - 1) * 450);

            stInstance = ScrollTrigger.create({
                trigger: section,
                start: "center center",
                end: "+=" + scrollDistance,
                pin: true,
                pinSpacing: true,
                fastScrollEnd: true,
                refreshPriority: -10,
                invalidateOnRefresh: true,
                onUpdate: function (self) {
                    var targetReal = Math.min(total - 1, Math.max(0, Math.round(self.progress * (total - 1))));
                    if (targetReal !== currentRealIndex) {
                        if (isTransitioning) settleWrapIfNeeded();
                        goToDomIndex(prefixCount + targetReal, true);
                    }
                }
            });

            function scrollToRealIndex(idx) {
                if (!stInstance || total <= 1) return;
                var ratio = idx / (total - 1);
                var scrollY = stInstance.start + ratio * (stInstance.end - stInstance.start);
                window.scrollTo({ top: Math.round(scrollY), behavior: "smooth" });
            }

            // Override dot & side-card clicks to drive via ScrollTrigger position
            dots.forEach(function (dot, idx) {
                dot.onclick = function (e) {
                    e.stopImmediatePropagation();
                    scrollToRealIndex(idx);
                };
            });

            allSlides.forEach(function (slide) {
                slide.addEventListener("click", function (e) {
                    if (e.target.closest("a, button")) return;
                    var realIdx = parseInt(slide.dataset.realIndex, 10);
                    if (!isNaN(realIdx) && realIdx !== currentRealIndex) {
                        e.stopImmediatePropagation();
                        scrollToRealIndex(realIdx);
                    }
                }, true);
            });

            window.addEventListener("load", function () {
                ScrollTrigger.sort();
                ScrollTrigger.refresh();
            });
        } else {
            startAutoplay();
        }
    }

    function initAllCarousels() {
        var sections = document.querySelectorAll(".cm-cc-section");
        sections.forEach(initCarousel);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initAllCarousels);
    } else {
        initAllCarousels();
    }

    if (window.elementorFrontend && window.elementorFrontend.hooks) {
        window.elementorFrontend.hooks.addAction("frontend/element_ready/cm_card_carousel.default", function ($scope) {
            var root = $scope && $scope[0] ? $scope[0] : null;
            var section = root ? root.querySelector(".cm-cc-section") : null;
            if (section) {
                section.dataset.cmCcInit = "0";
                initCarousel(section);
            } else {
                setTimeout(initAllCarousels, 120);
            }
        });

        window.elementorFrontend.hooks.addAction("frontend/element_ready/shortcode.default", function () {
            setTimeout(initAllCarousels, 120);
        });
    }
})();
}

(function () {
    "use strict";

    function initSidebarCards(wrapper) {
        if (!wrapper || wrapper.dataset.cmScInit === "1") return;
        wrapper.dataset.cmScInit = "1";

        var btns = Array.prototype.slice.call(wrapper.querySelectorAll(".cm-sc-nav-btn"));
        var cards = Array.prototype.slice.call(wrapper.querySelectorAll(".cm-sc-card"));
        var stage = wrapper.querySelector(".cm-sc-cards-stage") || (cards[0] ? cards[0].parentElement : null);
        if (!btns.length || !cards.length || !stage) return;

        function setActive(index) {
            btns.forEach(function (btn, i) {
                var active = i === index;
                btn.classList.toggle("is-active", active);
                btn.classList.toggle("text-white", active);
                btn.classList.toggle("shadow-sm", active);
                btn.classList.toggle("text-slate-500", !active);
                btn.classList.toggle("hover:bg-slate-100", !active);
                btn.setAttribute("aria-pressed", active ? "true" : "false");
            });
        }

        if (window.innerWidth > 767 && cards.length > 1 && typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {
            gsap.registerPlugin(ScrollTrigger);

            wrapper.style.display = "flex";
            wrapper.style.flexDirection = "row";
            wrapper.style.flexWrap = "nowrap";
            wrapper.style.alignItems = "center";
            wrapper.style.boxSizing = "border-box";

            var aside = wrapper.querySelector("aside");
            if (aside) {
                aside.style.marginTop = "0px";
                aside.style.top = "auto";
            }

            stage.style.flex = "1 1 0%";
            stage.style.minWidth = "0";
            stage.style.position = "relative";
            stage.style.paddingBottom = "0px";

            var maxH = 0;
            cards.forEach(function (card) {
                card.style.backgroundColor = "#ffffff";
                var h = card.getBoundingClientRect().height;
                if (h > maxH) maxH = h;
            });
            maxH = Math.ceil(maxH);
            stage.style.height = maxH + "px";

            var entryOffset = maxH + 80;
            cards.forEach(function (card, i) {
                card.style.position = "absolute";
                card.style.top = "0";
                card.style.left = "0";
                card.style.width = "100%";
                card.style.height = maxH + "px";
                card.style.zIndex = String(i + 1);
                card.style.backgroundColor = "#ffffff";
                if (i === 0) {
                    gsap.set(card, { y: 0, scale: 1, autoAlpha: 1 });
                } else {
                    gsap.set(card, { y: entryOffset, scale: 1, autoAlpha: 0 });
                }
            });

            var tl = gsap.timeline({ defaults: { ease: "none" } });
            tl.addLabel("sc-0", 0);
            for (var i = 1; i < cards.length; i++) {
                var stepStart = i - 1;
                tl.fromTo(cards[i], { y: entryOffset, scale: 1 }, { y: 0, scale: 1, duration: 1 }, stepStart);
                tl.fromTo(cards[i], { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.12, ease: "power1.out" }, stepStart);
                for (var p = 0; p < i; p++) {
                    var depth = i - p;
                    tl.to(cards[p], { y: -(depth * 12), scale: Math.max(0.9, 1 - depth * 0.025), duration: 1 }, stepStart);
                }
                tl.addLabel("sc-" + i, i);
            }
            tl.to({}, { duration: 0.25 });

            var totalScroll = Math.max(450, (cards.length - 1) * 450);
            var st = ScrollTrigger.create({
                trigger: wrapper,
                start: "center center",
                end: "+=" + totalScroll,
                pin: true,
                pinSpacing: true,
                refreshPriority: 5,
                scrub: 0.5,
                animation: tl,
                invalidateOnRefresh: true,
                onUpdate: function () {
                    var idx = Math.min(cards.length - 1, Math.max(0, Math.round(tl.time())));
                    setActive(idx);
                }
            });

            btns.forEach(function (btn, idx) {
                btn.addEventListener("click", function (e) {
                    e.preventDefault();
                    setActive(idx);
                    var targetY = typeof st.labelToScroll === "function"
                        ? st.labelToScroll("sc-" + idx)
                        : st.start + (idx / Math.max(0.01, tl.duration())) * (st.end - st.start);
                    window.scrollTo({ top: Math.max(0, Math.round(targetY)), behavior: "smooth" });
                });
            });
        } else {
            cards.forEach(function (card) {
                card.style.backgroundColor = "#ffffff";
            });
            btns.forEach(function (btn, idx) {
                btn.addEventListener("click", function (e) {
                    e.preventDefault();
                    setActive(idx);
                    if (cards[idx]) {
                        var y = cards[idx].getBoundingClientRect().top + window.pageYOffset - 120;
                        window.scrollTo({ top: Math.max(0, y), behavior: "smooth" });
                    }
                });
            });
        }
    }

    function initAll() {
        document.querySelectorAll(".cm-sc-wrapper").forEach(initSidebarCards);
        if (typeof ScrollTrigger !== "undefined") {
            ScrollTrigger.sort();
            ScrollTrigger.refresh();
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initAll);
    } else {
        initAll();
    }

    if (window.elementorFrontend && window.elementorFrontend.hooks) {
        window.elementorFrontend.hooks.addAction("frontend/element_ready/cm_sidebar_cards.default", initAll);
    }
})();

window.addEventListener("load", function () {
    if (typeof ScrollTrigger !== "undefined") {
        ScrollTrigger.sort();
        ScrollTrigger.refresh();
        setTimeout(function () {
            ScrollTrigger.sort();
            ScrollTrigger.refresh();
        }, 600);
    }
});
