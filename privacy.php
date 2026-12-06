<?php
require_once __DIR__ . '/includes/marketing.php';
$pageTitle = 'Privacy and cookies | RepairPOS';
$pageDescription = 'How RepairPOS handles enquiries and website measurement, and how to change your preferences.';
?>
<!DOCTYPE html><html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body class="d-flex flex-column min-vh-100">
<?php include __DIR__ . '/partials/header.php'; ?>
<main class="container px-4 px-lg-5 py-5 flex-grow-1">
  <div class="section-title"><h1>Privacy and cookies</h1><p>Website enquiries and measurement preferences</p></div>
  <div class="pricing-card">
    <h2 class="h4">Your enquiry</h2>
    <p>RepairPOS uses the contact and business details you provide to respond to your request, arrange a demo or trial, and manage our sales relationship with your business. Submitting an enquiry does not subscribe you to a newsletter. Required form security cookies help prevent forged and repeated submissions.</p>
    <h2 class="h4 mt-4">Website measurement</h2>
    <p>Analytics runs by default unless you have saved a preference to turn it off. We remember campaign details, your first landing page and the referring website so we can understand which pages and campaigns lead to enquiries. Advertising measurement remains off unless you enable it below. If enabled, we may also retain Google click identifiers and connect an enquiry, qualification, confirmed demo or paying customer to an advert. We do not use this choice for personalised advertising.</p>
    <p>Ordinary analytics events do not contain your name, email address, phone number or enquiry message. Where enhanced conversion measurement is enabled with your advertising permission, an eligible email address is normalised and hashed before it is shared with Google separately for advertising attribution. Hashing does not make this information anonymous.</p>
    <h2 class="h4 mt-4">Your choices</h2>
    <p>You can turn analytics and advertising measurement on or off separately below. Saved preferences take priority over the defaults. Turning these options off does not prevent an enquiry. Withdrawing permission clears our browser attribution data for that category and stops future measurement. To withdraw permission associated with an existing enquiry, contact us so we can clear its stored marketing data and address any data already shared.</p>
    <?php include __DIR__ . '/partials/consent.php'; ?>
    <h2 class="h4 mt-4">Storage and retention</h2>
    <p>Your cookie choice is remembered for up to 180 days. Our browser attribution records expire after up to <?= max(1, min(90, (int)rp_env('ATTRIBUTION_DAYS', '90'))) ?> days. Google click identifiers held with enquiries are removed after 90 days by our scheduled retention process. Enquiry records are removed after <?= max(1, (int)rp_env('LEAD_RETENTION_DAYS', '365')) ?> days without a sales-record update. Separate subscription and accounting records may have different retention requirements.</p>
    <h2 class="h4 mt-4">Service providers</h2>
    <p>Our hosting and email providers process enquiry information to deliver this service. When measurement is enabled, Google Analytics and, if you opt in, Google Ads process measurement information, which may be processed outside your country. See <a href="https://policies.google.com/privacy">Google’s privacy policy</a> and <a href="https://policies.google.com/technologies/partner-sites">how Google uses information from partner sites</a>. We restrict the lead-management page and exports to authorised staff.</p>
    <h2 class="h4 mt-4">Contact and requests</h2>
    <p class="mb-0">For questions about your information, access, correction, deletion or withdrawing marketing measurement permission, email <a href="mailto:hello@repairpos.co">hello@repairpos.co</a>. Include enough information for us to locate your enquiry. You can also raise a concern with your local privacy regulator.</p>
  </div>
</main>
<?php include __DIR__ . '/partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
