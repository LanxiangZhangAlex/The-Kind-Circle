(function () {
  'use strict';
  const config = window.tkcFormProtection || {}, widgets = new WeakMap();
  const selector = 'form.em-booking-form, form.tnp-subscription, .tnp-subscription form, .tnp-subscription-minimal form, form.tkci-reply-form, form.tkcf-diagnostic';
  function scan() {
    document.querySelectorAll(selector).forEach(form => {
      let box = form.querySelector('.tkc-security-check');
      if (!box) {
        box = document.createElement('div'); box.className = 'tkc-security-check';
        box.style.cssText = 'clear:both;margin:1rem 0;max-width:100%';
        const submit = form.querySelector('button[type="submit"],input[type="submit"],.tkci-submit');
        if (submit) submit.parentNode.insertBefore(box, submit); else form.append(box);
      }
      if (!config.sitekey) {box.textContent = config.message; return;}
      if (!window.turnstile || widgets.has(box)) return;
      // Closed comment accordions are rendered on opening, when their widget has a width.
      if (!box.getClientRects().length) return;
      const action = form.matches('.em-booking-form') ? 'booking' : form.matches('.tkci-reply-form') ? 'comment' : form.matches('.tkcf-diagnostic') ? 'diagnostic' : 'newsletter';
      try {
        widgets.set(box, window.turnstile.render(box, {
          sitekey: config.sitekey, action, size: 'flexible',
          'response-field-name': 'tkc_turnstile_response',
          'error-callback': () => {box.setAttribute('aria-label', config.message);},
        }));
      } catch (_) {box.textContent = config.message;}
    });
  }
  window.tkcResetSecurity = form => {
    const box = form?.querySelector('.tkc-security-check');
    if (box && widgets.has(box) && window.turnstile) window.turnstile.reset(widgets.get(box));
  };
  function init() {
    scan(); let tries = 0;
    const timer = setInterval(() => {scan(); if (++tries >= 80 || window.turnstile) clearInterval(timer);}, 250);
    new MutationObserver(records => {
      if (records.some(r => [...r.addedNodes].some(n => n.nodeType === 1 && (n.matches(selector) || n.querySelector(selector))))) scan();
    }).observe(document.body, {childList:true, subtree:true});
    document.addEventListener('toggle', e => {if (e.target.matches('details')) scan();}, true);
    // EM's AJAX booking form remains on the page after a failed validation attempt.
    document.addEventListener('em_booking_complete', e => window.tkcResetSecurity(e.target), true);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
