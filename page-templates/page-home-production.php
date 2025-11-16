<?php
/*
Template Name: production Homepage
*/

get_header(); ?>

<!-- Hero Section with Real Truck Background -->
<section class="bd-hero">
    <div class="bd-hero__bg"></div>

    <div class="bd-hero__inner">
        
        <div class="bd-hero__content">
            <h1>Bird Dog Moving • Oklahoma City</h1>

            <h2 class="bd-hero__headline">The Moving Company<br />In Oklahoma City<br />You Can Count On</h2>

            <p class="bd-hero__subhead">
                Hometown Team, Family-Owned • Licensed &amp; Insured • Focused on Keeping Your Move Simple.
            </p>

            <p class="bd-hero__body">
                Your professional movers Oklahoma City families rely on for honest pricing and friendly crews.
            </p>
        </div>

        <div class="bd-hero__form">
            <?php echo do_shortcode('[wpforms id="248"]'); ?>
        </div>

    </div>
</section>


<?php get_template_part( 'template-parts/trust-bar' ); ?>

<!-- Old Social Proof Bar
<section class="proof-bar">
  <div class="l-container">
    <div class="proof-bar__content">
      <p class="proof-bar__text">Trusted by Oklahoma City families since 2015</p>
      <div class="proof-bar__badges">
        <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/badges/google.svg' ); ?>" alt="Google" class="proof-badge" loading="lazy">
        <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/badges/bbb.svg' ); ?>" alt="BBB A+" class="proof-badge" loading="lazy">
        <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/badges/yelp.svg' ); ?>" alt="Yelp" class="proof-badge" loading="lazy">
      </div>
    </div>
  </div>
</section> -->

<!-- Services Section with Illustrations -->
<section id="services" class="section section--surface services-v2">
  <div class="l-container">
    <header class="section__header section__header--centered">
      <div class="section__eyebrow">What We Do</div>
      <h2 class="section__title">Moving Services Built Around You</h2>
      <p class="section__lead">Whether you're moving across town or just need help with the heavy lifting, we've got your back.</p>
    </header>

    <div class="service-showcase">
      <article class="service-showcase__item">
        <div class="service-showcase__visual">
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/bird-dog-truck-vintage-rear.jpg' ); ?>" alt="Bird Dog Moving truck - Professional residential moving services" loading="lazy" width="1920" height="1440">
        </div>
        <div class="service-showcase__content">
          <h3 class="service-showcase__title">Residential Moving</h3>
          <p class="service-showcase__description">From studio apartments to 5-bedroom homes, we handle every detail. Professional packing, careful loading, and safe delivery to your new place.</p>
          <ul class="service-showcase__features">
            <li>Full packing services available</li>
            <li>Furniture disassembly &amp; reassembly</li>
            <li>Protection for floors, walls, and doorways</li>
            <li>Same-day service available</li>
          </ul>
          <a href="<?php echo esc_url(home_url('/services/residential-moving-services/')); ?>" class="c-button c-button--secondary" aria-label="More About Residential Moving Services">
            More About Residential Moving Services
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
          <!-- SEO insert: Residential micro-CTA linking to OKC branch page -->
          <p class="micro-cta">Learn more about our <a href="<?php echo esc_url( home_url('/residential-movers-okc/') ); ?>">residential movers in OKC</a>.</p>
        </div>
      </article>

      <article class="service-showcase__item service-showcase__item--reverse">
        <div class="service-showcase__visual">
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/bird-dog-large-truck-capacity.jpg' ); ?>" alt="Bird Dog Moving large capacity truck - Commercial office moving" loading="lazy" width="1920" height="1440">
        </div>
        <div class="service-showcase__content">
          <span class="service-overline">Commercial</span>
          <h3 class="service-showcase__title">Office Moves</h3>
          <p class="service-showcase__description">Minimize downtime with our coordinated office moves. We handle everything from cubicles to conference rooms, working around your schedule.</p>
          <ul class="service-showcase__features">
            <li>After-hours and weekend moves</li>
            <li>IT equipment handled with care</li>
            <li>Modular furniture expertise</li>
            <li>Minimal business disruption</li>
          </ul>
          <a href="<?php echo esc_url(home_url('/services/office-commercial-moving-services')); ?>" class="c-button c-button--secondary" aria-label="Learn More on Efficient Office Moves">
            Learn More on Efficient Office Moves
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
          <!-- SEO insert: Commercial micro-CTA linking to OKC branch page -->
          <p class="micro-cta">Explore <a href="<?php echo esc_url( home_url('/commercial-movers-okc/') ); ?>">office and commercial moving services in OKC</a>.</p>
        </div>
      </article>

      <article class="service-showcase__item">
        <div class="service-showcase__visual">
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/moving-equipment-pads-dollies.jpg' ); ?>" alt="Specialty moving equipment" loading="lazy" width="1920" height="1920">
        </div>
        <div class="service-showcase__content">
          <span class="service-overline">Specialty Item Moves</span>
          <h3 class="service-showcase__title">Junk Removal</h3>
          <p class="service-showcase__description">Pianos, antiques, restaurant equipment, single-item delivery—if it's heavy, valuable, or tricky, we've moved it before.</p>
          <ul class="service-showcase__features">
            <li>Piano &amp; large instrument moving</li>
            <li>Antique furniture handling</li>
            <li>Restaurant fixture installation</li>
            <li>Junk &amp; haul-away services</li>
          </ul>
          <a href="<?php echo esc_url(home_url('/services/specialty-moving-services/')); ?>" class="c-button c-button--secondary" aria-label="Explore Our Specialty Moving Services">
            Explore Our Specialty Moving Services
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
          <!-- SEO insert: Junk Removal / Packing micro-CTAs linking to OKC branch pages -->
          <p class="micro-cta">Need haul-away help? See <a href="<?php echo esc_url( home_url('/junk-removal-okc/') ); ?>">junk removal OKC</a>.</p>
          <p class="micro-cta">Need boxes and careful packing? Explore our <a href="<?php echo esc_url( home_url('/packing-services-okc/') ); ?>">packing services in OKC</a>.</p>
        </div>
      </article>
    </div>

    <!-- SEO insert: service hub link (below services grid) -->
    <p class="service-hub-link">See all <a href="<?php echo esc_url( home_url('/moving-services-oklahoma-city/') ); ?>">moving services in Oklahoma City</a>.</p>

  </div>
</section>

<!-- Why Choose Us -->
<section class="section section--primary why-choose">
  <div class="l-container">
    <div class="why-choose__layout">
      <div class="why-choose__content">
        <div class="section__eyebrow section__eyebrow--light">Why Bird Dog</div>
        <h2 class="why-choose__title">Moving Done Right,<br>Every Single Time</h2>
        <p class="why-choose__lead">We're not just movers—we're your neighbors. Family-owned, locally operated, and obsessed with making your move the smoothest part of your day.</p>
        <!-- SEO insert: local movers OKC + licensed/insured reinforcement -->
        <p class="why-choose__seo">As local movers OKC residents trust, we’re licensed and insured, and we treat every home like it’s our own.</p>
        
        <div class="why-grid">
          <div class="why-item">
            <div class="why-item__icon">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
              </svg>
            </div>
            <div class="why-item__content">
              <h3>Licensed &amp; Insured</h3>
              <p>Full protection from the moment we load to the moment we unload.</p>
            </div>
          </div>
          
          <div class="why-item">
            <div class="why-item__icon">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
              </svg>
            </div>
            <div class="why-item__content">
              <h3>Trained Crews</h3>
              <p>Professional movers who treat your stuff like their own.</p>
            </div>
          </div>
          
          <div class="why-item">
            <div class="why-item__icon">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="3" y1="9" x2="21" y2="9"></line>
                <line x1="9" y1="21" x2="9" y2="9"></line>
              </svg>
            </div>
            <div class="why-item__content">
              <h3>Transparent Pricing</h3>
              <p>Upfront estimates with zero surprise fees or hidden charges.</p>
            </div>
          </div>
          
          <div class="why-item">
            <div class="why-item__icon">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
              </svg>
            </div>
            <div class="why-item__content">
              <h3>On-Time, Every Time</h3>
              <p>We show up when we say we will—no excuses, no delays.</p>
            </div>
          </div>
        </div>
      </div>
      
      <div class="why-choose__image">
        <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/bird-dog-box-truck-classic.jpg' ); ?>" alt="Bird Dog Moving truck" loading="lazy" width="1920" height="1440">
      </div>
    </div>
  </div>
</section>

<!-- How It Works -->
<section class="section section--light how-it-works">
  <div class="l-container">
    <header class="section__header section__header--centered">
      <div class="section__eyebrow">Simple Process</div>
      <h2 class="section__title">How It Works</h2>
      <p class="section__lead">Three easy steps to a stress-free move</p>
    </header>
    
    <div class="steps-grid">
      <div class="step-card">
        <div class="step-card__number">1</div>
        <h3 class="step-card__title">Get Your Estimate</h3>
        <p class="step-card__text">Tell us about your move and get an accurate estimate in minutes—no pressure, no games.</p>
      </div>
      
      <div class="step-card">
        <div class="step-card__number">2</div>
        <h3 class="step-card__title">Schedule Your Move</h3>
        <p class="step-card__text">Pick a day and time that works for you. We'll send a professional crew ready to work.</p>
      </div>
      
      <div class="step-card">
        <div class="step-card__number">3</div>
        <h3 class="step-card__title">Relax & Unpack</h3>
        <p class="step-card__text">We handle the heavy lifting, loading, transport, and unloading. You just point us where things go.</p>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section id="testimonials" class="section section--surface testimonials-v2">
  <div class="l-container">
    <header class="section__header section__header--centered">
      <div class="section__eyebrow">Reviews</div>
      <h2 class="section__title">What Our Customers Say</h2>
      <p class="section__lead">Real reviews from real Oklahoma City neighbors</p>
    </header>
    <!-- SEO insert: Trusted moving company line for soft keyword support -->
    <p class="reviews-intro">Bird Dog is a trusted moving company Oklahoma City families and businesses rely on.</p>
    <?php echo do_shortcode('[bd_reviews]'); ?>
  </div>
</section>

<!-- SEO insert: FAQ section (6 FAQs in 2 columns - pure CSS accordions) -->
<section id="faq" class="section section--surface faq-v2">
  <div class="l-container">
    <header class="section__header section__header--centered">
      <div class="section__eyebrow">FAQ</div>
      <h2 class="section__title">Frequently Asked Questions</h2>
    </header>
    <div class="faq-list">
      <div class="faq-item">
        <details>
          <summary>
            <h3 class="faq-q">Do you offer same-day movers in OKC?</h3>
          </summary>
          <div class="faq-a">Yes—same-day moves are available based on crew availability and schedule openings. <a href="<?php echo esc_url( home_url('/contact/') ); ?>">Contact our team</a> for current options.</div>
        </details>
      </div>
      
      <div class="faq-item">
        <details>
          <summary>
            <h3 class="faq-q">How much does a move cost?</h3>
          </summary>
          <div class="faq-a">Our pricing is based on the size of your move, distance, and any special services needed. We provide transparent, upfront estimates with no hidden fees. <a href="<?php echo esc_url( home_url('/pricing/') ); ?>">View our pricing</a> or <a href="<?php echo esc_url( home_url('/contact/') ); ?>">get a free estimate</a>.</div>
        </details>
      </div>
      
      <div class="faq-item">
        <details>
          <summary>
            <h3 class="faq-q">Are you licensed and insured?</h3>
          </summary>
          <div class="faq-a">Yes, Bird Dog Moving is fully licensed and insured. We carry comprehensive coverage to protect your belongings from the moment we load to the moment we unload. All of our crew members are background-checked and trained professionals.</div>
        </details>
      </div>
      
      <div class="faq-item">
        <details>
          <summary>
            <h3 class="faq-q">Do you provide packing services?</h3>
          </summary>
          <div class="faq-a">Yes, we offer full packing services including packing materials, careful wrapping of fragile items, and professional packing techniques. We can pack everything or just specific rooms—whatever works best for you. <a href="<?php echo esc_url( home_url('/packing-services-okc/') ); ?>">Learn more about our packing services</a>.</div>
        </details>
      </div>
      
      <div class="faq-item">
        <details>
          <summary>
            <h3 class="faq-q">What areas do you serve?</h3>
          </summary>
          <div class="faq-a">We serve the entire Oklahoma City metro area and surrounding communities, including Edmond, Norman, Moore, Yukon, Mustang, Bethany, Warr Acres, Midwest City, Del City, and beyond. <a href="<?php echo esc_url( home_url('/contact/') ); ?>">Contact us</a> if you don't see your area listed—we'll be happy to help!</div>
        </details>
      </div>
      
      <div class="faq-item">
        <details>
          <summary>
            <h3 class="faq-q">How far in advance should I book?</h3>
          </summary>
          <div class="faq-a">We recommend booking at least 2-3 weeks in advance, especially during peak moving seasons (May through September). However, we often have same-day and next-day availability—<a href="<?php echo esc_url( home_url('/contact/') ); ?>">call us</a> to check current availability.</div>
        </details>
      </div>
    </div>
  </div>
</section>

<!-- FAQPage JSON-LD for SEO -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Do you offer same-day movers in OKC?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes—same-day moves are available based on crew availability and schedule openings. Contact our team for current options."
      }
    },
    {
      "@type": "Question",
      "name": "How much does a move cost?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Our pricing is based on the size of your move, distance, and any special services needed. We provide transparent, upfront estimates with no hidden fees."
      }
    },
    {
      "@type": "Question",
      "name": "Are you licensed and insured?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, Bird Dog Moving is fully licensed and insured. We carry comprehensive coverage to protect your belongings from the moment we load to the moment we unload."
      }
    },
    {
      "@type": "Question",
      "name": "Do you provide packing services?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, we offer full packing services including packing materials, careful wrapping of fragile items, and professional packing techniques."
      }
    },
    {
      "@type": "Question",
      "name": "What areas do you serve?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We serve the entire Oklahoma City metro area and surrounding communities, including Edmond, Norman, Moore, Yukon, Mustang, Bethany, Warr Acres, Midwest City, Del City, and beyond."
      }
    },
    {
      "@type": "Question",
      "name": "How far in advance should I book?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We recommend booking at least 2-3 weeks in advance, especially during peak moving seasons. However, we often have same-day and next-day availability."
      }
    }
  ]
}
</script>

<!-- Areas We Serve -->
<section class="service-areas">
  <div class="l-container">
    <div class="service-areas__card">
      <h2 class="service-areas__title">Where We Work</h2>
      <p class="service-areas__text">
        We serve the entire Oklahoma City metro and surrounding areas. If you don't see your town listed, contact us today and we'll be happy to help!
      </p>
      
      <div class="service-areas__cities">
        <div class="service-areas__city">Oklahoma City</div>
        <div class="service-areas__city">Edmond</div>
        <div class="service-areas__city">Norman</div>
        <div class="service-areas__city">Moore</div>
        <div class="service-areas__city">Yukon</div>
        <div class="service-areas__city">Mustang</div>
        <div class="service-areas__city">Bethany</div>
        <div class="service-areas__city">Warr Acres</div>
        <div class="service-areas__city">Midwest City</div>
        <div class="service-areas__city">Del City</div>
        <div class="service-areas__city">Nichols Hills</div>
        <div class="service-areas__city">The Village</div>
      </div>
      
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="c-button c-button--dark c-button--large">
        Contact Us
      </a>
    </div>
  </div>
</section>

<!-- Final CTA - Yellow Banner (class toggle: cta--yellow / cta--dark for A/B testing) -->
<section class="section cta-final cta--yellow">
  <div class="l-container">
    <div class="cta-final__content">
      <h2 class="cta-final__title">Ready to Move Without the Stress?</h2>
      <p class="cta-final__subtitle">Get your free estimate today and see why 500+ OKC families trusted us this year.</p>
      <div class="cta-final__actions">
        <a href="<?php echo esc_url(home_url('/contact/#estimate')); ?>" class="c-button c-button--dark c-button--large">
          Get My Free Estimate
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
          </svg>
        </a>
        <a href="tel:+14055354554" class="c-button c-button--ghost-dark c-button--large">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
          </svg>
          Call (405) 535-4554
        </a>
      </div>
      <!-- SEO insert: Final CTA reinforcement with pricing link -->
      <p class="final-cta__seo">Get your <a href="<?php echo esc_url( home_url('/pricing/') ); ?>">free moving estimate</a> in OKC today.</p>
    </div>
  </div>
</section>

<?php get_footer(); ?>
