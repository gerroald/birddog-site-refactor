<?php
/**
 * Template Name: Service Location City + Service, Map-First
 * Description: City-focused service page with high map/coverage, tight sticky sidebar, and localized CTA/FAQ.
 */
get_header();

/** --- CONFIG (replace with ACF/theme_mods later) --- */
$city    = get_post_meta(get_the_ID(),'bd_city', true) ?: 'Oklahoma City';
$service = get_post_meta(get_the_ID(),'bd_service_label', true) ?: 'Residential Moving';

$hero = [
  'title' => "{$service} in {$city}",
  'kicker'=> 'Licensed • Local • Transparent Pricing',
  'img_d' => get_stylesheet_directory_uri().'/assets/img/locations/hero-city.webp',
  'img_m' => get_stylesheet_directory_uri().'/assets/img/locations/hero-city-m.webp',
];

$coverage_embed = get_post_meta(get_the_ID(),'bd_map_embed', true) ?: ''; // paste your map/embed HTML here via meta/ACF
$badges_partial = 'partials/location-badges'; // optional

// Toggle noindex if you want to stage the page without indexing
if ( get_post_meta(get_the_ID(),'bd_noindex', true) ) {
  add_action('wp_head', fn()=>print('<meta name="robots" content="noindex,follow">'));
}
?>
<main class="loc loc--mapfirst">
  <!-- HERO (shared DOM image pattern) -->
  <section class="loc__hero" aria-labelledby="loc-hero-title">
    <picture class="hero__media">
      <source type="image/webp" srcset="<?php echo esc_url($hero['img_m']); ?>" media="(max-width: 767px)">
      <source type="image/webp" srcset="<?php echo esc_url($hero['img_d']); ?>" media="(min-width: 768px)">
      <img src="<?php echo esc_url($hero['img_d']); ?>" alt="" width="1536" height="864" loading="eager" fetchpriority="high">
    </picture>
    <div class="loc__hero-box">
      <h1 id="loc-hero-title" class="loc__title"><span class="--color-accent-light"><?php echo esc_html($hero['title']); ?></span></h1>
      <p class="loc__kicker"><?php echo esc_html($hero['kicker']); ?></p>
      <div class="loc__actions">
        <a class="bd-btn bd-btn--accent" href="#quote">Get Free Quote</a>
        <a class="bd-btn bd-btn--secondary" href="tel:4055354554">Call (405) 535-4554</a>
      </div>
    </div>
  </section>

  <!-- MAP / COVERAGE (higher on page) -->
  <section class="loc__coverage" aria-labelledby="loc-coverage-title">
    <div class="loc__inner">
      <div class="loc__cov-main">
        <h2 id="loc-coverage-title" class="loc__h2">Service Coverage in <?php echo esc_html($city); ?></h2>
        <div class="loc__mapwrap">
          <?php if ($coverage_embed) { echo $coverage_embed; } else { ?>
            <div class="loc__map-placeholder">Map/coverage embed placeholder — add via <code>bd_map_embed</code>.</div>
          <?php } ?>
        </div>
        <?php if ( locate_template($badges_partial.'.php') ) get_template_part($badges_partial); ?>
      </div>
      <aside class="loc__sidebar" aria-label="Quick Info & Tools">
<?php
// Build data
$neighborhood = get_post_meta(get_the_ID(), 'bd_city', true) ?: 'Oklahoma City';
$page_url     = get_permalink();

// Example loader (ACF repeater OR JSON in post meta). Fallback to hardcoded sample:
$locals = [];
if (function_exists('have_rows') && have_rows('bd_local_favorites')) {
  while (have_rows('bd_local_favorites')) { the_row();
    $locals[] = [
      'name'      => get_sub_field('name'),
      'url'       => get_sub_field('url'),
      'type'      => get_sub_field('type'),
      'sponsored' => (bool) get_sub_field('sponsored'),
      'coupon'    => [
        'text'    => get_sub_field('coupon_text'),
        'expires' => get_sub_field('coupon_expires')
      ],
    ];
  }
} elseif ($json = get_post_meta(get_the_ID(), 'bd_local_favorites_json', true)) {
  $decoded = json_decode($json, true);
  if (is_array($decoded)) $locals = $decoded;
}
// Fallback sample
if (!$locals) {
  $locals = [
    ['name'=>'The Garage Burgers & Beer','url'=>'https://thegarageburgers.com/','type'=>'Restaurant'],
    ['name'=>'Green House Floral','url'=>'https://greenhousefloralokc.com/','type'=>'Retail','sponsored'=>true,'coupon'=>['text'=>'10% off with Bird Dog card','expires'=>'2025-12-31']],
  ];
}

// Render partial
set_query_var('neighborhood', $neighborhood);
set_query_var('page_url', $page_url);
set_query_var('locals', $locals);
get_template_part('partials/_sidebar-local-favorites');
      </aside>
    </div>
  </section>

  <!-- LOCAL INTRO / CONTENT -->
  <section class="loc__contentwrap">
    <div class="loc__inner">
      <article class="loc__content">
        <?php the_content(); ?>
      </article>
    </div>
  </section>

  <!-- POPULAR SERVICES (localized) -->
  <section class="loc__services" aria-labelledby="loc-services">
    <div class="loc__inner">
      <h2 id="loc-services" class="loc__h2">Popular Services in <?php echo esc_html($city); ?></h2>
      <ul class="loc-list">
        <li>Apartment &amp; High-Rise Moves</li>
        <li>Packing &amp; Unpacking</li>
        <li>Single-Item / Small Moves</li>
        <li>Same-Week Openings</li>
      </ul>
    </div>
  </section>

  <!-- FAQ -->
  <section class="loc__faq" aria-labelledby="loc-faq">
    <div class="loc__inner">
      <h2 id="loc-faq" class="loc__h2">Frequently Asked in <?php echo esc_html($city); ?></h2>
      <div class="svc-faq">
        <?php echo do_shortcode('[bd_faq location="'.esc_attr($city).'" service="'.esc_attr($service).'"]'); ?>
      </div>
    </div>
  </section>

  <!-- FINAL CTA -->
  <section class="loc__final">
    <div class="loc__final-inner">
      <h2 class="loc__final-title">Moving in <?php echo esc_html($city); ?>?</h2>
      <p class="loc__final-sub">Local crews. Transparent ranges. Flexible scheduling.</p>
      <div class="loc__final-actions">
        <a class="bd-btn bd-btn--accent" href="#quote">Get Free Quote</a>
        <a class="bd-btn bd-btn--secondary" href="/contact/">Talk to a Coordinator</a>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>