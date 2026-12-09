<?php
$pageTitle = "About RepairPOS | Repair Shop Experience";
$pageDescription = "RepairPOS is a software company based in London, helping repair shops manage jobs, customers and payments.";
?>

<!DOCTYPE html>
<html lang="en">

<?php include 'partials/head.php'; ?>

<body class="d-flex flex-column min-vh-100">

<?php include 'partials/header.php'; ?>

<main class="flex-grow-1">
  <section class="section-padding" aria-labelledby="about-heading">
    <div class="container px-4 px-lg-5">
      <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
          <div class="pricing-card p-4">
            <h1 class="display-6 fw-bold text-white mb-3" id="about-heading">Software tailored to your workshop</h1>
            <p>
              RepairPOS is a software company based in London, with the goal of helping repair businesses digitise their workflow. Drawing on personal experience of life in repair shops, we build practical software that helps workshops manage jobs, customers and payments in one place.
            </p>
            <p class="mb-3">
              We’re passionate about helping repair businesses simplify their day-to-day work without making technology feel overwhelming. Every workshop has its own routines and priorities, so we take time to understand yours and tailor the setup to the way your team works.
            </p>
            <div class="mb-3">
              <div class="fw-semibold">Damon</div>
              <div class="text-muted-custom">Founder, RepairPOS</div>
            </div>
            <a class="btn btn-primary" href="/contact?intent=enquiry" data-cta-type="enquiry" data-cta-placement="about_footer">Tell us about your shop</a>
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
