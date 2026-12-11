<?php
// sections/cta.php
?>
<section class="dos-section" aria-labelledby="cta-heading">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        
        <!-- CTA Card with Navy Gradient -->
        <div class="dos-card p-5 text-center position-relative overflow-hidden border-0" style="background: var(--dos-gradient-navy); box-shadow: 0 15px 35px rgba(0,0,0,0.2);">
          
          <!-- Decorative Background Pattern -->
          <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" 
               style="background-image: radial-gradient(var(--dos-accent) 1px, transparent 1px); background-size: 24px 24px; pointer-events: none; z-index: 0;">
          </div>

          <!-- Content -->
          <div class="position-relative z-1 py-3">
            <span class="badge mb-3" style="background: var(--dos-accent); color: var(--dos-navy); font-weight: 600; padding: 0.5rem 1rem;">
              Take the Next Step
            </span>
            
            <h2 id="cta-heading" class="display-5 fw-bold mb-3 text-white">
              Ready to Optimize Your Revenue?
            </h2>
            
            <p class="lead mb-4 mx-auto" style="max-width: 650px; color: rgba(255,255,255,0.85);">
              Schedule a free, no-obligation practice assessment today. Let our certified experts show you how to recover lost revenue, streamline your operations, and grow your practice.
            </p>
            
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 mb-4">
              <!-- Primary Action -->
              <a href="<?= SITE_URL ?>/pages/contact.php" class="btn dos-btn-primary btn-lg px-4 py-3 fw-bold">
                Book a Free Consultation
              </a>
              
              <!-- Secondary Action (Phone) -->
              <a href="tel:+18322782592" class="btn btn-outline-light btn-lg px-4 py-3 d-flex align-items-center justify-content-center gap-2">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                Call +1 (832) 278-2592
              </a>
            </div>
            
            <!-- Trust Badges -->
            <div class="d-flex flex-wrap justify-content-center gap-4 mt-4 pt-3 border-top" style="border-color: rgba(255,255,255,0.1) !important;">
              <div class="d-flex align-items-center gap-2" style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--dos-accent)" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                HIPAA Compliant
              </div>
              <div class="d-flex align-items-center gap-2" style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--dos-accent)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                No Long-Term Contracts
              </div>
              <div class="d-flex align-items-center gap-2" style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--dos-accent)" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                24/7 Support
              </div>
            </div>
          </div>
          
        </div>
      </div>
    </div>
  </div>
</section>