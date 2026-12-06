/* RepairPOS measurement: analytics by default; saved preferences take priority. */
(function () {
  'use strict';
  const config = window.repairposConfig || {};
  const version = 1;
  const maxAge = Math.min(90, Math.max(1, Number(config.attributionDays) || 90)) * 86400;
  const now = () => Math.floor(Date.now() / 1000);
  const keys = {analytics: 'rp_attribution', ads: 'rp_clicks'};
  window.dataLayer = window.dataLayer || [];
  function gtag() { window.dataLayer.push(arguments); }
  const denied = {analytics_storage: 'denied', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied'};
  gtag('consent', 'default', denied);
  gtag('set', 'ads_data_redaction', true);
  gtag('set', 'url_passthrough', false);
  function readConsent() {
    try {
      const part = document.cookie.split('; ').find(item => item.startsWith('rp_consent='));
      if (!part) return {v: version, analytics: true, ads: false};
      const choice = JSON.parse(decodeURIComponent(part ? part.slice(11) : '{}'));
      if (choice.v === version && choice.at > now() - 180 * 86400 && choice.at <= now() + 300) return {v: version, at: choice.at, analytics: choice.analytics === true, ads: choice.ads === true};
    } catch (_) { /* Malformed or blocked storage means no consent. */ }
    return {v: version, analytics: false, ads: false};
  }
  let consent = readConsent();
  let unsavedChoice = false;
  let loaded = false;
  let pageSent = false;
  let started = false;
  let receiptConsumed = false;
  const direct = config.trackingMode === 'direct';
  const adsReady = /^AW-[0-9]+$/.test(config.adsId || '') && /^[A-Za-z0-9_-]{1,150}$/.test(config.adsLabel || '');
  const ga4Ready = /^G-[A-Z0-9]+$/.test(config.ga4Id || '');
  const configured = new Set();
  const adsReceipts = new Set();
  let memory = {};
  function origin(value) { try { return new URL(value).origin; } catch (_) { return ''; } }
  const page = {page_location: location.origin + config.pagePath, page_referrer: origin(document.referrer)};
  const params = new URLSearchParams(location.search);
  const clean = (value, max) => String(value || '').replace(/[\u0000-\u001f\u007f]/g, '').slice(0, max);
  function readStore(category) {
    try { const value = JSON.parse(localStorage.getItem(keys[category]) || '{}'); return value && typeof value === 'object' ? value : {}; } catch (_) { return memory[category] || {}; }
  }
  function writeStore(category, value) {
    memory[category] = value;
    try { localStorage.setItem(keys[category], JSON.stringify(value)); } catch (_) { /* Same-page measurement can still work. */ }
  }
  function clearStore(category) {
    delete memory[category];
    try { localStorage.removeItem(keys[category]); } catch (_) { /* No storage available. */ }
  }
  function fresh(touch) { return touch && touch.at > now() - maxAge && touch.at <= now() + 300; }
  function capture(category) {
    if (!consent[category]) { clearStore(category); return; }
    const stored = readStore(category);
    if (!fresh(stored.first)) delete stored.first;
    if (!fresh(stored.latest)) delete stored.latest;
    const touch = {at: now(), landing_page: config.pagePath};
    let acquisition = false;
    if (category === 'analytics') {
      ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'].forEach(key => { touch[key] = clean(params.get(key), 150); });
      const referrer = origin(document.referrer);
      touch.referrer = referrer && referrer !== location.origin ? referrer : '';
      acquisition = Boolean(touch.utm_source || touch.utm_campaign || touch.referrer || params.get('gclid') || params.get('gbraid') || params.get('wbraid'));
      // Identify paid Google traffic without storing click identifiers in analytics storage.
      if (!touch.utm_source && (params.get('gclid') || params.get('gbraid') || params.get('wbraid'))) {
        touch.utm_source = 'google'; touch.utm_medium = 'cpc';
      }
    } else {
      ['gclid', 'gbraid', 'wbraid'].forEach(key => {
        const value = params.get(key) || '';
        if (/^[A-Za-z0-9_-]{1,500}$/.test(value)) touch[key] = value;
      });
      acquisition = Boolean(touch.gclid || touch.gbraid || touch.wbraid);
      if (!acquisition) { writeStore(category, stored); return; }
    }
    if (!stored.first) stored.first = touch;
    if (!stored.latest || acquisition) stored.latest = touch;
    writeStore(category, stored);
  }
  function attribution() {
    const result = {};
    ['analytics', 'ads'].forEach(category => {
      if (!consent[category]) return;
      const data = readStore(category);
      result[category] = {};
      ['first', 'latest'].forEach(key => { if (fresh(data[key])) result[category][key] = data[key]; });
    });
    return result;
  }
  function track(name, details) {
    refreshConsent();
    const allowed = ['page_view', 'cta_click', 'form_start', 'generate_lead'];
    if (!allowed.includes(name) || !(consent.analytics || (name === 'generate_lead' && consent.ads))) return;
    const event = {event: 'rp_event', event_name: name, ...page, analytics_consent: consent.analytics, ads_consent: consent.ads,
      cta_type: null, cta_placement: null, form_id: null, lead_id: null, transaction_id: null};
    details = details || {};
    if (['demo', 'trial', 'enquiry'].includes(details.cta_type)) event.cta_type = details.cta_type;
    const placements = ['navigation', 'footer', 'home_hero', 'home_pricing', 'home_footer', 'pricing_starter', 'pricing_custom', 'pricing_footer', 'industry_hero', 'industry_footer', 'features_footer', 'how_hero', 'how_footer', 'guide_footer', 'about_footer', 'case_study', 'contact_email'];
    if (placements.includes(details.cta_placement)) event.cta_placement = details.cta_placement;
    if (name === 'form_start' || name === 'generate_lead') event.form_id = 'contact';
    if (name === 'generate_lead') {
      if (!/^[a-f0-9]{32}$/.test(details.lead_id || '')) return;
      event.lead_id = details.lead_id;
      event.transaction_id = details.lead_id;
    }
    window.dataLayer.push(event);
    if (direct && consent.analytics && ga4Ready) {
      const {event: ignoredEvent, event_name: ignoredName, analytics_consent: ignoredAnalytics, ads_consent: ignoredAds, ...parameters} = event;
      gtag('event', name, {...parameters, send_to: config.ga4Id});
    }
  }
  function loadGtm() {
    if (direct || loaded || !(consent.analytics || consent.ads) || !/^GTM-[A-Z0-9]+$/.test(config.gtmId || '')) return;
    loaded = true;
    window.dataLayer.push({'gtm.start': Date.now(), event: 'gtm.js'});
    const script = document.createElement('script'); script.async = true;
    script.src = 'https://www.googletagmanager.com/gtm.js?id=' + config.gtmId;
    document.head.appendChild(script);
  }
  function loadDirectTag() {
    if (!direct) return;
    const destinations = [];
    if (consent.analytics && ga4Ready) destinations.push(config.ga4Id);
    if (consent.ads && adsReady) destinations.push(config.adsId);
    if (!destinations.length) return;
    if (!loaded) {
      loaded = true;
      gtag('js', new Date());
      // Never let automatic page configuration forward query strings or referrer paths.
      gtag('set', {...page, allow_google_signals: false, allow_ad_personalization_signals: false});
      const script = document.createElement('script'); script.async = true;
      script.src = 'https://www.googletagmanager.com/gtag/js?id=' + destinations[0];
      document.head.appendChild(script);
    }
    destinations.forEach(id => {
      if (configured.has(id)) return;
      configured.add(id);
      gtag('config', id, {...page, send_page_view: false, allow_google_signals: false, allow_ad_personalization_signals: false});
    });
  }
  function sendEnquiryConversion(data) {
    refreshConsent();
    if (!direct || !consent.ads || !adsReady || !/^[a-f0-9]{32}$/.test(data.lead_id || '') || adsReceipts.has(data.lead_id)) return;
    adsReceipts.add(data.lead_id);
    loadDirectTag();
    gtag('event', 'conversion', {send_to: config.adsId + '/' + config.adsLabel, transaction_id: data.lead_id, ...page});
  }
  function pageView() { if (consent.analytics && !pageSent) { pageSent = true; track('page_view'); } }
  function apply() {
    gtag('consent', 'update', {analytics_storage: consent.analytics ? 'granted' : 'denied', ad_storage: consent.ads ? 'granted' : 'denied', ad_user_data: consent.ads ? 'granted' : 'denied', ad_personalization: 'denied'});
    capture('analytics'); capture('ads');
    window.dataLayer.push({event: 'rp_consent_update', analytics_consent: consent.analytics, ads_consent: consent.ads});
    loadGtm(); loadDirectTag(); pageView();
  }
  function deleteMeasurementCookies() {
    // Best-effort removal of first-party Google cookies when choices are withdrawn.
    document.cookie.split(';').forEach(item => {
      const name = item.trim().split('=')[0];
      if ((!consent.analytics && /^_ga($|_)/.test(name)) || (!consent.ads && /^_gcl_/.test(name))) {
        const domains = ['', location.hostname, '.' + location.hostname];
        const parts = location.hostname.split('.');
        while (parts.length > 2) { parts.shift(); domains.push('.' + parts.join('.')); }
        domains.forEach(domain => { document.cookie = name + '=; Max-Age=0; Path=/; SameSite=Lax' + (domain ? '; Domain=' + domain : ''); });
      }
    });
  }
  function setConsent(analytics, ads) {
    const previous = consent;
    consent = {v: version, at: now(), analytics: Boolean(analytics), ads: Boolean(ads)};
    document.cookie = 'rp_consent=' + encodeURIComponent(JSON.stringify(consent)) + '; Path=/; Max-Age=15552000; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
    // If cookies are blocked, do not persist marketing attribution either.
    const saved = readConsent();
    unsavedChoice = !saved.at || saved.analytics !== consent.analytics || saved.ads !== consent.ads;
    if (unsavedChoice) consent = {v: version, analytics: false, ads: false};
    const withdrawn = (previous.analytics && !consent.analytics) || (previous.ads && !consent.ads);
    apply(); deleteMeasurementCookies();
    const analyticsInput = document.getElementById('rp-analytics'); const adsInput = document.getElementById('rp-ads');
    if (analyticsInput) analyticsInput.checked = consent.analytics;
    if (adsInput) adsInput.checked = consent.ads;
    const status = document.getElementById('rp-preferences-status');
    if (status) status.textContent = unsavedChoice ? 'Your browser could not save these preferences.' : 'Your preferences have been saved.';
    // Reload only when the saved choice can restore the withdrawal on the next page.
    if (withdrawn && !unsavedChoice) location.reload();
  }
  function refreshConsent() {
    if (unsavedChoice) return;
    const current = readConsent();
    if (current.analytics === consent.analytics && current.ads === consent.ads) return;
    const withdrawn = (consent.analytics && !current.analytics) || (consent.ads && !current.ads);
    consent = current;
    apply(); deleteMeasurementCookies();
    if (withdrawn && loaded) location.reload();
  }
  // Re-read the shared cookie when another tab changes a choice or the choice expires.
  window.addEventListener('focus', refreshConsent);
  document.addEventListener('visibilitychange', refreshConsent);
  apply();
  window.RepairPOS = Object.freeze({track, setConsent});
  function ready() {
    const analytics = document.getElementById('rp-analytics'); const ads = document.getElementById('rp-ads');
    if (analytics) analytics.checked = consent.analytics;
    if (ads) ads.checked = consent.ads;
    document.getElementById('rp-reject')?.addEventListener('click', () => setConsent(false, false));
    document.getElementById('rp-accept')?.addEventListener('click', () => setConsent(true, true));
    document.getElementById('rp-save')?.addEventListener('click', () => setConsent(analytics.checked, ads.checked));
    document.addEventListener('click', event => {
      const link = event.target.closest('[data-cta-type]');
      if (link) track('cta_click', {cta_type: link.dataset.ctaType, cta_placement: link.dataset.ctaPlacement});
    });
    const form = document.getElementById('contactForm');
    if (form) {
      form.addEventListener('input', event => {
        if (!started && event.target.matches('input:not([type=hidden]),select,textarea')) { started = true; track('form_start'); }
      });
      form.addEventListener('submit', () => { refreshConsent(); form.querySelector('[name=attribution]').value = JSON.stringify(attribution()); });
    }
    const receipt = document.getElementById('rp-lead-receipt');
    if (receipt && !receiptConsumed) {
      receiptConsumed = true;
      try {
        const data = JSON.parse(receipt.textContent);
        // The server consumes this receipt once. A reload or query parameter cannot recreate it.
        track('generate_lead', {lead_id: data.lead_id, cta_type: data.intent});
        sendEnquiryConversion(data);
      } catch (_) { /* Invalid receipts never count as conversions. */ }
    }
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ready); else ready();
}());
