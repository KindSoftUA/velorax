/**
 * Velorax Theme Interactive Behavior (Vanilla JS, zero dependencies)
 */
(function () {
  'use strict';

  const config = window.veloraxConfig || {
    defaultMode: 'dark',
    i18n: { copied: 'Copied!', formSuccess: 'Submitted successfully.' }
  };

  // 1. Light / Dark Mode Toggle with localStorage persistence
  const body = document.body;
  const themeToggle = document.getElementById('nx-theme-toggle');
  const savedMode = window.localStorage.getItem('velorax_color_mode');

  if (savedMode === 'light' || savedMode === 'dark') {
    body.classList.remove('velorax-theme-dark', 'velorax-theme-light');
    body.classList.add('velorax-theme-' + savedMode);
  }

  if (themeToggle) {
    themeToggle.addEventListener('click', function () {
      const isLight = body.classList.contains('velorax-theme-light');
      const nextMode = isLight ? 'dark' : 'light';
      body.classList.remove('velorax-theme-dark', 'velorax-theme-light');
      body.classList.add('velorax-theme-' + nextMode);
      window.localStorage.setItem('velorax_color_mode', nextMode);
    });
  }

  // 2. Mobile Navigation Drawer
  const mobileBtn = document.getElementById('nx-mobile-toggle');
  const nav = document.getElementById('primary-navigation');

  if (mobileBtn && nav) {
    mobileBtn.addEventListener('click', function () {
      const isOpen = nav.classList.toggle('is-open');
      mobileBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && nav.classList.contains('is-open')) {
        nav.classList.remove('is-open');
        mobileBtn.setAttribute('aria-expanded', 'false');
      }
    });
  }

  // 3. Platform Showcase Tabs
  const tabContainers = document.querySelectorAll('[data-nx-tabs]');
  tabContainers.forEach(function (container) {
    const buttons = container.querySelectorAll('[data-tab]');
    const panels = container.querySelectorAll('[data-panel]');

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        const target = btn.getAttribute('data-tab');

        buttons.forEach(function (b) {
          const active = b === btn;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-selected', active ? 'true' : 'false');
        });

        panels.forEach(function (panel) {
          const match = panel.getAttribute('data-panel') === target;
          panel.classList.toggle('is-active', match);
          panel.hidden = !match;
        });
      });
    });
  });

  // 4. Interactive Monthly / Annual Pricing Switch
  const billingSwitch = document.getElementById('nx-billing-switch');
  const priceNums = document.querySelectorAll('.nx-price-num');
  const billingLabels = document.querySelectorAll('[data-billing-label]');

  if (billingSwitch && priceNums.length) {
    billingSwitch.addEventListener('click', function () {
      const isAnnual = billingSwitch.getAttribute('aria-checked') !== 'true';
      billingSwitch.setAttribute('aria-checked', isAnnual ? 'true' : 'false');

      priceNums.forEach(function (el) {
        const nextVal = el.getAttribute(isAnnual ? 'data-annual' : 'data-monthly');
        if (nextVal) {
          el.textContent = nextVal;
        }
      });

      billingLabels.forEach(function (lbl) {
        const mode = lbl.getAttribute('data-billing-label');
        lbl.classList.toggle('is-active', (isAnnual && mode === 'annual') || (!isAnnual && mode === 'monthly'));
      });
    });
  }

  // 5. Copy SDK Snippet
  document.querySelectorAll('[data-copy-target]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const targetEl = document.getElementById(btn.getAttribute('data-copy-target'));
      if (!targetEl || !navigator.clipboard) return;
      navigator.clipboard.writeText(targetEl.textContent).then(function () {
        const original = btn.textContent;
        btn.textContent = config.i18n.copied || 'Copied!';
        setTimeout(function () {
          btn.textContent = original;
        }, 1600);
      });
    });
  });

  // 6. Real AJAX Form Submission (wp_mail) with Demo Fallback
  const toastEl = document.getElementById('nx-toast');
  function showToast(msg, isError) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.toggle('is-error', Boolean(isError));
    toastEl.classList.add('is-visible');
    setTimeout(function () {
      toastEl.classList.remove('is-visible');
    }, 3600);
  }

  document.querySelectorAll('form[data-nx-form], form[data-nx-toast]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const submitBtn = form.querySelector('button[type="submit"]');
      const statusBox = form.querySelector('.nx-form-status');
      const originalBtnText = submitBtn ? submitBtn.textContent : '';
      const fallbackMsg = form.getAttribute('data-nx-toast') || config.i18n.formSuccess;

      function setInlineStatus(msg, isError) {
        if (!statusBox) return;
        statusBox.textContent = msg;
        statusBox.classList.toggle('is-error', Boolean(isError));
        statusBox.classList.toggle('is-success', !isError);
      }

      if (!config.ajaxUrl || !config.formNonce) {
        setInlineStatus(fallbackMsg, false);
        showToast(fallbackMsg, false);
        form.reset();
        return;
      }

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = config.i18n.sending || 'Sending...';
      }
      if (statusBox) {
        statusBox.textContent = '';
        statusBox.classList.remove('is-error', 'is-success');
      }

      const payload = new FormData(form);
      payload.set('action', 'velorax_submit_form');
      payload.set('nonce', config.formNonce);
      payload.set('form_type', form.getAttribute('data-nx-form') || 'contact');

      fetch(config.ajaxUrl, {
        method: 'POST',
        body: payload,
        credentials: 'same-origin'
      })
        .then(function (res) { return res.json(); })
        .then(function (json) {
          if (json && json.success) {
            const okMsg = (json.data && json.data.message) || fallbackMsg;
            setInlineStatus(okMsg, false);
            showToast(okMsg, false);
            form.reset();
          } else {
            const errMsg = (json && json.data && json.data.message) || config.i18n.formError;
            setInlineStatus(errMsg, true);
            showToast(errMsg, true);
          }
        })
        .catch(function () {
          const netErr = config.i18n.formError || 'Error sending request.';
          setInlineStatus(netErr, true);
          showToast(netErr, true);
        })
        .finally(function () {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = originalBtnText;
          }
        });
    });
  });
})();
