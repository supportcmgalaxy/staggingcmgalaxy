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
                    scale: 0.85,
                    opacity: 0.5,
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
                parentEl.style.filter = "grayscale(1)";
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
                filter: "grayscale(0)",
                stagger: 0.08,
                ease: "none",
                scrollTrigger: {
                    trigger: el,
                    start: "top 80%",
                    end: "bottom 45%",
                    scrub: 0.5,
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
