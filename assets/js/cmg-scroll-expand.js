(function () {
    "use strict";

    var SELECTOR = ".cmg-scroll-expand, .scroll-expand";

    function initScrollExpand() {
        if (typeof gsap === "undefined" || typeof ScrollTrigger === "undefined") {
            return;
        }

        gsap.registerPlugin(ScrollTrigger);

        var elements = Array.prototype.slice.call(document.querySelectorAll(SELECTOR));
        if (!elements.length) return;

        var reducedMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        if (reducedMotion) return;

        elements.forEach(function (el) {
            if (el.dataset.cmgExpandInit === "1") return;
            el.dataset.cmgExpandInit = "1";

            var rect = el.getBoundingClientRect();
            var winW = window.innerWidth || document.documentElement.clientWidth;
            var startWidth = el.getAttribute("data-start-width");

            if (!startWidth) {
                if (rect.width > 0 && rect.width < winW - 20) {
                    startWidth = Math.round(rect.width) + "px";
                } else {
                    startWidth = winW <= 767 ? "92%" : "86%";
                }
            }

            var computedRadius = window.getComputedStyle(el).borderRadius;
            var startRadius = (computedRadius && computedRadius !== "0px") ? computedRadius : "28px";

            gsap.fromTo(
                el,
                {
                    width: startWidth,
                    maxWidth: "100vw",
                    marginLeft: "auto",
                    marginRight: "auto",
                    borderRadius: startRadius
                },
                {
                    width: "100vw",
                    maxWidth: "100vw",
                    marginLeft: "calc(50% - 50vw)",
                    marginRight: "calc(50% - 50vw)",
                    borderRadius: "0px",
                    ease: "none",
                    scrollTrigger: {
                        trigger: el,
                        start: "top 85%",
                        end: "top 15%",
                        scrub: 0.6,
                        refreshPriority: -30,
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
        if (typeof gsap === "undefined" || typeof ScrollTrigger === "undefined") {
            return;
        }
        gsap.registerPlugin(ScrollTrigger);

        var items = document.querySelectorAll(".cm-scroll-shrink");
        if (!items.length) return;

        items.forEach(function (el) {
            if (el.dataset.cmShrinkInit === "1") return;
            el.dataset.cmShrinkInit = "1";

            gsap.fromTo(
                el,
                {
                    scale: 1,
                    opacity: 1,
                    transformOrigin: "center bottom"
                },
                {
                    scale: 0.9,
                    opacity: 0.7,
                    ease: "none",
                    scrollTrigger: {
                        trigger: el,
                        start: "top top",
                        end: "bottom top",
                        scrub: 0.6,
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
