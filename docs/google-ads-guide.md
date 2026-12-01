# Simple Google Ads tracking

This setup measures one result: a successfully submitted RepairPOS enquiry. It sends the conversion directly to Google Ads after the visitor agrees to advertising measurement. The website changes are local; no Google account has been changed and Ads tracking is not enabled until the real conversion ID and label are added.

## What you need to do

1. Sign in to [Google Ads](https://ads.google.com/).
2. Open **Goals → Conversions → Summary** and create a conversion action.
3. Choose **Conversions on a website**, enter **repairpos.co**, and choose the Google tag/manual code route. Use the **Submit lead form** category where offered.
4. Name it **RepairPOS Enquiry**. Set it to **Primary**, set counting to **One**, and choose **Don't use a value**. Leave enhanced conversions off for this initial setup. Do not create a page-visit or button-click conversion for the form.
5. Save the action and open its **Tag setup** / **event snippet**. Copy the snippet containing a line like `send_to: 'AW-123456789/AbCdEfGh'`. You can also obtain the conversion ID and label from the tag details; selecting the Google Tag Manager information tab to read these values does not require installing GTM.
6. Paste that snippet into this Codex chat. It supplies two public tracking identifiers, not account access. I can then enter the real values for you.

Menu labels may differ. [Google's current website-conversion guide](https://support.google.com/google-ads/answer/16560108?hl=en) explains the setup options. The example IDs above are placeholders and must not be installed as real tracking IDs.

## What is already prepared in the code

- `includes/tracking-config.php` holds the public Ads ID and conversion label in one place. They are deliberately blank until your conversion exists.
- The existing GA4 property can run directly through the same Google tag when analytics permission is given. No Tag Manager configuration is required for this route.
- Only a saved enquiry creates the conversion receipt. A click, invalid form, fake success URL or refresh does not create another conversion. The unique lead ID is supplied as Google's transaction ID.
- Advertising tags remain blocked without advertising measurement consent. Analytics and advertising choices remain separate, and personalised advertising stays disabled.
- No name, email, phone number or enquiry message is sent in conversion parameters. Enquiry values are not invented.
- Once direct Ads IDs are configured, GTM is bypassed and enquiry rows are excluded from the optional offline export to avoid measuring the same enquiry through two routes.

## Before going live

The existing contact form still needs its private database and email settings configured on hosting. Adding Ads identifiers does not configure hosting or deploy the website. Follow the hosting checklist in [marketing setup](marketing-setup.md).

Deploy with the correct production identifiers, then use Google Tag Assistant to check one successful, consented form submission and its transaction ID. Check that a failed form, refresh and rejected consent produce no Ads conversion. Confirm tag diagnostics in Google Ads. A genuine eligible ad interaction is needed to verify advertising attribution; a made-up click ID cannot do that.

Enable **Auto-tagging** under Google Ads account settings. Select the **RepairPOS Enquiry** goal for the campaign. Use this website action as the sole primary enquiry measurement: do not additionally import GA4 generate_lead or the offline enquiry action. No CSV upload is needed for enquiry tracking in this version.

This measures enquiries, not lead quality, confirmed demos or paying customers. You can still update these stages in the lead list. Automatic Ads reporting for those later stages is outside this simple setup; the [offline reference](google-ads-offline-reference.md) is available if you later choose to add it.

## Developer settings

Set `google_ads_id` and `google_ads_label` in `includes/tracking-config.php`. Keep `ga4_id` as the existing live property, or clear it to disable direct Analytics. Use separate test IDs on staging. These fields are public identifiers only; passwords and private server settings belong outside the website repository.

Optional environment overrides: `REPAIRPOS_ADS_ID`, `REPAIRPOS_ADS_LABEL`, `REPAIRPOS_GA4_ID`. If Ads values are absent and an existing `REPAIRPOS_GTM_ID` is configured, the previous GTM route is retained. If any direct Ads value is present, GTM is bypassed; incomplete/invalid values never send a direct Ads conversion.

[Google's conversion event reference](https://developers.google.com/tag-platform/devguides/conversions) describes the direct `conversion` event and destination ID/label.
