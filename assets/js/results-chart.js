(function () {
    "use strict";

    function initResultsChart(section) {
        if (!section || section.dataset.cmRcInit === "1" || typeof THREE === "undefined") return;
        section.dataset.cmRcInit = "1";

        var canvas = section.querySelector(".cm-rc-canvas");
        if (!canvas) return;

        var width = section.clientWidth || 1000;
        var height = section.clientHeight || 520;

        var scene = new THREE.Scene();
        var camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 100);
        camera.position.z = 10;

        var renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: true });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.setSize(width, height, false);

        // Dotted grid under the rising chart
        var cols = 64;
        var rows = 32;
        var count = cols * rows;
        var positions = new Float32Array(count * 3);
        var basePositions = new Float32Array(count * 3);
        var colors = new Float32Array(count * 3);

        var cBlue = new THREE.Color("#5b8def");
        var cGreen = new THREE.Color("#36d462");

        var idx = 0;
        for (var ix = 0; ix < cols; ix++) {
            for (var iy = 0; iy < rows; iy++) {
                var u = ix / (cols - 1);
                var v = iy / (rows - 1);
                var x = (u - 0.5) * 16;
                var y = (v - 0.5) * 8.5;

                positions[idx * 3] = x;
                positions[idx * 3 + 1] = y;
                positions[idx * 3 + 2] = 0;

                basePositions[idx * 3] = x;
                basePositions[idx * 3 + 1] = y;
                basePositions[idx * 3 + 2] = 0;

                var mix = cBlue.clone().lerp(cGreen, u);
                var diag = u * 0.78 + 0.05;
                var distFromLine = Math.abs(v - diag);
                var fade = Math.max(0, 1 - distFromLine / 0.22) * 0.55;
                colors[idx * 3] = mix.r * fade + (1 - fade);
                colors[idx * 3 + 1] = mix.g * fade + (1 - fade);
                colors[idx * 3 + 2] = mix.b * fade + (1 - fade);
                idx++;
            }
        }

        var dotGeo = new THREE.BufferGeometry();
        dotGeo.setAttribute("position", new THREE.BufferAttribute(positions, 3));
        dotGeo.setAttribute("color", new THREE.BufferAttribute(colors, 3));

        var dotMat = new THREE.PointsMaterial({
            size: 0.1,
            vertexColors: true,
            transparent: true,
            opacity: 0.9
        });
        var points = new THREE.Points(dotGeo, dotMat);
        scene.add(points);

        var mouseX = 999;
        var mouseY = 999;
        var isHovering = false;
        var settleFrames = 0;

        section.addEventListener("mousemove", function (e) {
            var rect = section.getBoundingClientRect();
            mouseX = ((e.clientX - rect.left) / rect.width - 0.5) * 16;
            mouseY = -((e.clientY - rect.top) / rect.height - 0.5) * 8.5;
            isHovering = true;
            settleFrames = 45;
            if (isVisible && !rafId) animate();
        });
        section.addEventListener("mouseleave", function () {
            mouseX = 999;
            mouseY = 999;
            isHovering = false;
            settleFrames = 45;
            if (isVisible && !rafId) animate();
        });

        var isVisible = true;
        var rafId = null;
        renderer.render(scene, camera);

        function animate() {
            if (!isVisible || (!isHovering && settleFrames <= 0)) {
                rafId = null;
                return;
            }
            if (!isHovering) settleFrames--;
            var posAttr = dotGeo.attributes.position;
            var arr = posAttr.array;
            for (var j = 0; j < count; j++) {
                var bx = basePositions[j * 3];
                var by = basePositions[j * 3 + 1];
                var dx = bx - mouseX;
                var dy = by - mouseY;
                var dist = Math.sqrt(dx * dx + dy * dy);
                var targetX = bx;
                var targetY = by;
                var targetZ = 0;
                if (dist < 2.4 && dist > 0.001) {
                    var force = (1 - dist / 2.4) * 0.45;
                    targetX = bx + (dx / dist) * force;
                    targetY = by + (dy / dist) * force;
                    targetZ = force * 0.8;
                }
                arr[j * 3] += (targetX - arr[j * 3]) * 0.12;
                arr[j * 3 + 1] += (targetY - arr[j * 3 + 1]) * 0.12;
                arr[j * 3 + 2] += (targetZ - arr[j * 3 + 2]) * 0.12;
            }
            posAttr.needsUpdate = true;
            renderer.render(scene, camera);
            rafId = requestAnimationFrame(animate);
        }

        var svgPath = section.querySelector("svg path");
        if (svgPath && typeof svgPath.getTotalLength === "function") {
            var pathLen = svgPath.getTotalLength();
            svgPath.style.strokeDasharray = pathLen;
            svgPath.style.strokeDashoffset = pathLen;

            if (typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {
                gsap.registerPlugin(ScrollTrigger);
                ScrollTrigger.create({
                    trigger: section,
                    start: "center center",
                    end: "+=450",
                    pin: true,
                    pinSpacing: true,
                    scrub: 0.6,
                    refreshPriority: -25,
                    invalidateOnRefresh: true,
                    onUpdate: function (self) {
                        svgPath.style.strokeDashoffset = String(pathLen * (1 - self.progress));
                    }
                });
            }
        }

        var metricsRevealed = false;
        var metricItems = section.querySelectorAll(".cm-rc-metric");

        if ("IntersectionObserver" in window) {
            var obs = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    isVisible = entry.isIntersecting;
                    if (isVisible && !rafId) animate();
                    if (isVisible && !metricsRevealed) {
                        metricsRevealed = true;
                        metricItems.forEach(function (item, idx) {
                            setTimeout(function () {
                                item.style.opacity = "1";
                                item.style.transform = "translateY(0)";
                            }, idx * 180);
                        });
                    }
                });
            }, { threshold: 0.15 });
            obs.observe(section);
        } else {
            metricItems.forEach(function (item) {
                item.style.opacity = "1";
                item.style.transform = "translateY(0)";
            });
            animate();
        }

        window.addEventListener("resize", function () {
            var w = section.clientWidth || 1000;
            var h = section.clientHeight || 520;
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h, false);
        });
    }

    function initAll() {
        var sections = document.querySelectorAll(".cm-rc-section");
        if (!sections.length) return;

        if ("IntersectionObserver" in window) {
            var lazyObs = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        initResultsChart(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, { rootMargin: "200px 0px" });

            sections.forEach(function (sec) {
                lazyObs.observe(sec);
            });
        } else {
            sections.forEach(initResultsChart);
        }
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initAll);
    } else {
        initAll();
    }

    if (window.elementorFrontend && window.elementorFrontend.hooks) {
        window.elementorFrontend.hooks.addAction("frontend/element_ready/cm_results_chart.default", initAll);
    }
})();
