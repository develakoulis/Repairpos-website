# RepairPOS measurement — technical reference

**Current simple Ads setup:** start with [the short guide](google-ads-guide.md). Direct enquiry tracking needs only the real Ads ID and label in `includes/tracking-config.php`; the GTM and offline import sections below are optional earlier architecture. Database/email/retention settings still apply.

For the plain-English checklist, start with [Setup and Google Ads](marketing-setup.md).

This is local source work; nothing has been deployed or published to Google. Existing PHP pages, Bootstrap 5.2.3 and styles are retained. No new package manager, CRM, Ads API, calendar or billing integration is introduced.

## Files and database

- `includes/marketing.php`: private database, validation, attribution sanitisation, notifications, milestones and export helpers.
- `migrations/001_leads.sql`: idempotent SQLite schema for leads, unique milestones, stage history and temporary login throttling. Applied by the init command and on first database use. No existing database is changed.
- `send-contact.php`, `contact.php`: CSRF, honeypot, session cooldown, idempotent submission, durable lead and single-use success receipt. Successful submission scrolls to a prominent confirmation and replaces the form.
- `includes/enquiry-emails.php`: shared mail transport, team notifications and a signed acknowledgement to the enquirer. `lead_acknowledgements` records acknowledgement delivery separately; claims prevent duplicate sends on retries. Email acknowledgement failures do not discard saved enquiries or claim an email was sent. The existing idempotent schema creates the acknowledgement table automatically for existing installations; it is removed with its lead during deletion/retention.
- `admin-leads.php`: one authenticated staff page, manual stages, filters, counts, original-source MRR and CSV exports. No marketing scripts run here.
- `js/marketing.js`, `partials/head.php`, `partials/consent.php`, `partials/footer.php`, `privacy.php`: consent and shared tracking; the previous direct GA4 tag is removed.
- Homepage, pricing, industry template and other public CTAs: explicit intent and placement. Trial buttons request a trial; no self-service signup is implied.
- `.htaccess`: preserves previous rules and existing edits; blocks internal source/tool directories, hidden files and database downloads. `.cpanel.yml` additionally copies includes and migrations. There is no deployment of private configuration or database contents.
- `scripts/leads.php`: initialise and purge. `tests/`: PHP, JavaScript and HTTP checks. Additional CSS is limited to the cookie panel and staff table.

## Server configuration (required before deploying)

Use PHP 8.1+ with PDO SQLite, Apache rewrite support and working PHP sessions. SQLite is suitable for this small single-server enquiry workload; use a local disk, not NFS or replicated web servers. Back up before upgrading. Without a `REPAIRPOS_DB_PATH` override, the application creates `repairpos-private/leads.sqlite` beside the website folder, with an owner-only directory and database. With the current cPanel deployment this is `/home/develako/repairpos-private/leads.sqlite`. PHP must be able to create/write that location. Existing explicit database paths retain priority; set one before deployment if leads already exist elsewhere. Paths inside the application or document root are still rejected, including via symlinks; an inaccessible or unsafe location fails closed.

Set these environment values in the hosting control panel / PHP-FPM pool / private server configuration. Do not put secrets in public files or commit them. PHP must receive the variables; PHP-FPM can strip inherited environment values.

| Variable | Value |
|---|---|
| `REPAIRPOS_ENV` | `production` (default); `development` only on your local server |
| `REPAIRPOS_DB_PATH` | Optional override: absolute private path outside public_html and any served directory. Defaults to `../repairpos-private/leads.sqlite` relative to the website folder. Required for local installs nested beneath a broader public document root. |
| `REPAIRPOS_ADMIN_USER` | Staff username (default `admin`) |
| `REPAIRPOS_ADMIN_PASSWORD_HASH` | Result of PHP `password_hash` for a strong, unique password |
| `REPAIRPOS_GTM_ID` | Production `GTM-…` container; absent means no Google tags load |
| `REPAIRPOS_HTTPS` | Leave unset with direct HTTPS; set `1` only when a trusted reverse proxy enforces HTTPS and the origin is private |
| `REPAIRPOS_MAIL_TRANSPORT` | Optional `mail` or `smtp`. Defaults to cPanel/PHP local mail when no SMTP account is configured, otherwise SMTP. |
| `REPAIRPOS_MAIL_FROM` | Local mail sender (default hello@repairpos.co). Verify the host permits this domain and that SPF/DKIM and routing are correct. |
| `REPAIRPOS_MAILER_PATH` | SMTP only: directory containing PHPMailer.php, SMTP.php and Exception.php; defaults to `pos/PHPMailer` in this website |
| `REPAIRPOS_SMTP_HOST` | SMTP host (default smtp.gmail.com) |
| `REPAIRPOS_SMTP_USER`, `REPAIRPOS_SMTP_PASSWORD` | SMTP account and NEW credential |
| `REPAIRPOS_SMTP_FROM` | Authorised sender, defaults to SMTP user |
| `REPAIRPOS_SMTP_SECURITY`, `REPAIRPOS_SMTP_PORT` | `ssl` / `465` by default; use `tls` / `587` if required by your provider |
| `REPAIRPOS_NOTIFY_EMAIL` | Defaults to hello@repairpos.co |
| `REPAIRPOS_ATTRIBUTION_DAYS` | Browser / incoming touch limit, default 90, capped at 90 |
| `REPAIRPOS_LEAD_RETENTION_DAYS` | Inactive lead retention, default 365 |
| `REPAIRPOS_ENHANCED_EXPORT` | Leave unset initially. Set `1` only after enhanced-conversion account setup and privacy review |

Generate the password hash by piping the chosen password to this PHP command via stdin (without a trailing newline); avoid saving it in shell history:

```php
php -r 'echo password_hash(stream_get_contents(STDIN), PASSWORD_DEFAULT), PHP_EOL;'
```

Rotate the SMTP credential previously embedded in the handler at its email provider. Removing it from current code does not revoke it or remove Git history. Existing public mail/smtp log downloads remain blocked; privately remove old diagnostic files after any required investigation. New code never logs contact details, mail bodies, SMTP dialogue or passwords. It logs only a generic failure and opaque lead ID.

Local mail delivery uses PHP's configured sendmail service and does not require PHPMailer or SMTP credentials. A `sent` status means the transport accepted the message, not that it reached the inbox; check the host's delivery log and the destination mailbox. For SMTP, restore PHPMailer (absent from this checkout) or configure its installed path and account settings. Lead saving works independently of email; notification failures are shown in the staff list and can be retried. No enquiry is discarded because email delivery failed.

With private environment configuration loaded:

```sh
php scripts/leads.php init
php scripts/leads.php purge
```

Schedule `purge` daily using the same PHP runtime and environment. It removes inactive leads with their milestones/history and drops expired click identifiers. Enable secure encrypted backups outside the web directory, restrict them to authorised staff and expire them within your chosen retention period. Purging live records does not purge old backup files. Keep database directory owner-only and database mode 0600; the process uses umask 0077. Do not grant general access to the parent directory. The host, cookie controls and GTM settings must be validated before launch; the code alone does not establish legal compliance. Complete the privacy notice with the operator's legal identity, provider details and any required international transfer information before launch.

## GA4 and GTM

Existing measurement ID: `G-YVQZTXT6XD`. Confirm ownership and use it for production only. Use a separate test property/container and private test database locally. Required external configuration: a GTM container ID, GA4 property/data stream access, and the Google Ads account's conversion settings. No GA4 Measurement Protocol secret or Google Ads API credentials are needed in this lightweight version.

1. Install exactly one Google tag in GTM for the GA4 measurement ID. Remove any old duplicate tags. Set `send_page_view` to false. Do not create an All Pages page-view tag; our helper supplies the single explicit page_view. Disable enhanced measurement form interactions, outbound click events and automatic page changes to avoid overlaps and accidental form/email capture. Disable automatic user-provided data collection in GA4.
2. Create Data Layer Variables (version 2) for `event_name`, `page_location`, `page_referrer`, `cta_type`, `cta_placement`, `form_id`, `lead_id`, `transaction_id`, `analytics_consent` and `ads_consent`.
3. Set the Google tag's configuration `page_location` and `page_referrer` from these variables. They are query-free canonical page URLs and referring origins, not full incoming URLs. Also set those values on all GA4 event tags. Never use Page URL, Referrer URL, form field variables or user-provided data in ordinary GA4 events.
4. Initialise the Google tag only when `analytics_consent` is true. Use a Custom Event `rp_event` trigger, filtered on analytics_consent true; sequence Google tag setup before the GA4 event tag. The GA4 event name is the `event_name` variable. Only allow `page_view|cta_click|form_start|generate_lead` with an anchored regex. Pass the allowlisted parameters below. Do not map the dataLayer wholesale. Setup must not create another page view.
5. Require `analytics_storage` consent on all GA4 tags. For any advertising tags / conversion linker require both `ad_storage` and `ad_user_data`, and ads_consent true. Google tags' built-in consent behaviour alone can send denied-state pings; these additional blocking requirements are necessary for this basic implementation. No advertising measurement tag may run solely because analytics was accepted. Do not enable remarketing or personalised advertising; ad_personalization is always denied.
6. The local script queues default-denied and consent updates before injecting GTM. The `rp_consent_update` event makes current flags available if you need consent-gated tag initialisation. Never enable a GTM noscript iframe: it would bypass the local consent gate. The consent controls remain available in the footer. Inspect command order and all four consent values in Preview before publishing.
7. Register low-cardinality custom dimensions only if needed: cta_type, cta_placement, form_id. Do not register lead_id or transaction_id as dimensions. Link GA4 and Ads if desired, but do not import duplicate primary actions.
8. Mark generate_lead as a GA4 key event; page views, CTA clicks and form starts are reporting only. GA4 counts only consenting, unblocked browser deliveries; the database is the complete operational lead count. Use the GA4 Landing page report with session key event rate filtered to generate_lead for consented landing-page rates. Do not divide all database leads by consented sessions.

## Event contract

Every public measurement is a plain object pushed to dataLayer:

```js
{
  event: 'rp_event', event_name: 'cta_click',
  page_location: 'https://repairpos.co/computer-repair-shop-software',
  page_referrer: 'https://www.google.com',
  analytics_consent: true, ads_consent: false,
  cta_type: 'demo', cta_placement: 'industry_hero',
  form_id: null, lead_id: null, transaction_id: null
}
```

Unused parameters are explicitly reset to null on every event to avoid stale GTM data-layer values. Consent messages use `rp_consent_update` and are not conversions. GTM's internal `gtm.js` events are not page views.

| Event | Actual trigger | Safe additional parameters | Destination |
|---|---|---|---|
| page_view | Once per document after analytics permission | canonical page_location and referrer origin | GA4 |
| cta_click | Explicitly annotated CTA activated | cta_type: demo/trial/enquiry; fixed placement | GA4, reporting only |
| form_start | First user input in contact form | form_id: contact | GA4, reporting only |
| generate_lead | Newly committed lead; consumed server session receipt | form_id, intent as cta_type, opaque lead_id, transaction_id = lead_id | GA4 if analytics permitted; Ads via manual export |
| qualify_lead | Staff confirms qualification | Unique lead/event ID and original milestone time | Local milestone + manual Ads export |
| demo_booked | Staff confirms an agreed appointment | Time the booking was agreed, not the future meeting time | Local milestone + manual Ads export |
| close_convert_lead | Staff confirms first paid subscription | Plan, positive MRR, currency, actual conversion time; optional first payment value | Local milestone + manual Ads export |

No browser conversion is generated by a button click, form submit attempt, validation error or success URL parameter. Downstream staff milestones are deliberately not sent to GA4 in this version. No events use the staff browser as the visitor. No marketing tags run in the staff page.

The form's unique random submission token is bound to its session and valid for two hours. Reposts and concurrent retries return the existing record; they do not re-email or recreate the conversion receipt. The server consumes the receipt on the next contact render; reload/back navigation is served no-store. Stage events have UNIQUE(lead_id,event) and stable IDs/timestamps, even if the stage is changed backwards and forwards. Browser delivery can be lost to blockers/navigation; there is no exactly-once browser delivery guarantee and we never replay old unconsented events. Google Ads uses the order ID plus its conversion matching rules for import deduplication. Arbitrary GA4 event_id values do not provide universal GA4 deduplication.

## Attribution and consent

Analytics permission stores first and latest acquisition touch, first landing page, UTM values and external referring origin in rp_attribution localStorage. Direct/internal navigation does not overwrite an existing acquisition touch. Advertising permission separately stores Google identifiers in rp_clicks. A later eligible Google click becomes the latest click; the original eligible click remains first. No click IDs go into the ordinary analytics event contract. Both first/latest touches and their timestamps are validated on submission and kept as JSON alongside the lead. URLs are reduced to known public page paths; referral paths and query strings are discarded. UTM strings are length-limited private lead data and are not copied into GA4 parameters. Source names and keywords are advertiser-supplied and may be incomplete; click IDs do not reveal a campaign name without Ads matching. Configure auto-tagging plus consistent UTMs, e.g. utm_source=google, utm_medium=cpc, utm_campaign={campaignid}, utm_content={creative}, utm_term={keyword}. {keyword} is an eligible matched keyword, not necessarily the user's actual search phrase.

Without permission, no attribution is persisted and the lead source is unknown, rather than falsely direct. Attribution begins on the page where permission is granted; pages visited earlier without permission cannot be reconstructed. With JavaScript or storage disabled the form still works, but attribution is unavailable or limited to the current page. Choices are recorded with the lead; consent on an enquiry does not grant newsletter permission. Changing cookie choices affects future submissions. For a withdrawal relating to an existing lead, use Clear marketing data; it removes attribution and excludes future imports. Handle information already sent to providers, previously downloaded exports and deletion requests separately. Delete lead removes operational personal data and associated milestones. Never upload an old saved export after a withdrawal.

## Staff workflow and reporting

Visit `/admin-leads` over HTTPS. Sign-in expires after 30 minutes of inactivity; five unsuccessful attempts per IP are throttled for 15 minutes. Staff session cookies are HttpOnly/SameSite Lax and Secure on HTTPS. There are no default credentials. The staff page is not linked publicly, but authentication is the actual protection.

Open an enquiry, select its stage and save. Qualified, Demo Booked and Won require explicit confirmation on first entry. Demo Booked requires the time the appointment was confirmed. Won requires plan, positive MRR, currency and a past first-payment time; optional first payment is the only exported monetary conversion value. MRR is never treated as lifetime revenue. Initial milestone dates/values remain fixed; subsequent Won saves can update current plan/MRR. For a wrongly recorded milestone or cancelled appointment, do not re-import it; correct/retract the conversion in Ads separately. An advanced correction UI is intentionally deferred.

Filter original source, campaign, business category, stage and enquiry creation dates. The summary counts distinct milestones in the selected enquiry cohort, including leads now at a later stage. Current MRR groups current Won leads by first acquisition source and currency, without adding different currencies together. Export leads to build source/campaign/category pivot tables. Acquisition counts are first conversion milestones, not every repeat stage change. Closed/Lost customers do not contribute current MRR. This is manually maintained MRR, not a billing ledger or realised revenue report.

No spend is fabricated or fetched from GA4. In a spreadsheet align actual spend, currency, acquisition source/campaign and cohort dates; calculate CPL = spend/enquiries, CPQL = spend/qualified leads, CAC = spend/new customers. Payback months = CAC/(monthly revenue per acquired customer × gross margin), only when a real margin is available; spend/MRR is a revenue-only proxy, not profit payback. Actual revenue requires billing data. Denominator zero means unavailable, not zero cost. Consent loss and cross-device journeys limit attribution coverage.

## Google Ads Data Manager (manual)

Recommended launch setup: four imported actions named exactly RepairPOS Enquiry, RepairPOS Qualified Lead, RepairPOS Demo Booked and RepairPOS Paying Customer. Qualified Lead is the sole account-default primary bidding action initially; enquiry, demo and customer are secondary. Set Count to One for lead goals. After enough trustworthy customer volume exists, change the bidding goal deliberately. Avoid custom goals containing secondary actions unless intended, since those may also affect bidding.

Use the staff page's Export Ads conversions file as a mapped Data Manager source. It has headers and ISO-8601 UTC timestamps. Each run includes eligible records again using the SAME order_id and timestamp. This is intentional for safe retries; exporting is not evidence Google accepted an import. No API credentials or automatically published customer file are needed. Never host exports at a public URL.

Create one filtered destination/action per conversion_name, not all rows into each action. Set up the supported file/Google Sheets source offered by your account; for a Sheets source upload the private CSV, restrict access and connect it through Data Manager. Do not share the sheet publicly. Review mappings and preview before import:

| Source column | Data Manager field / use |
|---|---|
| order_id | Order ID, stable lead/event identifier |
| conversion_name | Filter to the matching destination conversion action |
| conversion_time | Conversion date and time; keep UTC and the date/time transformation |
| conversion_value | Optional actual first payment; leave blank for other milestones |
| currency | Currency code when value is present |
| gclid / gbraid / wbraid | Corresponding Google click ID fields supported by the selected connection |
| ad_user_data / ad_personalization | Consent values, where fields are offered; otherwise configure the corresponding destination consent setting |
| hashed_email | Email Address for the separately enabled enhanced export; already normalised SHA-256, do not double-hash |
| lead_id | Internal reference; leave unmapped |

Use the action/destination's appropriate event source (WEB for the website enquiry; OTHER for manually recorded sales milestones). Validate the actual connection's schema and consent options before its first live run. Files with only braid IDs depend on the selected destination's support and account configuration; check diagnostics rather than substituting a different identifier.

Default exports include only ads-consented leads with an eligible retained click identifier. They exclude milestones older than 63 days (a conservative freshness limit) and click IDs older than 90 days. A lead with no eligible ID stays in operational reports but cannot match through this default file. An upload can still be rejected by Google's action window, click timing, consent or matching rules. Upload frequently rather than waiting until the end of a long sales cycle.

Enhanced conversions are PREPARED, not enabled by default: accept Google's customer-data terms, configure the enhanced-conversion action/Data Manager connection and required consent handling, review the privacy notice, then set REPAIRPOS_ENHANCED_EXPORT=1. The separate enhanced export adds normalised, SHA-256 hashed email for ads-consented leads (including those without click IDs). It never exposes that data to GA4 or the public dataLayer. Google's matching may require additional user-provided-data tag configuration for your chosen route. No automatic field scraping or user-provided-data tag is installed here. Configure and validate that separately, subject to consent, before calling enhanced conversions operational.

Use imports as the sole Ads measurement route for these four milestones at launch. Do not also import GA4 generate_lead or install a separate Ads website conversion tag for the same enquiry action. GA4 may still report generate_lead as its own key event. Linking accounts alone does not require importing every key event.

Official setup references (checked November 2026):
- [Consent Mode](https://developers.google.com/tag-platform/security/guides/consent)
- [GA4 recommended events](https://developers.google.com/analytics/devguides/collection/ga4/reference/events)
- [Data Manager for enhanced conversions](https://support.google.com/google-ads/answer/15707550?hl=en)
- [Data Manager file preparation and mappings](https://support.google.com/google-ads-data-manager/answer/14184381)

## Verification before launch

1. Run PHP syntax checks and the tests below. Test using a separate temporary database and test GTM/GA4 property. Confirm direct requests to private directories, hidden files and database extensions are denied by Apache. PHP's local preview server does not apply .htaccess.
2. In a clean browser with GTM Preview, confirm no GTM/GA/Ads requests or marketing localStorage records before consent or after Reject. Test analytics-only and ads-only separately: the other category must remain denied/blocked. Check Consent Mode's four values and withdrawal/reload. Personalisation stays denied. Google tags must not send denied-state pings.
3. Accept analytics; navigate from a landing URL with test UTMs through another page to contact. Inspect first/latest attribution and submit once. Confirm one saved lead and one generate_lead dataLayer event. Refresh, revisit `?success=1`, and retry the same POST; none must create another record or conversion. Try invalid email, blank required data, expired CSRF and a filled honeypot; no lead or conversion. Reject optional cookies and submit: a lead still saves with unknown attribution and no tracking event.
4. In GA4 DebugView (enable debug_mode on your GTM test tag only), verify page_view, annotated CTA types/placements, one form_start and one generate_lead. Inspect network event payloads for contact details and query strings; none should be sent. Check only the explicit page_view tag fires. Remove debug_mode in production.
5. Verify delivery to the notification mailbox. Simulate SMTP failure: the lead must stay saved, show failed notification and allow retry without another conversion. Then verify staff login, expiry, unauthorised exports, CSRF protection and CSV formula escaping.
6. Mark a test lead Qualified, confirm a demo, then Won with a plan/MRR/date. Repeat the stages: milestone IDs and times must stay unchanged. Check export rows, currency separation and MRR source totals. Clear its marketing data and verify it disappears from the next Ads export. Delete the test lead when finished.
7. In Ads Data Manager Preview/diagnostics, check mappings, click match eligibility, consent values, unique order IDs and action-specific filters. Re-upload the same rows and verify no duplicate conversions. Use real eligible test-account clicks for matching; invented IDs test only local handling and cannot validate Google attribution. Review conversion diagnostics and bidding goal settings after processing.

```sh
php tests/marketing.php
# JavaScript checks are dependency-free and can run with Node 18+:
node tests/marketing.test.cjs
# End-to-end HTTP tests start their own PHP server, use a temp DB and never send mail:
python3 tests/http_checks.py /absolute/path/to/php
```

Outstanding launch tasks: production environment/SQLite permissions, restored PHPMailer + rotated SMTP credential, strong admin password, daily retention/backups, completed operator privacy details, GTM container/GA4 ownership, Google Ads action settings and Data Manager mapping. No external accounts have been changed and production browser diagnostics require configured account access. Automatic sales-stage delivery to GA4, automated imports, billing reconciliation, spend feeds and revenue dashboards remain deferred.
