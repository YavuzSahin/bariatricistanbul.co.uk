/* ==========================================================================
   Bariatric Istanbul UK — main.js
   <script> uses `defer`, so DOM is parsed by the time this runs.
   ========================================================================== */

(function () {
  'use strict';

  const DESKTOP_QUERY = '(min-width: 1024px)';
  const isDesktop = () => window.matchMedia(DESKTOP_QUERY).matches;

  /* ------------------------------------------------------------------
   * Mobile Navigation
   * ------------------------------------------------------------------ */
  const nav    = document.getElementById('nav');
  const burger = document.getElementById('nav-burger');
  const menu   = document.getElementById('nav-menu');

  // Scroll-lock state. iOS Safari ignores `body { overflow: hidden }` for
  // page lock — the canonical workaround is to set `body` to `position:
  // fixed` at `top: -scrollY`. We save the offset so closeMenu can restore.
  let savedScrollY = 0;

  function openMenu() {
    savedScrollY = window.scrollY || window.pageYOffset || 0;
    document.body.style.top = `-${savedScrollY}px`;
    menu.classList.add('is-open');
    burger.setAttribute('aria-expanded', 'true');
    burger.setAttribute('aria-label', 'Close navigation menu');
    document.body.classList.add('menu-open');
  }

  function closeMenu() {
    menu.classList.remove('is-open');
    burger.setAttribute('aria-expanded', 'false');
    burger.setAttribute('aria-label', 'Open navigation menu');
    document.body.classList.remove('menu-open');
    document.body.style.top = '';
    // Restore scroll position synchronously so the user returns to the
    // exact spot they opened the menu from.
    window.scrollTo(0, savedScrollY);

    // Collapse any opened dropdowns inside the mobile drawer
    menu.querySelectorAll('.nav__dropdown-toggle[aria-expanded="true"]')
      .forEach((t) => t.setAttribute('aria-expanded', 'false'));
    menu.querySelectorAll('.nav__item--dropdown.is-open')
      .forEach((li) => li.classList.remove('is-open'));
  }

  if (burger && menu) {
    burger.addEventListener('click', () => {
      menu.classList.contains('is-open') ? closeMenu() : openMenu();
    });

    // Tap a real link → close the drawer
    menu.addEventListener('click', (e) => {
      const link = e.target.closest('a[href]');
      if (link && menu.classList.contains('is-open')) closeMenu();
    });

    // Esc closes the drawer
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && menu.classList.contains('is-open')) {
        closeMenu();
        burger.focus();
      }
    });

    // Resizing past the desktop breakpoint resets state
    window.addEventListener('resize', () => {
      if (isDesktop() && menu.classList.contains('is-open')) closeMenu();
    });
  }

  /* ------------------------------------------------------------------
   * Dropdown toggles (e.g. Treatments)
   * Desktop opens on hover (CSS). Click/keyboard handled here.
   * ------------------------------------------------------------------ */
  const dropdownToggles = document.querySelectorAll('.nav__dropdown-toggle');

  dropdownToggles.forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const parent = btn.closest('.nav__item--dropdown');
      const open   = btn.getAttribute('aria-expanded') === 'true';

      // Close siblings
      dropdownToggles.forEach((other) => {
        if (other !== btn) {
          other.setAttribute('aria-expanded', 'false');
          other.closest('.nav__item--dropdown')?.classList.remove('is-open');
        }
      });

      btn.setAttribute('aria-expanded', open ? 'false' : 'true');
      parent?.classList.toggle('is-open', !open);

      // In the mobile drawer, when an accordion expands the focused
      // button can get pushed off-screen by Safari's "keep focused
      // element in view" auto-scroll (it scrolls to keep the bottom
      // of the now-larger panel visible). Blur the button so that
      // doesn't fire, then explicitly anchor the drawer so the
      // tapped trigger stays at the top.
      if (!open && menu.classList.contains('is-open')) {
        btn.blur();
        requestAnimationFrame(() => {
          const btnRect  = btn.getBoundingClientRect();
          const menuRect = menu.getBoundingClientRect();
          const target   = menu.scrollTop + (btnRect.top - menuRect.top) - 8;
          menu.scrollTo({ top: Math.max(0, target), behavior: 'smooth' });
        });
      }
    });
  });

  // Click outside any dropdown closes them
  document.addEventListener('click', (e) => {
    if (e.target.closest('.nav__item--dropdown')) return;
    dropdownToggles.forEach((btn) => {
      btn.setAttribute('aria-expanded', 'false');
      btn.closest('.nav__item--dropdown')?.classList.remove('is-open');
    });
  });

  /* ------------------------------------------------------------------
   * Cookie Consent Banner (UK GDPR)
   * Stores choice in localStorage, dispatches `cookieconsent`
   * CustomEvent so analytics/tag-manager hooks can react.
   * ------------------------------------------------------------------ */
  const CONSENT_KEY = 'bi_cookie_consent_v1';
  const banner    = document.getElementById('cookie-banner');
  const acceptBtn = document.getElementById('cookie-accept');
  const rejectBtn = document.getElementById('cookie-reject');

  function readConsent() {
    try {
      const raw = localStorage.getItem(CONSENT_KEY);
      return raw ? JSON.parse(raw) : null;
    } catch (_) {
      return null;
    }
  }

  function writeConsent(level) {
    const payload = { level, ts: Date.now() };
    try { localStorage.setItem(CONSENT_KEY, JSON.stringify(payload)); }
    catch (_) { /* storage disabled — ignore */ }
    document.dispatchEvent(new CustomEvent('cookieconsent', { detail: payload }));
    return payload;
  }

  function hideBanner() {
    if (!banner) return;
    banner.hidden = true;
    banner.setAttribute('aria-hidden', 'true');
  }

  function showBanner() {
    if (!banner) return;
    banner.hidden = false;
    banner.removeAttribute('aria-hidden');
  }

  if (banner) {
     const existing = readConsent();
    if (existing) {
      // Re-fire the event so any late-registered listeners get the level
      document.dispatchEvent(new CustomEvent('cookieconsent', { detail: existing }));
    } else {
      showBanner();
    }

    acceptBtn?.addEventListener('click', () => {
      writeConsent('all');
      hideBanner();
    });

    rejectBtn?.addEventListener('click', () => {
      writeConsent('essential');
      hideBanner();
    });
  }

  /* ------------------------------------------------------------------
   * Stat counters — SEQUENTIAL animation
   * The whole grid is observed once; counters then animate one-by-one
   * (each finishes before the next starts). Reduced-motion users
   * see the final values instantly.
   * ------------------------------------------------------------------ */
  const statsGrid = document.querySelector('.numberofbi__grid');

  if (statsGrid) {
    const counters = Array.from(statsGrid.querySelectorAll('.stat-counter'));
    const reduced  = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const fmt      = (n) => Math.round(n).toLocaleString('en-GB');

    // Single-counter animation — returns a Promise that resolves on completion
    const runCounter = (el, duration = 900) => new Promise((resolve) => {
      const target = parseInt(el.dataset.count || '0', 10);
      if (Number.isNaN(target) || target <= 0) { el.textContent = '0'; resolve(); return; }
      if (reduced) { el.textContent = fmt(target); resolve(); return; }

      el.classList.add('is-counting');
      const start = performance.now();
      const tick = (now) => {
        const t = Math.min(1, (now - start) / duration);
        const eased = 1 - Math.pow(1 - t, 3);            // easeOutCubic
        el.textContent = fmt(target * eased);
        if (t < 1) {
          requestAnimationFrame(tick);
        } else {
          el.classList.remove('is-counting');
          el.classList.add('is-counted');
          resolve();
        }
      };
      requestAnimationFrame(tick);
    });

    // Sequence: counter[i] finishes → counter[i+1] starts
    const runSequence = async () => {
      for (const c of counters) {
        await runCounter(c, 900);
      }
    };

    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
          runSequence();
          io.disconnect();
        }
      }, { rootMargin: '0px 0px -10% 0px', threshold: 0.2 });
      io.observe(statsGrid);
    } else {
      // Fallback — just set final values immediately
      counters.forEach((c) => { c.textContent = fmt(parseInt(c.dataset.count || '0', 10)); });
    }
  }

  /* ------------------------------------------------------------------
   * Sticky nav shadow on scroll
   * ------------------------------------------------------------------ */
  if (nav) {
    const onScroll = () => {
      nav.classList.toggle('is-scrolled', window.scrollY > 12);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ------------------------------------------------------------------
   * Phone input — intl-tel-input
   * Initialises on any input.form__tel (or input[type="tel"][data-iti])
   * and writes the E.164 number into a hidden input named `full_phone`
   * inside the same <form> on submit. Form-handler.php prefers
   * `full_phone` over `phone` when present.
   * ------------------------------------------------------------------ */
  const telInputs = document.querySelectorAll('input.form__tel, input[type="tel"][data-iti]');

  if (telInputs.length && typeof window.intlTelInput === 'function') {
    telInputs.forEach((input) => {
      const iti = window.intlTelInput(input, {
        initialCountry:    'gb',
        preferredCountries:['gb', 'ie', 'us', 'au', 'de', 'fr', 'nl'],
        separateDialCode:  true,
        formatOnDisplay:   true,
        autoPlaceholder:   'aggressive',
        // Self-hosted to match the CSS/JS in includes/header.php + footer.php.
        // Hardcoded because main.js is plain JS (no PHP echo); keep in sync
        // with CDN_URL in includes/config.php if the CDN host changes.
        utilsScript:       'https://cdn.bariatricistanbul.co.uk/assets/vendor/intl-tel-input/js/utils.js',
      });

      const form = input.closest('form');
      if (!form) return;

      // Ensure a hidden full_phone field exists in this form
      let hidden = form.querySelector('input[name="full_phone"]');
      if (!hidden) {
        hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'full_phone';
        form.appendChild(hidden);
      }

      // On submit, capture E.164 (e.g. +447491068686). If utils.js is
      // still loading we fall back to a concatenation of dialCode + value.
      form.addEventListener('submit', () => {
        let e164 = '';
        try {
          e164 = iti.getNumber() || '';
        } catch (_) { /* utils.js not yet loaded */ }
        if (!e164) {
          const cc = iti.getSelectedCountryData()?.dialCode || '';
          const raw = (input.value || '').replace(/[^\d]/g, '');
          if (cc && raw) e164 = '+' + cc + raw;
        }
        hidden.value = e164;
      });
    });
  }

  /* ------------------------------------------------------------------
   * AJAX form submission
   * Intercepts <form action="/submit-form"> and POSTs via fetch() with
   * X-Requested-With: XMLHttpRequest so the PHP handler responds JSON.
   * Inline success/error banners are rendered without a page reload.
   *
   * The intl-tel-input listener above runs first on `submit`, so
   * full_phone is already populated by the time we read FormData.
   * ------------------------------------------------------------------ */
  const ajaxForms = document.querySelectorAll('form[action="/submit-form"]');

  const fieldsToReset = ['name', 'email', 'phone', 'service', 'message', 'consent'];

  const findOrCreateStatusBanner = (form) => {
    // Re-use an existing .form-status if it already exists in the wrap;
    // otherwise insert one right above the form.
    let wrap = form.parentElement;
    let banner = wrap?.querySelector('.form-status[data-ajax-banner]');
    if (banner) return banner;
    banner = document.createElement('div');
    banner.className = 'form-status';
    banner.setAttribute('role', 'status');
    banner.setAttribute('aria-live', 'polite');
    banner.dataset.ajaxBanner = '1';
    banner.hidden = true;
    wrap?.insertBefore(banner, form);
    return banner;
  };

  const setBanner = (banner, kind, title, msg) => {
    banner.className = 'form-status form-status--' + kind;
    banner.innerHTML = ''
      + '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
      + (kind === 'success'
          ? '<circle cx="12" cy="12" r="10"/><polyline points="9 12 12 15 16 10"/>'
          : '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>')
      + '</svg>'
      + '<div><strong>' + title + '</strong><p>' + msg + '</p></div>';
    banner.hidden = false;
    banner.setAttribute('role', kind === 'success' ? 'status' : 'alert');
  };

  const clearFieldErrors = (form) => {
    form.querySelectorAll('[aria-invalid="true"]').forEach((el) => el.removeAttribute('aria-invalid'));
    form.querySelectorAll('.form__error[data-ajax-error]').forEach((el) => el.remove());
  };

  const setFieldErrors = (form, errors) => {
    clearFieldErrors(form);
    Object.keys(errors).forEach((field) => {
      const input = form.querySelector(`[name="${field}"]`);
      if (!input) return;
      input.setAttribute('aria-invalid', 'true');
      const span = document.createElement('span');
      span.className = 'form__error';
      span.dataset.ajaxError = '1';
      span.textContent = errors[field];
      input.parentElement?.appendChild(span);
    });
    // Focus the first invalid field for accessibility
    const firstKey = Object.keys(errors)[0];
    if (firstKey) form.querySelector(`[name="${firstKey}"]`)?.focus();
  };

  ajaxForms.forEach((form) => {
    form.addEventListener('submit', async (e) => {
      // intl-tel-input listener already wrote full_phone (it bound earlier).
      e.preventDefault();

      const submitBtn = form.querySelector('button[type="submit"]');
      const originalLabel = submitBtn?.innerHTML;
      const banner = findOrCreateStatusBanner(form);

      // Clear previous state
      clearFieldErrors(form);
      banner.hidden = true;

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Sending…';
      }

      // Shared event_id for Meta Pixel + CAPI deduplication; consent level tells
      // the server whether marketing tracking (CAPI) is allowed.
      const eventId = (window.crypto && crypto.randomUUID)
        ? crypto.randomUUID()
        : 'ev-' + Date.now() + '-' + Math.random().toString(16).slice(2);
      let consentLevel = '';
      try { consentLevel = (JSON.parse(localStorage.getItem('bi_cookie_consent_v1')) || {}).level || ''; } catch (_) {}
      const fd = new FormData(form);
      fd.append('event_id', eventId);
      fd.append('_consent', consentLevel);

      try {
        const res = await fetch(form.action, {
          method:  'POST',
          body:    fd,
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept':           'application/json',
          },
          credentials: 'same-origin',
        });

        const data = await res.json().catch(() => ({ status: 'error', message: 'Unexpected server response.' }));

        if (data.status === 'success') {
          // Consent-gated lead conversion (no-op until analytics has loaded).
          try {
            const svc = form.querySelector('[name="service"]');
            if (window.biTrackLead) window.biTrackLead(svc ? svc.value : '', eventId);
          } catch (_) { /* never block the success UX on tracking */ }
          setBanner(banner, 'success', 'Message sent', data.message || 'Thank you — we will be in touch shortly.');
          // Rotate CSRF token in the form so the next submit on this page still validates
          if (data.csrf_token) {
            form.querySelectorAll('input[name="csrf_token"]').forEach((i) => { i.value = data.csrf_token; });
            const meta = document.querySelector('meta[name="csrf-token"]');
            if (meta) meta.setAttribute('content', data.csrf_token);
          }
          // Reset the form fields (but keep csrf_token + _back + honeypot)
          fieldsToReset.forEach((n) => {
            const el = form.querySelector(`[name="${n}"]`);
            if (!el) return;
            if (el.type === 'checkbox') el.checked = false;
            else el.value = '';
          });
          banner.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
          setBanner(banner, 'error', 'Something went wrong', data.message || 'Please review the form below.');
          if (data.errors && typeof data.errors === 'object') {
            setFieldErrors(form, data.errors);
          }
        }
      } catch (err) {
        setBanner(banner, 'error', 'Network error', 'Please check your connection and try again, or WhatsApp us.');
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalLabel;
        }
      }
    });
  });

  /* ------------------------------------------------------------------
   * AOS (Animate On Scroll)
   * Auto-stagger AOS attributes on grid children before init, so
   * we don't have to sprinkle data-aos-delay across every card.
   * ------------------------------------------------------------------ */
  const autoStagger = (selector, animation = 'fade-up', step = 90, max = 360) => {
    document.querySelectorAll(selector).forEach((el, i) => {
      if (!el.hasAttribute('data-aos'))       el.setAttribute('data-aos', animation);
      if (!el.hasAttribute('data-aos-delay')) el.setAttribute('data-aos-delay', String(Math.min(i * step, max)));
    });
  };

  autoStagger('.services-grid > .service-card',     'fade-up',  90, 360);
  autoStagger('.why-grid > .why-item',              'fade-up',  80, 320);
  autoStagger('.blog-teaser__grid > .blog-card',    'fade-up',  90, 270);
  autoStagger('.ba-grid > .ba-grid__item',          'zoom-in',  40, 280);
  autoStagger('.other-treatments__grid > li',       'fade-up',  60, 240);
  autoStagger('.reviews-grid > .review-card',       'fade-up', 100, 300);
  autoStagger('.numberofbi__grid > .stat',          'fade-up',  60, 240);

  if (typeof window.AOS !== 'undefined') {
    window.AOS.init({
      duration: 700,
      easing:   'ease-out-cubic',
      once:     true,
      offset:   80,
      disable:  () => window.matchMedia('(prefers-reduced-motion: reduce)').matches,
    });
  }
})();
