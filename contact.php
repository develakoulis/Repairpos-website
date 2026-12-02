<?php
require_once __DIR__ . '/includes/marketing.php';
rp_session();
$token = bin2hex(random_bytes(32));
$_SESSION['contact_tokens'] = array_filter($_SESSION['contact_tokens'] ?? [], static fn($at) => $at > time() - 7200);
$_SESSION['contact_tokens'][$token] = time();
$_SESSION['contact_tokens'] = array_slice($_SESSION['contact_tokens'], -10, null, true);
$success = !empty($_SESSION['contact_success']);
$error = $_SESSION['contact_error'] ?? '';
$receipt = $_SESSION['lead_receipt'] ?? null;
$confirmation = $_SESSION['contact_confirmation'] ?? [];
unset($_SESSION['contact_success'], $_SESSION['contact_error'], $_SESSION['lead_receipt'], $_SESSION['contact_confirmation']);
$intent = is_string($_GET['intent'] ?? null) && isset(rp_intents()[$_GET['intent']]) ? $_GET['intent'] : 'demo';
$pageTitle = "Contact RepairPOS | Book a Demo";
$pageDescription = "Contact RepairPOS to request a demo or a free trial of POS and job management software for repair shops.";
?>

<!DOCTYPE html>
<html lang="en">

<?php include 'partials/head.php'; ?>

<body class="d-flex flex-column min-vh-100">

<?php include 'partials/header.php'; ?>

<main class="flex-shrink-0">

  <header class="contact-banner">
    <div class="container px-4 px-lg-5">
      <div class="contact-banner-content">
        <div class="eyebrow">Contact RepairPOS</div>

        <h1>Talk to RepairPOS.</h1>

        <p>
          Request a demo, ask about a free trial or tell us what your repair business needs.
        </p>
      </div>
    </div>
  </header>

  <section class="contact-section">
    <div class="container px-4 px-lg-5">
      <div class="row g-4 align-items-stretch">

        <div class="col-lg-7">
          <div class="pricing-card contact-form-card h-100 contact-result" id="contact-result">
            <?php if ($success): ?>
              <div class="alert alert-success p-4 mb-4" role="status" tabindex="-1">
                <i class="bi bi-check-circle-fill display-5 d-block mb-3" aria-hidden="true"></i>
                <h2 class="h3 fw-bold mb-3">Enquiry sent successfully</h2>
                <p>Thanks — we’ve received your enquiry. Our team will review your message and get back to you.</p>
                <?php if (!empty($confirmation['acknowledged'])): ?>
                  <p class="mb-0">We’ve also sent an acknowledgement to <strong class="text-break"><?= rp_escape($confirmation['email']) ?></strong>. If you don’t see it, please check your Spam or Junk folder.</p>
                <?php else: ?>
                  <p class="mb-0">Your enquiry is saved. If you need to add anything, email <a class="alert-link" href="mailto:hello@repairpos.co">hello@repairpos.co</a>.</p>
                <?php endif; ?>
              </div>
              <a class="btn btn-outline-light" href="/contact?intent=enquiry#contact-result">Send another enquiry</a>
              <?php if ($receipt): ?><script type="application/json" id="rp-lead-receipt"><?= json_encode($receipt, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script><?php endif; ?>
            <?php else: ?>
            <div class="mb-4">
              <h2 class="fw-bold mb-2 text-white">Contact RepairPOS</h2>
              <p class="text-muted-custom mb-0">
                Send us your details. We’ll respond to your enquiry or arrange a suitable time for a walkthrough.
              </p>
            </div>


              <form id="contactForm" action="/send-contact.php" method="POST">
                <input type="hidden" name="csrf" value="<?= rp_escape(rp_csrf()) ?>">
                <input type="hidden" name="submission_key" value="<?= rp_escape($token) ?>">
                <input type="hidden" name="attribution" value="{}">
                <div class="d-none" aria-hidden="true"><label>Leave this empty<input name="website" tabindex="-1" autocomplete="off"></label></div>
                <?php if ($error !== ''): ?><div class="alert alert-danger"><?= rp_escape($error) ?></div><?php endif; ?>
                  <div class="row g-3">
                <div class="col-12">
                  <label class="form-label" for="intent">How can we help?</label>
                  <select class="form-select" name="intent" id="intent">
                    <?php foreach (rp_intents() as $value => $label): ?><option value="<?= $value ?>" <?= $intent === $value ? 'selected' : '' ?>><?= rp_escape($label) ?></option><?php endforeach; ?>
                  </select>
                </div>


                <div class="col-md-6">
                  <label class="form-label" for="name">Full name</label>
                  <input class="form-control" id="name" name="name" maxlength="120" type="text" placeholder="Your name" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label" for="business">Business name</label>
                  <input class="form-control" id="business" name="business" maxlength="160" type="text" placeholder="Your business" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label" for="email">Email</label>
                  <input class="form-control" id="email" name="email" maxlength="254" type="email" placeholder="name@example.com" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label" for="phone">Phone</label>
                  <input class="form-control" id="phone" name="phone" maxlength="50" type="tel" placeholder="Optional">
                </div>

                <div class="col-12">
                  <label class="form-label" for="industry">Business type</label>
                  <select class="form-select" id="industry" name="industry">
                    <option value="">Select an option</option>
                    <?php foreach (rp_industries() as $category): ?><option><?= rp_escape($category) ?></option><?php endforeach; ?>
                  </select>
                </div>

                <div class="col-12">
                  <label class="form-label" for="message">Message</label>
                  <textarea class="form-control" id="message" name="message" maxlength="5000" rows="5" placeholder="Tell us what you need help with" required></textarea>
                </div>

                <div class="col-12"><p class="small text-muted-custom">We’ll use your details to respond to your enquiry. Optional measurement follows your cookie choices. <a href="/privacy">Privacy information</a></p></div>
                <div class="col-12 d-grid">
                  <button class="btn btn-primary btn-lg" type="submit">Send enquiry</button>
                </div>


              </div>
            </form>
            <?php endif; ?>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="pricing-card contact-side-card h-100">
            <div class="feature-side-header">
              <div class="feature-icon">
                <i class="bi bi-shop"></i>
              </div>

              <p class="feature-side-title">
                Repair shop software demo
              </p>
            </div>

            <p class="text-muted-custom mb-4">
              A demo covers the jobs your team handles, from booking in an item to collecting payment. You can also ask about stock, customer updates and setup.
            </p>

            <ul class="check-list">
              <li><i class="bi bi-check-circle"></i>Digital job tickets</li>
              <li><i class="bi bi-check-circle"></i>Customer records and repair history</li>
              <li><i class="bi bi-check-circle"></i>Job photos, notes and item details</li>
              <li><i class="bi bi-check-circle"></i>Quotes, invoices and payments</li>
              <li><i class="bi bi-check-circle"></i>Job status from drop-off to pickup</li>
              <li><i class="bi bi-check-circle"></i>Email and SMS customer updates</li>
              <li><i class="bi bi-check-circle"></i>Staff accounts and job assignment</li>
              <li><i class="bi bi-check-circle"></i>Fast search by name, phone or job number</li>
              <li><i class="bi bi-check-circle"></i>Payment integrations</li>
            </ul>

            <div class="contact-email-box">
              <div class="small text-muted-custom mb-1">Prefer email?</div>
              <a href="mailto:hello@repairpos.co" data-cta-type="enquiry" data-cta-placement="contact_email">hello@repairpos.co</a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

</main>

<?php include 'partials/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
