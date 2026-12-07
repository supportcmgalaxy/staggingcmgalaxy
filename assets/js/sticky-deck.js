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
        var headerEl = document.querySelector("header, .elementor-location-header, #masthead, .site-header");
        var adminBar = document.getElementById("wpadminbar");
        var minSafeTop = adminBar ? adminBar.getBoundingClientRect().height : 0;
        if (headerEl) {
            var hRect = headerEl.getBoundingClientRect();
            if (hRect.height > 0 && hRect.bottom > minSafeTop) {
                minSafeTop = hRect.bottom;
            }
        }
        var effectiveTop = Math.max(configuredTop, Math.ceil(minSafeTop) + 12);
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
                anticipatePin: 1,
                scrub: 0.45,
                animation: tl,
                invalidateOnRefresh: true,
                onUpdate: function () {
                    var currentTime = tl.time();
                    var activeIdx = Math.min(cards.length - 1, Math.max(0, Math.floor(currentTime + 0.65)));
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
