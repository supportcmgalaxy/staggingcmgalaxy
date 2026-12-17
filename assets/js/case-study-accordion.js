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
                start: "top 85px",
                end: "bottom 85px",
                refreshPriority: -20,
                onEnter: function () {
                    document.body.classList.add("cm-sd-header-hidden");
                },
                onLeave: function () {
                    document.body.classList.remove("cm-sd-header-hidden");
                },
                onEnterBack: function () {
                    document.body.classList.add("cm-sd-header-hidden");
                },
                onLeaveBack: function () {
                    document.body.classList.remove("cm-sd-header-hidden");
                }
            });

            ScrollTrigger.create({
                trigger: section,
                start: "center center",
                end: "+=1000",
                pin: true,
                pinSpacing: true,
                scrub: 1.2,
                refreshPriority: -20,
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

            window.addEventListener("load", function () {
                ScrollTrigger.sort();
                ScrollTrigger.refresh();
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
