<?php
/**
 * Template Name: Services (Hub)
 * Description: Primary Services hub with polished cards and advisory strip.
 */

get_header();

// CONFIG — edit or wire to ACF later.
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

$advice_card = [
	'title'   => 'DIY vs Professional Movers: Apartment Edition (2025)',
	'excerpt' => 'When DIY actually saves—and when licensed movers protect your time, deposit, and back.',
	'url'     => '/resources/diy-vs-professional-movers-apartment-okc-2025/',
];

$hide_locations  = false;
$service_areas   = [
	[ 'name' => 'Oklahoma City', 'url' => '/service-areas/oklahoma-city/' ],
	[ 'name' => 'Edmond',        'url' => '/service-areas/edmond/' ],
	[ 'name' => 'Norman',        'url' => '/service-areas/norman/' ],
	[ 'name' => 'Moore',         'url' => '/service-areas/moore/' ],
	[ 'name' => 'Yukon',         'url' => '/service-areas/yukon/' ],
];
?>

<main id="primary" class="svcs">
	<!-- HERO (asymmetric, services-leaning) -->
	<section class="svcs__hero" aria-labelledby="svcs-hero-title">
		<div class="svcs__hero-inner">
			<div class="svcs__hero-copy">
				<h1 id="svcs-hero-title" class="svcs__title">Moving Services Built for OKC</h1>
				<p class="svcs__kicker">From apartments to offices, get a plan that fits your timeline, access, and budget—without surprises.</p>
				<p class="svcs__seo">Your professional movers in Oklahoma City offering residential, office, and specialty moving services in Oklahoma City.</p>
				<div class="svcs__hero-ctas">
					<a class="bd-btn bd-btn--accent" href="/#quote">Get Free Quote</a>
					<a class="bd-btn bd-btn--secondary" href="/contact/">Talk to a Coordinator</a>
				</div>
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
			<?php foreach ( $primary_services as $service ) : ?>
				<article class="svcs-card">
					<div class="svcs-card__media">
						<img src="<?php echo esc_url( $service['img'] ); ?>" alt="<?php echo esc_attr( $service['title'] ); ?> in OKC" width="640" height="360" loading="lazy" />
					</div>
					<div class="svcs-card__body">
						<div class="svcs-card__chip"><?php echo esc_html( $service['chip'] ); ?></div>
						<h3 class="svcs-card__title">
							<a href="<?php echo esc_url( $service['url'] ); ?>"><?php echo esc_html( $service['title'] ); ?></a>
						</h3>
						<p class="svcs-card__excerpt"><?php echo esc_html( $service['excerpt'] ); ?></p>
						<a class="svcs-card__link" href="<?php echo esc_url( $service['url'] ); ?>">
							Explore Service <span aria-hidden="true">→</span>
						</a>
						<?php if ( stripos( $service['title'], 'Residential' ) !== false ) : ?>
							<p class="svcs-card__micro">Learn more about our <a href="<?php echo esc_url( home_url( '/residential-movers-okc/' ) ); ?>">residential movers in OKC</a>.</p>
						<?php elseif ( stripos( $service['title'], 'Commercial' ) !== false || stripos( $service['title'], 'Office' ) !== false ) : ?>
							<p class="svcs-card__micro">Explore <a href="<?php echo esc_url( home_url( '/commercial-movers-okc/' ) ); ?>">office and commercial moving services in OKC</a>.</p>
						<?php else : ?>
							<p class="svcs-card__micro">Need boxes and careful packing? Explore our <a href="<?php echo esc_url( home_url( '/packing-services-okc/' ) ); ?>">packing services in OKC</a>. Need haul-away help? See <a href="<?php echo esc_url( home_url( '/junk-removal-okc/' ) ); ?>">junk removal OKC</a>.</p>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<p class="svcs__hub-link">See all <a href="<?php echo esc_url( home_url( '/moving-services-oklahoma-city/' ) ); ?>">moving services in Oklahoma City</a>.</p>
	</section>

	<!-- ADVISORY STRIP (DIY vs Pro teaser, no longform here) -->
	<section class="svcs__advice" aria-labelledby="svcs-advice-title">
		<div class="svcs__advice-inner">
			<div class="svcs__advice-copy">
				<h2 id="svcs-advice-title" class="svcs__advice-title"><?php echo esc_html( $advice_card['title'] ); ?></h2>
				<p class="svcs__advice-text"><?php echo esc_html( $advice_card['excerpt'] ); ?></p>
			</div>
			<div class="svcs__advice-cta">
				<a class="bd-btn bd-btn--primary" href="<?php echo esc_url( $advice_card['url'] ); ?>">Read the Guide</a>
				<a class="bd-btn bd-btn--accent" href="/#quote">Get an Estimate</a>
			</div>
		</div>
	</section>

	<!-- REVIEWS -->
	<section class="svcs__section svcs__section--reviews" aria-labelledby="svcs-reviews-title">
		<div class="svcs__section-head">
			<h2 id="svcs-reviews-title" class="svcs__section-title">What OKC Says About Bird Dog</h2>
			<p class="svcs__section-sub svcs__reviews-intro">Bird Dog is a moving company Oklahoma City families and businesses rely on for careful crews and straightforward pricing.</p>
		</div>
		<div class="svcs__reviews">
			<?php echo do_shortcode( '[trustindex no-registration=google]' ); ?>
		</div>
	</section>

	<!-- OPTIONAL: Categories scroller (disabled by default; keep shell for future) -->
	<?php if ( ! $hide_locations ) : ?>
		<section class="svcs__section svcs__section--alt" aria-labelledby="svcs-cats-title">
			<div class="svcs__section-head">
				<h2 id="svcs-cats-title" class="svcs__section-title">Browse by Area</h2>
				<p class="svcs__section-sub">We serve the entire OKC metro.</p>
			</div>
			<div class="svcs__cats" role="list" aria-label="Service areas">
				<?php foreach ( $service_areas as $area ) : ?>
					<a class="svcs__cat" role="listitem" href="<?php echo esc_url( $area['url'] ); ?>">
						<?php echo esc_html( $area['name'] ); ?> Moving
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
			<p class="svcs__final-seo">Get your <a href="/pricing/">free moving estimate</a> in OKC today.</p>
		</div>
	</section>
</main>

<?php
$item_list = [];
$position  = 1;

foreach ( $primary_services as $service ) {
	$item_list[] = [
		'@type'    => 'ListItem',
		'position' => $position++,
		'item'     => [
			'@type' => 'Service',
			'name'  => $service['title'],
			'url'   => home_url( $service['url'] ),
		],
	];
}

$itemlist_payload = [
	'@context'        => 'https://schema.org',
	'@type'           => 'ItemList',
	'itemListElement' => $item_list,
];

$itemlist_json = function_exists( 'wp_json_encode' )
	? wp_json_encode( $itemlist_payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT )
	: json_encode( $itemlist_payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT );
?>
<script type="application/ld+json">
<?php echo $itemlist_json; ?>
</script>

<?php get_footer(); ?>