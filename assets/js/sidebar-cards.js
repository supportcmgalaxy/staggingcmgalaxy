(function () {
    "use strict";

    function initSidebarCards(wrapper) {
        if (!wrapper || wrapper.dataset.cmScInit === "1") return;
        wrapper.dataset.cmScInit = "1";

        var btns = Array.prototype.slice.call(wrapper.querySelectorAll(".cm-sc-nav-btn"));
        var cards = Array.prototype.slice.call(wrapper.querySelectorAll(".cm-sc-card"));
        if (!btns.length || !cards.length) return;

        function setActive(index) {
            btns.forEach(function (btn, i) {
                var active = i === index;
                btn.classList.toggle("bg-sky-500", active);
                btn.classList.toggle("text-white", active);
                btn.classList.toggle("shadow-sm", active);
                btn.classList.toggle("text-slate-500", !active);
                btn.classList.toggle("hover:bg-slate-100", !active);
                btn.setAttribute("aria-pressed", active ? "true" : "false");
            });
        }

        btns.forEach(function (btn, idx) {
            btn.addEventListener("click", function (e) {
                e.preventDefault();
                setActive(idx);
                if (cards[idx]) {
                    var y = cards[idx].getBoundingClientRect().top + window.pageYOffset - 100;
                    window.scrollTo({ top: Math.max(0, y), behavior: "smooth" });
                }
            });
        });

        if ("IntersectionObserver" in window) {
            var obs = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    var card = entry.target;
                    if (entry.isIntersecting) {
                        var idx = cards.indexOf(card);
                        if (idx !== -1) setActive(idx);
                        card.style.opacity = "1";
                        card.style.transform = "translateY(0) scale(1)";
                    } else {
                        card.style.opacity = "0.25";
                        card.style.transform = "translateY(-18px) scale(0.96)";
                    }
                });
            }, { rootMargin: "-25% 0px -30% 0px", threshold: 0.05 });

            cards.forEach(function (card) {
                obs.observe(card);
            });
        }
    }

    function initAll() {
        document.querySelectorAll(".cm-sc-wrapper").forEach(initSidebarCards);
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
