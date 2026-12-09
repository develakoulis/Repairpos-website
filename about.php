<?php
$pageTitle = "About RepairPOS | Repair Shop Experience";
$pageDescription = "RepairPOS is a software company based in London and Melbourne, Australia, helping repair shops manage jobs, customers and payments.";
?>

<!DOCTYPE html>
<html lang="en">

<?php include 'partials/head.php'; ?>

<body class="d-flex flex-column min-vh-100">

<?php include 'partials/header.php'; ?>

<main class="flex-grow-1">
  <section class="section-padding" aria-labelledby="about-heading">
    <div class="container px-4 px-lg-5">
      <header class="row mb-4">
        <div class="col-lg-9">
          <h1 class="display-5 fw-bold mb-2" id="about-heading">About RepairPOS</h1>
        </div>
      </header>

      <div class="pricing-card p-4 p-md-5">
        <div class="row g-4 g-lg-5 align-items-stretch">
          <div class="col-12">
            <h2 class="h3 mb-4">Software tailored to your workshop</h2>
            <p>
              Based in London and Melbourne, RepairPOS draws on repair shop experience to help workshops manage jobs, customers and payments.
            </p>
            <p class="mb-4">
              We get to know your shop’s routines and tailor setup to the way your team works.
            </p>
            <div class="mb-4">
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
