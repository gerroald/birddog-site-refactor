<?php
/**
 * Template Name: Archived As Layout Variant Service Location With Sidebar (City + Service)
 * Description: City-focused service page with sidebar, localized hero, FAQ, and CTA.
 */
get_header();

$noindex = get_theme_mod('bd_loc_noindex', false); // optional toggle
if ($noindex) add_action('wp_head', function(){ echo '<meta name="robots" content="noindex,follow">'; });

$city    = get_post_meta(get_the_ID(),'bd_city', true) ?: 'Oklahoma City';
$service = get_post_meta(get_the_ID(),'bd_service_label', true) ?: 'Residential Moving';

$hero = [
  'title' => "{$service} in {$city}",
  'kicker'=> 'Licensed • Local • Transparent Pricing',
  'img_d' => get_stylesheet_directory_uri().'/assets/img/locations/hero-city.webp',
  'img_m' => get_stylesheet_directory_uri().'/assets/img/locations/hero-city-m.webp',
];
?>

<main class="loc">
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
        <a class="bd-btn bd-btn--secondary" href="/contact/">Talk to a Coordinator</a>
      </div>
    </div>
  </section>

  <section class="loc__wrap">
    <div class="loc__main">
      <article class="loc__content">
        <?php the_content(); // your localized copy ?>
      </article>

      <section class="loc__services" aria-labelledby="loc-services">
        <h2 id="loc-services" class="loc__h2">Popular Services in <?php echo esc_html($city); ?></h2>
        <ul class="loc-list">
          <li>Apartment & High-Rise Moves</li>
          <li>Single-Item or Small Moves</li>
          <li>Packing & Unpacking</li>
          <li>Same-Week Openings</li>
        </ul>
      </section>

      <section class="loc__faq" aria-labelledby="loc-faq">
        <h2 id="loc-faq" class="loc__h2">Frequently Asked in <?php echo esc_html($city); ?></h2>
        <div class="svc-faq">
          <?php echo do_shortcode('[bd_faq location="'.esc_attr($city).'" service="'.esc_attr($service).'"]'); ?>
        </div>
      </section>
    </div>

    <!-- SIDEBAR SLOT -->
    <aside class="loc__sidebar" aria-label="Info and Tools">
      <?php
        // 1) Use a dedicated partial if you have one:
        if ( locate_template('partials/location-sidebar.php') ) {
          get_template_part('partials/location-sidebar');
        }
        // 2) Or use a widget area:
        elseif ( is_active_sidebar('location-sidebar') ) {
          dynamic_sidebar('location-sidebar');
        } else {
          echo '<div class="loc__sidebar-empty">Add your location sidebar (hours, service radius map, NAP, badges, CTA).</div>';
        }
      ?>
    </aside>
  </section>

  <section class="loc__final">
    <div class="loc__final-inner">
      <h2 class="loc__final-title">Moving in <?php echo esc_html($city); ?>?</h2>
      <p class="loc__final-sub">We’re local. Get transparent ranges and lock your date.</p>
      <div class="loc__final-actions">
        <a class="bd-btn bd-btn--accent" href="#quote">Get Free Quote</a>
        <a class="bd-btn bd-btn--secondary" href="tel:4055354554">Call (405) 535-4554</a>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>