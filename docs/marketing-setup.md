# RepairPOS: simple setup and Google Ads guide

The website changes are built locally. They still need to be configured and uploaded to your live hosting before advertising starts. No Google accounts or campaigns have been changed.

There are three parts: prepare the website, connect Google, then run your adverts and keep your leads updated.

## 1. Prepare the website — one-time job for your developer or hosting provider

You can send them this checklist:

- [ ] Put the updated website on the live server after configuring it. Keep a backup first.
- [ ] Create the private lead database outside the public website folder.
- [ ] Set a strong username and password for the leads page.
- [ ] Restore the existing email library, replace the old exposed email password and configure enquiry notifications.
- [ ] Add your Google Tag Manager container ID to the website settings.
- [ ] Finish the privacy notice with your business/operator details.
- [ ] Enable daily data cleanup and private backups.
- [ ] Test that a real enquiry saves, sends its notification and appears in the leads page. Also check cookie choices and duplicate prevention.

They should follow the [technical reference](marketing-technical-reference.md) for the exact settings. Do not upload the changed contact form without configuring the database: it needs that database to accept enquiries.

Once deployed, your private lead list will be at **https://repairpos.co/admin-leads**. It works only after the hosting setup is complete.

## 2. Connect Google — one-time tracking setup

You need access to three Google tools:

| Tool | What it does |
|---|---|
| Google Analytics | Shows website visits and activity |
| Google Tag Manager | Connects the website's tracking to Google Analytics |
| Google Ads, formerly AdWords | Runs your paid adverts and reports advertising results |

Keep account ownership in your own Google account. Give your developer or advertising specialist access rather than sharing your password.

Ask them to:

- Confirm access to your existing Analytics property: **G-YVQZTXT6XD**.
- Create a **Web** container for repairpos.co in [Google Tag Manager](https://tagmanager.google.com/). Its ID starts with **GTM-**.
- Add that ID to the website and configure the consent-aware Analytics events using the technical reference. This site already has the integration point; do not paste a second tracking snippet into it.
- Check in Tag Manager Preview that rejecting optional cookies blocks measurement and that a successful, consented enquiry produces just one lead event. Publish the tested container.

You do not need an API key or an automated CRM integration for this version.

## 3. Set up Google Ads

Follow the [step-by-step Google Ads guide](google-ads-guide.md). The order is:

1. Create or open your Google Ads account.
2. Create the four results you want to track: enquiry, qualified lead, confirmed demo and paying customer. Use **Qualified Lead** as the main goal initially.
3. Connect the website's conversion export to Google's Data Manager. Your Ads specialist handles the field mapping once.
4. Create a **Search** campaign for the first trade and country you want to target. Choose an affordable test budget.
5. Use software-specific keywords and send each advert to the matching RepairPOS industry page.
6. Enable auto-tagging and add the campaign tracking suffix from the Ads guide.
7. Keep the campaign paused until the form, consent controls and conversion setup have been checked.

You do not need to set up all eight industries at once. Start with the trade you most want to attract.

## 4. Your regular routine

During the initial campaign, each working day:

1. Open the private leads page and follow up with enquiries.
2. Update leads when they qualify, agree a demo or become paying customers.
3. Click **Export Ads conversions**, update the private file/Sheet connected to Data Manager, run the import and check its result.

That upload is the manual part of the lightweight version. Google does not automatically know which leads became customers.

Once a week, compare advertising spend with qualified leads and new customers. Visitors who refuse optional tracking still create enquiries, but their advertising source may be unknown.

**Documents to use:** [Google Ads steps](google-ads-guide.md) for your advertising setup; [technical reference](marketing-technical-reference.md) for your developer or hosting provider.
