<?php
/**
 * Template Name: Services Page
 *
 * This is the template that displays the Services page.
 *
 * @package Vision
 */

get_header(); ?>

    <!-- === SECTION 1: HERO (Services Layout) === -->
    <div class="hero-section">
        <main class="container px-4 hero-main">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="vision-wrapper">
                        <div class="vision-o reveal reveal-scale"></div>
                        <span class="reveal reveal-scale delay-100">F</span>
                        <span class="reveal reveal-scale delay-200">F</span>
                        <span class="reveal reveal-scale delay-300">E</span>
                        <span class="reveal reveal-scale delay-400">R</span>
                        <span class="reveal reveal-scale delay-500">S</span>
                    </div>
                </div>
            </div>
        </main>

        <div class="container px-4 bottom-content">
            <div class="row align-items-end px-md-5">
                <div class="col-md-7 col-lg-6 mb-4 mb-md-0 reveal reveal-left">
                    <p class="mb-0 text-dark" style="font-size: 1.1rem; line-height: 1.6; max-width: 500px;">
                        We deliver tailormade software products, user-first design systems, and strategic digital campaigns built to scale.
                    </p>
                </div>
                <div class="col-md-5 col-lg-6 text-md-end reveal reveal-right">
                    <a href="#services-grid" class="btn-light-action">Explore Services <span class="icon-circle-blue"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><line x1="12" y1="5" x2="12" y2="19"></line><polyline points="19 12 12 19 5 12"></polyline></svg></span></a>
                </div>
            </div>
        </div>
    </div>


    <!-- === SECTION 2: SERVICES DETAILED GRID === -->
    <section id="services-grid" class="services-section py-5 bg-white border-top border-bottom border-primary-blue border-opacity-10">
      <div class="container py-md-4">
        
        <div class="text-center mb-5 position-relative">
          <span class="text-primary fw-bold text-uppercase small tracking-wider">What We Provide</span>
          <h2 class="display-5 fw-bold text-dark mt-2 tracking-tight">Our Premium Offerings</h2>
          <p class="text-muted mx-auto mt-3" style="max-width: 550px;">
            High-performance execution across key tech disciplines to accelerate your growth internationally.
          </p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
          
          <!-- Service Card 1 -->
          <div class="col reveal reveal-scale">
            <div class="card service-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
              <div class="service-img-container">
                <img src="https://images.unsplash.com/photo-1547082299-de196ea013d6?q=80&w=800&auto=format&fit=crop" alt="Web Development" class="w-100 h-100">
              </div>
              <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                  <h5 class="fw-bold text-dark mb-2">Web Development</h5>
                  <p class="text-muted small mb-0">
                    High-performance enterprise applications and custom WordPress themes constructed with speed and responsiveness in mind.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Service Card 2 -->
          <div class="col reveal reveal-scale delay-100">
            <div class="card service-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
              <div class="service-img-container">
                <img src="https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?q=80&w=800&auto=format&fit=crop" alt="UI/UX Product Design" class="w-100 h-100">
              </div>
              <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                  <h5 class="fw-bold text-dark mb-2">UI/UX Product Design</h5>
                  <p class="text-muted small mb-0">
                    User-first digital experiences engineered to maximize engagement, conversions, and customer retention metrics.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Service Card 3 -->
          <div class="col reveal reveal-scale delay-200">
            <div class="card service-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
              <div class="service-img-container">
                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=800&auto=format&fit=crop" alt="Digital Marketing" class="w-100 h-100">
              </div>
              <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                  <h5 class="fw-bold text-dark mb-2">Digital Marketing</h5>
                  <p class="text-muted small mb-0">
                    Targeted SEO structures, analytics pipelines, and strategic content planning deployed to capture online search volume.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Service Card 4 -->
          <div class="col reveal reveal-scale delay-300">
            <div class="card service-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
              <div class="service-img-container">
                <img src="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=800&auto=format&fit=crop" alt="Cloud Infrastructure" class="w-100 h-100">
              </div>
              <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                  <h5 class="fw-bold text-dark mb-2">Cloud Infrastructure</h5>
                  <p class="text-muted small mb-0">
                    Secure hosting configurations, network migration setup, and continuous integration pipelines for 100% uptime.
                  </p>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>


    <!-- === SECTION 3: WORK PROCESS === -->
    <section class="py-5 bg-light">
      <div class="container py-md-4">
        
        <div class="text-center mb-5 position-relative">
          <span class="text-primary fw-bold text-uppercase small tracking-wider">How We Deliver</span>
          <h2 class="display-5 fw-bold text-dark mt-2 tracking-tight">Our Process Workflow</h2>
          <p class="text-muted mx-auto mt-3" style="max-width: 550px;">
            A systematic engineering pipeline built to transition concepts into production smoothly.
          </p>
        </div>

        <div class="row g-4">
          
          <!-- Process Step 1 -->
          <div class="col-md-6 col-lg-3 reveal reveal-left">
            <div class="p-4 bg-white rounded-4 shadow-sm border h-100">
              <div class="display-5 fw-bold text-primary mb-3" style="opacity: 0.15;">01</div>
              <h5 class="fw-bold text-dark mb-2">Discovery</h5>
              <p class="text-muted small mb-0">
                We deep dive into your business goals, target audience, and existing technology stack to size project dimensions.
              </p>
            </div>
          </div>

          <!-- Process Step 2 -->
          <div class="col-md-6 col-lg-3 reveal reveal-left delay-100">
            <div class="p-4 bg-white rounded-4 shadow-sm border h-100">
              <div class="display-5 fw-bold text-primary mb-3" style="opacity: 0.15;">02</div>
              <h5 class="fw-bold text-dark mb-2">Strategy</h5>
              <p class="text-muted small mb-0">
                Outlining milestones, UI wireframes, design systems, database schemas, and architectural integration maps.
              </p>
            </div>
          </div>

          <!-- Process Step 3 -->
          <div class="col-md-6 col-lg-3 reveal reveal-left delay-200">
            <div class="p-4 bg-white rounded-4 shadow-sm border h-100">
              <div class="display-5 fw-bold text-primary mb-3" style="opacity: 0.15;">03</div>
              <h5 class="fw-bold text-dark mb-2">Development</h5>
              <p class="text-muted small mb-0">
                Writing clean, performant front-end code and robust backend systems following strict compliance checks.
              </p>
            </div>
          </div>

          <!-- Process Step 4 -->
          <div class="col-md-6 col-lg-3 reveal reveal-left delay-300">
            <div class="p-4 bg-white rounded-4 shadow-sm border h-100">
              <div class="display-5 fw-bold text-primary mb-3" style="opacity: 0.15;">04</div>
              <h5 class="fw-bold text-dark mb-2">Deployment</h5>
              <p class="text-muted small mb-0">
                Rigorous system testing, visual checks, database verification, and staging release before production launch.
              </p>
            </div>
          </div>

        </div>
      </div>
    </section>

<?php get_footer(); ?>
