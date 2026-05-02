{{--
    Page Progress Bar
    ─────────────────────────────────────────────────────────────────────────
    A NProgress-style top bar that fires on every navigation (link click or
    form submit) and auto-completes once the new page's DOMContentLoaded
    event fires.

    Usage: <x-page-progress /> anywhere inside <body> in any layout.
    No npm dependencies — pure inline CSS + JS (~1 KB).
--}}

<style>
    #nprogress-bar {
        position: fixed;
        top: 0; left: 0;
        z-index: 99999;
        height: 3px;
        width: 0%;
        pointer-events: none;
        opacity: 0;
        background: linear-gradient(90deg, #2563eb, #38bdf8, #818cf8);
        background-size: 200% 100%;
        animation: progress-shimmer 1.4s linear infinite;
        /* transitions applied by JS */
        will-change: width, opacity;
    }

    /* Glow under the bar */
    #nprogress-bar::after {
        content: '';
        display: block;
        position: absolute;
        right: 0; top: 0;
        width: 80px; height: 100%;
        background: radial-gradient(ellipse at right center, rgba(56,189,248,0.6) 0%, transparent 70%);
        filter: blur(4px);
    }

    @keyframes progress-shimmer {
        0%   { background-position: 200% center; }
        100% { background-position: -200% center; }
    }
</style>

<div id="nprogress-bar"></div>

<script>
(function () {
    'use strict';

    var bar     = document.getElementById('nprogress-bar');
    var _timer  = null;
    var _hide   = null;
    var started = false;

    function start() {
        if (started) return;
        started = true;
        clearTimeout(_hide);

        /* Reset without transition, then animate to ~70 % */
        bar.style.transition = 'none';
        bar.style.width      = '0%';
        bar.style.opacity    = '1';

        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                bar.style.transition = 'width 8s cubic-bezier(0.1, 0.05, 0, 1)';
                bar.style.width      = '70%';
            });
        });
    }

    function finish() {
        started = false;
        clearTimeout(_hide);

        bar.style.transition = 'width 0.2s ease';
        bar.style.width      = '100%';

        _hide = setTimeout(function () {
            bar.style.transition = 'opacity 0.3s ease';
            bar.style.opacity    = '0';
            setTimeout(function () {
                bar.style.transition = 'none';
                bar.style.width      = '0%';
            }, 350);
        }, 200);
    }

    /* ── Trigger on link clicks ── */
    document.addEventListener('click', function (e) {
        var el = e.target.closest('a[href]');
        if (!el) return;

        /* Skip: modifier keys, new tab, download, hash-only, javascript: */
        if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
        if (el.target === '_blank') return;
        if (el.hasAttribute('download')) return;

        var href = el.getAttribute('href') || '';
        if (!href || href === '#' || href.startsWith('#') || href.startsWith('javascript')) return;

        /* Skip cross-origin */
        try {
            var dest = new URL(href, location.href);
            if (dest.hostname !== location.hostname) return;
            /* Skip same-page hash navigation */
            if (dest.pathname === location.pathname && dest.hash) return;
        } catch (_) { return; }

        start();
    }, true);

    /* ── Trigger on form submissions ── */
    document.addEventListener('submit', function () {
        start();
    }, true);

    /* ── Complete when the new page is ready ── */
    document.addEventListener('DOMContentLoaded', finish);

    /* ── Also complete on pageshow (handles back/forward cache) ── */
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) { finish(); }
    });
}());
</script>
