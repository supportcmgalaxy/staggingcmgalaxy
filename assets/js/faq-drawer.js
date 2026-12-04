(function () {
    "use strict";

    function initFaqDrawer(section) {
        if (!section || section.dataset.cmFqInit === "1") return;
        section.dataset.cmFqInit = "1";

        var trigger = section.querySelector(".cm-fq-trigger");
        var actionText = section.querySelector(".cm-fq-action-text");
        var openLabel = section.getAttribute("data-open-label") || "View FAQs";
        var closeLabel = section.getAttribute("data-close-label") || "Hide FAQs";
        var items = Array.prototype.slice.call(section.querySelectorAll(".cm-fq-item"));

        if (trigger) {
            trigger.addEventListener("click", function () {
                var isOpen = section.classList.toggle("is-open");
                trigger.setAttribute("aria-expanded", isOpen ? "true" : "false");
                if (actionText) {
                    actionText.textContent = isOpen ? closeLabel : openLabel;
                }
            });
        }

        items.forEach(function (item) {
            var qBtn = item.querySelector(".cm-fq-q-btn");
            if (!qBtn) return;

            qBtn.addEventListener("click", function () {
                var isItemOpen = item.classList.toggle("is-item-open");
                qBtn.setAttribute("aria-expanded", isItemOpen ? "true" : "false");
            });
        });
    }

    function initAllFaqDrawers() {
        var sections = document.querySelectorAll(".cm-fq-section");
        sections.forEach(initFaqDrawer);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initAllFaqDrawers);
    } else {
        initAllFaqDrawers();
    }

    if (window.elementorFrontend && window.elementorFrontend.hooks) {
        window.elementorFrontend.hooks.addAction("frontend/element_ready/cm_faq_drawer.default", function ($scope) {
            var root = $scope && $scope[0] ? $scope[0] : null;
            var section = root ? root.querySelector(".cm-fq-section") : null;
            if (section) {
                section.dataset.cmFqInit = "0";
                initFaqDrawer(section);
            } else {
                setTimeout(initAllFaqDrawers, 120);
            }
        });

        window.elementorFrontend.hooks.addAction("frontend/element_ready/shortcode.default", function () {
            setTimeout(initAllFaqDrawers, 120);
        });
    }
})();
