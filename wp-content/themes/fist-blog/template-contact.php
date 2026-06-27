<?php
/**
 * Template Name: Contact Page
 *
 * This is the template that displays the Contact Us page.
 *
 * @package Vision
 */

get_header(); ?>

    <!-- === SECTION 1: HERO (Contact Layout) === -->
    <div class="hero-section">
        <main class="container px-4 hero-main">
            <div class="row">
                <div class="col-12 text-center">
                     <div class="vision-wrapper">
                        <span class="reveal reveal-scale">T</span>
                        <div class="vision-o reveal reveal-scale delay-100"></div>
                        <span class="reveal reveal-scale delay-200">U</span>
                        <span class="reveal reveal-scale delay-300">C</span>
                        <span class="reveal reveal-scale delay-400">H</span>
                    </div>
                </div>
            </div>
        </main>

        <div class="container px-4 bottom-content">
            <div class="row align-items-end px-md-5">
                <div class="col-md-7 col-lg-6 mb-4 mb-md-0 reveal reveal-left">
                    <p class="mb-0 text-dark" style="font-size: 1.1rem; line-height: 1.6; max-width: 500px;">
                        Have a project in mind, or simply want to explore collaboration? We'd love to hear from you.
                    </p>
                </div>
                <div class="col-md-5 col-lg-6 text-md-end reveal reveal-right">
                    <a href="#contact-block" class="btn-light-action">Drop Us a Line <span class="icon-circle-blue"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><line x1="12" y1="5" x2="12" y2="19"></line><polyline points="19 12 12 19 5 12"></polyline></svg></span></a>
                </div>
            </div>
        </div>
    </div>


    <!-- === SECTION 2: CONTACT BLOCK === -->
    <section id="contact-block" class="py-5 bg-white border-top border-bottom border-primary-blue border-opacity-10">
      <div class="container py-md-4">
        <div class="row g-5">
          
          <!-- Left Column: Contact details -->
          <div class="col-lg-5 reveal reveal-left">
            <div class="pe-lg-4">
              <span class="text-primary fw-bold text-uppercase small tracking-wider mb-2 d-block">Let's Connect</span>
              <h2 class="display-5 fw-bold text-dark mb-4 tracking-tight">Reach Out to Our Team</h2>
              <p class="text-muted mb-5" style="font-size: 1.05rem; line-height: 1.7;">
                Whether you have a specific system migration challenge or are interested in launching a custom digital platform, our technical architects are ready to explore your project dimensions.
              </p>
              
              <ul class="list-unstyled mb-0">
                <!-- Email -->
                <li class="d-flex align-items-center mb-4">
                  <div class="d-flex align-items-center justify-content-center bg-primary-soft text-primary rounded-circle me-3" style="width: 48px; height: 48px; min-width: 48px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                  </div>
                  <div>
                    <span class="text-muted d-block small">Email Us</span>
                    <a href="mailto:vision@email.com" class="text-dark fw-bold text-decoration-none">vision@email.com</a>
                  </div>
                </li>
                
                <!-- Phone -->
                <li class="d-flex align-items-center mb-4">
                  <div class="d-flex align-items-center justify-content-center bg-primary-soft text-primary rounded-circle me-3" style="width: 48px; height: 48px; min-width: 48px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                  </div>
                  <div>
                    <span class="text-muted d-block small">Call Us</span>
                    <a href="tel:+13025550107" class="text-dark fw-bold text-decoration-none">(302) 555-0107</a>
                  </div>
                </li>

                <!-- Location -->
                <li class="d-flex align-items-center">
                  <div class="d-flex align-items-center justify-content-center bg-primary-soft text-primary rounded-circle me-3" style="width: 48px; height: 48px; min-width: 48px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                  </div>
                  <div>
                    <span class="text-muted d-block small">Visit Us</span>
                    <span class="text-dark fw-bold">Allentown, New Mexico 31134</span>
                  </div>
                </li>
              </ul>
            </div>
          </div>

          <!-- Right Column: Contact form -->
          <div class="col-lg-7 reveal reveal-right">
            <div class="p-4 p-md-5 rounded-4 border bg-light shadow-sm">
              <form action="#" method="POST" class="needs-validation">
                
                <div class="row g-4">
                  <!-- Name -->
                  <div class="col-md-6">
                    <label for="name" class="form-label small fw-bold text-dark text-uppercase">Full Name</label>
                    <input type="text" class="form-control rounded-3 py-2 px-3 border border-secondary border-opacity-25" id="name" required placeholder="John Doe">
                  </div>
                  
                  <!-- Email -->
                  <div class="col-md-6">
                    <label for="email" class="form-label small fw-bold text-dark text-uppercase">Email Address</label>
                    <input type="email" class="form-control rounded-3 py-2 px-3 border border-secondary border-opacity-25" id="email" required placeholder="john@example.com">
                  </div>

                  <!-- Subject -->
                  <div class="col-12">
                    <label for="subject" class="form-label small fw-bold text-dark text-uppercase">Subject</label>
                    <input type="text" class="form-control rounded-3 py-2 px-3 border border-secondary border-opacity-25" id="subject" required placeholder="Project Sizing / Inquiry">
                  </div>

                  <!-- Message -->
                  <div class="col-12">
                    <label for="message" class="form-label small fw-bold text-dark text-uppercase">Message</label>
                    <textarea class="form-control rounded-3 py-2 px-3 border border-secondary border-opacity-25" id="message" rows="5" required placeholder="Tell us about your project..."></textarea>
                  </div>
                  
                  <!-- Submit -->
                  <div class="col-12 mt-4">
                    <button type="submit" class="btn-action w-100 py-3 justify-content-center fs-6">
                      Send Inquiry Message <span class="icon-circle"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg></span>
                    </button>
                  </div>
                </div>

              </form>
            </div>
          </div>

        </div>
      </div>
    </section>

<?php get_footer(); ?>
