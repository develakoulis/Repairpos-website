<?php
// Both industry templates supply the FAQ title and the same question/answer pairs.
?>
<section class="section-padding service-panel" aria-labelledby="service-faq-title">
  <div class="container px-4 px-lg-5">
    <div class="section-title mb-4"><h2 id="service-faq-title"><?= $escape($serviceFaqTitle) ?></h2></div>
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="accordion service-faqs" id="service-faqs">
          <?php foreach ($serviceFaqs as $index => [$question, $answer]): ?>
            <?php $faqId = 'service-faq-' . ($index + 1); ?>
            <div class="accordion-item">
              <h3 class="accordion-header" id="<?= $faqId ?>-heading">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $faqId ?>-answer" aria-expanded="false" aria-controls="<?= $faqId ?>-answer">
                  <?= $escape($question) ?>
                </button>
              </h3>
              <div class="accordion-collapse collapse" id="<?= $faqId ?>-answer" aria-labelledby="<?= $faqId ?>-heading" data-bs-parent="#service-faqs">
                <div class="accordion-body"><p class="mb-0"><?= $escape($answer) ?></p></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
