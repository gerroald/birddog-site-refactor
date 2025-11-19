<?php
/**
 * Template Name: Archived As A Layout Variant - Location – City
 * Description: Single city page with hero, service badges, neighborhoods, map include, and CTA.
 */

defined('ABSPATH') || exit;
get_header();
the_post();
$city = get_the_title();
$badges = (array) get_post_meta(get_the_ID(), 'bd_city_services', true); // e.g., ["Local Moves", "Packing", "Apartment Moves"]
$neighborhoods = (array) get_post_meta(get_the_ID(), 'bd_city_neighborhoods', true); // array of strings
?>
<main id="main" class="location-page location-page--city">
  <!-- Hero -->
  <section class="section band" aria-labelledby="city-title">
    <div class="l-container">
      <h1 id="city-title" class="section-title"><?php echo esc_html($city); ?>, OK</h1>
      <?php if (has_excerpt()) : ?><p class="section-subtitle"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
    </div>
  </section>

  <!-- Service badges -->
  <?php if (!empty($badges)) : ?>
  <section class="section">
    <div class="l-container">
      <ul class="service-badges" style="display:flex;flex-wrap:wrap;gap:.5rem;margin:0;padding:0;list-style:none;">
        <?php foreach ($badges as $b) : ?>
          <li><span class="btn btn--ghost btn--sm" aria-hidden="true"><?php echo esc_html($b); ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
  <?php endif; ?>

  <!-- Neighborhood list -->
  <?php if (!empty($neighborhoods)) : ?>
  <section class="section band--alt">
    <div class="l-container">
      <h2 class="section-title"><?php esc_html_e('Neighborhoods we serve', 'bd'); ?></h2>
      <ul style="columns: 2; gap: 1.25rem; margin-top: var(--space-sm);">
        <?php foreach ($neighborhoods as $n) : ?>
          <li><?php echo esc_html($n); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
  <?php endif; ?>

  <!-- Map include -->
  <section class="section">
    <div class="l-container">
      <?php
      // Placeholder / include for map
      if ( locate_template('partials/map-service-areas.php') ) {
          get_template_part('partials/map', 'service-areas');
      } else {
          echo '<div role="img" aria-label="Service area map" style="background:var(--color-surface-2,#f3f4f6);height:340px;border-radius:var(--radius-lg);border:1px solid var(--color-border,rgba(0,0,0,.08));"></div>';
      }
      ?>
    </div>
  </section>

  <!-- CTA -->
  <section class="section">
    <div class="l-container">
      <div class="cta-row" style="display:flex;flex-wrap:wrap;gap:.6rem;align-items:center;justify-content:space-between;">
        <p class="section-subtitle" style="margin:0;"><?php esc_html_e('Get your move on the books today.', 'bd'); ?></p>
        <div class="cta-actions" style="display:flex;gap:.6rem;flex-wrap:wrap;">
          <a class="btn btn--primary btn--lg" href="#estimate"><?php esc_html_e('Get Instant Quote', 'bd'); ?></a>
          <a class="btn btn--outline btn--lg" href="<?php echo esc_url( home_url('/contact/') ); ?>"><?php esc_html_e('Talk to a Coordinator', 'bd'); ?></a>
        </div>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>
