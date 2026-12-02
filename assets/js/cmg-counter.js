(function () {
    "use strict";

    var SELECTOR = ".cmg-counter, .count-up";
    var DEFAULT_DURATION = 1600;
    var NUMBER_REGEX = /\d[\d,]*(?:\.\d+)?/g;

    function easeOutCubic(t) {
        return 1 - Math.pow(1 - t, 3);
    }

    function formatNumber(value, decimals, useCommas) {
        var fixed = decimals > 0 ? value.toFixed(decimals) : String(Math.round(value));
        if (!useCommas) return fixed;

        var parts = fixed.split(".");
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        return parts.join(".");
    }

    function parseTextTokens(text) {
        var tokens = [];
        var lastIndex = 0;
        var match;

        NUMBER_REGEX.lastIndex = 0;
        while ((match = NUMBER_REGEX.exec(text)) !== null) {
            if (match.index > lastIndex) {
                tokens.push({ type: "text", value: text.slice(lastIndex, match.index) });
            }
            var raw = match[0];
            var clean = raw.replace(/,/g, "");
            var num = parseFloat(clean);
            if (!isNaN(num)) {
                var dotIdx = clean.indexOf(".");
                tokens.push({
                    type: "num",
                    target: num,
                    decimals: dotIdx !== -1 ? clean.length - dotIdx - 1 : 0,
                    useCommas: raw.indexOf(",") !== -1,
                    raw: raw
                });
            } else {
                tokens.push({ type: "text", value: raw });
            }
            lastIndex = match.index + raw.length;
        }

        if (lastIndex < text.length) {
            tokens.push({ type: "text", value: text.slice(lastIndex) });
        }

        return tokens;
    }

    function collectAnimatedNodes(rootEl) {
        var entries = [];
        var walker = document.createTreeWalker(rootEl, NodeFilter.SHOW_TEXT, {
            acceptNode: function (node) {
                if (!node.parentElement) return NodeFilter.FILTER_REJECT;
                var tag = node.parentElement.tagName;
                if (tag === "SCRIPT" || tag === "STYLE" || tag === "NOSCRIPT" || tag === "SVG") {
                    return NodeFilter.FILTER_REJECT;
                }
                if (node.parentElement.closest("svg")) {
                    return NodeFilter.FILTER_REJECT;
                }
                if (!/\d/.test(node.nodeValue)) {
                    return NodeFilter.FILTER_SKIP;
                }
                return NodeFilter.FILTER_ACCEPT;
            }
        });

        var current;
        while ((current = walker.nextNode())) {
            var original = current.nodeValue;
            var tokens = parseTextTokens(original);
            var hasNum = tokens.some(function (t) { return t.type === "num"; });
            if (hasNum) {
                entries.push({
                    node: current,
                    original: original,
                    tokens: tokens
                });
            }
        }
        return entries;
    }

    function renderAtProgress(entries, progress) {
        entries.forEach(function (entry) {
            if (progress >= 1) {
                entry.node.nodeValue = entry.original;
                return;
            }
            var out = "";
            entry.tokens.forEach(function (tok) {
                if (tok.type === "text") {
                    out += tok.value;
                } else {
                    out += formatNumber(tok.target * progress, tok.decimals, tok.useCommas);
                }
            });
            entry.node.nodeValue = out;
        });
    }

    function animateCounter(el) {
        if (!el || el.dataset.cmgCounted === "1") return;
        el.dataset.cmgCounted = "1";

        var entries = collectAnimatedNodes(el);
        if (!entries.length) return;

        var reducedMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        if (reducedMotion) return;

        var duration = parseInt(el.getAttribute("data-duration"), 10) || DEFAULT_DURATION;
        if (duration < 200) duration = DEFAULT_DURATION;

        // Set initial 0 state immediately before first frame
        renderAtProgress(entries, 0);

        var startTime = null;
        function tick(timestamp) {
            if (!startTime) startTime = timestamp;
            var elapsed = timestamp - startTime;
            var rawProgress = Math.min(1, elapsed / duration);
            var eased = easeOutCubic(rawProgress);

            renderAtProgress(entries, eased);

            if (rawProgress < 1) {
                window.requestAnimationFrame(tick);
            } else {
                renderAtProgress(entries, 1);
            }
        }

        window.requestAnimationFrame(tick);
    }

    function initCounters(scope) {
        var root = scope && scope.nodeType ? scope : document;
        var elements = Array.prototype.slice.call(root.querySelectorAll(SELECTOR));
        if (!elements.length) return;

        if (!("IntersectionObserver" in window)) {
            elements.forEach(animateCounter);
            return;
        }

        var observer = new IntersectionObserver(
            function (obsEntries, obs) {
                obsEntries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.2 }
        );

        elements.forEach(function (el) {
            if (el.dataset.cmgObserved === "1") return;
            el.dataset.cmgObserved = "1";
            observer.observe(el);
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", function () {
            initCounters(document);
        });
    } else {
        initCounters(document);
    }

    if (window.elementorFrontend && window.elementorFrontend.hooks) {
        window.elementorFrontend.hooks.addAction("frontend/element_ready/global", function ($scope) {
            if ($scope && $scope[0]) {
                initCounters($scope[0]);
            }
        });
    }
})();
