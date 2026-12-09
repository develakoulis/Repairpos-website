<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
  <div class="container px-4 px-lg-5">

    <a class="navbar-brand" href="/">
      RepairPOS
    </a>

    <button class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNav"
            aria-controls="mainNav"
            aria-expanded="false"
            aria-label="Toggle navigation">

      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">

      <ul class="navbar-nav ms-auto align-items-lg-center mb-2 mb-lg-0">

        <li class="nav-item dropdown">

          <a class="nav-link dropdown-toggle"
             href="#"
             id="industriesDropdown"
             role="button"
             data-bs-toggle="dropdown"
             aria-expanded="false">

            Software
          </a>

          <?php include __DIR__ . '/software-navigation.php'; ?>

        </li>

        <li class="nav-item">
          <a class="nav-link" href="/case-studies/">
            Case Studies
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/pricing">
            Pricing
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/features">
            Features
          </a>
        </li>

        <li class="nav-item d-none">
          <a class="nav-link" href="/how-it-works">
            How It Works
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/about">
            About Us
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link nav-cta" href="/contact?intent=demo" data-cta-type="demo" data-cta-placement="navigation">
            Book a Demo
          </a>
        </li>

      </ul>

    </div>

  </div>
</nav>
