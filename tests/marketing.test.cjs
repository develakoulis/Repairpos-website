/* Dependency-free browser-contract tests, run with Node 18+. */
const fs = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const source = fs.readFileSync(__dirname + '/../js/marketing.js', 'utf8');
let checks = 0;
function check(value, message) { assert.ok(value, message); checks++; }
function browser(options = {}) {
  const storage = options.storage || new Map();
  const listeners = {};
  const appended = [];
  const elements = {};
  let cookies = options.cookie || '';
  let reloads = 0;
  const consentElement = () => ({hidden: true, checked: false, addEventListener(type, fn) { this[type] = fn; }});
  ['rp-consent', 'rp-analytics', 'rp-ads', 'rp-reject', 'rp-save', 'rp-accept'].forEach(id => { elements[id] = consentElement(); });
  const hidden = {value: '{}'};
  const form = {addEventListener(type, fn) { this[type] = fn; }, querySelector() { return hidden; }};
  elements.contactForm = form;
  if (options.receipt) elements['rp-lead-receipt'] = {textContent: JSON.stringify(options.receipt)};
  const document = {
    referrer: options.referrer || '', readyState: 'loading',
    get cookie() { return cookies; }, set cookie(value) { if (!options.blockStorage) cookies = value.split(';')[0]; },
    head: {appendChild(element) { appended.push(element); }}, createElement() { return {}; },
    addEventListener(type, fn) { listeners[type] = fn; },
    getElementById(id) { return elements[id] || null; }, querySelectorAll() { return []; }
  };
  const window = {addEventListener(type, fn) { listeners['window:' + type] = fn; }, repairposConfig: {gtmId: 'GTM-TEST', pagePath: options.path || '/', attributionDays: 90}, dataLayer: []};
  const location = {origin: 'https://repairpos.co', hostname: 'repairpos.co', protocol: 'https:', search: options.search || '', reload() { reloads++; }};
  const localStorage = {
    getItem(key) { if (options.blockStorage) throw Error('blocked'); return storage.get(key) || null; },
    setItem(key, value) { if (options.blockStorage) throw Error('blocked'); storage.set(key, value); },
    removeItem(key) { if (options.blockStorage) throw Error('blocked'); storage.delete(key); }
  };
  vm.runInNewContext(source, {window, document, location, localStorage, URL, URLSearchParams, Date, console});
  listeners.DOMContentLoaded();
  return {window, storage, appended, document, form, hidden, elements, listeners, get cookie() { return cookies; }, get reloads() { return reloads; }, events(name) { return window.dataLayer.filter(e => e.event === 'rp_event' && (!name || e.event_name === name)); }};
}
const none = browser({search: '?utm_source=google&gclid=secret'});
check(none.appended.length === 0 && none.storage.size === 0 && none.events().length === 0, 'No tags/storage/events before consent');
none.window.RepairPOS.setConsent(false, false);
check(none.appended.length === 0 && none.storage.size === 0, 'Reject remains blocked');
const analytics = browser({path: '/computer-repair-shop-software', search: '?utm_source=google&utm_campaign=repairs&gclid=secret&email=private@example.com', referrer: 'https://google.com/search?private=1'});
analytics.window.RepairPOS.setConsent(true, false);
check(analytics.appended.length === 1 && analytics.events('page_view').length === 1, 'One GTM load and one explicit page view after permission');
check(analytics.storage.has('rp_attribution') && !analytics.storage.has('rp_clicks'), 'Analytics-only stores no click IDs');
check(!JSON.stringify(analytics.window.dataLayer).includes('private@example.com') && !JSON.stringify(analytics.window.dataLayer).includes('secret'), 'Event contract has no raw query or click ID');
const next = browser({path: '/contact', cookie: analytics.cookie, storage: analytics.storage});
const input = {target: {matches() { return true; }}};
next.form.input(input); next.form.input(input); next.form.submit();
const attribution = JSON.parse(next.hidden.value);
check(attribution.analytics.first.landing_page === '/computer-repair-shop-software', 'First landing page survives navigation');
check(attribution.analytics.latest.utm_campaign === 'repairs', 'Direct navigation preserves acquisition');
check(next.events('form_start').length === 1, 'Only one form start');
const renewed = browser({path: '/pricing', search: '?utm_source=bing&utm_campaign=next', cookie: analytics.cookie, storage: analytics.storage});
renewed.form.submit();
const changed = JSON.parse(renewed.hidden.value).analytics;
check(changed.first.utm_source === 'google' && changed.latest.utm_source === 'bing', 'First and latest campaign remain distinct');
const id = 'a'.repeat(32);
const receipt = browser({cookie: analytics.cookie, receipt: {lead_id: id, intent: 'trial'}});
check(receipt.events('generate_lead').length === 1 && receipt.events('generate_lead')[0].transaction_id === id, 'Confirmed receipt gives stable conversion ID');
receipt.listeners.DOMContentLoaded();
check(receipt.events('generate_lead').length === 1, 'Receipt consumed only once');
const fake = browser({cookie: analytics.cookie, search: '?success=1'});
check(fake.events('generate_lead').length === 0, 'Success query is never a conversion');
const deniedReceipt = browser({receipt: {lead_id: id, intent: 'demo'}});
deniedReceipt.window.RepairPOS.setConsent(true, true);
check(deniedReceipt.events('generate_lead').length === 0, 'Unconsented receipt is not replayed after acceptance');
const ads = browser({search: '?gclid=realTest&gbraid=testBraid&wbraid=testWeb'});
ads.window.RepairPOS.setConsent(false, true);
check(ads.storage.has('rp_clicks') && !ads.storage.has('rp_attribution') && ads.events('page_view').length === 0, 'Ads-only is separate from analytics');
const choice = JSON.parse(decodeURIComponent(ads.cookie.split('=')[1]));
check(choice.ads && !choice.analytics, 'Stored choice matches toggles');
const adReceipt = browser({cookie: ads.cookie, receipt: {lead_id: id, intent: 'demo'}});
check(adReceipt.events('generate_lead').length === 1 && adReceipt.events('generate_lead')[0].analytics_consent === false, 'Ads-only conversion cannot trigger analytics tag');
const update = ads.window.dataLayer.filter(e => e[0] === 'consent' && e[1] === 'update').at(-1);
check(update[2].ad_personalization === 'denied', 'Personalisation always denied');
ads.window.RepairPOS.setConsent(false, false);
check(ads.storage.size === 0 && ads.reloads === 1, 'Withdrawal clears attribution and unloads tags');
const blocked = browser({blockStorage: true}); blocked.window.RepairPOS.setConsent(true, true); blocked.form.submit();
check(blocked.appended.length === 0 && blocked.storage.size === 0 && blocked.hidden.value === '{}', 'Blocked consent cookies fail closed');
const staleStorage = new Map([['rp_attribution', JSON.stringify({first: {at: 1, landing_page: '/old'}})]]);
const expired = browser({cookie: analytics.cookie, storage: staleStorage, path: '/contact'}); expired.form.submit();
check(JSON.parse(expired.hidden.value).analytics.first.landing_page === '/contact', 'Expired attribution never persists');
next.window.RepairPOS.track('cta_click', {cta_type: 'demo', cta_placement: 'industry_hero', email: 'private@example.com'});
const event = next.events('cta_click')[0];
check(event.cta_type === 'demo' && !('email' in event) && event.lead_id === null, 'Only allowlisted fields and reset conversion values');
next.window.RepairPOS.track('qualify_lead', {lead_id: id});
check(next.events('qualify_lead').length === 0, 'Browser cannot fabricate downstream sales events');
const otherTab = browser({cookie: analytics.cookie, storage: new Map()});
otherTab.document.cookie = 'rp_consent=' + encodeURIComponent(JSON.stringify({v:1, at:Math.floor(Date.now()/1000), analytics:false, ads:false}));
otherTab.listeners['window:focus']();
otherTab.window.RepairPOS.track('cta_click', {cta_type:'demo', cta_placement:'navigation'});
check(otherTab.storage.size === 0 && otherTab.events('cta_click').length === 0 && otherTab.reloads === 1, 'A choice withdrawn in another tab is honoured before further events');
console.log(`Passed ${checks} JavaScript checks.`);
