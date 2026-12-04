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

            var winW = window.innerWidth || document.documentElement.clientWidth;
            var sideInset = el.getAttribute("data-inset");
            if (!sideInset) {
                sideInset = winW <= 767 ? "16px" : "6%";
            }

            var computedRadius = window.getComputedStyle(el).borderRadius;
            var startRadius = (computedRadius && computedRadius !== "0px") ? computedRadius : "28px";

            // Use clip-path so inner text & images stay 100% stationary while edges expand
            gsap.fromTo(
                el,
                {
                    borderRadius: startRadius,
                    clipPath: "inset(0px " + sideInset + " 0px " + sideInset + " round " + startRadius + ")",
                    webkitClipPath: "inset(0px " + sideInset + " 0px " + sideInset + " round " + startRadius + ")"
                },
                {
                    borderRadius: "0px",
                    clipPath: "inset(0px 0px 0px 0px round 0px)",
                    webkitClipPath: "inset(0px 0px 0px 0px round 0px)",
                    ease: "none",
                    scrollTrigger: {
                        trigger: el,
                        start: "top 45%",
                        end: "top 5%",
                        scrub: 0.6,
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
