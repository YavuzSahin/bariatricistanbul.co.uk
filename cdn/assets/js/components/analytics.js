/**
 * analytics.js — consent-gated GA4 + Meta Pixel loader (UK GDPR).
 *
 * Tags load ONLY after the visitor clicks "Accept All" in the cookie banner
 * (main.js stores level 'all' in localStorage and fires a `cookieconsent`
 * event). On return visits with prior consent they load immediately.
 *
 * Lead conversion: main.js calls window.biTrackLead(service) on a successful
 * form submit; that fires GA4 `generate_lead` + Meta Pixel `Lead`. It is a
 * no-op until consent has loaded the tags, so no PII/tracking without consent.
 */
(function () {
    'use strict';

    var GA4_ID      = 'G-H8L4ZTRWF7';
    var PIXEL_ID    = '4148989822085327';
    var CONSENT_KEY = 'bi_cookie_consent_v1';
    var loaded      = false;

    function consentGiven() {
        try {
            var c = JSON.parse(localStorage.getItem(CONSENT_KEY));
            return !!c && c.level === 'all';
        } catch (_) {
            return false;
        }
    }

    function load() {
        if (loaded || !consentGiven()) return;
        loaded = true;

        // --- GA4 (gtag.js) ---
        window.dataLayer = window.dataLayer || [];
        window.gtag = function () { window.dataLayer.push(arguments); };
        window.gtag('js', new Date());
        window.gtag('config', GA4_ID);
        var g = document.createElement('script');
        g.async = true;
        g.src = 'https://www.googletagmanager.com/gtag/js?id=' + GA4_ID;
        document.head.appendChild(g);

        // --- Meta Pixel ---
        !function (f, b, e, v, n, t, s) {
            if (f.fbq) return; n = f.fbq = function () {
                n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments);
            };
            if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
            n.queue = []; t = b.createElement(e); t.async = !0; t.src = v;
            s = b.getElementsByTagName(e)[0]; s.parentNode.insertBefore(t, s);
        }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
        window.fbq('init', PIXEL_ID);
        window.fbq('track', 'PageView');
    }

    // Public hook used by main.js on successful form submit.
    // eventId is shared with the server-side CAPI Lead event for deduplication.
    window.biTrackLead = function (service, eventId) {
        if (!loaded) return; // no consent → no tracking
        try { if (window.gtag) window.gtag('event', 'generate_lead', { method: 'contact_form', service: service || '' }); } catch (_) {}
        try {
            if (window.fbq) {
                window.fbq('track', 'Lead', { content_name: service || '' }, eventId ? { eventID: eventId } : undefined);
            }
        } catch (_) {}
    };

    // Live "Accept All" click (and main.js re-fires this on load when stored).
    document.addEventListener('cookieconsent', function (e) {
        if (e.detail && e.detail.level === 'all') load();
    });

    // Return visit with prior consent — independent of event timing.
    if (consentGiven()) load();
})();
