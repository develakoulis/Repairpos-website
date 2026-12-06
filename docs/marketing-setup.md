# RepairPOS: light tracking setup

The simple version tracks **successful enquiries directly in Google Ads**. There is one conversion action. Enquiry tracking does not need Tag Manager or regular CSV uploads.

## 1. Current Google Ads setup

**RepairPOS | UK Repair Software** was created on 2 December 2026 and is **Paused**, with a £5 average daily budget, UK presence targeting, 18 phrase-match software keywords and 29 campaign exclusions. No ads are running. The website conversion **RepairPOS Enquiry** is configured as **Primary**, **Count: One**, and **no conversion value**. Auto-tagging is on; the separate Google-hosted lead-form action is secondary.

The verified destination `AW-18609159161/C5HQCMb638MdEPn3xKlF` is installed locally, on the live website and in the hosting deployment checkout. The [short Google Ads guide](google-ads-guide.md) records the tracking setup. The [opportunity report](marketing-opportunities.md) contains Search Console and Analytics findings, validation and remaining launch checks.

## 2. Prepare the live hosting

Your developer/hosting provider needs to:

- Back up the live website.
- The site automatically creates `../repairpos-private/leads.sqlite` beside the deployed website folder (on this cPanel account: `/home/develako/repairpos-private/leads.sqlite`). Ensure PHP can create/write that private folder and PDO SQLite is enabled. Set `REPAIRPOS_DB_PATH` only to override this location or keep an existing database.
- Set the staff login for `/admin-leads`.
- Check enquiry delivery to `hello@repairpos.co`. The default uses cPanel's local mail service; SMTP remains available when its account settings and PHPMailer are configured.
- Run `php scripts/leads.php init` with those private settings loaded.
- Finish the privacy notice with the operator's details.
- Schedule daily retention cleanup and private backups.

These are the existing form's server requirements. They still apply with simple tracking. The [technical reference](marketing-technical-reference.md#server-configuration-required-before-deploying) contains the exact database, staff and email settings. Its GTM/offline-import sections describe the optional older route, not a requirement for this simple setup.

## 3. Verify before enabling

The production identifiers are deployed. Consent gating was checked in a clean browser: no Google tags before permission, both Analytics and Ads tags after permission, and neither after withdrawal/reload. The live tracking script matches the tested local version. Local tests cover lead saving, validation, duplicate prevention and conversion receipts. The hosting deployment checkout and local configuration changes still need to be included in your normal Git commit workflow.

Before enabling, use Google Tag Assistant to verify that a successful live enquiry sends one conversion with its transaction ID, its notification arrives and it appears at **https://repairpos.co/admin-leads**. Browser blockers can prevent delivery. Production advertising attribution needs genuine eligible ad traffic; no attributed conversion is claimed by the installation checks. The ad and keywords are still under Google review.

## 4. Select the goal in Google Ads

Auto-tagging is enabled and **RepairPOS Enquiry** is the primary website goal. Do not also import that same enquiry from Analytics or CSV. Keep the campaign paused until you choose to launch after the remaining checks.

## 5. Use the lead list

Follow up with enquiries and update their sales stages as needed. Google Ads receives eligible, consented enquiry conversions automatically. Later stages such as qualified, demo booked and won remain manual records in your lead list unless you add the optional offline integration later.
