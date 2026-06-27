<?php
/**
 * Template Name: Team Page
 *
 * This is the template that displays the Team page.
 *
 * @package Vision
 */

get_header(); ?>

    <!-- === SECTION 1: HERO (Team Layout) === -->
    <div class="hero-section">
        <main class="container px-4 hero-main">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="vision-wrapper">
                        <span class="reveal reveal-scale">G</span>
                        <span class="reveal reveal-scale delay-100">R</span>
                        <div class="vision-o reveal reveal-scale delay-200"></div>
                        <span class="reveal reveal-scale delay-300">U</span>
                        <span class="reveal reveal-scale delay-400">P</span>
                    </div>
                </div>
            </div>
        </main>

        <div class="container px-4 bottom-content">
            <div class="row align-items-end px-md-5">
                <div class="col-md-7 col-lg-6 mb-4 mb-md-0 reveal reveal-left">
                    <p class="mb-0 text-dark" style="font-size: 1.1rem; line-height: 1.6; max-width: 500px;">
                        Meet the team of designers, engineers, and strategists driven by one purpose — to craft high-end digital products.
                    </p>
                </div>
                <div class="col-md-5 col-lg-6 text-md-end reveal reveal-right">
                    <a href="#team-grid" class="btn-light-action">Meet the Thinkers <span class="icon-circle-blue"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><line x1="12" y1="5" x2="12" y2="19"></line><polyline points="19 12 12 19 5 12"></polyline></svg></span></a>
                </div>
            </div>
        </div>
    </div>


    <!-- === SECTION 2: TEAM GRID === -->
    <section id="team-grid" class="py-5 bg-white border-top border-bottom border-primary-blue border-opacity-10">
      <div class="container py-md-4">
        
        <div class="text-center mb-5 position-relative">
          <span class="text-primary fw-bold text-uppercase small tracking-wider">The Thinkers</span>
          <h2 class="display-5 fw-bold text-dark mt-2 tracking-tight">Our Professional Team</h2>
          <p class="text-muted mx-auto mt-3" style="max-width: 550px;">
            A remote, highly collaborative group engineering digital solutions across global locations.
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
                  Sarah leads design architecture, ensuring every system maintains pixel-perfect standards and brand fluidity.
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
                  Marcus guides frontend code standards and orchestrates secure pipeline operations.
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
                  Elena governs backend infrastructure, databases, and microservice cloud APIs.
                </p>
              </div>
            </div>
          </div>

          <!-- Team Member 4 -->
          <div class="col reveal reveal-scale">
            <div class="team-card h-100">
              <div class="team-img-wrapper">
                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=800&auto=format&fit=crop" alt="David Kim" class="w-100 h-100">
              </div>
              <div class="team-card-info">
                <h5 class="team-member-name">David Kim</h5>
                <div class="team-member-role">Senior Frontend Developer</div>
                <p class="team-member-bio">
                  David specializes in CSS animations, custom layout performance, and responsive styling systems.
                </p>
              </div>
            </div>
          </div>

          <!-- Team Member 5 -->
          <div class="col reveal reveal-scale delay-100">
            <div class="team-card h-100">
              <div class="team-img-wrapper">
                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=800&auto=format&fit=crop" alt="Sophia Patel" class="w-100 h-100">
              </div>
              <div class="team-card-info">
                <h5 class="team-member-name">Sophia Patel</h5>
                <div class="team-member-role">Product UI Designer</div>
                <p class="team-member-bio">
                  Sophia builds responsive prototypes, mapping conversions and interaction loops cleanly.
                </p>
              </div>
            </div>
          </div>

          <!-- Team Member 6 -->
          <div class="col reveal reveal-scale delay-200">
            <div class="team-card h-100">
              <div class="team-img-wrapper">
                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=800&auto=format&fit=crop" alt="Alex Chen" class="w-100 h-100">
              </div>
              <div class="team-card-info">
                <h5 class="team-member-name">Alex Chen</h5>
                <div class="team-member-role">Operations Project Manager</div>
                <p class="team-member-bio">
                  Alex coordinates asynchronous client projects, sizing timelines, and verifying deliveries.
                </p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>


    <!-- === SECTION 3: CAREERS BANNER === -->
    <section class="py-5 bg-light">
      <div class="container">
        <div class="row align-items-center g-4 p-4 p-md-5 rounded-4 shadow-sm bg-white border border-primary-blue border-opacity-10">
          <div class="col-lg-8">
            <h3 class="fw-bold text-dark mb-2">Want to work with us?</h3>
            <p class="text-muted mb-0">We are always searching for talented developers, designers, and systems thinkers to join our distributed team.</p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a href="<?php echo vision_get_page_link( array( 'contact-us', 'contact' ), '/contact/' ); ?>" class="btn-action">View Positions <span class="icon-circle"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg></span></a>
          </div>
        </div>
      </div>
    </section>

<?php get_footer(); ?>
