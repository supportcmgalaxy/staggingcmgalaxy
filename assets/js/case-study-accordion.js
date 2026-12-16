(function () {
    "use strict";

    function initCaseStudyAccordion(section) {
        if (!section || section.dataset.cmCsInit === "1") return;
        section.dataset.cmCsInit = "1";

        var cards = Array.prototype.slice.call(section.querySelectorAll(".cm-cs-card"));
        if (!cards.length) return;

        var total = cards.length;
        var activeIndex = parseInt(section.getAttribute("data-default-active"), 10);
        if (isNaN(activeIndex) || activeIndex < 0 || activeIndex >= total) {
            activeIndex = 0;
        }

        var autoplayEnabled = section.getAttribute("data-autoplay") === "true";
        var autoplaySpeed = parseInt(section.getAttribute("data-speed"), 10) || 4000;
        if (autoplaySpeed < 1500) autoplaySpeed = 4000;

        var isHovered = false;
        var timer = null;

        if (window.innerWidth > 767) {
            section.setAttribute("data-scroll-scrub", "1");
            var updateScrollScrub = function () {
                var rect = section.getBoundingClientRect();
                var vh = window.innerHeight || document.documentElement.clientHeight;
                var startY = 0;
                var endY = -Math.round(vh * 0.55);
                var p = (startY - rect.top) / Math.max(1, startY - endY);
                p = Math.max(0, Math.min(1, p));
                section.style.setProperty("--cm-cs-p", p.toFixed(4));
                if (p >= 0.99) {
                    section.removeAttribute("data-scroll-scrub");
                } else {
                    section.setAttribute("data-scroll-scrub", "1");
                }
            };
            window.addEventListener("scroll", updateScrollScrub, { passive: true });
            window.addEventListener("resize", updateScrollScrub, { passive: true });
            updateScrollScrub();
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
                isHovered = true;
                stopAutoplay();
                setActive(idx);
            });

            card.addEventListener("focusin", function () {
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
