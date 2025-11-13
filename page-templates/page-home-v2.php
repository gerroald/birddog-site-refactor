<?php
/**
 * Template Name: Services (Hub) — SEO-amended
 * Description: Primary Services hub with polished cards and advisory strip.
 */
get_header();

// CONFIG — edit or wire to ACF later
$primary_services = [
  [
    'title'   => 'Residential Moving',
    'url'     => '/residential-moving/',
    'excerpt' => 'Licensed, local crews for apartments, homes, and townhomes—packing options available.',
    'img'     => get_stylesheet_directory_uri() . '/assets/img/services/residential.webp',
    'chip'    => 'Most Popular',
  ],
  [
    'title'   => 'Commercial & Office Moving',
    'url'     => '/commercial-moving/',
    'excerpt' => 'Office relocations with minimal downtime—planning, staging, and weekend moves.',
    'img'     => get_stylesheet_directory_uri() . '/assets/img/services/commercial.webp',
    'chip'    => 'Business Ready',
  ],
  [
    'title'   => 'Specialty Moves (Overview)',
    'url'     => '/specialty-moving/',
    'excerpt' => 'Pianos, safes, fitness equipment, antiques—precision handling by trained pros.',
    'img'     => get_stylesheet_directory_uri() . '/assets/img/services/specialty.webp',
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

<!-- CURSOR: Verify branch slugs below (residential-movers-okc, commercial-movers-okc, packing-services-okc, junk-removal-okc). Update hrefs if your slugs differ; keep anchor text unchanged. Also verify base service URLs used in $primary_services (residential-moving, commercial-moving, specialty-moving). -->
$1
  <!-- HERO (asymmetric, services-leaning) -->
  <section class="svcs__hero" aria-labelledby="svcs-hero-title">
    <div class="svcs__hero-inner">
      <div class="svcs__hero-copy">
        <h1 id="svcs-hero-title" class="svcs__title">Moving Services Built for OKC</h1>
        <p class="svcs__kicker">From apartments to offices, get a plan that fits your timeline, access, and budget—without surprises.</p>
        <!-- SEO insert: professional movers Oklahoma City + exact phrase coverage for hub -->
        <p class="svcs__seo">Your professional movers in Oklahoma City offering residential, office, and specialty moving services in Oklahoma City.</p>
        <div class="svcs__hero-ctas">
          <a class="bd-btn bd-btn--accent" href="/#quote">Get Free Quote</a>
          <a class="bd-btn bd-btn--secondary" href="/contact/">Talk to a Coordinator</a>
        </div>
        <!-- SEO insert: free moving estimate link (text-only to avoid CTA crowding) -->
        <p class="svcs__hero-mini"><a href="/pricing/">Get your free moving estimate</a></p>
        <ul class="svcs__chips" role="list">
          <li>Licensed &amp; Insured</li>
          <li>Local Crews</li>
          <li>Transparent Pricing</li>
        </ul>
      </div>
      <div class="svcs__hero-art" aria-hidden="true">
        <div class="svcs__hero-card">
          <strong>4.9★</strong>
          <span>500+ local reviews</span>
        </div>
        <div class="svcs__hero-card svcs__hero-card--accent">
          <strong>Same-Week</strong>
          <span>openings available</span>
        </div>
      </div>
    </div>
  </section>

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
            <!-- SEO fix: meaningful alt text per card -->
            <img src="<?php echo esc_url($s['img']); ?>" alt="<?php echo esc_attr($s['title']); ?> in OKC" width="640" height="360" loading="lazy" />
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
            <!-- SEO inserts: micro-CTAs to OKC branch pages (anchor once per phrase). CURSOR: confirm slugs exist; update hrefs if your site uses different branch URLs. -->
            <?php if (stripos($s['title'], 'Residential') !== false): ?>
              <p class="svcs-card__micro">Learn more about our <a href="<?php echo esc_url( home_url('/residential-movers-okc/') ); ?>">residential movers in OKC</a>.</p>
            <?php elseif (stripos($s['title'], 'Commercial') !== false || stripos($s['title'], 'Office') !== false): ?>
              <p class="svcs-card__micro">Explore <a href="<?php echo esc_url( home_url('/commercial-movers-okc/') ); ?>">office and commercial moving services in OKC</a>.</p>
            <?php else: ?>
              <p class="svcs-card__micro">Need boxes and careful packing? Explore our <a href="<?php echo esc_url( home_url('/packing-services-okc/') ); ?>">packing services in OKC</a>. Need haul-away help? See <a href="<?php echo esc_url( home_url('/junk-removal-okc/') ); ?>">junk removal OKC</a>.</p>
            <?php endif; ?>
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
      <p class="svcs__section-sub">We serve the entire OKC metro.</p>
    </div>
    <div class="svcs__cats" role="list" aria-label="Service areas">
      <?php foreach ($service_areas as $a): ?>
        <a class="svcs__cat" role="listitem"
           href="<?php echo esc_url($a['url']); ?>">
           <?php echo esc_html($a['name']); ?> Moving
        </a>
      <?php endforeach; ?>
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
        <a class="bd-btn bd-btn--secondary" href="tel:+14055354554">Call (405) 535-4554</a>
      </div>
      <!-- SEO insert: Final CTA reinforcement with pricing link -->
      <p class="svcs__final-seo">Get your <a href="/pricing/">free moving estimate</a> in OKC today.</p>
    </div>
  </section>
</main>

<!-- ItemList JSON-LD describing hub services for enhanced SERP -->
<?php
$itemList = [];
$pos = 1;
foreach ($primary_services as $s) {
  $itemList[] = [
    '@type'   => 'ListItem',
    'position'=> $pos++,
    'item'    => [
      '@type' => 'Service',
      'name'  => $s['title'],
      'url'   => home_url( $s['url'] ),
    ],
  ];
}
?>
<?php
$__itemlist_payload = [
  '@context' => 'https://schema.org',
  '@type' => 'ItemList',
  'itemListElement' => $itemList,
];
$__itemlist_json = function_exists('wp_json_encode')
  ? wp_json_encode($__itemlist_payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)
  : json_encode($__itemlist_payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
?>
<script type="application/ld+json">
<?php echo $__itemlist_json; ?>
[
  '@context' => 'https://schema.org',
  '@type' => 'ItemList',
  'itemListElement' => $itemList,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); ?>
</script>

<?php get_footer(); ?>
