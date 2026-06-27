<?php
/**
 * Template Name: Home Page
 *
 * This is the template that displays the homepage.
 *
 * @package Vision
 */

get_header(); ?>

    <!-- === SECTION 1: HERO (Standard Layout) === -->
    <div class="hero-section">
        <main class="container px-4 hero-main">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="vision-wrapper">
                        <span class="reveal reveal-scale">V</span>
                        <span class="reveal reveal-scale delay-100">I</span>
                        <span class="reveal reveal-scale delay-200">S</span>
                        <span class="reveal reveal-scale delay-300">I</span>
                        <div class="vision-o reveal reveal-scale delay-400"></div>
                        <span class="reveal reveal-scale delay-500">N</span>
                    </div>
                </div>
            </div>
        </main>

        <div class="container px-4 bottom-content">
            <div class="row align-items-end px-md-5">
                <div class="col-md-7 col-lg-6 mb-4 mb-md-0 reveal reveal-left">
                    <p class="mb-0 text-dark" style="font-size: 1.1rem; line-height: 1.6; max-width: 500px;">
                        At Vision, we blend creativity with strategy to build digital experiences that move brands forward. From crafting standout websites.
                    </p>
                </div>
                <div class="col-md-5 col-lg-6 text-md-end reveal reveal-right">
                    <a href="<?php echo vision_get_page_link( array( 'contact-us', 'contact' ), '/contact/' ); ?>" class="btn-light-action">Get Started Now <span class="icon-circle-blue"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg></span></a>
                </div>
            </div>
        </div>
    </div>


    <!-- === SECTION 2: MODERN VISION & MARQUEE === -->
    <div class="second-section">
        <div class="container px-4 px-md-5">
            <div class="row align-items-center">
                <div class="col-md-5 mb-5 mb-md-0 reveal reveal-left">
                    <div class="feature-image-wrapper pe-md-4">
                        <img src="https://images.unsplash.com/photo-1614729939124-032f0b56c9ce?q=80&w=800&auto=format&fit=crop" alt="Modern Vision" class="img-fluid">
                    </div>
                </div>
                <div class="col-md-7 ps-md-4 reveal reveal-right">
                    <div class="feature-text-block">
                        <h2>
                            Crafting Modern<br>
                            <span class="line-dash"></span><span class="highlight-blue">Vision For the</span><br>
                            Ambitious Brands
                        </h2>
                        <p class="mt-4 text-muted" style="font-size: 1.1rem; line-height: 1.6; max-width: 450px;">
                            We blend creativity with strategy to build digital experiences that move brands forward. From crafting standout websites.
                        </p>
                        <a href="<?php echo vision_get_page_link( array( 'contact-us', 'contact' ), '/contact/' ); ?>" class="btn-white-action mt-3">Get Started Now <span class="icon-circle-blue"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg></span></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="marquee-container reveal reveal-scale">
            <div class="marquee-content">
                <div class="marquee-block">
                    <span>RESULTS</span> <span class="star">*</span>
                    <span>REAL RESULTS</span> <span class="star">*</span>
                    <span>RESULTS</span> <span class="star">*</span>
                    <span>REAL RESULTS</span> <span class="star">*</span>
                </div>
                <div class="marquee-block">
                    <span>RESULTS</span> <span class="star">*</span>
                    <span>REAL RESULTS</span> <span class="star">*</span>
                    <span>RESULTS</span> <span class="star">*</span>
                    <span>REAL RESULTS</span> <span class="star">*</span>
                </div>
            </div>
        </div>
    </div>


    <!-- === SECTION 3: 40+ STATS INFO === -->
    <div class="third-section">
        <div class="container px-4 px-md-5">
            <div class="row align-items-center">
                
                <!-- Left Side: Graphic Number -->
                <div class="col-lg-5 text-center mb-5 mb-lg-0 reveal reveal-scale">
                    <div class="big-number-wrapper">
                        
                        <div class="floating-pill pill-about">
                          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="margin-top: -2px; margin-right: 4px; vertical-align: middle;"><path d="M2 4l3 12h14l3-12-6 7-4-7-4 7-6-7z"/><rect x="5" y="18" width="14" height="2" rx="0.5"/></svg> About Us
                        </div>

                        <div class="floating-pill pill-worldwide">
                            Worldwide
                            <svg class="indicator-arrow" viewBox="0 0 24 24"><path d="M24 24L0 0v24h24z"/></svg>
                        </div>

                        <div class="floating-pill pill-awards">
                            Awards Won
                            <svg class="indicator-arrow" viewBox="0 0 24 24"><path d="M24 24L0 0v24h24z"/></svg>
                        </div>

                        <h1 class="big-number">40+</h1>
                    </div>
                </div>

                <!-- Right Side: Text & Divider -->
                <div class="col-lg-7 reveal reveal-right">
                    <div class="stats-divider">
                        <h2 class="stats-heading">
                            Our team of designers, developers, and thinkers driven by 
                            <span style="color: var(--primary-blue);">one purpose — to craft digital experiences.</span>
                        </h2>
                        
                        <p class="stats-text">
                            We combine strategy, creativity, and technology to help brands grow in the modern digital landscape. Every project we take on is fueled by curiosity, guided by precision.
                        </p>

                        <a href="<?php echo vision_get_page_link( 'about-us', '/about-us/' ); ?>" class="btn-muted-action">
                            More About Us
                            <span class="icon-circle-blue"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg></span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <section class="py-5">
      <div class="container">
        <div class="row g-4 align-items-center">
          
          <div class="col-lg-4 reveal reveal-left">
            <div class="stats-banner position-relative rounded-4 shadow-sm overflow-hidden" style="height: 220px;">
              <div class="play-button position-absolute bottom-0 start-0 m-4 d-flex align-items-center justify-content-center rounded-circle">
                <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18" class="ms-1">
                  <path d="M8 5v14l11-7z"/>
                </svg>
              </div>
            </div>
          </div>

          <div class="col-lg-8 reveal reveal-right">
            <div class="stats-card d-flex flex-column flex-sm-row align-items-sm-center gap-4 p-3 rounded-4 shadow-sm" style="height: 220px;">
              
              <div class="stats-icon-box d-flex align-items-center justify-content-center rounded-4 shadow" style="width: 150px; min-width: 150px; height: 100%;">
                <span class="animated-clock display-4"><img src="<?php echo get_template_directory_uri(); ?>/images/stop-watch.png" alt="watch-icon" class="img-fluid"></span>
              </div>
              
              <div class="d-flex flex-column flex-sm-row gap-4 gap-sm-5 flex-grow-1 ps-sm-3">
                
                <div>
                  <h2 class="display-2 fw-normal text-dark m-0 lh-1 tracking-tight">
                    <span class="counter" data-target="95">95</span>%
                  </h2>
                  <p class="text-muted fw-bold small text-uppercase mt-2 mb-0 tracking-wider" style="max-width: 160px;">
                    Clients Satisfied and Repeating
                  </p>
                </div>
                
                <div>
                  <h2 class="display-2 fw-normal text-dark m-0 lh-1 tracking-tight">
                    <span class="counter" data-target="125">125</span>+
                  </h2>
                  <p class="text-muted fw-bold small text-uppercase mt-2 mb-0 tracking-wider" style="max-width: 160px;">
                    Projects Completed in 24 Countries
                  </p>
                </div>

              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <section class="video-feature-section py-5">
      <div class="container py-lg-5">
        <div class="row g-5 align-items-center">
          
          <div class="col-lg-6 position-relative reveal reveal-left">
            <div class="pe-lg-3">
              <span class="badge bg-primary-soft text-primary fw-bold text-uppercase px-3 py-2 rounded-pill mb-3 tracking-wider">
                Product Demo
              </span>
              <h2 class="display-5 fw-bold text-dark mb-4 tracking-tight">
                See how we accelerate your digital growth
              </h2>
              <p class="text-muted fs-5 mb-4">
                Explore our platform in action. See how thousands of companies scale their development pipelines and maximize international client satisfaction.
              </p>
              
              <ul class="list-unstyled mb-0">
                <li class="d-flex align-items-start mb-3">
                  <div class="feature-icon-check me-3 mt-1 d-flex align-items-center justify-content-center rounded-circle bg-success text-white">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  </div>
                  <div>
                    <h5 class="text-dark fw-semibold mb-1">Real-time performance tracking</h5>
                    <p class="text-muted small mb-0">Monitor international operations effortlessly from a unified panel.</p>
                  </div>
                </li>
                <li class="d-flex align-items-start">
                  <div class="feature-icon-check me-3 mt-1 d-flex align-items-center justify-content-center rounded-circle bg-success text-white">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  </div>
                  <div>
                    <h5 class="text-dark fw-semibold mb-1">Automated workflows</h5>
                    <p class="text-muted small mb-0">Complete more projects securely across multiple global hubs.</p>
                  </div>
                </li>
              </ul>
            </div>
          </div>

          <div class="col-lg-6 reveal reveal-right">
            <div class="video-showcase-wrapper position-relative rounded-4 shadow-lg overflow-hidden bg-dark">
              <video id="featureVideo" controls preload="metadata" class="w-100 h-100 d-block" style="object-fit: cover; aspect-ratio: 16/9;">
                <source src="https://yourwebsite.com/wp-content/uploads/2026/06/main-presentation.mp4" type="video/mp4">
                Your browser does not support the video tag.
              </video>
            </div>
          </div>

        </div>
      </div>
    </section>

    <section class="services-section py-5">
      <div class="container py-md-4">
        
        <!-- Section Header Text -->
        <div class="text-center mb-5 position-relative">
          <span class="text-primary fw-bold text-uppercase small tracking-wider">What We Do</span>
          <h2 class="display-5 fw-bold text-dark mt-2 tracking-tight">Our Premium Services</h2>
          <p class="text-muted mx-auto mt-3" style="max-width: 550px;">
            Tailored digital strategies and cutting-edge execution built to scale your business internationally.
          </p>
        </div>

        <!-- 4-Card Service Grid Matrix -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
          
          <!-- Service Card 1 -->
          <div class="col reveal reveal-scale">
            <div class="card service-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
              <div class="service-img-container">
                <img src="https://yourwebsite.com/wp-content/uploads/2026/06/service-web.jpg" alt="Web Development" class="w-100 h-100">
              </div>
              <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                  <h5 class="fw-bold text-dark mb-2">Web Development</h5>
                  <p class="text-muted small mb-0">
                    High-performance enterprise applications and websites built using modern frameworks.
                  </p>
                </div>
                <a href="<?php echo vision_get_page_link( 'services', '/services/' ); ?>" class="service-link text-primary fw-semibold text-decoration-none mt-4 d-inline-block small">
                  Learn More <span class="arrow"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="vertical-align: middle; margin-left: 4px; transition: transform 0.2s ease;"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span>
                </a>
              </div>
            </div>
          </div>

          <!-- Service Card 2 -->
          <div class="col reveal reveal-scale delay-100">
            <div class="card service-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
              <div class="service-img-container">
                <img src="https://yourwebsite.com/wp-content/uploads/2026/06/service-uiux.jpg" alt="UI/UX Product Design" class="w-100 h-100">
              </div>
              <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                  <h5 class="fw-bold text-dark mb-2">UI/UX Product Design</h5>
                  <p class="text-muted small mb-0">
                    User-first responsive interfaces constructed to drive clear conversions and fluid retention.
                  </p>
                </div>
                <a href="<?php echo vision_get_page_link( 'services', '/services/' ); ?>" class="service-link text-primary fw-semibold text-decoration-none mt-4 d-inline-block small">
                  Learn More <span class="arrow"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="vertical-align: middle; margin-left: 4px; transition: transform 0.2s ease;"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span>
                </a>
              </div>
            </div>
          </div>

          <!-- Service Card 3 -->
          <div class="col reveal reveal-scale delay-200">
            <div class="card service-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
              <div class="service-img-container">
                <img src="https://yourwebsite.com/wp-content/uploads/2026/06/service-seo.jpg" alt="Digital Marketing" class="w-100 h-100">
              </div>
              <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                  <h5 class="fw-bold text-dark mb-2">Digital Marketing</h5>
                  <p class="text-muted small mb-0">
                    Targeted SEO campaigns structured to maximize your online footprint and search visibility.
                  </p>
                </div>
                <a href="<?php echo vision_get_page_link( 'services', '/services/' ); ?>" class="service-link text-primary fw-semibold text-decoration-none mt-4 d-inline-block small">
                  Learn More <span class="arrow"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="vertical-align: middle; margin-left: 4px; transition: transform 0.2s ease;"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span>
                </a>
              </div>
            </div>
          </div>

          <!-- Service Card 4 -->
          <div class="col reveal reveal-scale delay-300">
            <div class="card service-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
              <div class="service-img-container">
                <img src="https://yourwebsite.com/wp-content/uploads/2026/06/service-cloud.jpg" alt="Cloud Solutions" class="w-100 h-100">
              </div>
              <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                  <h5 class="fw-bold text-dark mb-2">Cloud Infrastructure</h5>
                  <p class="text-muted small mb-0">
                    Secure, optimized hosting network migration setup deployed with total uptime architectures.
                  </p>
                </div>
                <a href="<?php echo vision_get_page_link( 'services', '/services/' ); ?>" class="service-link text-primary fw-semibold text-decoration-none mt-4 d-inline-block small">
                  Learn More <span class="arrow"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="vertical-align: middle; margin-left: 4px; transition: transform 0.2s ease;"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span>
                </a>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <section class="faq-accordion-section py-5">
      <div class="container py-lg-4">
        
        <!-- Top Pill Badge & Heading -->
        <div class="text-center mb-5 position-relative">
          <span class="faq-badge-pill d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
            FAQ
          </span>
          <h2 class="display-4 fw-normal text-dark tracking-tight">
            Frequently Asked <span class="text-primary-accent fw-medium">Questions.</span>
          </h2>
        </div>

        <!-- Horizontal Accordion Row Container -->
        <div class="faq-horizontal-wrapper d-flex flex-column flex-lg-row gap-3 reveal reveal-scale">
          
          <!-- FAQ Card 1 (Active by default) -->
          <div class="faq-item active">
            <div class="faq-card-inner">
              <div class="faq-header">
                <span class="q-number text-uppercase">Question 01</span>
                <span class="faq-toggle-icon">—</span>
              </div>
              
              <!-- The Dynamic Question Label -->
              <h4 class="faq-question-text">What services does vision offer?</h4>
              
              <div class="faq-body-content">
                <div class="faq-divider mb-4"></div>
                <p class="faq-text mb-5">
                  vision provides end-to-end digital solutions, including web design, development, branding, digital marketing, UI/UX strategy, and SEO optimization — all tailored to help your business grow online.
                </p>
                <a href="<?php echo vision_get_page_link( 'about-us', '/about-us/' ); ?>" class="btn btn-light rounded-pill faq-action-btn py-2 px-4 d-inline-flex align-items-center gap-3">
                  <span class="small fw-medium text-dark ms-1">More About Us</span>
                  <div class="action-arrow bg-primary-accent rounded-circle text-white d-flex align-items-center justify-content-center">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
                  </div>
                </a>
              </div>
            </div>
          </div>

          <!-- FAQ Card 2 -->
          <div class="faq-item">
            <div class="faq-card-inner">
              <div class="faq-header">
                <span class="q-number text-uppercase">Question 02</span>
                <span class="faq-toggle-icon">+</span>
              </div>
              
              <h4 class="faq-question-text">How long does a typical project take?</h4>
              
              <div class="faq-body-content">
                <div class="faq-divider mb-4"></div>
                <p class="faq-text mb-5">
                  A typical project takes anywhere from 4 to 12 weeks, depending on the complexity of design adjustments, feature integrations, and system testing.
                </p>
              </div>
            </div>
          </div>

          <!-- FAQ Card 3 -->
          <div class="faq-item">
            <div class="faq-card-inner">
              <div class="faq-header">
                <span class="q-number text-uppercase">Question 03</span>
                <span class="faq-toggle-icon">+</span>
              </div>
              
              <h4 class="faq-question-text">Do you work with clients worldwide?</h4>
              
              <div class="faq-body-content">
                <div class="faq-divider mb-4"></div>
                <p class="faq-text mb-5">
                  Yes, we work with enterprise and startup clients worldwide across 24 countries, using optimized asynchronous workflows to maintain high-quality global delivery.
                </p>
              </div>
            </div>
          </div>

          <!-- FAQ Card 4 -->
          <div class="faq-item">
            <div class="faq-card-inner">
              <div class="faq-header">
                <span class="q-number text-uppercase">Question 04</span>
                <span class="faq-toggle-icon">+</span>
              </div>
              
              <h4 class="faq-question-text">How can we get started with vision?</h4>
              
              <div class="faq-body-content">
                <div class="faq-divider mb-4"></div>
                <p class="faq-text mb-5">
                  Getting started is simple. Drop us a line via our contact request portal to schedule a brief technical exploration session with our systems architect.
                </p>
              </div>
            </div>
          </div>

          <!-- FAQ Card 5 -->
          <div class="faq-item">
            <div class="faq-card-inner">
              <div class="faq-header">
                <span class="q-number text-uppercase">Question 05</span>
                <span class="faq-toggle-icon">+</span>
              </div>
              
              <h4 class="faq-question-text">How much do your services cost?</h4>
              
              <div class="faq-body-content">
                <div class="faq-divider mb-4"></div>
                <p class="faq-text mb-5">
                  Our pricing structures are project-dependent and milestones-based, offering custom engagement parameters calculated precisely around project scope sizing.
                </p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

<?php get_footer(); ?>
