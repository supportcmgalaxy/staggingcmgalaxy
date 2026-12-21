(function () {
    "use strict";

    function initSidebarCards(wrapper) {
        if (!wrapper || wrapper.dataset.cmScInit === "1") return;
        wrapper.dataset.cmScInit = "1";

        var btns = Array.prototype.slice.call(wrapper.querySelectorAll(".cm-sc-nav-btn"));
        var cards = Array.prototype.slice.call(wrapper.querySelectorAll(".cm-sc-card"));
        var stage = wrapper.querySelector(".cm-sc-cards-stage");
        if (!btns.length || !cards.length || !stage) return;

        var currentIndex = 0;

        function setActive(index) {
            currentIndex = index;
            btns.forEach(function (btn, i) {
                var active = i === index;
                btn.classList.toggle("is-active", active);
                btn.classList.toggle("text-white", active);
                btn.classList.toggle("shadow-sm", active);
                btn.classList.toggle("text-slate-500", !active);
                btn.classList.toggle("hover:bg-slate-100", !active);
                btn.setAttribute("aria-pressed", active ? "true" : "false");
            });

            if (window.innerWidth > 767 && cards.length > 1) {
                cards.forEach(function (card, i) {
                    var isAct = i === index;
                    card.style.opacity = isAct ? "1" : "0";
                    card.style.transform = isAct ? "translateY(0)" : "translateY(24px)";
                    card.style.pointerEvents = isAct ? "auto" : "none";
                    card.style.zIndex = isAct ? "2" : "1";
                });
            }
        }

        if (window.innerWidth > 767 && cards.length > 1 && typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {
            gsap.registerPlugin(ScrollTrigger);

            wrapper.style.minHeight = "100vh";
            wrapper.style.display = "flex";
            wrapper.style.alignItems = "center";

            var maxH = 0;
            cards.forEach(function (card) {
                var h = card.getBoundingClientRect().height;
                if (h > maxH) maxH = h;
            });
            maxH = Math.ceil(maxH);
            stage.style.height = maxH + "px";
            stage.style.paddingBottom = "0px";

            cards.forEach(function (card) {
                card.style.position = "absolute";
                card.style.top = "0";
                card.style.left = "0";
                card.style.width = "100%";
                card.style.transition = "opacity 0.4s ease, transform 0.45s cubic-bezier(0.22, 1, 0.36, 1)";
            });

            setActive(0);

            var totalScroll = Math.max(450, (cards.length - 1) * 450);
            var st = ScrollTrigger.create({
                trigger: wrapper,
                start: "top top",
                end: "+=" + totalScroll,
                pin: true,
                pinSpacing: true,
                refreshPriority: 5,
                invalidateOnRefresh: true,
                snap: {
                    snapTo: 1 / (cards.length - 1),
                    duration: { min: 0.25, max: 0.45 },
                    delay: 0.05,
                    ease: "power2.out"
                },
                onUpdate: function (self) {
                    var idx = Math.min(cards.length - 1, Math.max(0, Math.round(self.progress * (cards.length - 1))));
                    if (idx !== currentIndex) {
                        setActive(idx);
                    }
                }
            });

            btns.forEach(function (btn, idx) {
                btn.addEventListener("click", function (e) {
                    e.preventDefault();
                    setActive(idx);
                    var targetY = st.start + (idx / (cards.length - 1)) * (st.end - st.start);
                    window.scrollTo({ top: Math.round(targetY), behavior: "smooth" });
                });
            });
        } else {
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
