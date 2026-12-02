# RepairPOS: light tracking setup

The simple version tracks **successful enquiries directly in Google Ads**. There is one conversion action. Enquiry tracking does not need Tag Manager or regular CSV uploads.

## 1. Get the Google Ads snippet

Create one website conversion named **RepairPOS Enquiry**, using the manual code option. Choose **Primary**, **Count: One**, and **no conversion value**. Copy its event snippet and paste it into this Codex chat so I can add the correct IDs.

The [short Google Ads guide](google-ads-guide.md) explains where to find it. No Google account has been configured yet, and the Ads IDs in the website are still blank.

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

## 3. Upload and test

After the real Ads identifiers and server settings are ready, upload the website to your hosting. Test that an enquiry saves, its notification arrives, and you can see it at **https://repairpos.co/admin-leads**.

Use Google Tag Assistant to verify that a successful enquiry sends one conversion with a transaction ID. Reject optional cookies and check that no Ads conversion fires. Also check validation errors and refresh/retry behaviour. Production advertising matching must be checked with genuine eligible ad traffic.

## 4. Select the goal in Google Ads

Enable auto-tagging and choose **RepairPOS Enquiry** as the campaign's primary conversion goal. Do not also import that same enquiry from Analytics or CSV. Keep the campaign paused until the live form and tracking have been verified.

## 5. Use the lead list

Follow up with enquiries and update their sales stages as needed. Google Ads receives eligible, consented enquiry conversions automatically. Later stages such as qualified, demo booked and won remain manual records in your lead list unless you add the optional offline integration later.
