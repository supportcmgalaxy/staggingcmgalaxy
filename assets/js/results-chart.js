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
        var cols = 48;
        var rows = 24;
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
                // Fade dots above the diagonal trendline
                var diag = u * 0.85 - 0.05;
                var fade = v > diag + 0.18 ? 0.08 : 0.45;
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
            size: 0.085,
            vertexColors: true,
            transparent: true,
            opacity: 0.85
        });
        var points = new THREE.Points(dotGeo, dotMat);
        scene.add(points);

        // Rising zigzag trendline (blue -> green)
        var linePts = [
            [-7.2, -3.5], [-6.2, -3.1], [-5.3, -3.1], [-4.4, -2.5], [-3.4, -2.2],
            [-2.5, -1.5], [-1.6, -1.8], [-0.7, -1.3], [0.2, -0.7],  [1.1, -0.9],
            [2.0, -0.2],  [2.9, -0.3],  [3.8, 0.4],   [4.7, 0.8],   [5.6, 0.7],
            [6.4, 1.5],   [7.2, 2.3]
        ];
        var linePos = new Float32Array(linePts.length * 3);
        var lineCol = new Float32Array(linePts.length * 3);
        for (var i = 0; i < linePts.length; i++) {
            var t = i / (linePts.length - 1);
            linePos[i * 3] = linePts[i][0];
            linePos[i * 3 + 1] = linePts[i][1];
            linePos[i * 3 + 2] = 0.2;
            var lc = cBlue.clone().lerp(cGreen, t);
            lineCol[i * 3] = lc.r;
            lineCol[i * 3 + 1] = lc.g;
            lineCol[i * 3 + 2] = lc.b;
        }
        var lineGeo = new THREE.BufferGeometry();
        lineGeo.setAttribute("position", new THREE.BufferAttribute(linePos, 3));
        lineGeo.setAttribute("color", new THREE.BufferAttribute(lineCol, 3));
        var lineMat = new THREE.LineBasicMaterial({ vertexColors: true, linewidth: 2 });
        var line = new THREE.Line(lineGeo, lineMat);
        scene.add(line);

        var mouseX = 999;
        var mouseY = 999;
        section.addEventListener("mousemove", function (e) {
            var rect = section.getBoundingClientRect();
            mouseX = ((e.clientX - rect.left) / rect.width - 0.5) * 16;
            mouseY = -((e.clientY - rect.top) / rect.height - 0.5) * 8.5;
        });
        section.addEventListener("mouseleave", function () {
            mouseX = 999;
            mouseY = 999;
        });

        var isVisible = true;
        var rafId = null;

        function animate() {
            if (!isVisible) {
                rafId = null;
                return;
            }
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

        if ("IntersectionObserver" in window) {
            var obs = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    isVisible = entry.isIntersecting;
                    if (isVisible && !rafId) animate();
                });
            }, { threshold: 0.05 });
            obs.observe(section);
        } else {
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
        document.querySelectorAll(".cm-rc-section").forEach(initResultsChart);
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
