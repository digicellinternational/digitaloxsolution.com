<?php
$faqs = [
  [
    'q' => 'How quickly can my practice get started?',
    'a' => 'Most practices are fully onboarded and submitting claims through Digital Ox Solution LLC within 5–10 business days, depending on credentialing status with your payers.',
  ],
  [
    'q' => 'Are your coders certified?',
    'a' => 'Yes. Every claim is handled by certified coders (CPC / CCS) under a HIPAA-compliant process, with clear reporting so you always know where your revenue stands.',
  ],
  [
    'q' => 'Do you require long-term contracts?',
    'a' => 'No. We earn your business every month with results, not fine print. There is no long-term lock-in.',
  ],
  [
    'q' => 'How is my data protected?',
    'a' => 'We follow HIPAA Security Rule safeguards: encrypted data handling, role-based access, audit controls, and secure transmission. Our public website does not collect PHI.',
  ],
];

// FAQPage schema (AEO)
echo schema_json_ld([
  '@context' => 'https://schema.org',
  '@type' => 'FAQPage',
  'mainEntity' => array_map(fn($f) => [
    '@type' => 'Question',
    'name' => $f['q'],
    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
  ], $faqs),
]);
?>
<section class="dos-section dos-section-alt" aria-labelledby="faq-heading">
  <div class="container" style="max-width: 820px;">
    <h2 id="faq-heading" class="text-center mb-2">Answers before you ask.</h2>
    <p class="text-center dos-text-secondary mb-5">Can’t find what you’re looking for? Reach out through the contact form below.</p>
    
    <div class="accordion" id="faqAccordion">
      <?php foreach ($faqs as $i => $faq): 
          // Check if this is the first item in the loop
          $isFirst = ($i === 0);
          
          // Apply classes conditionally
          $btnClasses = 'accordion-button fw-semibold' . ($isFirst ? '' : ' collapsed');
          $collapseClasses = 'accordion-collapse collapse' . ($isFirst ? ' show' : '');
          $expandedState = $isFirst ? 'true' : 'false';
      ?>
        <div class="accordion-item dos-card mb-3 border-0">
          <h3 class="accordion-header" id="faq-head-<?= $i ?>">
            <button class="<?= $btnClasses ?>" type="button"
                    data-bs-toggle="collapse" data-bs-target="#faq-body-<?= $i ?>"
                    aria-expanded="<?= $expandedState ?>" aria-controls="faq-body-<?= $i ?>">
              <?= e($faq['q']) ?>
            </button>
          </h3>
          <div id="faq-body-<?= $i ?>" class="<?= $collapseClasses ?>"
               aria-labelledby="faq-head-<?= $i ?>" data-bs-parent="#faqAccordion">
            <div class="accordion-body dos-text-secondary"><?= e($faq['a']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    
  </div>
</section>