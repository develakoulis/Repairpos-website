# RepairPOS: optional offline conversion reference

Start after completing the [website setup checklist](marketing-setup.md). This is a guide only; no Google account settings or campaigns have been changed.

## 3. Tell Google Ads what counts as a result

An enquiry is someone sending the form. A qualified lead is someone you have checked is a suitable potential customer. A demo is counted only once you have agreed an appointment. A paying customer is counted only once a paid subscription actually starts.

In [Google Ads](https://ads.google.com/), open **Goals → Conversions → Summary → Create conversion action**. Choose the import option for **CRMs, files or other data sources** and conversions from clicks. Google's labels can vary between accounts. Connect your exported data through Data Manager; a private Google Sheet is one supported route. [Google's setup guide](https://support.google.com/google-ads/answer/15707550?hl=en).

Create these four actions using these exact names:

| Action name | Setting at launch |
|---|---|
| RepairPOS Enquiry | Secondary |
| RepairPOS Qualified Lead | Primary |
| RepairPOS Demo Booked | Secondary |
| RepairPOS Paying Customer | Secondary |

**Primary** means the result you want Google to aim for when using conversion-based bidding. **Secondary** means you still want it reported. For this launch, select the Qualified Lead goal for the campaign and avoid custom goals that also bid on the other actions. Set lead counting to **One**. [Primary and secondary explained by Google](https://support.google.com/google-ads/answer/11461796?hl=en).

Your developer/Ads specialist should map the export columns once using the technical reference. Each action must receive only its matching rows; do not import every row into all four actions. Keep the supplied order IDs and event times unchanged.

Use this import route for Ads conversions. Do not also import the same enquiry from Analytics or add another website enquiry conversion tag, because that can double-count it. Leave enhanced conversions off initially; that is an optional later setup.

## 4. Create a small Google Search campaign

My suggested starting approach is one Search campaign in one market, with a small number of repair-business categories. Choose a daily budget you can afford; this guide does not assume a budget or click price.

1. Create a new campaign, choose **Leads**, then **Search**.
2. Select the Qualified Lead conversion goal you created above.
3. Select only the country or area you actually want to sell to. In Location options, choose **Presence: people in or regularly in your targeted locations**.
4. Start with Google Search only. Leave Search partners and Display expansion off initially, where offered.
5. Set your budget. Keep the campaign paused until the website and conversion-import setup have been checked.

These network and location controls are described in Google's [Search campaign guide](https://support.google.com/google-ads/answer/9510373?hl=en-en) and [location guide](https://support.google.com/google-ads/answer/9376662?hl=en). The starting choices above are recommendations for keeping this test focused.

Use one ad group per trade and send people to the matching page:

| Ad group | Example phrase-match keyword | Landing page |
|---|---|---|
| Computer repair shops | "computer repair shop software" | https://repairpos.co/computer-repair-shop-software |
| Phone repair shops | "phone repair shop software" | https://repairpos.co/mobile-phone-repair-shop-software |
| Shoe repair shops | "shoe repair shop software" | https://repairpos.co/shoe-repair-shop-software |

Start with whichever trade you want to prioritise. These are suggested keywords, not researched forecasts. Avoid general keywords such as "phone repair": those mainly describe consumers looking for repairs rather than shops looking for software. Review search terms and exclude irrelevant job, course and DIY searches.

Example ad text to adapt:

- Headline: **Software for Repair Shops**
- Headline: **Manage Jobs in One Place**
- Headline: **Request a RepairPOS Demo**
- Description: **Track repair tickets, customers and payments. Request a RepairPOS demo.**

Keep claims accurate. A trial is requested through the contact form; it is not an instant signup.

For a small initial traffic test, you can use **Maximize clicks** with a maximum cost-per-click bid limit. It aims for clicks, not qualified leads. Review the imported lead results before deciding when to move to conversion-based bidding; no particular number of leads guarantees success. [Google's bidding explanation](https://support.google.com/google-ads/answer/6268626?hl=en).

## 5. Make sure the adverts can be identified

In Google Ads, go to **Admin → Account settings → Auto-tagging** and enable tagging of ad URLs. This lets Google add an identifier to ad clicks. [Auto-tagging instructions](https://support.google.com/analytics/answer/10723132?hl=en).

Ask your Ads specialist to add this under the campaign's **Final URL suffix** (without a leading question mark):

```text
utm_source=google&utm_medium=cpc&utm_campaign={campaignid}&utm_content={creative}&utm_term={keyword}
```

This gives your private lead records campaign and keyword information where available. Campaigns appear as ID numbers, which you can match to Google Ads. Keep auto-tagging enabled too. Google's [tracking parameter guide](https://support.google.com/google-ads/answer/6305348?hl=en) explains the placeholders.

## 6. Your regular routine

During the initial test, do this each working day:

1. Open your leads page and follow up with new enquiries.
2. Update each lead's stage when something actually happens.
3. Click **Export Ads conversions**.
4. Update the private Sheet/file connected to Data Manager, keeping its headers and IDs unchanged, and run the import. Do not append another copy of the same file each day.
5. Check the import result for errors. Google Ads will not learn about these sales stages until the data is successfully imported.

For Demo Booked, enter when the booking was agreed, not the future meeting time. For Won, enter the plan, monthly recurring revenue, currency and actual first-payment time.

Some leads will not have advertising attribution because they did not give permission or no eligible click identifier was available. They still appear in your lead list. An empty Ads export can therefore be legitimate.

Once a week, compare actual advertising spend with qualified leads, customers and monthly recurring revenue. Use **Export leads** if you want a spreadsheet breakdown.

## Ready to switch the adverts on?

- [ ] A test enquiry saves and its email arrives.
- [ ] You can sign in to the private lead list.
- [ ] Consent choices have been tested in Tag Manager Preview.
- [ ] A successful enquiry is not counted again on refresh or retry.
- [ ] Ads conversion mapping and action filters have been checked; live matching will need a genuine eligible ad click, not an invented test ID.
- [ ] Your country, daily budget, keywords and landing pages are correct.

The detailed configuration, field mapping and troubleshooting remain in the [technical reference](marketing-technical-reference.md).
