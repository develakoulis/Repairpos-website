# Simple Google Ads tracking

This setup measures one result: a successfully submitted RepairPOS enquiry. It sends the conversion directly to Google Ads after the visitor agrees to advertising measurement. The verified production conversion ID and label are installed on the live website. The existing private SQLite database remains the enquiry store.

**RepairPOS | UK Repair Software** was created on 2 December 2026 with a £5 average daily budget, UK presence targeting and broad coverage of RepairPOS's business sectors. It was initially left paused. On 2 December 2026, after the user reported activation, the campaign was verified **Enabled** at £5/day with zero impressions, clicks and spend so far. It contains a general software ad group plus eight business-specific groups, each with a relevant ad and destination. Its 18 enabled software keywords use phrase match; 11 original sector keyword rows in the general group are paused to avoid active duplicates, and all [29 phone-repair and irrelevant-search exclusions](google-ads-negative-keywords.txt) are applied at campaign level. Auto-tagging is on. See the [opportunity report](marketing-opportunities.md) for the settings, validation and remaining launch checks.

On 5 December 2026, the user authorised a **£1.00 maximum CPC bid limit** for Maximise clicks. This was saved and verified in Google Ads. The average daily budget remains £5 and the campaign remains enabled.

## Verified conversion settings

- Name: **RepairPOS Enquiry**; category: **Submit lead form**; source: **Website**.
- Optimisation: **Primary**; count: **One**; value: **Don't use a value**.
- Conversion destination: `AW-18609159161/C5HQCMb638MdEPn3xKlF`, verified from its Google Ads event snippet.
- Enhanced conversions: **Not configured**. No personal contact data is sent by this simple event.
- Google's separate **Lead form - Submit** action is **Secondary**.
- No page visit, button click or duplicate GA4/offline enquiry import is used as the primary enquiry conversion.

To inspect the action, open **Goals → Conversions → All conversions** in [Google Ads](https://ads.google.com/). Menu labels may differ. [Google's website-conversion guide](https://support.google.com/google-ads/answer/16560108?hl=en) explains the setup options. Reuse this action rather than creating another enquiry conversion.

## What is already prepared in the code

- `includes/tracking-config.php` holds the verified public Ads ID and conversion label in one place. It is updated locally, in `public_html/includes` and in the hosting deployment checkout. The local and hosting checkout changes remain uncommitted; include this file in the normal Git commit workflow.
- The existing GA4 property can run directly through the same Google tag when analytics permission is given. No Tag Manager configuration is required for this route.
- Only a saved enquiry creates the conversion receipt. A click, invalid form, fake success URL or refresh does not create another conversion. The unique lead ID is supplied as Google's transaction ID.
- Advertising tags remain blocked without advertising measurement consent. Analytics and advertising choices remain separate, and personalised advertising stays disabled.
- No name, email, phone number or enquiry message is sent in conversion parameters. Enquiry values are not invented.
- Once direct Ads IDs are configured, GTM is bypassed and enquiry rows are excluded from the optional offline export to avoid measuring the same enquiry through two routes.

## Before going live

The existing live SQLite database is retained. Check the form's notification delivery and staff access before launch, following [marketing setup](marketing-setup.md). The prior live tracking configuration is backed up privately under `repairpos-private/backups`.

The live script matches the tested local script. A clean browser confirmed no Google tags before permission, both Analytics and Ads tags after acceptance, and neither after withdrawal/reload. Chrome blocking was also observed, which can prevent delivery even when the installation is correct. Local checks cover saved lead receipts, invalid forms, retries, refreshes and consent separation.

Before enabling the campaign, use Google Tag Assistant to check one successful live, consented form submission and its transaction ID. Confirm tag diagnostics in Google Ads. A genuine eligible ad interaction is needed to verify advertising attribution; a made-up click ID cannot do that. The installation checks do not establish an attributed conversion. Ads and keywords may remain under Google review. The new computer-sector ad has a Third-Party Consumer Technical Support policy flag; its dispute appeal was submitted with explicit user authorisation on 2 December 2026. Google confirmed receipt; the approval decision remains pending.

**Auto-tagging** is enabled, and **RepairPOS Enquiry** is the primary website goal. Use this action as the sole primary enquiry measurement: do not additionally import GA4 generate_lead or the offline enquiry action. No CSV upload is needed for enquiry tracking in this version.

This measures enquiries, not lead quality, confirmed demos or paying customers. You can still update these stages in the lead list. Automatic Ads reporting for those later stages is outside this simple setup; the [offline reference](google-ads-offline-reference.md) is available if you later choose to add it.

## Developer settings

Set `google_ads_id` and `google_ads_label` in `includes/tracking-config.php`. Keep `ga4_id` as the existing live property, or clear it to disable direct Analytics. Use separate test IDs on staging. These fields are public identifiers only; passwords and private server settings belong outside the website repository.

Optional environment overrides: `REPAIRPOS_ADS_ID`, `REPAIRPOS_ADS_LABEL`, `REPAIRPOS_GA4_ID`. If Ads values are absent and an existing `REPAIRPOS_GTM_ID` is configured, the previous GTM route is retained. If any direct Ads value is present, GTM is bypassed; incomplete/invalid values never send a direct Ads conversion.

[Google's conversion event reference](https://developers.google.com/tag-platform/devguides/conversions) describes the direct `conversion` event and destination ID/label.
