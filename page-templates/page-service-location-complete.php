<?php
/**
 * Template Name: Archived As Layout Variant Service Location (Complete Build)
 * Description: Complete location-specific service page with local content and sidebar
 */

get_header();
?>

<main class="service-page">

<div class="l-container layout--with-sidebar">
<div class="layout__main">

	<!-- Hero Section -->
	<section class="service-location-hero">
		<div class="service-location-hero__badge">
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
				<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
				<circle cx="12" cy="10" r="3"></circle>
			</svg>
			Service Area
		</div>
		<h1 class="service-location-hero__title">
			<?php echo get_the_title() ?: 'Moving Services in Edmond, OK'; ?>
		</h1>
		<p class="service-location-hero__lede">
			<?php echo get_the_excerpt() ?: 'Professional moving services for Edmond residents and businesses. Local expertise, transparent pricing, and careful handling of your belongings.'; ?>
		</p>
		<div class="service-location-hero__actions">
			<a href="/contact/#estimate" class="c-button c-button--primary c-button--lg">Get Free Estimate</a>
			<a href="tel:<?php echo esc_attr(get_option('birddog_phone', '(405) 535-4554')); ?>" class="c-button c-button--secondary c-button--lg">
				Call <?php echo esc_html(get_option('birddog_phone', '(405) 535-4554')); ?>
			</a>
		</div>
		<nav class="service-breadcrumbs">
			<a href="<?php echo home_url(); ?>">Home</a> /
			<a href="<?php echo home_url('/services/'); ?>">Services</a> /
			<a href="<?php echo home_url('/service-areas/'); ?>">Service Areas</a> /
			<span><?php the_title(); ?></span>
		</nav>
	</section>

	<!-- Location Stats -->
	<section class="service-location-stats">
		<div class="service-location-stat">
			<div class="service-location-stat__value">500+</div>
			<div class="service-location-stat__label">Edmond Moves Completed</div>
		</div>
		<div class="service-location-stat">
			<div class="service-location-stat__value">4.9★</div>
			<div class="service-location-stat__label">Average Rating</div>
		</div>
		<div class="service-location-stat">
			<div class="service-location-stat__value">15min</div>
			<div class="service-location-stat__label">Avg Response Time</div>
		</div>
		<div class="service-location-stat">
			<div class="service-location-stat__value">100%</div>
			<div class="service-location-stat__label">Licensed & Insured</div>
		</div>
	</section>

	<!-- Services Available -->
	<section class="service-location-services">
		<h2>Services Available in Edmond</h2>
		<div class="service-location-services-grid">
			<div class="service-location-service-card">
				<h3>Residential Moving</h3>
				<p>Complete home moving for apartments, condos, and houses throughout Edmond.</p>
				<a href="/services/residential-moving/" class="service-location-service-link">Learn more →</a>
			</div>
			<div class="service-location-service-card">
				<h3>Commercial Moving</h3>
				<p>Office relocations with minimal downtime for Edmond businesses.</p>
				<a href="/services/commercial-moving/" class="service-location-service-link">Learn more →</a>
			</div>
			<div class="service-location-service-card">
				<h3>Local Delivery</h3>
				<p>Same-day furniture and appliance delivery anywhere in Edmond.</p>
				<a href="/services/local-delivery/" class="service-location-service-link">Learn more →</a>
			</div>
			<div class="service-location-service-card">
				<h3>Specialty Items</h3>
				<p>Piano moving, antiques, safes, and junk removal services.</p>
				<a href="/services/specialty-moving/" class="service-location-service-link">Learn more →</a>
			</div>
		</div>
	</section>

	<!-- Why Choose Us Locally -->
	<section class="service-location-why">
		<h2>Why Edmond Residents Choose Bird Dog</h2>
		<div class="service-location-why-grid">
			<div class="service-location-why-card">
				<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
					<circle cx="12" cy="10" r="3"></circle>
				</svg>
				<h3>Local Knowledge</h3>
				<p>We know Edmond's neighborhoods, from Coffee Creek to downtown. We navigate local traffic patterns and know the best routes for efficient moves.</p>
			</div>
			<div class="service-location-why-card">
				<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<circle cx="12" cy="12" r="10"></circle>
					<polyline points="12 6 12 12 16 14"></polyline>
				</svg>
				<h3>Fast Response</h3>
				<p>Edmond-based team means quick arrival times and faster service. Most quotes provided within 2 hours of initial contact.</p>
			</div>
			<div class="service-location-why-card">
				<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
					<circle cx="9" cy="7" r="4"></circle>
					<path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
					<path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
				</svg>
				<h3>Community Focused</h3>
				<p>Active supporters of Edmond schools and local businesses. We're your neighbors, not just your movers.</p>
			</div>
		</div>
	</section>

	<!-- Neighborhoods Served -->
	<section class="service-location-neighborhoods">
		<h2>Edmond Neighborhoods We Serve</h2>
		<div class="service-location-neighborhood-tags">
			<span class="service-location-tag">Coffee Creek</span>
			<span class="service-location-tag">Deer Creek</span>
			<span class="service-location-tag">Oak Tree</span>
			<span class="service-location-tag">Spring Creek</span>
			<span class="service-location-tag">Downtown Edmond</span>
			<span class="service-location-tag">Covell Corridor</span>
			<span class="service-location-tag">Fairfax</span>
			<span class="service-location-tag">Brookhaven</span>
			<span class="service-location-tag">Chisholm Creek</span>
			<span class="service-location-tag">Waterford</span>
			<span class="service-location-tag">Bent Tree</span>
			<span class="service-location-tag">Northpark</span>
		</div>
	</section>

	<!-- Testimonials -->
	<section class="service-location-testimonials">
		<h2>What Edmond Customers Say</h2>
		<div class="service-location-testimonials-grid">
			<blockquote class="service-location-testimonial">
				<div class="service-location-testimonial__stars">★★★★★</div>
				<p>"They moved us from our apartment in Coffee Creek to our new house in Oak Tree. The crew was professional, fast, and didn't damage a single thing."</p>
				<footer>— Sarah M., Oak Tree</footer>
			</blockquote>
			<blockquote class="service-location-testimonial">
				<div class="service-location-testimonial__stars">★★★★★</div>
				<p>"Best moving experience we've had. The team knew exactly how to navigate our narrow driveway. Highly recommend for anyone in Edmond!"</p>
				<footer>— James R., Deer Creek</footer>
			</blockquote>
		</div>
	</section>

</div>

<?php
// Local Favorites (LGGM) sidebar — pass vars and render partial
$neighborhood = get_post_meta(get_the_ID(), 'bd_city', true) ?: 'Oklahoma City';
$page_url     = get_permalink();

// Loader: ACF repeater -> JSON meta -> fallback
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
if (!$locals) {
  $locals = [
    ['name'=>'The Garage Burgers & Beer','url'=>'https://thegarageburgers.com/','type'=>'Restaurant'],
    ['name'=>'Green House Floral','url'=>'https://greenhousefloralokc.com/','type'=>'Retail','sponsored'=>true,'coupon'=>['text'=>'10% off with Bird Dog card','expires'=>'2025-12-31']],
  ];
}

set_query_var('neighborhood', $neighborhood);
set_query_var('page_url', $page_url);
set_query_var('locals', $locals);
get_template_part('partials/_sidebar-local-favorites');
?>

</div><!-- .layout--with-sidebar -->

<!-- CTA Band -->
<section class="service-cta-band-section">
	<div class="l-container">
		<div class="service-cta-band">
			<h2>Ready to Move in Edmond?</h2>
			<p>Get your free estimate today. Local expertise, transparent pricing, careful handling.</p>
			<div class="service-cta-band__actions">
				<a href="/contact/#estimate" class="c-button c-button--primary c-button--lg">Get Free Estimate</a>
				<a href="tel:<?php echo esc_attr(get_option('birddog_phone', '(405) 535-4554')); ?>" class="c-button c-button--ghost c-button--lg">
					Call <?php echo esc_html(get_option('birddog_phone', '(405) 535-4554')); ?>
				</a>
			</div>
		</div>
	</div>
</section>

</main>

<?php get_footer(); ?>
