<?php
/**
 * Template Name: Liver Prod Verion About
 * Description: About Bird Dog Delivery & Moving Services
 *
 * @package Bird_Dog_Moving
 */

get_header();
?>
<?php
/**
 * Template Name: About Us
 * Description: Company story and trust-building page for Bird Dog Moving
 */
get_header();
?>

<main id="main" class="bd-page bd-page--about" data-page="about">

  <!-- HERO: Vignette with Vintage Truck Background -->
  <section class="hero-v2 hero-about" aria-labelledby="hero-title">
  
    <div class="hero-v2__background">
      <!-- CLS-safe hero image with placeholders -->
       
      <picture class="hero__media">
        
        <!-- WebP placeholders by viewport -->
        <source type="image/webp"
                srcset="https://picsum.photos/768/1024.webp"
                media="(max-width: 767px)">
        <source type="image/webp"
                srcset="https://picsum.photos/1536/864.webp"
                media="(min-width: 768px)">
        <img src="https://picsum.photos/1536/864.webp"
             alt="Classic Bird Dog Moving truck"
             width="1536" height="864"
             loading="eager" fetchpriority="high">
      </picture>
      <div class="hero-v2__overlay"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/bird-dog-truck-vintage-rear_1.webp' ); ?>" alt="Bird Dog Moving large capacity truck - Commercial office moving" loading="lazy" width="1920" height="1440"></div>
    </div>

    <div class="l-container hero-v2__container">
      <div class="hero-v2__content">
        <div class="hero-v2__badge">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
          </svg>
          Family-Owned Since 2005
        </div>

        <h1 id="hero-title" class="hero-v2__title">
          Oklahoma City's <span class="hero-v2__title-accent">Trusted Moving</span> Company
        </h1>

        <p class="hero-v2__lead">
          Making your move as effortless as possible—licensed, insured, and proud to call OKC home for over 20 years.
        </p>

        <div class="hero-v2__actions">
          <a class="c-button c-button--accent c-button--large" href="/contact/#estimate">
            Get Free Estimate
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
          <a class="c-button c-button--ghost-light c-button--large" href="tel:+14055354554">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
            </svg>
            (405) 535-4554
          </a>
        </div>

        <div class="hero-v2__trust">
          <div class="trust-stat">
            <strong>10,000+</strong>
            <span>Moves Completed</span>
          </div>
          <div class="trust-stat">
            <strong>20+</strong>
            <span>Years Experience</span>
          </div>
          <div class="trust-stat">
            <strong>4.9★</strong>
            <span>Google Reviews</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 1: Trust Stats (White bg) -->
  <section class="section section--surface bd-section bd-section--pad" aria-labelledby="stats-title" style="background: var(--color-surface); color: var(--color-text); padding: var(--alias-alnp-section-padding-y) var(--space-md);">
    <div class="bd-container" style="max-width: 1100px; margin: 0 auto;">
      <header class="bd-section__header" style="text-align: center; margin-bottom: var(--space-2xl);">
        <h2 id="stats-title" class="bd-section__title" style="font-size: var(--fs-800); line-height: var(--lh-tight); font-weight: var(--fw-bold); color: var(--color-text); margin: 0 0 var(--space-sm);">Proven Track Record You Can Trust</h2>
        <p class="bd-section__lead" style="font-size: var(--fs-500); color: var(--color-text-muted); margin: 0;">Two decades of moving excellence in Oklahoma City.</p>
      </header>

      <div class="bd-services__grid bd-services__grid--cols-3" style="display: grid; gap: var(--space-lg); grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
        <article class="bd-card" style="background: var(--color-bg); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-m); padding: var(--space-xl); box-shadow: var(--shadow-card); text-align: center;">
          <h3 class="bd-card__title" style="font-size: var(--fs-700); font-weight: var(--fw-bold); color: var(--color-text); margin: 0 0 var(--space-sm);">10,000+ Moves Completed</h3>
          <p class="bd-card__text" style="color: var(--color-text-muted); margin: 0;">From studio apartments to corporate offices, we've successfully moved thousands of Oklahoma City families and businesses.</p>
        </article>

        <article class="bd-card" style="background: var(--color-bg); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-m); padding: var(--space-xl); box-shadow: var(--shadow-card); text-align: center;">
          <h3 class="bd-card__title" style="font-size: var(--fs-700); font-weight: var(--fw-bold); color: var(--color-text); margin: 0 0 var(--space-sm);">20+ Years Experience</h3>
          <p class="bd-card__text" style="color: var(--color-text-muted); margin: 0;">Since 2005, we've been perfecting our craft and building lasting relationships in the OKC community.</p>
        </article>

        <article class="bd-card" style="background: var(--color-bg); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-m); padding: var(--space-xl); box-shadow: var(--shadow-card); text-align: center;">
          <h3 class="bd-card__title" style="font-size: var(--fs-700); font-weight: var(--fw-bold); color: var(--color-text); margin: 0 0 var(--space-sm);">4.9/5 Star Rating</h3>
          <p class="bd-card__text" style="color: var(--color-text-muted); margin: 0;">Our customers consistently rate us as one of Oklahoma City's top moving companies. Your satisfaction is our priority.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- SECTION 2: Our Story (Light gray bg) -->
  <section class="section bd-section bd-section--alt" aria-labelledby="story-title" style="background: var(--color-bg); color: var(--color-text); padding: var(--alias-alnp-section-padding-y) var(--space-md);">
    <div class="bd-container" style="max-width: 1100px; margin: 0 auto;">
      <header class="bd-section__header" style="text-align: center; margin-bottom: var(--space-2xl);">
        <h2 id="story-title" class="bd-section__title" style="font-size: var(--fs-800); line-height: var(--lh-tight); font-weight: var(--fw-bold); color: var(--color-text); margin: 0 0 var(--space-sm);">Neighbors You Can Trust</h2>
        <p class="bd-section__lead" style="font-size: var(--fs-500); color: var(--color-text-muted); margin: 0;">We're more than movers—we're your Oklahoma City neighbors.</p>
      </header>

      <div class="bd-services__grid bd-services__grid--cols-3" style="display: grid; gap: var(--space-lg); grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
        <article class="bd-card" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-m); padding: var(--space-xl); box-shadow: var(--shadow-card);">
          <h3 class="bd-card__title" style="font-size: var(--fs-600); font-weight: var(--fw-semibold); color: var(--color-text); margin: 0 0 var(--space-sm);">Born & Raised in OKC</h3>
          <p class="bd-card__text" style="color: var(--color-text-muted); margin: 0;">Our team lives and works right here. We know every neighborhood from Nichols Hills to Midtown like the back of our hand.</p>
        </article>

        <article class="bd-card" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-m); padding: var(--space-xl); box-shadow: var(--shadow-card);">
          <h3 class="bd-card__title" style="font-size: var(--fs-600); font-weight: var(--fw-semibold); color: var(--color-text); margin: 0 0 var(--space-sm);">Local Expertise</h3>
          <p class="bd-card__text" style="color: var(--color-text-muted); margin: 0;">Tight alleys? Tricky staircases? Historic buildings? We navigate OKC's unique challenges every single day.</p>
        </article>

        <article class="bd-card" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-m); padding: var(--space-xl); box-shadow: var(--shadow-card);">
          <h3 class="bd-card__title" style="font-size: var(--fs-600); font-weight: var(--fw-semibold); color: var(--color-text); margin: 0 0 var(--space-sm);">Community First</h3>
          <p class="bd-card__text" style="color: var(--color-text-muted); margin: 0;">We're proud to serve the community we call home, delivering care and professionalism with every move.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- SECTION 3: What Makes Us Different (White bg) -->
  <section class="section section--surface bd-section bd-section--pad" aria-labelledby="different-title" style="background: var(--color-surface); color: var(--color-text); padding: var(--alias-alnp-section-padding-y) var(--space-md);">
    <div class="bd-container" style="max-width: 1100px; margin: 0 auto;">
      <header class="bd-section__header" style="text-align: center; margin-bottom: var(--space-2xl);">
        <h2 id="different-title" class="bd-section__title" style="font-size: var(--fs-800); line-height: var(--lh-tight); font-weight: var(--fw-bold); color: var(--color-text); margin: 0 0 var(--space-sm);">What Makes Bird Dog Stand Out</h2>
        <p class="bd-section__lead" style="font-size: var(--fs-500); color: var(--color-text-muted); margin: 0;">Moving doesn't have to feel like juggling flaming kettlebells.</p>
      </header>

      <div class="bd-services__grid bd-services__grid--cols-4" style="display: grid; gap: var(--space-lg); grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));">
        <article class="bd-card" style="background: var(--color-bg); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-m); padding: var(--space-lg); box-shadow: var(--shadow-card); text-align: center;">
          <h3 class="bd-card__title" style="font-size: var(--fs-600); font-weight: var(--fw-semibold); color: var(--color-text); margin: 0 0 var(--space-sm);">Personalized Plans</h3>
          <p class="bd-card__text" style="color: var(--color-text-muted); margin: 0; font-size: var(--fs-400);">No two moves are the same. We customize every detail to fit your specific needs and timeline.</p>
        </article>

        <article class="bd-card" style="background: var(--color-bg); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-m); padding: var(--space-lg); box-shadow: var(--shadow-card); text-align: center;">
          <h3 class="bd-card__title" style="font-size: var(--fs-600); font-weight: var(--fw-semibold); color: var(--color-text); margin: 0 0 var(--space-sm);">Transparent Pricing</h3>
          <p class="bd-card__text" style="color: var(--color-text-muted); margin: 0; font-size: var(--fs-400);">Clear, upfront quotes with no hidden fees. Fair, competitive pricing that respects your budget.</p>
        </article>

        <article class="bd-card" style="background: var(--color-bg); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-m); padding: var(--space-lg); box-shadow: var(--shadow-card); text-align: center;">
          <h3 class="bd-card__title" style="font-size: var(--fs-600); font-weight: var(--fw-semibold); color: var(--color-text); margin: 0 0 var(--space-sm);">Licensed & Insured</h3>
          <p class="bd-card__text" style="color: var(--color-text-muted); margin: 0; font-size: var(--fs-400);">Full compliance with state and federal standards. Your belongings are fully protected from start to finish.</p>
        </article>

        <article class="bd-card" style="background: var(--color-bg); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-m); padding: var(--space-lg); box-shadow: var(--shadow-card); text-align: center;">
          <h3 class="bd-card__title" style="font-size: var(--fs-600); font-weight: var(--fw-semibold); color: var(--color-text); margin: 0 0 var(--space-sm);">Dedicated Support</h3>
          <p class="bd-card__text" style="color: var(--color-text-muted); margin: 0; font-size: var(--fs-400);">Questions? Updates? We're here throughout your move to ensure a smooth, stress-free experience.</p>
        </article>
      </div>

      <div class="bd-section__cta" style="margin-top: var(--space-2xl); text-align: center;">
        <a class="bd-btn bd-btn--primary" href="/pricing/" style="display: inline-block; padding: var(--space-sm) var(--space-xl); font-weight: var(--fw-bold); border-radius: var(--radius-sm); text-decoration: none; background: var(--color-accent); color: var(--color-text); border: none; box-shadow: var(--shadow-card); transition: all var(--transition-base);">See How We Can Help</a>
      </div>
    </div>
  </section>

  <!-- SECTION 4: What We Move (Light gray bg) -->
  <section class="section bd-section bd-section--alt" aria-labelledby="services-title" style="background: var(--color-bg); color: var(--color-text); padding: var(--alias-alnp-section-padding-y) var(--space-md);">
    <div class="bd-container" style="max-width: 1100px; margin: 0 auto;">
      <header class="bd-section__header" style="text-align: center; margin-bottom: var(--space-2xl);">
        <h2 id="services-title" class="bd-section__title" style="font-size: var(--fs-800); line-height: var(--lh-tight); font-weight: var(--fw-bold); color: var(--color-text); margin: 0 0 var(--space-sm);">What We Move</h2>
        <p class="bd-section__lead" style="font-size: var(--fs-500); color: var(--color-text-muted); margin: 0;">From apartments to offices to antiques—we handle it all.</p>
      </header>

      <div class="bd-services__grid bd-services__grid--cols-4" style="display: grid; gap: var(--space-lg); grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));">
        <article class="bd-card" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-m); padding: var(--space-lg); box-shadow: var(--shadow-card);">
          <h3 class="bd-card__title" style="font-size: var(--fs-600); font-weight: var(--fw-semibold); color: var(--color-text); margin: 0 0 var(--space-sm);">Residential Moves</h3>
          <p class="bd-card__text" style="color: var(--color-text-muted); margin: 0; font-size: var(--fs-400);">Moving to your dream home in Capitol Hill? We'll get you there worry-free.</p>
        </article>

        <article class="bd-card" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-m); padding: var(--space-lg); box-shadow: var(--shadow-card);">
          <h3 class="bd-card__title" style="font-size: var(--fs-600); font-weight: var(--fw-semibold); color: var(--color-text); margin: 0 0 var(--space-sm);">Apartment Moves</h3>
          <p class="bd-card__text" style="color: var(--color-text-muted); margin: 0; font-size: var(--fs-400);">Stairs, elevators, tight corners—we handle every apartment challenge with ease.</p>
        </article>

        <article class="bd-card" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-m); padding: var(--space-lg); box-shadow: var(--shadow-card);">
          <h3 class="bd-card__title" style="font-size: var(--fs-600); font-weight: var(--fw-semibold); color: var(--color-text); margin: 0 0 var(--space-sm);">Office Relocations</h3>
          <p class="bd-card__text" style="color: var(--color-text-muted); margin: 0; font-size: var(--fs-400);">Minimize downtime. We move desks, cubicles, and equipment so your team is back to work fast.</p>
        </article>

        <article class="bd-card" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-m); padding: var(--space-lg); box-shadow: var(--shadow-card);">
          <h3 class="bd-card__title" style="font-size: var(--fs-600); font-weight: var(--fw-semibold); color: var(--color-text); margin: 0 0 var(--space-sm);">Specialty Items</h3>
          <p class="bd-card__text" style="color: var(--color-text-muted); margin: 0; font-size: var(--fs-400);">Pianos, antiques, safes, and delicate valuables get expert handling and extra care.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- SECTION 5: Our Promise (White bg) -->
  <section class="section section--surface bd-section bd-section--pad" aria-labelledby="promise-title" style="background: var(--color-surface); color: var(--color-text); padding: var(--alias-alnp-section-padding-y) var(--space-md);">
    <div class="bd-container" style="max-width: 1100px; margin: 0 auto;">
      <header class="bd-section__header" style="text-align: center; margin-bottom: var(--space-2xl);">
        <h2 id="promise-title" class="bd-section__title" style="font-size: var(--fs-800); line-height: var(--lh-tight); font-weight: var(--fw-bold); color: var(--color-text); margin: 0 0 var(--space-sm);">Our Promise to Oklahoma City</h2>
        <p class="bd-section__lead" style="font-size: var(--fs-500); color: var(--color-text-muted); margin: 0;">When you choose Bird Dog, you're choosing peace of mind.</p>
      </header>

      <div class="bd-services__grid bd-services__grid--cols-3" style="display: grid; gap: var(--space-lg); grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
        <article class="bd-card" style="background: var(--color-bg); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-m); padding: var(--space-xl); box-shadow: var(--shadow-card);">
          <h3 class="bd-card__title" style="font-size: var(--fs-600); font-weight: var(--fw-semibold); color: var(--color-text); margin: 0 0 var(--space-sm);">Professional Excellence</h3>
          <p class="bd-card__text" style="color: var(--color-text-muted); margin: 0;">Experienced movers who treat your belongings with care and your home with respect.</p>
        </article>

        <article class="bd-card" style="background: var(--color-bg); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-m); padding: var(--space-xl); box-shadow: var(--shadow-card);">
          <h3 class="bd-card__title" style="font-size: var(--fs-600); font-weight: var(--fw-semibold); color: var(--color-text); margin: 0 0 var(--space-sm);">Clear Communication</h3>
          <p class="bd-card__text" style="color: var(--color-text-muted); margin: 0;">No surprises. We keep you informed every step of the way with honest, transparent updates.</p>
        </article>

        <article class="bd-card" style="background: var(--color-bg); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-m); padding: var(--space-xl); box-shadow: var(--shadow-card);">
          <h3 class="bd-card__title" style="font-size: var(--fs-600); font-weight: var(--fw-semibold); color: var(--color-text); margin: 0 0 var(--space-sm);">Stress-Free Process</h3>
          <p class="bd-card__text" style="color: var(--color-text-muted); margin: 0;">From first contact to final box, we handle the heavy lifting so you can focus on settling in.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- SECTION 6: FAQ (Light gray bg) -->
  <section class="section bd-section bd-section--alt" aria-labelledby="faq-title" style="background: var(--color-bg); color: var(--color-text); padding: var(--alias-alnp-section-padding-y) var(--space-md);">
    <div class="bd-container" style="max-width: 900px; margin: 0 auto;">
      <header class="bd-section__header" style="text-align: center; margin-bottom: var(--space-2xl);">
        <h2 id="faq-title" class="bd-section__title" style="font-size: var(--fs-800); line-height: var(--lh-tight); font-weight: var(--fw-bold); color: var(--color-text); margin: 0 0 var(--space-sm);">Getting to Know Bird Dog Moving</h2>
        <p class="bd-section__lead" style="font-size: var(--fs-500); color: var(--color-text-muted); margin: 0;">Common questions about our company and services.</p>
      </header>

      <div class="bd-faq" data-accordion>
        <details class="bd-faq__item" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-s); padding: var(--space-md); margin-bottom: var(--space-sm);">
          <summary class="bd-faq__question" style="font-weight: var(--fw-semibold); color: var(--color-text); cursor: pointer; font-size: var(--fs-500);">How long have you been in business?</summary>
          <div class="bd-faq__answer" style="margin-top: var(--space-md); color: var(--color-text-muted); line-height: var(--lh-normal);">
            <p style="margin: 0;">We've been serving Oklahoma City since 2005—over 20 years of moving experience. In that time, we've completed more than 10,000 successful moves.</p>
          </div>
        </details>

        <details class="bd-faq__item" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-s); padding: var(--space-md); margin-bottom: var(--space-sm);">
          <summary class="bd-faq__question" style="font-weight: var(--fw-semibold); color: var(--color-text); cursor: pointer; font-size: var(--fs-500);">Are you licensed and insured?</summary>
          <div class="bd-faq__answer" style="margin-top: var(--space-md); color: var(--color-text-muted); line-height: var(--lh-normal);">
            <p style="margin: 0;">Yes, absolutely. We're fully licensed and insured in compliance with all state and federal regulations. Your belongings are protected throughout the entire moving process.</p>
          </div>
        </details>

        <details class="bd-faq__item" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-s); padding: var(--space-md); margin-bottom: var(--space-sm);">
          <summary class="bd-faq__question" style="font-weight: var(--fw-semibold); color: var(--color-text); cursor: pointer; font-size: var(--fs-500);">Do you only serve Oklahoma City?</summary>
          <div class="bd-faq__answer" style="margin-top: var(--space-md); color: var(--color-text-muted); line-height: var(--lh-normal);">
            <p style="margin: 0;">We specialize in OKC and the surrounding metro area, but we also handle long-distance moves throughout Oklahoma and beyond. Contact us to discuss your specific needs.</p>
          </div>
        </details>

        <details class="bd-faq__item" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-s); padding: var(--space-md); margin-bottom: var(--space-sm);">
          <summary class="bd-faq__question" style="font-weight: var(--fw-semibold); color: var(--color-text); cursor: pointer; font-size: var(--fs-500);">What does "family-owned" really mean?</summary>
          <div class="bd-faq__answer" style="margin-top: var(--space-md); color: var(--color-text-muted); line-height: var(--lh-normal);">
            <p style="margin: 0;">It means we're a local business, not a national franchise. We live here, our families are here, and we take personal pride in every move we complete. You're working with people who genuinely care.</p>
          </div>
        </details>

        <details class="bd-faq__item" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-s); padding: var(--space-md); margin-bottom: var(--space-sm);">
          <summary class="bd-faq__question" style="font-weight: var(--fw-semibold); color: var(--color-text); cursor: pointer; font-size: var(--fs-500);">Can you accommodate special moving needs?</summary>
          <div class="bd-faq__answer" style="margin-top: var(--space-md); color: var(--color-text-muted); line-height: var(--lh-normal);">
            <p style="margin: 0;">Absolutely. We create personalized moving plans based on your specific situation—whether that's packing help, storage solutions, flexible scheduling, or specialty item handling.</p>
          </div>
        </details>

        <details class="bd-faq__item" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--alias-alnp-radius-s); padding: var(--space-md);">
          <summary class="bd-faq__question" style="font-weight: var(--fw-semibold); color: var(--color-text); cursor: pointer; font-size: var(--fs-500);">How do you handle customer complaints or issues?</summary>
          <div class="bd-faq__answer" style="margin-top: var(--space-md); color: var(--color-text-muted); line-height: var(--lh-normal);">
            <p style="margin: 0;">We address any concerns immediately and work directly with you to resolve them. Our 4.9-star rating reflects our commitment to customer satisfaction and making things right.</p>
          </div>
        </details>
      </div>
    </div>
  </section>

  <!-- FINAL CTA -->
  <section id="estimate" class="section section--band-dark">
    <div class="l-container section__header--centered">
      <p class="section__eyebrow">Ready to Move?</p>
      <h2 class="section__title">Book Your Stress-Free Move in Minutes</h2>
      <p class="section__lead">Local, licensed, insured. Fair pricing, friendly crews.</p>
      <div style="display:flex;gap:var(--space-md);justify-content:center;">
        <a class="c-button c-button--accent c-button--large" href="#estimate">Get Free Estimate</a>
        <a class="c-button c-button--ghost-light c-button--large" href="tel:+14055534554">Call (405) 553-4554</a>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>

<style>
@media (max-width: 768px) {
	section div[style*="grid-template-columns: 1fr 1fr"] {
		grid-template-columns: 1fr !important;
	}
	section div[style*="grid-template-columns: repeat"] {
		grid-template-columns: 1fr !important;
	}
}
</style>

<?php get_footer(); ?>
