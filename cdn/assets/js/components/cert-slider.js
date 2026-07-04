/**
 * cert-slider.js — dependency-free certificate carousel.
 *
 * Used on private doctor profiles (/team/<slug>). No jQuery, no vendor lib:
 * the viewport is a native scroll-snap container; this script only wires the
 * prev/next arrows, builds the dots, and keeps the active dot + arrow state in
 * sync with the scroll position. Progressive enhancement — without JS the
 * gallery is still scrollable/swipeable.
 */
(function () {
    'use strict';

    function initSlider(root) {
        var viewport = root.querySelector('.cert-slider__viewport');
        var slides   = Array.prototype.slice.call(root.querySelectorAll('.cert-slider__slide'));
        var prevBtn  = root.querySelector('.cert-slider__arrow--prev');
        var nextBtn  = root.querySelector('.cert-slider__arrow--next');
        var dotsWrap = root.querySelector('.cert-slider__dots');

        if (!viewport || slides.length === 0) return;

        // Distance (px) from the start of one slide to the next, incl. the gap.
        function slideStep() {
            if (slides.length > 1) {
                return slides[1].offsetLeft - slides[0].offsetLeft;
            }
            return slides[0].getBoundingClientRect().width;
        }

        // Build one dot per slide.
        var dots = slides.map(function (slide, i) {
            var dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'cert-slider__dot';
            dot.setAttribute('role', 'tab');
            dot.setAttribute('aria-label', 'Go to certificate ' + (i + 1));
            dot.addEventListener('click', function () {
                viewport.scrollTo({ left: i * slideStep(), behavior: 'smooth' });
            });
            if (dotsWrap) dotsWrap.appendChild(dot);
            return dot;
        });

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                viewport.scrollBy({ left: -slideStep(), behavior: 'smooth' });
            });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                viewport.scrollBy({ left: slideStep(), behavior: 'smooth' });
            });
        }

        function update() {
            var step = slideStep() || 1;
            var index = Math.round(viewport.scrollLeft / step);
            if (index < 0) index = 0;
            if (index > slides.length - 1) index = slides.length - 1;

            dots.forEach(function (dot, di) {
                dot.setAttribute('aria-selected', di === index ? 'true' : 'false');
            });

            var atStart = viewport.scrollLeft <= 2;
            var atEnd   = viewport.scrollLeft + viewport.clientWidth >= viewport.scrollWidth - 2;
            if (prevBtn) prevBtn.disabled = atStart;
            if (nextBtn) nextBtn.disabled = atEnd;
        }

        var ticking = false;
        viewport.addEventListener('scroll', function () {
            if (ticking) return;
            ticking = true;
            window.requestAnimationFrame(function () { update(); ticking = false; });
        }, { passive: true });
        window.addEventListener('resize', update);

        update();
    }

    function boot() {
        var sliders = document.querySelectorAll('[data-cert-slider]');
        Array.prototype.forEach.call(sliders, initSlider);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
