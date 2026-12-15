<?php
$pageTitle = "RepairPOS | POS Software for Repair Shops";
$pageDescription = "RepairPOS is point of sale and job management software for repair shops. Book in repairs, track each item, take payments and send collection updates.";
?>

<!DOCTYPE html>
<html lang="en">

<?php include 'partials/head.php'; ?>

<body class="home-page">

<?php include 'partials/header.php'; ?>

<header class="hero">
  <div class="container px-4 px-lg-5">
    <div class="row">
      <div class="col-lg-7 col-xl-6">
        <div class="eyebrow">RepairPOS</div>
        <h1>POS software for repair shops.</h1>
        <p>Manage repair tickets, customer details, quotes and payments in one place. Track each item from drop-off to collection, with photos, workshop notes and customer updates.</p>
        <div class="d-flex flex-column flex-sm-row gap-3">
          <a class="btn btn-primary btn-lg" href="/contact?intent=trial" data-cta-type="trial" data-cta-placement="home_hero">Request a Free Trial</a>
          <a class="btn btn-outline-light btn-lg" href="features">View Features</a>
        </div>
      </div>
    </div>
  </div>
</header>

<section class="feature-strip home-panel" id="features">
  <div class="container px-4 px-lg-5">
    <div class="row g-0">
      <div class="col-md-6 col-xl-3">
        <div class="feature-mini pe-xl-4">
          <div class="feature-icon"><i class="bi bi-card-checklist"></i></div>
          <div>
            <h3>Digital Job Tickets</h3>
            <p>Keep the repair notes and photos with the job.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-xl-3">
        <div class="feature-mini px-xl-4">
          <div class="feature-icon"><i class="bi bi-bell"></i></div>
          <div>
            <h3>Customer Updates</h3>
            <p>Let customers know about quotes and completed repairs by text or email.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-xl-3">
        <div class="feature-mini px-xl-4">
          <div class="feature-icon"><i class="bi bi-credit-card"></i></div>
          <div>
            <h3>Built-in POS</h3>
            <p>Take deposits, settle balances and print or email receipts.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-xl-3">
        <div class="feature-mini ps-xl-4">
          <div class="feature-icon"><i class="bi bi-search"></i></div>
          <div>
            <h3>Fast Lookup</h3>
            <p>Look up a repair by customer, order number or status.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="section-padding home-panel home-panel-alt" id="product-preview" aria-labelledby="product-preview-title">
  <div class="container px-4 px-lg-5">
    <div class="row align-items-center gx-lg-4 gx-xl-5 gy-4">
      <div class="col-lg-6">
        <div class="position-relative w-100">
          <video id="home-preview-video" class="home-preview-video d-block w-100" width="1280" height="720" loop muted playsinline preload="none" poster="/assets/images/repairpos-walkthrough.webp?v=<?= filemtime(__DIR__ . '/assets/images/repairpos-walkthrough.webp') ?>" aria-label="Booking a repair and saving a quote in RepairPOS">
            <source src="/assets/videos/repairpos-walkthrough.mp4?v=<?= filemtime(__DIR__ . '/assets/videos/repairpos-walkthrough.mp4') ?>" type="video/mp4">
            <a href="/assets/videos/repairpos-walkthrough.mp4">Download the RepairPOS walkthrough</a>.
          </video>
          <button class="home-preview-toggle position-absolute top-0 start-0 w-100 h-100 bg-transparent border-0 p-0" type="button" aria-controls="home-preview-video" aria-label="Play video" hidden>
            <span class="home-preview-play align-items-center justify-content-center rounded-circle bg-dark bg-opacity-75 text-white fs-3" aria-hidden="true" hidden><i class="bi bi-play-fill"></i></span>
          </button>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="home-preview-copy text-start p-4 p-xl-5">
          <h2 id="product-preview-title">Tailored to how your repair shop&nbsp;works</h2>
          <p class="mb-4">Shoe repairs, alterations and electronics jobs each call for different details. With RepairPOS, you can record what matters for each job, keep quotes and photos on the same ticket, and track repairs from drop-off to collection.</p>
          <a class="btn btn-primary" href="/features">View Features <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="section-padding home-panel" id="industries">
  <div class="container px-4 px-lg-5">
    <div class="section-title">
      <h2>Software for every repair business</h2>
      <p>
        Find software for your trade, from shoe repairs and alterations to electronics and specialist workshops. Book in jobs, track progress and manage collections with RepairPOS.
      </p>
    </div>

    <div class="row g-3 g-lg-4">

      <div class="col-md-6 col-lg-4">
        <div class="industry-card">
          <div class="industry-content h-100 border-top-0">
            <div class="industry-title">
              <div class="line-icon"><i class="bi bi-basket3"></i></div>
              <h3>
                <a href="dry-cleaning-pos-software">Dry Cleaning</a>
              </h3>
            </div>

            <p>
              Record care instructions and find finished garments on the rail.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="industry-card">
          <div class="industry-content h-100 border-top-0">
            <div class="industry-title">
              <div class="line-icon"><i class="bi bi-hammer"></i></div>
              <h3>
                <a href="shoe-repair-shop-software">Shoe Repair</a>
              </h3>
            </div>

            <p>
              Book resoles and heel repairs, with notes for each pair.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="industry-card">
          <div class="industry-content h-100 border-top-0">
            <div class="industry-title">
              <div class="line-icon"><i class="bi bi-bag"></i></div>
              <h3><a href="bag-repair-shop-software">Bag &amp; Leather Repair</a></h3>
            </div>
            <p>Keep condition photos, stitching instructions and zip repairs with each bag.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="industry-card">
          <div class="industry-content h-100 border-top-0">
            <div class="industry-title">
              <div class="line-icon"><i class="bi bi-scissors"></i></div>
              <h3>
                <a href="tailor-shop-software">Tailoring</a>
              </h3>
            </div>

            <p>
              Keep measurements and promised dates with each garment.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="industry-card">
          <div class="industry-content h-100 border-top-0">
            <div class="industry-title">
              <div class="line-icon"><i class="bi bi-gem"></i></div>
              <h3>
                <a href="jewellery-repair-shop-software">Jewellery Repair</a>
              </h3>
            </div>

            <p>
              Record sizing, condition and repair instructions for each piece.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="industry-card">
          <div class="industry-content h-100 border-top-0">
            <div class="industry-title">
              <div class="line-icon"><i class="bi bi-pc-display"></i></div>
              <h3>
                <a href="computer-repair-shop-software">Computer Repair</a>
              </h3>
            </div>

            <p>
              Keep the reported fault, test findings and parts with the device.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="industry-card">
          <div class="industry-content h-100 border-top-0">
            <div class="industry-title">
              <div class="line-icon"><i class="bi bi-phone"></i></div>
              <h3>
                <a href="mobile-phone-repair-shop-software">Phone Repair</a>
              </h3>
            </div>

            <p>
              Match handsets to damage photos, screens and batteries.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="industry-card">
          <div class="industry-content h-100 border-top-0">
            <div class="industry-title">
              <div class="line-icon"><i class="bi bi-watch"></i></div>
              <h3><a href="/watch-repair-shop-software">Watch Repair</a></h3>
            </div>
            <p>Keep watch condition, servicing instructions and collection details together.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="industry-card">
          <div class="industry-content h-100 border-top-0">
            <div class="industry-title">
              <div class="line-icon"><i class="bi bi-grid"></i></div>
              <h3><a href="/software">All / Other Industries</a></h3>
            </div>
            <p>Explore software for bike repairs, equipment workshops and other specialist services.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="section-padding home-panel home-panel-alt" id="pricing">

  <div class="container px-4 px-lg-5">

    <div class="pricing-cta-wrap">

      <!-- LEFT -->
      <div class="pricing-cta-main">

        <div class="eyebrow mb-3">
          RepairPOS Pricing
        </div>

        <h2>
          Repair shop software plans
        </h2>

        <p>
          Bring repair tickets, customer records, quotes and payments together on a monthly plan. Choose Starter for an independent shop, or talk to us about setup for larger teams, extra locations and integrations.
        </p>

        <div class="pricing-feature-grid">

          <div class="pricing-feature">
            <i class="bi bi-check-circle"></i>
            <span>Unlimited customers</span>
          </div>

          <div class="pricing-feature">
            <i class="bi bi-check-circle"></i>
            <span>Digital job tickets</span>
          </div>

          <div class="pricing-feature">
            <i class="bi bi-check-circle"></i>
            <span>Invoices & payments</span>
          </div>

          <div class="pricing-feature">
            <i class="bi bi-check-circle"></i>
            <span>Staff productivity tracking</span>
          </div>

          <div class="pricing-feature">
            <i class="bi bi-check-circle"></i>
            <span>SMS & email updates</span>
          </div>

          <div class="pricing-feature">
            <i class="bi bi-check-circle"></i>
            <span>Item status and location</span>
          </div>

        </div>

      </div>

      <!-- RIGHT -->
      <div class="pricing-cta-side">

        <h3>
          Try it with your team
        </h3>

        <p>
          See the booking, workshop and payment screens with us using an example from your business. We’ll discuss your setup, answer questions and help you explore a free trial with your team.
        </p>

        <a class="btn btn-primary w-100" href="/contact?intent=demo" data-cta-type="demo" data-cta-placement="home_pricing">
          Book a Demo
        </a>

      </div>

    </div>

  </div>

</section>
<section class="home-panel">
  <div class="container px-4 px-lg-5">
    <div class="cta-bar d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
      <div class="d-flex align-items-start gap-3">
        <div class="feature-icon"><i class="bi bi-calendar-check"></i></div>
        <div>
          <h2>Book a RepairPOS demo</h2>
          <p>See how RepairPOS handles the jobs your shop takes in.</p>
        </div>
      </div>
      <div class="d-flex flex-column flex-sm-row gap-3">
        <a class="btn btn-primary" href="/contact?intent=enquiry" data-cta-type="enquiry" data-cta-placement="home_footer">Contact RepairPOS</a>
        <a class="btn btn-outline-light" href="mailto:hello@repairpos.co" data-cta-type="enquiry" data-cta-placement="home_footer">Email Us</a>
      </div>
    </div>
  </div>
</section>

<?php include 'partials/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/home-preview.js?v=<?= filemtime(__DIR__ . '/js/home-preview.js') ?>" defer></script>

</body>
</html>
