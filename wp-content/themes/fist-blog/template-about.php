<?php
/**
 * Template Name: About Us
 *
 * This is the template that displays the About Us page.
 *
 * @package Vision
 */

get_header(); ?>

    <!-- === SECTION 1: HERO (About Us Layout) === -->
    <div class="hero-section">
        <main class="container px-4 hero-main">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="vision-wrapper">
                        <span class="reveal reveal-scale">A</span>
                        <span class="reveal reveal-scale delay-100">B</span>
                        <div class="vision-o reveal reveal-scale delay-200"></div>
                        <span class="reveal reveal-scale delay-300">U</span>
                        <span class="reveal reveal-scale delay-400">T</span>
                    </div>
                </div>
            </div>
        </main>

        <div class="container px-4 bottom-content">
            <div class="row align-items-end px-md-5">
                <div class="col-md-7 col-lg-6 mb-4 mb-md-0 reveal reveal-left">
                    <p class="mb-0 text-dark" style="font-size: 1.1rem; line-height: 1.6; max-width: 500px;">
                        We are a collective of designers, builders, and thinkers dedicated to defining the future of digital product experiences.
                    </p>
                </div>
                <div class="col-md-5 col-lg-6 text-md-end reveal reveal-right">
                    <a href="#story" class="btn-light-action">Discover Our Story <span class="icon-circle-blue"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><line x1="12" y1="5" x2="12" y2="19"></line><polyline points="19 12 12 19 5 12"></polyline></svg></span></a>
                </div>
            </div>
        </div>
    </div>


    <!-- === SECTION 2: OUR STORY === -->
    <div id="story" class="second-section py-5">
        <div class="container px-4 px-md-5">
            <div class="row align-items-center">
                <div class="col-md-5 mb-5 mb-md-0 reveal reveal-left">
                    <div class="feature-image-wrapper pe-md-4">
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=800&auto=format&fit=crop" alt="Our Team Collaborating" class="img-fluid">
                    </div>
                </div>
                <div class="col-md-7 ps-md-4 reveal reveal-right">
                    <div class="feature-text-block">
                        <h2>
                            Driven by Innovation,<br>
                            <span class="line-dash"></span><span class="highlight-blue">Guided by Our</span><br>
                            Core Purpose
                        </h2>
                        <p class="mt-4 text-muted" style="font-size: 1.1rem; line-height: 1.6; max-width: 550px;">
                            Founded on the belief that digital interfaces should be both highly functional and visually stunning, we help ambitious brands transform their online footprint through bespoke design systems and total uptime architecture.
                        </p>
                        <p class="text-muted" style="font-size: 1.1rem; line-height: 1.6; max-width: 550px;">
                            Every concept we create is engineered to inspire trust, encourage interaction, and deliver measurable performance outcomes across global hubs.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- === SECTION 3: OUR CORE VALUES === -->
    <section class="services-section py-5 bg-white border-top border-bottom border-primary-blue border-opacity-10">
      <div class="container py-md-4">
        
        <div class="text-center mb-5 position-relative">
          <span class="text-primary fw-bold text-uppercase small tracking-wider">How We Think</span>
          <h2 class="display-5 fw-bold text-dark mt-2 tracking-tight">Our Core Values</h2>
          <p class="text-muted mx-auto mt-3" style="max-width: 550px;">
            The fundamental principles that guide our decision-making and creative process every single day.
          </p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
          
          <!-- Value Card 1 -->
          <div class="col reveal reveal-scale">
            <div class="card service-card h-100 border-0 shadow-sm rounded-4 overflow-hidden" style="background-color: #f8f9fa;">
              <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                  <div class="text-primary mb-3" style="display: inline-flex; align-items: center; justify-content: center; height: 36px;">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                  </div>
                  <h5 class="fw-bold text-dark mb-2">Aesthetic Excellence</h5>
                  <p class="text-muted small mb-0">
                    We refuse to build boring interfaces. Every pixel, transition, and animation is designed to look premium and inspire delight.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Value Card 2 -->
          <div class="col reveal reveal-scale delay-100">
            <div class="card service-card h-100 border-0 shadow-sm rounded-4 overflow-hidden" style="background-color: #f8f9fa;">
              <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                  <div class="text-primary mb-3" style="display: inline-flex; align-items: center; justify-content: center; height: 36px;">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/><line x1="12" y1="4" x2="12" y2="20"/></svg>
                  </div>
                  <h5 class="fw-bold text-dark mb-2">Technical Integrity</h5>
                  <p class="text-muted small mb-0">
                    Sloppy code is unacceptable. We build secure, robust, and optimized architectures compliant with web and industry standards.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Value Card 3 -->
          <div class="col reveal reveal-scale delay-200">
            <div class="card service-card h-100 border-0 shadow-sm rounded-4 overflow-hidden" style="background-color: #f8f9fa;">
              <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                  <div class="text-primary mb-3" style="display: inline-flex; align-items: center; justify-content: center; height: 36px;">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                  </div>
                  <h5 class="fw-bold text-dark mb-2">User Centered</h5>
                  <p class="text-muted small mb-0">
                    We design with the end-user in mind. Intuitive navigation and accessible layouts drive high engagement and retention rates.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Value Card 4 -->
          <div class="col reveal reveal-scale delay-300">
            <div class="card service-card h-100 border-0 shadow-sm rounded-4 overflow-hidden" style="background-color: #f8f9fa;">
              <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                  <div class="text-primary mb-3" style="display: inline-flex; align-items: center; justify-content: center; height: 36px;">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/><path d="M2 12h20"/></svg>
                  </div>
                  <h5 class="fw-bold text-dark mb-2">Asynchronous Delivery</h5>
                  <p class="text-muted small mb-0">
                    Leveraging asynchronous coordination across 24 countries ensures rapid delivery times and round-the-clock progress.
                  </p>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>


    <!-- === SECTION 4: MEET THE TEAM === -->
    <section class="py-5 bg-light">
      <div class="container py-md-4">
        
        <div class="text-center mb-5 position-relative">
          <span class="text-primary fw-bold text-uppercase small tracking-wider">The Thinkers</span>
          <h2 class="display-5 fw-bold text-dark mt-2 tracking-tight">Meet Our Team</h2>
          <p class="text-muted mx-auto mt-3" style="max-width: 550px;">
            The talented individuals bringing modern vision and strategic engineering to life.
          </p>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
          
          <!-- Team Member 1 -->
          <div class="col reveal reveal-scale">
            <div class="team-card h-100">
              <div class="team-img-wrapper">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=800&auto=format&fit=crop" alt="Sarah Jenkins" class="w-100 h-100">
              </div>
              <div class="team-card-info">
                <h5 class="team-member-name">Sarah Jenkins</h5>
                <div class="team-member-role">Co-Founder & Creative Director</div>
                <p class="team-member-bio">
                  Sarah leads our design systems, blending visual art with UX behavior architectures.
                </p>
              </div>
            </div>
          </div>

          <!-- Team Member 2 -->
          <div class="col reveal reveal-scale delay-100">
            <div class="team-card h-100">
              <div class="team-img-wrapper">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=800&auto=format&fit=crop" alt="Marcus Vance" class="w-100 h-100">
              </div>
              <div class="team-card-info">
                <h5 class="team-member-name">Marcus Vance</h5>
                <div class="team-member-role">Technical Lead Architect</div>
                <p class="team-member-bio">
                  Marcus oversees front-end engineering pipelines and full-stack performance tuning.
                </p>
              </div>
            </div>
          </div>

          <!-- Team Member 3 -->
          <div class="col reveal reveal-scale delay-200">
            <div class="team-card h-100">
              <div class="team-img-wrapper">
                <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=800&auto=format&fit=crop" alt="Elena Rostova" class="w-100 h-100">
              </div>
              <div class="team-card-info">
                <h5 class="team-member-name">Elena Rostova</h5>
                <div class="team-member-role">Lead Systems Engineer</div>
                <p class="team-member-bio">
                  Elena is in charge of scalable backend workflows and cloud database integrations.
                </p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

<?php get_footer(); ?>
