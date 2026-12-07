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

        var autoplayEnabled = section.getAttribute("data-autoplay") !== "false";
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
                void track.offsetHeight;
                track.classList.remove("is-instant");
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

        if (scrollEnabled && typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {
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
                window.scrollTo({ top: Math.round(scrollY), behavior: "smooth" });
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
                ScrollTrigger.refresh();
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
