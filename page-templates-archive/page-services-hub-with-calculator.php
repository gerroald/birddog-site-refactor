<?php
/**
 * Template Name: Services with Calculator Templates (Hub)
 * Description: Primary Services hub with polished cards and advisory strip.
 */
get_header();

// CONFIG — edit or wire to ACF later
$primary_services = [
  [
    'title'   => 'Residential Moving',
    'url'     => '/residential-moving/',
    'excerpt' => 'Licensed, local crews for apartments, homes, and townhomes—packing options available.',
    'image'   => [
      'webp' => get_stylesheet_directory_uri() . '/assets/img/services-residential.webp',
      'fallback' => get_stylesheet_directory_uri() . '/assets/img/services-residential.jpg',
      'alt' => 'Residential moving crew padding furniture and supplies'
    ],
    'chip'    => 'Most Popular',
  ],
  [
    'title'   => 'Commercial & Office Moving',
    'url'     => '/commercial-moving/',
    'excerpt' => 'Office relocations with minimal downtime—planning, staging, and weekend moves.',
    'image'   => [
      'webp' => get_stylesheet_directory_uri() . '/assets/img/services-office.webp',
      'fallback' => get_stylesheet_directory_uri() . '/assets/img/services-office.jpg',
      'alt' => 'Office movers handling desks and workstations'
    ],
    'chip'    => 'Business Ready',
  ],
  [
    'title'   => 'Specialty Moves (Overview)',
    'url'     => '/specialty-moving/',
    'excerpt' => 'Pianos, safes, fitness equipment, antiques—precision handling by trained pros.',
    'image'   => [
      'webp' => get_stylesheet_directory_uri() . '/assets/img/services-specialty.webp',
      'fallback' => get_stylesheet_directory_uri() . '/assets/img/services-specialty.jpg',
      'alt' => 'Specialty move with oversized cargo secured in truck'
    ],
    'chip'    => 'Handled With Care',
  ],
];

// Advisory strip: link to your DIY vs Pro guide (no longform on hub)
$advice_card = [
  'title'   => 'DIY vs Professional Movers: Apartment Edition (2025)',
  'excerpt' => 'When DIY actually saves—and when licensed movers protect your time, deposit, and back.',
  'url'     => '/resources/diy-vs-professional-movers-apartment-okc-2025/',
];

// Safety: ensure we don’t surface locations
$hide_locations = FALSE;
?>

<main id="primary" class="svcs">
  <?php
  get_template_part(
    'template-parts/hero/hero-services',
    null,
    [
      'title'         => '<span class="hero-v3__highlight">Moving Services</span> Built for <span class="hero-v3__highlight">OKC</span>',
      'kicker'        => 'From apartments to offices, get a plan that fits your timeline, access, and budget—without surprises.',
      'primary_cta'   => ['label' => 'Get Free Quote', 'url' => '/#quote'],
      'secondary_cta' => ['label' => 'Talk to a Pro', 'url' => '/contact/'],
      'chips'         => ['Licensed & Insured', 'Local Crews', 'Transparent Pricing'],
    ]
  );
  ?>

  <!-- PRIMARY SERVICES (staggered cards) -->
  <section class="svcs__section" aria-labelledby="svcs-primary-title">
    <div class="svcs__section-head">
      <h2 id="svcs-primary-title" class="svcs__section-title">Primary Services</h2>
      <p class="svcs__section-sub">Start with the core move type—details and add-ons come later.</p>
    </div>

    <div class="svcs__grid svcs__grid--primary">
      <?php foreach ($primary_services as $s): ?>
        <article class="svcs-card">
          <div class="svcs-card__media">
            <picture>
              <?php if (!empty($s['image']['webp'])): ?>
                <source srcset="<?php echo esc_url($s['image']['webp']); ?>" type="image/webp">
              <?php endif; ?>
              <?php if (!empty($s['image']['fallback'])): ?>
                <source srcset="<?php echo esc_url($s['image']['fallback']); ?>" type="image/jpeg">
              <?php endif; ?>
              <img src="<?php echo esc_url($s['image']['fallback'] ?? $s['image']['webp']); ?>"
                   alt="<?php echo esc_attr($s['image']['alt'] ?? $s['title']); ?>"
                   width="640"
                   height="360"
                   loading="lazy">
            </picture>
          </div>
          <div class="svcs-card__body">
            <div class="svcs-card__chip"><?php echo esc_html($s['chip']); ?></div>
            <h3 class="svcs-card__title">
              <a href="<?php echo esc_url($s['url']); ?>"><?php echo esc_html($s['title']); ?></a>
            </h3>
            <p class="svcs-card__excerpt"><?php echo esc_html($s['excerpt']); ?></p>
            <a class="svcs-card__link" href="<?php echo esc_url($s['url']); ?>">
              Explore Service <span aria-hidden="true">→</span>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- ADVISORY STRIP (DIY vs Pro teaser, no longform here) -->
  <section class="svcs__advice" aria-labelledby="svcs-advice-title">
    <div class="svcs__advice-inner">
      <div class="svcs__advice-copy">
        <h2 id="svcs-advice-title" class="svcs__advice-title"><?php echo esc_html($advice_card['title']); ?></h2>
        <p class="svcs__advice-text"><?php echo esc_html($advice_card['excerpt']); ?></p>
      </div>
      <div class="svcs__advice-cta">
        <a class="bd-btn bd-btn--primary" href="<?php echo esc_url($advice_card['url']); ?>">Read the Guide</a>
        <a class="bd-btn bd-btn--accent" href="/#quote">Get an Estimate</a>
      </div>
    </div>
  </section>
<?php $service_areas = [
  ['name' => 'Oklahoma City', 'url' => '/service-areas/oklahoma-city/'],
  ['name' => 'Edmond',        'url' => '/service-areas/edmond/'],
  ['name' => 'Norman',        'url' => '/service-areas/norman/'],
  ['name' => 'Moore',         'url' => '/service-areas/moore/'],
  ['name' => 'Yukon',         'url' => '/service-areas/yukon/'],
  // …add as needed
]; ?>
  <!-- OPTIONAL: Categories scroller (disabled by default; keep shell for future) -->
  <?php if (!$hide_locations): ?>
  <section class="svcs__section svcs__section--alt" aria-labelledby="svcs-cats-title">
    <div class="svcs__section-head">
      <h2 id="svcs-cats-title" class="svcs__section-title">Browse by Area</h2>
      <p class="svcs__section-sub">We serve the entire OKC metro. (Locations coming soon.)</p>
    </div>
    
      <div class="svcs__cats" role="list" aria-label="Service areas">
  <?php foreach ($service_areas as $a): ?>
    <a class="svcs__cat" role="listitem"
       href="<?php echo esc_url($a['url']); ?>">
       <?php echo esc_html($a['name']); ?> Moving
    </a>
  <?php endforeach; ?>
</div>
    </div>
  </section>
  <?php endif; ?>

  <!-- FINAL CTA (dark belt alt so it differs from Resources) -->
  <section class="svcs__final" aria-label="Ready to book">
    <div class="svcs__final-inner">
      <h2 class="svcs__final-title">Ready to Get Moving?</h2>
      <p class="svcs__final-sub">Lock a date, get crew options, and see transparent ranges.</p>
      <div class="svcs__final-actions">
        <a class="bd-btn bd-btn--accent" href="/#quote">Get Free Quote</a>
        <a class="bd-btn bd-btn--secondary" href="tel:4055354554">Call (405) 535-4554</a>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
