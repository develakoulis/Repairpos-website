<footer>
  <div class="container px-4 px-lg-5">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

      <div>
        <div class="footer-brand">RepairPOS</div>
        <div class="small">
          Copyright &copy; RepairPOS <?php echo date('Y'); ?>
        </div>
      </div>

      <div class="footer-links">
        <a href="/how-it-works">How It Works</a>
        <a href="/repairpos-guides">User Guides</a>
        <a href="/features">Features</a>
        <a href="/contact" data-cta-type="enquiry" data-cta-placement="footer">Contact</a>
        <a href="/privacy">Privacy</a>
        <?php if (empty($disableMarketing)): ?><button class="btn btn-link p-0" type="button" data-cookie-settings>Cookie settings</button><?php endif; ?>
      </div>

    </div>

  </div>
</footer>

<?php if (!empty($hasAppScreenshots)) include __DIR__ . '/app-screenshot-viewer.php'; ?>

<?php if (empty($disableMarketing)) include __DIR__ . '/consent.php'; ?>
