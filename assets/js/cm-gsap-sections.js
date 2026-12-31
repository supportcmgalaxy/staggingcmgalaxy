if (!window.__cmGsapSectionsLoaded) {
    window.__cmGsapSectionsLoaded = true;
    if (typeof gsap !== "undefined" && gsap.ticker && typeof gsap.ticker.lagSmoothing === "function") {
        gsap.ticker.lagSmoothing(500, 33);
    }
    if (typeof ScrollTrigger !== "undefined" && typeof ScrollTrigger.config === "function") {
        ScrollTrigger.config({ ignoreMobileResize: true, limitCallbacks: true });
    }
    (function () {
        "use strict";

        function cmScrollToY(y) {
            var target = Math.max(0, Math.round(y));
            var smoother = (typeof ScrollSmoother !== "undefined" && typeof ScrollSmoother.get === "function")
                ? ScrollSmoother.get()
                : null;
            if (smoother) {
                smoother.scrollTo(target, true);
            } else {
                window.scrollTo({ top: target, behavior: "smooth" });
            }
        }
        window.__cmScrollToY = cmScrollToY;

        function isFixedOrNonContentChild(el) {
            if (!el || el.nodeType !== 1) return true;
            var tag = el.tagName;
            if (tag === "SCRIPT" || tag === "STYLE" || tag === "LINK" || tag === "NOSCRIPT" || tag === "TEMPLATE") {
                return true;
            }
            if (
                el.id === "wpadminbar" ||
                el.id === "smooth-wrapper" ||
                el.id === "lex-drawer" ||
                el.id === "cmgalaxy-search-backdrop" ||
                el.classList.contains("skip-link") ||
                el.classList.contains("cm-navbar") ||
                el.classList.contains("ekit-template-content-header") ||
                el.classList.contains("elementor-location-header") ||
                el.classList.contains("elementor-popup-modal") ||
                tag === "HEADER"
            ) {
                return true;
            }
            if (typeof el.matches === "function" && el.matches('[data-elementor-type="header"], [data-elementor-type="popup"]')) {
                return true;
            }
            if (
                typeof el.matches === "function" &&
                !el.matches('[data-elementor-type="wp-page"], main, #content, #page, .site-main') &&
                el.querySelector &&
                el.querySelector('header, .cm-navbar, [data-elementor-type="header"], .elementor-location-header, #lex-drawer')
            ) {
                return true;
            }
            try {
                if (window.getComputedStyle(el).position === "fixed") {
                    return true;
                }
            } catch (e) { }
            return false;
        }

        function initScrollSmoother() {
            if (typeof gsap === "undefined" || typeof ScrollTrigger === "undefined" || typeof ScrollSmoother === "undefined") {
                return;
            }
            if (
                window.elementorFrontend &&
                typeof window.elementorFrontend.isEditMode === "function" &&
                window.elementorFrontend.isEditMode()
            ) {
                return;
            }
            if (window.innerWidth <= 767) return;
            if (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
            if (document.body.className.indexOf("docs") !== -1 || document.querySelector(".docs-main-wrapper")) return;
            if (ScrollSmoother.get && ScrollSmoother.get()) return;

            gsap.registerPlugin(ScrollTrigger, ScrollSmoother);

            var wrapper = document.getElementById("smooth-wrapper");
            var content = document.getElementById("smooth-content");

            if (!wrapper || !content) {
                var body = document.body;
                if (!body) return;

                var children = Array.prototype.slice.call(body.children);
                var moveTargets = children.filter(function (el) {
                    return !isFixedOrNonContentChild(el);
                });
                if (!moveTargets.length) return;

                wrapper = document.createElement("div");
                wrapper.id = "smooth-wrapper";
                content = document.createElement("div");
                content.id = "smooth-content";

                var headerOffset = 0;
                children.forEach(function (el) {
                    if (el !== wrapper && el.id !== "wpadminbar" && isFixedOrNonContentChild(el)) {
                        var tag = el.tagName;
                        if (tag !== "SCRIPT" && tag !== "STYLE" && tag !== "LINK" && tag !== "NOSCRIPT" && tag !== "TEMPLATE") {
                            try {
                                var cs = window.getComputedStyle(el);
                                if (cs.position !== "fixed" && cs.position !== "absolute") {
                                    headerOffset += Math.round(el.getBoundingClientRect().height || 0);
                                }
                            } catch (e) { }
                        }
                    }
                });
                if (headerOffset > 0) {
                    content.style.paddingTop = headerOffset + "px";
                }

                wrapper.appendChild(content);

                body.insertBefore(wrapper, moveTargets[0]);
                moveTargets.forEach(function (el) {
                    content.appendChild(el);
                });
            }

            document.documentElement.classList.add("cm-has-scrollsmoother");
            document.body.classList.add("cm-has-scrollsmoother");

            ScrollSmoother.create({
                wrapper: "#smooth-wrapper",
                content: "#smooth-content",
                smooth: 0.45,
                effects: false,
                smoothTouch: false,
                ignoreMobileResize: true
            });

            document.addEventListener("click", function (e) {
                var link = e.target.closest ? e.target.closest('a[href^="#"]') : null;
                if (!link) return;
                var href = link.getAttribute("href");
                if (!href || href.length < 2) return;
                var smoother = ScrollSmoother.get();
                if (!smoother) return;
                var targetEl = null;
                try {
                    targetEl = document.querySelector(href);
                } catch (err) { }
                if (targetEl) {
                    e.preventDefault();
                    smoother.scrollTo(targetEl, true, "top top");
                }
            });

            document.addEventListener("keydown", function (e) {
                if (e.key !== "Home") return;
                var tag = e.target && e.target.tagName;
                if (tag === "INPUT" || tag === "TEXTAREA" || tag === "SELECT") return;
                var smoother = ScrollSmoother.get();
                if (smoother) {
                    e.preventDefault();
                    smoother.scrollTo(0, true);
                }
            });
        }

        if (document.readyState === "loading") {
            document.addEventListener("DOMContentLoaded", function () {
                initScrollSmoother();
                initLazySvgObjects();
            });
        } else {
            initScrollSmoother();
            initLazySvgObjects();
        }

        function initLazySvgObjects() {
            if (window.__cmLazyObjectsInit) return;
            window.__cmLazyObjectsInit = true;
            var objs = document.querySelectorAll("object[data-cmg-src]");
            if (!objs.length) return;

            function setSvgPlaying(obj, playing) {
                if (!obj) return;
                obj.dataset.cmgSvgWantPlay = playing ? "1" : "0";
                try {
                    var doc = obj.contentDocument;
                    if (!doc || !doc.documentElement) return;
                    var root = doc.documentElement;
                    if (playing) {
                        if (typeof root.unpauseAnimations === "function") root.unpauseAnimations();
                        var pausedStyle = doc.getElementById("cmg-svg-pause-style");
                        if (pausedStyle) pausedStyle.disabled = true;
                    } else {
                        if (typeof root.pauseAnimations === "function") root.pauseAnimations();
                        var styleEl = doc.getElementById("cmg-svg-pause-style");
                        if (!styleEl) {
                            styleEl = doc.createElementNS("http://www.w3.org/2000/svg", "style");
                            styleEl.id = "cmg-svg-pause-style";
                            styleEl.textContent = "*,*::before,*::after{animation-play-state:paused!important;}";
                            root.appendChild(styleEl);
                        }
                        styleEl.disabled = false;
                    }
                } catch (e) { }
            }
            window.__cmSetSvgPlaying = setSvgPlaying;

            var playObserver = ("IntersectionObserver" in window)
                ? new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.target.dataset.cmgScManaged === "1") return;
                        setSvgPlaying(entry.target, entry.isIntersecting);
                    });
                }, { rootMargin: "180px 0px" })
                : null;

            function hydrate(obj) {
                if (!obj) return;
                var src = obj.getAttribute("data-cmg-src");
                if (!src || obj.getAttribute("data")) return;
                obj.removeAttribute("data-cmg-src");
                obj.addEventListener("load", function () {
                    if (obj.dataset.cmgScManaged === "1") {
                        setSvgPlaying(obj, obj.dataset.cmgSvgWantPlay === "1");
                    } else if (playObserver) {
                        playObserver.observe(obj);
                    }
                }, { once: true });
                obj.setAttribute("data", src);
            }
            window.__cmHydrateSvgObject = hydrate;

            if ("IntersectionObserver" in window) {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            io.unobserve(entry.target);
                            if (entry.target.classList && entry.target.classList.contains("cm-sc-wrapper")) {
                                entry.target.querySelectorAll("object[data-cmg-src]").forEach(hydrate);
                            } else {
                                hydrate(entry.target);
                            }
                        }
                    });
                }, { rootMargin: "900px 0px" });

                var scWrappers = document.querySelectorAll(".cm-sc-wrapper");
                scWrappers.forEach(function (sc) {
                    if (sc.querySelector("object[data-cmg-src]")) {
                        io.observe(sc);
                    }
                });

                objs.forEach(function (obj) {
                    if (!obj.closest || !obj.closest(".cm-sc-wrapper")) {
                        io.observe(obj);
                    }
                });
            } else {
                objs.forEach(hydrate);
            }
        }

        window.__cmScheduleRefresh = (function () {
            var rafId = 0;
            var timerId = 0;
            return function (delayMs) {
                if (typeof ScrollTrigger === "undefined") return;
                if (timerId) clearTimeout(timerId);
                var wait = typeof delayMs === "number" ? delayMs : 60;
                timerId = setTimeout(function () {
                    timerId = 0;
                    if (rafId) cancelAnimationFrame(rafId);
                    rafId = requestAnimationFrame(function () {
                        rafId = 0;
                        if (typeof ScrollTrigger.sort === "function") {
                            ScrollTrigger.sort();
                        }
                        ScrollTrigger.refresh();
                    });
                }, wait);
            };
        })();

        var smootherResizeTimer = null;
        var lastSmootherW = window.innerWidth;
        window.addEventListener("resize", function () {
            if (Math.abs(window.innerWidth - lastSmootherW) < 4) return;
            lastSmootherW = window.innerWidth;
            if (smootherResizeTimer) clearTimeout(smootherResizeTimer);
            smootherResizeTimer = setTimeout(function () {
                if (window.innerWidth > 767) {
                    initScrollSmoother();
                }
                if (window.__cmScheduleRefresh) {
                    window.__cmScheduleRefresh(0);
                }
            }, 180);
        });
    })();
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
                            window.__cmScrollToY(y);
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
                    anticipatePin: 1,
                    refreshPriority: 10,
                    scrub: 0.35,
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
                        window.__cmScrollToY(targetY);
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

            if (window.__cmScheduleRefresh) {
                window.__cmScheduleRefresh(50);
            } else {
                if (typeof ScrollTrigger.sort === "function") {
                    ScrollTrigger.sort();
                }
                ScrollTrigger.refresh();
            }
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
                    requestAnimationFrame(function () {
                        track.classList.remove("is-instant");
                    });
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

            if (window.innerWidth > 767 && scrollEnabled && typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {
                gsap.registerPlugin(ScrollTrigger);

                var scrollDistance = Math.max(450, (total - 1) * 450);

                stInstance = ScrollTrigger.create({
                    trigger: section,
                    start: "center center",
                    end: "+=" + scrollDistance,
                    pin: true,
                    pinSpacing: true,
                    anticipatePin: 1,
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
                    window.__cmScrollToY(scrollY);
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
                    if (window.__cmScheduleRefresh) {
                        window.__cmScheduleRefresh(80);
                    }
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

        var activeCardIdx = -1;
        function setActive(index) {
            if (index === activeCardIdx) return;
            activeCardIdx = index;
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

            wrapper.classList.add("cm-sc-gsap-pinned");
            wrapper.style.display = "flex";
            wrapper.style.flexDirection = "row";
            wrapper.style.flexWrap = "nowrap";
            wrapper.style.alignItems = "center";
            wrapper.style.height = "100vh";
            wrapper.style.minHeight = "100vh";
            wrapper.style.marginTop = "-100px";
            wrapper.style.overflow = "hidden";
            wrapper.style.boxSizing = "border-box";

            var aside = wrapper.querySelector("aside");
            if (aside) {
                aside.style.marginTop = "0px";
                aside.style.top = "auto";
            }

            stage.classList.add("cm-sc-gsap-active");
            stage.style.flex = "1 1 0%";
            stage.style.minWidth = "0";
            stage.style.position = "relative";
            stage.style.overflow = "visible";
            stage.style.gap = "0px";
            stage.style.paddingBottom = "0px";

            var topBuffer = 16;
            var measuredMaxH = 0;
            var entryOffset = 720;

            var measuredViewportW = 0;
            function measureAndApply(shouldRefresh) {
                var vpW = window.innerWidth || 0;
                if (measuredMaxH > 0 && Math.abs(vpW - measuredViewportW) < 4) {
                    return;
                }
                measuredViewportW = vpW;
                var nextMax = 0;
                cards.forEach(function (card) {
                    card.style.height = "auto";
                    card.style.backgroundColor = "#ffffff";
                });
                cards.forEach(function (card) {
                    var h = Math.max(card.scrollHeight || 0, card.offsetHeight || 0);
                    if (h > nextMax) nextMax = h;
                });

                nextMax = Math.ceil(nextMax) + 12;
                if (nextMax < 120) return;

                var changed = Math.abs(nextMax - measuredMaxH) > 2;
                if (!changed && measuredMaxH > 0) {
                    cards.forEach(function (card) {
                        card.style.height = measuredMaxH + "px";
                    });
                    return;
                }

                measuredMaxH = nextMax;
                var vh = window.innerHeight || 900;
                var stageTop = Math.max(0, (vh - (measuredMaxH + topBuffer)) * 0.5);
                entryOffset = Math.max(measuredMaxH + 32, Math.ceil(vh - stageTop) + 24);
                stage.style.height = (measuredMaxH + topBuffer) + "px";

                cards.forEach(function (card) {
                    card.style.top = topBuffer + "px";
                    card.style.height = measuredMaxH + "px";
                });

                if (shouldRefresh && typeof ScrollTrigger !== "undefined") {
                    if (window.__cmScheduleRefresh) {
                        window.__cmScheduleRefresh(50);
                    } else {
                        ScrollTrigger.sort();
                        ScrollTrigger.refresh();
                    }
                }
            }

            var cardObjects = [];
            cards.forEach(function (card, i) {
                card.style.transition = "none";
                card.style.position = "absolute";
                card.style.top = topBuffer + "px";
                card.style.left = "0";
                card.style.width = "100%";
                card.style.overflow = "hidden";
                card.style.contain = "layout style paint";
                card.style.backfaceVisibility = "hidden";
                card.style.willChange = "transform";
                card.style.zIndex = String(i + 1);
                card.style.backgroundColor = "#ffffff";

                var obj = card.querySelector("object");
                if (obj) {
                    obj.dataset.cmgScManaged = "1";
                }
                cardObjects.push(obj);
            });

            measureAndApply(false);

            cards.forEach(function (card, i) {
                if (i === 0) {
                    gsap.set(card, { y: 0, scale: 1, opacity: 1, force3D: true, visibility: "visible" });
                } else {
                    gsap.set(card, { y: entryOffset, scale: 1, opacity: 1, force3D: true, visibility: "visible" });
                }
            });

            var scWrapperVisible = false;
            var lastSvgWindowKey = "";
            function syncSvgPlayback(force) {
                var t = typeof tl !== "undefined" ? tl.time() : 0;
                var idx = Math.min(cards.length - 1, Math.max(0, Math.round(t)));
                setActive(idx);

                var key = (scWrapperVisible ? "1:" : "0:") + Math.floor(t * 20);
                if (!force && key === lastSvgWindowKey) return;
                lastSvgWindowKey = key;

                cardObjects.forEach(function (obj, k) {
                    if (!obj) return;
                    var shouldPlay = scWrapperVisible && t >= (k - 0.96) && t < (k + 0.99);
                    if (typeof window.__cmSetSvgPlaying === "function") {
                        window.__cmSetSvgPlaying(obj, shouldPlay);
                    }
                });
            }

            var tl = gsap.timeline({
                defaults: { ease: "none" }
            });
            tl.addLabel("sc-0", 0);
            for (var i = 1; i < cards.length; i++) {
                var stepStart = i - 1;
                for (var p = 0; p < i; p++) {
                    var depth = i - p;
                    tl.to(
                        cards[p],
                        {
                            y: -(depth * 14),
                            scale: Math.max(0.92, 1 - depth * 0.03),
                            force3D: true,
                            duration: 1,
                            ease: "none"
                        },
                        stepStart
                    );
                }
                tl.fromTo(
                    cards[i],
                    { y: function () { return entryOffset; }, scale: 1, force3D: true },
                    { y: 0, scale: 1, force3D: true, duration: 1, ease: "none" },
                    stepStart
                );
                tl.addLabel("sc-" + i, i);
            }

            var hasSmoother = typeof ScrollSmoother !== "undefined" && typeof ScrollSmoother.get === "function" && Boolean(ScrollSmoother.get());
            var totalScroll = Math.max(520, (cards.length - 1) * 520);
            var st = ScrollTrigger.create({
                trigger: wrapper,
                start: "top top",
                end: "+=" + totalScroll,
                pin: true,
                pinSpacing: true,
                anticipatePin: hasSmoother ? 0 : 1,
                refreshPriority: 5,
                scrub: hasSmoother ? true : 0.15,
                animation: tl,
                invalidateOnRefresh: true,
                onUpdate: function () {
                    syncSvgPlayback(false);
                },
                onLeaveBack: function () {
                    setActive(0);
                    syncSvgPlayback(true);
                },
                onLeave: function () {
                    setActive(cards.length - 1);
                    syncSvgPlayback(true);
                }
            });

            if ("IntersectionObserver" in window) {
                var scVisObs = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        scWrapperVisible = entry.isIntersecting;
                        if (scWrapperVisible && typeof window.__cmHydrateSvgObject === "function") {
                            cardObjects.forEach(function (obj) {
                                if (obj && obj.hasAttribute("data-cmg-src")) {
                                    window.__cmHydrateSvgObject(obj);
                                }
                            });
                        }
                        syncSvgPlayback(true);
                    });
                }, { rootMargin: "220px 0px" });
                scVisObs.observe(wrapper);
            } else {
                scWrapperVisible = true;
                syncSvgPlayback(true);
            }

            var resizeTimer = null;
            function scheduleSizeCheck() {
                if (resizeTimer) clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function () {
                    measureAndApply(true);
                }, 120);
            }

            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(function () {
                    measuredViewportW = 0;
                    scheduleSizeCheck();
                });
            }
            window.addEventListener("resize", scheduleSizeCheck, { passive: true });

            btns.forEach(function (btn, idx) {
                btn.addEventListener("click", function (e) {
                    e.preventDefault();
                    setActive(idx);
                    var targetY = typeof st.labelToScroll === "function"
                        ? st.labelToScroll("sc-" + idx)
                        : st.start + (idx / Math.max(0.01, tl.duration())) * (st.end - st.start);
                    window.__cmScrollToY(targetY);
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
                        window.__cmScrollToY(y);
                    }
                });
            });
        }
    }

    function initAll() {
        document.querySelectorAll(".cm-sc-wrapper").forEach(initSidebarCards);
        if (window.__cmScheduleRefresh) {
            window.__cmScheduleRefresh(60);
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
    if (typeof window.__cmInitResultsCharts === "function") {
        window.__cmInitResultsCharts();
    }
    if (window.__cmScheduleRefresh) {
        window.__cmScheduleRefresh(120);
    }
});

/* =========================================================================
   4. SCROLL EXPAND / SHRINK / TEXT REVEAL (merged from cmg-scroll-expand.js)
   ========================================================================= */
(function () {
    "use strict";

    var SELECTOR = ".cmg-scroll-expand, .scroll-expand";

    function initScrollExpand() {
        if (typeof gsap === "undefined" || typeof ScrollTrigger === "undefined") {
            return;
        }

        gsap.registerPlugin(ScrollTrigger);

        var elements = Array.prototype.slice.call(document.querySelectorAll(SELECTOR));
        var mtElements = Array.prototype.slice.call(document.querySelectorAll(".cmg-mt-scroll-expand"));
        if (!elements.length && !mtElements.length) return;

        var reducedMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        if (reducedMotion) return;

        var hasSmoother = typeof ScrollSmoother !== "undefined" && typeof ScrollSmoother.get === "function" && Boolean(ScrollSmoother.get());

        mtElements.forEach(function (el) {
            if (el.dataset.cmgMtExpandInit === "1") return;
            el.dataset.cmgMtExpandInit = "1";

            var winW = window.innerWidth || document.documentElement.clientWidth;
            var mtStartScale = winW <= 767 ? 0.9 : 0.82;

            var backdrop = el.querySelector(".cmg-mt-tour-backdrop");
            var modal = el.querySelector(".cmg-mt-tour-modal");
            var modalShown = false;

            function setModalVisible(show) {
                if (!modal || show === modalShown) return;
                modalShown = show;
                if (backdrop) {
                    backdrop.classList.toggle("is-visible", show);
                    gsap.to(backdrop, {
                        opacity: show ? 1 : 0,
                        duration: show ? 0.34 : 0.22,
                        ease: show ? "power2.out" : "power2.in",
                        overwrite: "auto"
                    });
                }
                modal.classList.toggle("is-visible", show);
                gsap.to(modal, {
                    opacity: show ? 1 : 0,
                    y: show ? 0 : 18,
                    scale: show ? 1 : 0.94,
                    duration: show ? 0.38 : 0.24,
                    ease: show ? "power3.out" : "power2.in",
                    overwrite: "auto"
                });
            }

            if (backdrop && modal) {
                backdrop.addEventListener("click", function (e) {
                    if (e.target === backdrop) {
                        setModalVisible(false);
                    }
                });
            }

            if (modal) {
                var playBtn = modal.querySelector(".cmg-mt-tour-play");
                var ctaLink = modal.querySelector(".cmg-mt-tour-cta");
                if (playBtn && ctaLink) {
                    playBtn.addEventListener("click", function () {
                        var href = ctaLink.getAttribute("href");
                        if (href && href !== "#") {
                            ctaLink.click();
                        } else {
                            setModalVisible(false);
                        }
                    });
                }
                if (ctaLink) {
                    ctaLink.addEventListener("click", function (e) {
                        if (ctaLink.getAttribute("href") === "#") {
                            e.preventDefault();
                            setModalVisible(false);
                        }
                    });
                }
            }

            gsap.fromTo(
                el,
                {
                    scale: mtStartScale,
                    force3D: true,
                    transformOrigin: "center center"
                },
                {
                    scale: 1,
                    force3D: true,
                    ease: "none",
                    scrollTrigger: {
                        trigger: el,
                        start: "top 90%",
                        end: "center 52%",
                        scrub: hasSmoother ? true : 0.35,
                        refreshPriority: -35,
                        invalidateOnRefresh: true,
                        onUpdate: function (self) {
                            if (modal) {
                                setModalVisible(self.progress >= 0.88);
                            }
                        }
                    }
                }
            );
        });

        elements.forEach(function (el) {
            if (el.dataset.cmgExpandInit === "1") return;
            el.dataset.cmgExpandInit = "1";

            var rect = el.getBoundingClientRect();
            var winW = window.innerWidth || document.documentElement.clientWidth;
            var bgLayer = el.querySelector(".cmg-ic-cta-bg");

            if (bgLayer) {
                var targetScaleX = winW / Math.max(320, rect.width || winW);
                gsap.fromTo(
                    bgLayer,
                    {
                        scaleX: 1,
                        borderRadius: "24px",
                        transformOrigin: "center center"
                    },
                    {
                        scaleX: targetScaleX,
                        borderRadius: "0px",
                        force3D: true,
                        ease: "none",
                        scrollTrigger: {
                            trigger: el,
                            start: "top 90%",
                            end: "top 30%",
                            scrub: 0.6,
                            refreshPriority: -40,
                            invalidateOnRefresh: true
                        }
                    }
                );
                return;
            }

            var startScale = (rect.width > 0 && rect.width < winW - 20)
                ? Math.max(0.76, Math.min(0.96, rect.width / winW))
                : (winW <= 767 ? 0.92 : 0.84);

            el.style.width = "100vw";
            el.style.maxWidth = "100vw";
            el.style.marginLeft = "calc(50% - 50vw)";
            el.style.marginRight = "calc(50% - 50vw)";
            el.style.clipPath = "none";
            el.style.willChange = "transform";
            el.style.backfaceVisibility = "hidden";

            gsap.fromTo(
                el,
                {
                    scale: startScale,
                    transformOrigin: "center center"
                },
                {
                    scale: 1,
                    force3D: true,
                    ease: "none",
                    scrollTrigger: {
                        trigger: el,
                        start: "top 90%",
                        end: "top 30%",
                        scrub: 0.6,
                        refreshPriority: -40,
                        invalidateOnRefresh: true
                    }
                }
            );
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initScrollExpand);
    } else {
        initScrollExpand();
    }

    if (window.elementorFrontend && window.elementorFrontend.hooks) {
        window.elementorFrontend.hooks.addAction("frontend/element_ready/global", function () {
            setTimeout(initScrollExpand, 120);
        });
    }
})();

(function () {
    "use strict";

    function initScrollShrink() {
        if (window.innerWidth <= 767) return;
        if (typeof gsap === "undefined" || typeof ScrollTrigger === "undefined") {
            return;
        }
        gsap.registerPlugin(ScrollTrigger);

        var items = document.querySelectorAll(".cm-scroll-shrink");
        if (!items.length) return;

        items.forEach(function (el) {
            if (el.classList.contains("orbit-copy") || el.dataset.cmShrinkInit === "1") return;
            el.dataset.cmShrinkInit = "1";
            el.style.willChange = "transform, opacity";
            el.style.backfaceVisibility = "hidden";

            gsap.fromTo(
                el,
                {
                    scale: 1,
                    opacity: 1,
                    force3D: true,
                    transformOrigin: "center bottom"
                },
                {
                    scale: 0.85,
                    opacity: 0.5,
                    force3D: true,
                    ease: "none",
                    scrollTrigger: {
                        trigger: el,
                        start: "center 45%",
                        end: "bottom 10%",
                        scrub: 0.6,
                        refreshPriority: -30,
                        invalidateOnRefresh: true
                    }
                }
            );
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initScrollShrink);
    } else {
        initScrollShrink();
    }
})();

(function () {
    "use strict";

    function splitWordsInElement(root) {
        var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null, false);
        var textNodes = [];
        var node;
        while ((node = walker.nextNode())) {
            if (node.nodeValue && node.nodeValue.trim() !== "") {
                textNodes.push(node);
            }
        }

        var wordSpans = [];
        textNodes.forEach(function (tNode) {
            var parentEl = tNode.parentNode;
            var parentCS = parentEl && parentEl !== root ? window.getComputedStyle(parentEl) : null;
            var isGradientText = parentCS && (
                parentCS.webkitBackgroundClip === "text" ||
                parentCS.backgroundClip === "text"
            );

            if (isGradientText && parentEl.dataset.cmTrGrad !== "1") {
                parentEl.dataset.cmTrGrad = "1";
                parentEl.classList.add("cm-tr-word");
                parentEl.style.opacity = "0.22";
                wordSpans.push(parentEl);
                return;
            }

            var parts = tNode.nodeValue.split(/(\s+)/);
            var frag = document.createDocumentFragment();
            parts.forEach(function (part) {
                if (!part) return;
                if (/^\s+$/.test(part)) {
                    frag.appendChild(document.createTextNode(part));
                } else {
                    var span = document.createElement("span");
                    span.className = "cm-tr-word";
                    span.style.opacity = "0.22";
                    span.textContent = part;
                    frag.appendChild(span);
                    wordSpans.push(span);
                }
            });
            tNode.parentNode.replaceChild(frag, tNode);
        });

        return wordSpans;
    }

    function initTextReveal() {
        if (window.innerWidth <= 767) return;
        if (typeof gsap === "undefined" || typeof ScrollTrigger === "undefined") {
            return;
        }
        gsap.registerPlugin(ScrollTrigger);

        var targets = document.querySelectorAll(".cm-text-reveal");
        if (!targets.length) return;

        targets.forEach(function (el) {
            if (el.dataset.cmTrInit === "1") return;
            el.dataset.cmTrInit = "1";

            var words = splitWordsInElement(el);
            if (!words.length) return;

            gsap.to(words, {
                opacity: 1,
                stagger: 0.08,
                ease: "none",
                scrollTrigger: {
                    trigger: el,
                    start: "top 80%",
                    end: "bottom 45%",
                    scrub: 0.35,
                    refreshPriority: -30,
                    invalidateOnRefresh: true
                }
            });
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initTextReveal);
    } else {
        initTextReveal();
    }
})();

/* =========================================================================
   5. CM RESULTS CHART (3D) (merged from results-chart.js)
   ========================================================================= */
(function () {
    "use strict";

    function initResultsChart(section) {
        if (!section || section.dataset.cmRcInit === "1" || typeof THREE === "undefined") return;
        section.dataset.cmRcInit = "1";

        var canvas = section.querySelector(".cm-rc-canvas");
        if (!canvas) return;

        var width = section.clientWidth || 1000;
        var height = section.clientHeight || 520;

        var scene = new THREE.Scene();
        var camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 100);
        camera.position.z = 10;

        var renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: true });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));
        renderer.setSize(width, height, false);

        var halfH = Math.tan((45 * Math.PI) / 360) * 10;
        var halfW = halfH * (width / height);

        var cols = 64;
        var rows = 32;
        var count = cols * rows;
        var positions = new Float32Array(count * 3);
        var basePositions = new Float32Array(count * 3);
        var colors = new Float32Array(count * 3);
        var mixColors = new Float32Array(count * 3);
        var baseFades = new Float32Array(count);
        var currFades = new Float32Array(count);

        var cBlue = new THREE.Color("#5b8def");
        var cGreen = new THREE.Color("#36d462");

        var idx = 0;
        for (var ix = 0; ix < cols; ix++) {
            for (var iy = 0; iy < rows; iy++) {
                var u = ix / (cols - 1);
                var v = iy / (rows - 1);
                var x = (u - 0.5) * (halfW * 2);
                var y = (v - 0.5) * (halfH * 2);

                positions[idx * 3] = x;
                positions[idx * 3 + 1] = y;
                positions[idx * 3 + 2] = 0;

                basePositions[idx * 3] = x;
                basePositions[idx * 3 + 1] = y;
                basePositions[idx * 3 + 2] = 0;

                var mix = cBlue.clone().lerp(cGreen, u);
                mixColors[idx * 3] = mix.r;
                mixColors[idx * 3 + 1] = mix.g;
                mixColors[idx * 3 + 2] = mix.b;

                var diag = u * 0.8 + 0.04;
                var distFromLine = Math.abs(v - diag);
                var fade = Math.max(0, 1 - distFromLine / 0.16) * 0.65;
                baseFades[idx] = fade;
                currFades[idx] = fade;

                colors[idx * 3] = mix.r;
                colors[idx * 3 + 1] = mix.g;
                colors[idx * 3 + 2] = mix.b;
                idx++;
            }
        }

        var dotGeo = new THREE.BufferGeometry();
        dotGeo.setAttribute("position", new THREE.BufferAttribute(positions, 3));
        dotGeo.setAttribute("color", new THREE.BufferAttribute(colors, 3));
        dotGeo.setAttribute("aAlpha", new THREE.BufferAttribute(currFades, 1));

        var dpr = Math.min(window.devicePixelRatio || 1, 1.5);
        var dotMat = new THREE.ShaderMaterial({
            transparent: true,
            depthWrite: false,
            uniforms: {
                uSize: { value: 6.0 * dpr }
            },
            vertexShader: [
                "attribute vec3 color;",
                "attribute float aAlpha;",
                "varying vec3 vColor;",
                "varying float vAlpha;",
                "uniform float uSize;",
                "void main() {",
                "  vColor = color;",
                "  vAlpha = aAlpha;",
                "  vec4 mvPosition = modelViewMatrix * vec4(position, 1.0);",
                "  gl_PointSize = uSize * (10.0 / -mvPosition.z);",
                "  gl_Position = projectionMatrix * mvPosition;",
                "}"
            ].join("\n"),
            fragmentShader: [
                "varying vec3 vColor;",
                "varying float vAlpha;",
                "void main() {",
                "  if (vAlpha <= 0.005) discard;",
                "  float d = length(gl_PointCoord - vec2(0.5));",
                "  float circle = 1.0 - smoothstep(0.32, 0.5, d);",
                "  if (circle <= 0.01) discard;",
                "  vec3 srgb = pow(max(vColor, vec3(0.0)), vec3(0.4545));",
                "  gl_FragColor = vec4(srgb, vAlpha * circle);",
                "}"
            ].join("\n")
        });
        var points = new THREE.Points(dotGeo, dotMat);
        scene.add(points);

        var mouseX = 999;
        var mouseY = 999;
        var isHovering = false;
        var settleFrames = 0;

        section.addEventListener("mousemove", function (e) {
            var rect = section.getBoundingClientRect();
            var curHalfH = Math.tan((45 * Math.PI) / 360) * 10;
            var curHalfW = curHalfH * ((rect.width || 1) / (rect.height || 1));
            mouseX = ((e.clientX - rect.left) / rect.width - 0.5) * (curHalfW * 2);
            mouseY = -((e.clientY - rect.top) / rect.height - 0.5) * (curHalfH * 2);
            isHovering = true;
            settleFrames = 60;
            if (isVisible && !rafId) animate();
        });
        section.addEventListener("mouseleave", function () {
            mouseX = 999;
            mouseY = 999;
            isHovering = false;
            settleFrames = 60;
            if (isVisible && !rafId) animate();
        });

        var isVisible = true;
        var rafId = null;
        renderer.render(scene, camera);

        function animate() {
            if (!isVisible || (!isHovering && settleFrames <= 0)) {
                rafId = null;
                return;
            }
            if (!isHovering) settleFrames--;
            var posAttr = dotGeo.attributes.position;
            var alphaAttr = dotGeo.attributes.aAlpha;
            var arr = posAttr.array;
            var hoverRadius = 2.4;

            for (var j = 0; j < count; j++) {
                var bx = basePositions[j * 3];
                var by = basePositions[j * 3 + 1];
                var dx = bx - mouseX;
                var dy = by - mouseY;
                var dist = Math.sqrt(dx * dx + dy * dy);
                var targetX = bx;
                var targetY = by;
                var targetZ = 0;
                var hoverReveal = 0;

                if (dist < hoverRadius && dist > 0.001) {
                    var t = 1 - dist / hoverRadius;
                    var force = t * 0.35;
                    targetX = bx + (dx / dist) * force;
                    targetY = by + (dy / dist) * force;
                    targetZ = force * 0.8;
                    hoverReveal = Math.pow(t, 1.35) * 0.85;
                }

                arr[j * 3] += (targetX - arr[j * 3]) * 0.14;
                arr[j * 3 + 1] += (targetY - arr[j * 3 + 1]) * 0.14;
                arr[j * 3 + 2] += (targetZ - arr[j * 3 + 2]) * 0.14;

                var targetFade = Math.min(0.9, baseFades[j] + hoverReveal);
                currFades[j] += (targetFade - currFades[j]) * 0.16;
            }
            posAttr.needsUpdate = true;
            alphaAttr.needsUpdate = true;
            renderer.render(scene, camera);
            rafId = requestAnimationFrame(animate);
        }

        var svgPath = section.querySelector("svg path");
        if (svgPath && typeof svgPath.getTotalLength === "function") {
            var pathLen = svgPath.getTotalLength();
            svgPath.style.strokeDasharray = pathLen;
            svgPath.style.strokeDashoffset = pathLen;

            if (typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {
                gsap.registerPlugin(ScrollTrigger);
                var isMobileRc = window.innerWidth <= 767;
                ScrollTrigger.create({
                    trigger: section,
                    start: isMobileRc ? "top 85%" : "center center",
                    end: isMobileRc ? "center 45%" : "+=1100",
                    pin: !isMobileRc,
                    pinSpacing: !isMobileRc,
                    anticipatePin: isMobileRc ? 0 : 1,
                    scrub: 0.45,
                    refreshPriority: -25,
                    invalidateOnRefresh: true,
                    onUpdate: function (self) {
                        svgPath.style.strokeDashoffset = String(pathLen * (1 - self.progress));
                    }
                });
            }
        }

        var metricsRevealed = false;
        var metricItems = section.querySelectorAll(".cm-rc-metric");

        if ("IntersectionObserver" in window) {
            var obs = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    isVisible = entry.isIntersecting;
                    if (isVisible && !rafId) animate();
                    if (isVisible && !metricsRevealed) {
                        metricsRevealed = true;
                        metricItems.forEach(function (item, idx) {
                            setTimeout(function () {
                                item.style.opacity = "1";
                                item.style.transform = "translateY(0)";
                            }, idx * 180);
                        });
                    }
                });
            }, { threshold: 0.15 });
            obs.observe(section);
        } else {
            metricItems.forEach(function (item) {
                item.style.opacity = "1";
                item.style.transform = "translateY(0)";
            });
            animate();
        }

        window.addEventListener("resize", function () {
            var w = section.clientWidth || 1000;
            var h = section.clientHeight || 520;
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h, false);
        });
    }

    function initAll() {
        var sections = document.querySelectorAll(".cm-rc-section");
        if (!sections.length) return;

        if ("IntersectionObserver" in window) {
            var lazyObs = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        initResultsChart(entry.target);
                        if (entry.target.dataset.cmRcInit === "1") {
                            observer.unobserve(entry.target);
                        }
                    }
                });
            }, { rootMargin: "200px 0px" });

            sections.forEach(function (sec) {
                if (sec.dataset.cmRcInit !== "1") {
                    lazyObs.observe(sec);
                }
            });
        } else {
            sections.forEach(initResultsChart);
        }
    }

    window.__cmInitResultsCharts = initAll;

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initAll);
    } else {
        initAll();
    }

    if (window.elementorFrontend && window.elementorFrontend.hooks) {
        window.elementorFrontend.hooks.addAction("frontend/element_ready/cm_results_chart.default", initAll);
    }
})();

/* =========================================================================
   6. CM CASE STUDY SHOWCASE ACCORDION (merged from case-study-accordion.js)
   ========================================================================= */
(function () {
    "use strict";

    function initCaseStudyAccordion(section) {
        if (!section || section.dataset.cmCsInit === "1") return;
        section.dataset.cmCsInit = "1";

        var cards = Array.prototype.slice.call(section.querySelectorAll(".cm-cs-card"));
        if (!cards.length) return;

        var total = cards.length;
        var activeIndex = total >= 3 ? 2 : 0;

        var autoplayEnabled = section.getAttribute("data-autoplay") === "true";
        var autoplaySpeed = parseInt(section.getAttribute("data-speed"), 10) || 4000;
        if (autoplaySpeed < 1500) autoplaySpeed = 4000;

        var isHovered = false;
        var timer = null;

        if (window.innerWidth > 767 && typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {
            gsap.registerPlugin(ScrollTrigger);
            section.setAttribute("data-scroll-scrub", "1");
            section.style.setProperty("--cm-cs-p", "0");

            ScrollTrigger.create({
                trigger: section,
                start: "top top",
                end: "+=1000",
                pin: true,
                pinSpacing: true,
                anticipatePin: 1,
                scrub: 0.45,
                refreshPriority: -35,
                invalidateOnRefresh: true,
                onLeave: function () {
                    section.removeAttribute("data-scroll-scrub");
                },
                onEnterBack: function () {
                    section.setAttribute("data-scroll-scrub", "1");
                },
                onUpdate: function (self) {
                    var p = Math.max(0, Math.min(1, self.progress));
                    section.style.setProperty("--cm-cs-p", p.toFixed(4));
                }
            });
        }

        function setActive(index) {
            activeIndex = ((index % total) + total) % total;
            cards.forEach(function (card, i) {
                var isAct = i === activeIndex;
                card.classList.toggle("is-active", isAct);
                card.setAttribute("aria-expanded", isAct ? "true" : "false");
            });
        }

        function stopAutoplay() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        function startAutoplay() {
            stopAutoplay();
            if (!autoplayEnabled || isHovered || total <= 1) return;
            timer = setInterval(function () {
                setActive(activeIndex + 1);
            }, autoplaySpeed);
        }

        cards.forEach(function (card, idx) {
            card.addEventListener("mouseenter", function () {
                if (section.hasAttribute("data-scroll-scrub")) return;
                isHovered = true;
                stopAutoplay();
                setActive(idx);
            });

            card.addEventListener("focusin", function () {
                if (section.hasAttribute("data-scroll-scrub")) return;
                isHovered = true;
                stopAutoplay();
                setActive(idx);
            });

            card.addEventListener("click", function (e) {
                if (e.target.closest("a.cm-cs-btn")) return;
                if (activeIndex !== idx) {
                    setActive(idx);
                    stopAutoplay();
                    if (!isHovered) {
                        startAutoplay();
                    }
                }
            });
        });

        section.addEventListener("mouseleave", function () {
            isHovered = false;
            startAutoplay();
        });

        section.addEventListener("focusout", function (e) {
            if (!section.contains(e.relatedTarget)) {
                isHovered = false;
                startAutoplay();
            }
        });

        setActive(activeIndex);
        startAutoplay();
    }

    function initAll() {
        var sections = document.querySelectorAll(".cm-cs-section");
        sections.forEach(initCaseStudyAccordion);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initAll);
    } else {
        initAll();
    }

    if (window.elementorFrontend && window.elementorFrontend.hooks) {
        window.elementorFrontend.hooks.addAction("frontend/element_ready/cm_case_studies.default", function ($scope) {
            var root = $scope && $scope[0] ? $scope[0] : null;
            var section = root ? root.querySelector(".cm-cs-section") : null;
            if (section) {
                section.dataset.cmCsInit = "0";
                initCaseStudyAccordion(section);
            } else {
                setTimeout(initAll, 120);
            }
        });

        window.elementorFrontend.hooks.addAction("frontend/element_ready/shortcode.default", function () {
            setTimeout(initAll, 120);
        });
    }
})();

/* =========================================================================
   7. ORBITAL INTEGRATIONS SCROLL (cmg_orbit_integrations shortcode)
   ========================================================================= */
(function () {
    "use strict";

    function initOrbitSection(section) {
        if (!section || section.dataset.cmOrbitInit === "1") return;
        section.dataset.cmOrbitInit = "1";

        var stage = section.querySelector(".orbit-stage");
        var field = section.querySelector(".orbit-field");
        var copy = section.querySelector(".orbit-copy");
        var cue = section.querySelector(".scroll-cue");
        if (!stage || !field || !copy || !cue) return;

        var existingNodes = Array.prototype.slice.call(field.querySelectorAll(".orbit-node"));
        var rings;

        if (existingNodes.length > 0) {
            var outerNodes = existingNodes.filter(function (n) { return n.getAttribute("data-ring") !== "1"; });
            var innerNodes = existingNodes.filter(function (n) { return n.getAttribute("data-ring") === "1"; });
            if (!innerNodes.length) {
                var half = Math.ceil(outerNodes.length / 2);
                innerNodes = outerNodes.slice(half);
                outerNodes = outerNodes.slice(0, half);
            }
            rings = [outerNodes, innerNodes].map(function (ringNodes, ring) {
                return ringNodes.map(function (node, i) {
                    return {
                        node: node,
                        angle: (i / ringNodes.length) * Math.PI * 2 + (ring === 0 ? -Math.PI * 0.37 : -Math.PI * 0.5)
                    };
                });
            });
        } else {
            var outer = [
                ["Analytics", "A", "#3158D9"], ["Campaigns", "C", "#0E9F9B"],
                ["Reporting", "R", "#7D45D9"], ["Audience", "Au", "#EA638C"],
                ["Commerce", "Co", "#E9A13B", "#25345B"], ["Automation", "At", "#2261AD"],
                ["Data", "D", "#334155"], ["Insights", "I", "#24B3D1", "#142C43"]
            ];
            var inner = [
                ["Email", "E", "#E65151"], ["Search", "S", "#4989F0"],
                ["Social", "So", "#9174D6"], ["Cloud", "Cl", "#394766"],
                ["CRM", "Cr", "#F39F63", "#20304C"], ["Conversion", "Cv", "#42B98B"],
                ["Video", "V", "#D24D9B"], ["Ads", "Ad", "#F0CA58", "#20304C"]
            ];

            rings = [outer, inner].map(function (items, ring) {
                return items.map(function (item, i) {
                    var name = item[0];
                    var abbr = item[1];
                    var fill = item[2];
                    var ink = item[3] || "#fff";
                    var image = item[4];

                    var node = document.createElement("div");
                    node.className = "orbit-node";
                    var tile = document.createElement("div");
                    tile.className = "orbit-tile";
                    tile.style.setProperty("--fill", fill);
                    tile.style.setProperty("--ink", ink);
                    if (image) {
                        var img = document.createElement("img");
                        img.src = image;
                        img.alt = name || "";
                        tile.appendChild(img);
                    } else {
                        tile.textContent = abbr;
                    }
                    node.appendChild(tile);
                    field.appendChild(node);

                    return {
                        node: node,
                        angle: (i / items.length) * Math.PI * 2 + (ring === 0 ? -Math.PI * 0.37 : -Math.PI * 0.5)
                    };
                });
            });
        }

        var clamp = function (n) { return Math.max(0, Math.min(1, n)); };
        var smooth = function (a, b, x) {
            var t = clamp((x - a) / (b - a));
            return t * t * (3 - 2 * t);
        };
        var mix = function (a, b, t) { return a + (b - a) * t; };

        var state = { entrance: 0, progress: 0, afterShrink: 0 };
        var w = stage.clientWidth || window.innerWidth;
        var h = stage.clientHeight || window.innerHeight;
        var ptr = { x: 0, y: 0, active: false };
        var resize = function () {
            w = stage.clientWidth || window.innerWidth;
            h = stage.clientHeight || window.innerHeight;
        };
        window.addEventListener("resize", resize);

        window.addEventListener("pointermove", function (ev) {
            var rect = stage.getBoundingClientRect();
            ptr.x = ev.clientX - (rect.left + rect.width * 0.5);
            ptr.y = ev.clientY - (rect.top + rect.height * 0.5);
            ptr.active = ev.clientY >= rect.top - 100 && ev.clientY <= rect.bottom + 100;
        }, { passive: true });
        section.addEventListener("pointerleave", function () {
            ptr.active = false;
        });

        var reduced = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        var startTime = performance.now();

        function easeInOutPower(t, power) {
            return t < 0.5
                ? Math.pow(2, power - 1) * Math.pow(t, power)
                : 1 - Math.pow(-2 * t + 2, power) / 2;
        }

        function render(seconds) {
            var e = state.entrance;
            var p = state.progress;
            var mobile = w < 600;
            var unit = Math.max(0.68, w / 1440);
            var base = Math.min(w, h);
            var entrance = smooth(0, 1, e);

            // slush.dust.tt exact 2-phase ring expansion (0 -> 0.56) & exit (0.56 -> 1.0)
            var expandT = clamp(p / 0.56);
            var exitT = clamp((p - 0.56) / 0.44);
            var outerExpand = easeInOutPower(expandT, 2);
            var innerExpand = easeInOutPower(expandT, 4);
            var exitScale = 1 + 1.5 * Math.pow(exitT, 1.4);

            var r0 = Math.min(base * (mobile ? 0.28 : 0.24), 210);
            var outerRadius = mix(r0 * entrance, 750 * unit, outerExpand) * exitScale;
            var innerRadius = mix(r0 * 0.48 * entrance, 400 * unit, innerExpand) * exitScale;
            var radii = [outerRadius, innerRadius];

            var revealScale = smooth(0, 0.18, Math.max(e * 0.35, p));
            var outerSize = mix(42 * entrance, (mobile ? 108 : 176) * unit, outerExpand) * (0.4 + 0.6 * revealScale) * (1 + exitT * 0.18);
            var innerSize = mix(26 * entrance, (mobile ? 68 : 100) * unit, innerExpand) * (0.4 + 0.6 * revealScale) * (1 + exitT * 0.18);
            var size = [outerSize, innerSize];

            var ringAlphas = [
                smooth(0, 0.2, e) * (1 - smooth(0.68, 0.96, p)),
                smooth(0, 0.2, e) * (1 - smooth(0.76, 1.0, p))
            ];

            var magRadius = mobile ? 240 : 600;
            rings.forEach(function (nodes, ring) {
                var ambient = seconds * ((Math.PI * 2) / 42) * (ring === 0 ? 1 : -1);
                var scrollRot = (ring === 0 ? Math.PI : -Math.PI) * p;
                var spin = ambient + scrollRot;
                nodes.forEach(function (item) {
                    if (typeof item.mx !== "number") {
                        item.mx = 0;
                        item.my = 0;
                    }
                    var a = item.angle + spin;
                    var bx = Math.cos(a) * radii[ring];
                    var by = Math.sin(a) * radii[ring];

                    var targetMx = 0;
                    var targetMy = 0;
                    if (ptr.active && p > 0.01 && p < 0.98) {
                        var dx = ptr.x - bx;
                        var dy = ptr.y - by;
                        var dist = Math.sqrt(dx * dx + dy * dy);
                        if (dist < magRadius && dist > 1) {
                            var falloff = Math.pow(Math.max(0, 1 - dist / magRadius), 2) * 0.45;
                            targetMx = dx * falloff;
                            targetMy = dy * falloff;
                        }
                    }
                    item.mx += (targetMx - item.mx) * 0.06;
                    item.my += (targetMy - item.my) * 0.06;

                    var fx = bx + item.mx;
                    var fy = by + item.my;
                    item.node.style.transform = "translate3d(" + fx + "px," + fy + "px,0) scale(" + (size[ring] / 48) + ")";
                    item.node.style.opacity = ringAlphas[ring];
                });
            });

            var visibility = smooth(0.20, 0.42, p);
            var exitShrink = smooth(0.72, 1.0, p);
            var shrinkT = copy.classList.contains("cm-scroll-shrink") ? Math.max(exitShrink, state.afterShrink) : exitShrink;
            var copyY = (1 - visibility) * 24 - shrinkT * 85;
            var copyFade = 1 - 0.72 * shrinkT;
            copy.style.opacity = visibility * copyFade;
            copy.style.visibility = visibility > 0.001 ? "visible" : "hidden";
            copy.style.transformOrigin = "center center";
            copy.style.transform = "translate3d(0," + copyY + "px,0)";
            cue.style.opacity = Math.max(0, e * (1 - smooth(0.02, 0.2, p)));
        }

        if (reduced) {
            state.entrance = 1;
            state.progress = 0.65;
            render(0);
            return;
        }

        if (typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {
            gsap.registerPlugin(ScrollTrigger);
            ScrollTrigger.addEventListener("refresh", resize);

            var isTickerRunning = false;
            function tickRender() {
                render((performance.now() - startTime) / 1000);
            }
            function setOrbitActive(active) {
                section.classList.toggle("is-orbit-active", active);
                if (active && !isTickerRunning) {
                    isTickerRunning = true;
                    gsap.ticker.add(tickRender);
                } else if (!active && isTickerRunning) {
                    isTickerRunning = false;
                    gsap.ticker.remove(tickRender);
                }
            }

            gsap.to(state, {
                entrance: 1,
                ease: "none",
                scrollTrigger: {
                    trigger: section,
                    start: "top 88%",
                    end: "top top",
                    refreshPriority: -31,
                    scrub: 0.4,
                    invalidateOnRefresh: true,
                    onToggle: function (self) {
                        if (self.isActive) setOrbitActive(true);
                    }
                }
            });
            var isMobileOrbit = window.innerWidth <= 767;
            var pinTween = gsap.to(state, {
                progress: 1,
                ease: "none",
                scrollTrigger: {
                    trigger: section,
                    start: isMobileOrbit ? "top 85%" : "top top",
                    end: isMobileOrbit ? "bottom 20%" : "+=1150",
                    pin: !isMobileOrbit,
                    pinSpacing: !isMobileOrbit,
                    anticipatePin: isMobileOrbit ? 0 : 1,
                    refreshPriority: -32,
                    scrub: 0.4,
                    invalidateOnRefresh: true,
                    onToggle: function (self) {
                        if (self.isActive) setOrbitActive(true);
                    }
                }
            });
            if (!isMobileOrbit && copy.classList.contains("cm-scroll-shrink")) {
                var cachedOrbitH = section.offsetHeight || window.innerHeight;
                ScrollTrigger.addEventListener("refreshInit", function () {
                    cachedOrbitH = section.offsetHeight || window.innerHeight;
                });
                gsap.to(state, {
                    afterShrink: 1,
                    ease: "none",
                    scrollTrigger: {
                        trigger: section,
                        start: function () { return pinTween.scrollTrigger ? pinTween.scrollTrigger.end : "bottom 45%"; },
                        end: function () {
                            var s = pinTween.scrollTrigger ? pinTween.scrollTrigger.end : 0;
                            return s + Math.round(cachedOrbitH * 0.7);
                        },
                        refreshPriority: -33,
                        scrub: 0.6,
                        invalidateOnRefresh: true
                    }
                });
            }

            if ("IntersectionObserver" in window) {
                var obs = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        setOrbitActive(entry.isIntersecting);
                    });
                }, { rootMargin: "50px 0px" });
                obs.observe(section);
            } else {
                setOrbitActive(true);
            }

            render(0);
        } else {
            var target = 0;
            var update = function () {
                var rect = section.getBoundingClientRect();
                target = clamp(-rect.top / Math.max(1, section.offsetHeight - stage.offsetHeight));
            };
            window.addEventListener("scroll", update, { passive: true });
            window.addEventListener("resize", update);
            update();
            function tick(now) {
                state.progress += (target - state.progress) * 0.09;
                render((now - startTime) / 1000);
                requestAnimationFrame(tick);
            }
            requestAnimationFrame(tick);
        }
    }

    function initAllOrbitSections() {
        document.querySelectorAll(".orbit-section").forEach(initOrbitSection);
        if (window.__cmScheduleRefresh) {
            window.__cmScheduleRefresh(60);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initAllOrbitSections);
    } else {
        initAllOrbitSections();
    }

    if (window.elementorFrontend && window.elementorFrontend.hooks) {
        window.elementorFrontend.hooks.addAction("frontend/element_ready/shortcode.default", function () {
            setTimeout(initAllOrbitSections, 120);
        });
    }
})();

/* =========================================================================
   8. HERO (.acs-wrapper) OFFSCREEN PAUSE FOR SMOOTH SCROLLING
   ========================================================================= */
(function () {
    "use strict";

    function initHeroScrollOptimizer() {
        var wrappers = document.querySelectorAll(".acs-wrapper");
        if (!wrappers.length || !("IntersectionObserver" in window)) return;

        var obs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                entry.target.classList.toggle("cm-acs-offscreen", !entry.isIntersecting);
            });
        }, { rootMargin: "150px 0px" });

        wrappers.forEach(function (w) {
            if (w.dataset.cmAcsObs === "1") return;
            w.dataset.cmAcsObs = "1";
            obs.observe(w);
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initHeroScrollOptimizer);
    } else {
        initHeroScrollOptimizer();
    }
})();
