<?php
/**
 * Template Name: Service Detail (Complete Build)
 * Description: Complete individual service page with features, pricing, FAQ
 */

get_header();
?>

<main class="service-page">

<div class="l-container layout--with-sidebar">
<div class="layout__main">

	<!-- Hero Section -->
	<section class="service-detail-hero">
		<div class="service-detail-hero__badge">Residential Moving</div>
		<h1 class="service-detail-hero__title"><?php echo get_the_title() ?: 'Professional Residential Moving Services in Oklahoma City'; ?></h1>
		<p class="service-detail-hero__lede">
			<?php echo get_the_excerpt() ?: 'Complete home moving services for apartments, condos, and houses. Our experienced team handles everything from packing to unloading with care and professionalism.'; ?>
		</p>
		<div class="service-detail-hero__actions">
			<a href="/contact/#estimate" class="c-button c-button--primary c-button--lg">Get Free Estimate</a>
			<a href="tel:<?php echo esc_attr(get_option('birddog_phone', '(405) 535-4554')); ?>" class="c-button c-button--secondary c-button--lg">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
				</svg>
				Call <?php echo esc_html(get_option('birddog_phone', '(405) 535-4554')); ?>
			</a>
		</div>
		<nav class="service-breadcrumbs">
			<a href="<?php echo home_url(); ?>">Home</a> /
			<a href="<?php echo home_url('/services/'); ?>">Services</a> /
			<span><?php the_title(); ?></span>
		</nav>
	</section>

	<!-- Service Features -->
	<section class="service-features-section">
		<h2>What's Included</h2>
		<div class="service-features-grid">
			<div class="service-feature-box">
				<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
					<polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
					<line x1="12" y1="22.08" x2="12" y2="12"></line>
				</svg>
				<h3>Professional Packing</h3>
				<p>Full or partial packing services with quality materials and expert techniques.</p>
			</div>
			<div class="service-feature-box">
				<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<path d="M1 6v16l7-4 8 4 7-4V2l-7 4-8-4-7 4z"></path>
					<line x1="8" y1="2" x2="8" y2="18"></line>
					<line x1="16" y1="6" x2="16" y2="22"></line>
				</svg>
				<h3>Furniture Protection</h3>
				<p>Blankets, wrap, and padding for all furniture. Disassembly and reassembly included.</p>
			</div>
			<div class="service-feature-box">
				<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
					<path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
				</svg>
				<h3>Fully Insured</h3>
				<p>Complete insurance coverage for your belongings throughout the entire move.</p>
			</div>
			<div class="service-feature-box">
				<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<circle cx="12" cy="12" r="10"></circle>
					<polyline points="12 6 12 12 16 14"></polyline>
				</svg>
				<h3>Flexible Timing</h3>
				<p>Evenings and weekends available. We work around your schedule.</p>
			</div>
		</div>
	</section>

	<!-- Pricing Section -->
	<section class="service-pricing-section">
		<h2>Transparent Pricing</h2>
		<div class="service-pricing-grid">
			<div class="service-pricing-card">
				<div class="service-pricing-card__header">
					<h3>Studio/1BR</h3>
					<div class="service-pricing-card__price">
						<span class="service-pricing-card__amount">$299</span>
						<span class="service-pricing-card__unit">starting price</span>
					</div>
				</div>
				<ul class="service-pricing-card__features">
					<li>2 movers + truck</li>
					<li>2-3 hour minimum</li>
					<li>Basic furniture protection</li>
					<li>Local moves only</li>
				</ul>
			</div>
			<div class="service-pricing-card service-pricing-card--featured">
				<span class="service-pricing-card__badge">Most Popular</span>
				<div class="service-pricing-card__header">
					<h3>2-3BR Home</h3>
					<div class="service-pricing-card__price">
						<span class="service-pricing-card__amount">$599</span>
						<span class="service-pricing-card__unit">starting price</span>
					</div>
				</div>
				<ul class="service-pricing-card__features">
					<li>3 movers + truck</li>
					<li>4-6 hour minimum</li>
					<li>Full furniture protection</li>
					<li>Packing materials included</li>
				</ul>
			</div>
			<div class="service-pricing-card">
				<div class="service-pricing-card__header">
					<h3>4BR+ Home</h3>
					<div class="service-pricing-card__price">
						<span class="service-pricing-card__amount">Custom</span>
						<span class="service-pricing-card__unit">quote required</span>
					</div>
				</div>
				<ul class="service-pricing-card__features">
					<li>4+ movers + truck(s)</li>
					<li>Full-day service</li>
					<li>Complete packing available</li>
					<li>Storage options</li>
				</ul>
			</div>
		</div>
		<p class="service-pricing-note">
			*Prices are estimates. Final cost depends on distance, access, and amount of belongings.
			<a href="/contact/#estimate">Get your free custom quote</a>
		</p>
	</section>

	<!-- Process Section -->
	<section class="service-process-section">
		<h2>How It Works</h2>
		<div class="service-process-steps">
			<div class="service-process-step">
				<div class="service-process-step__number">1</div>
				<h3>Get Your Estimate</h3>
				<p>Contact us for a free, no-obligation estimate. We'll ask about your move details and provide transparent pricing.</p>
			</div>
			<div class="service-process-step">
				<div class="service-process-step__number">2</div>
				<h3>Schedule Your Move</h3>
				<p>Choose a date and time that works for you. We'll confirm your crew and provide pre-move tips.</p>
			</div>
			<div class="service-process-step">
				<div class="service-process-step__number">3</div>
				<h3>We Pack & Load</h3>
				<p>Our team arrives on time, protects your furniture, and carefully loads everything onto the truck.</p>
			</div>
			<div class="service-process-step">
				<div class="service-process-step__number">4</div>
				<h3>Delivery & Setup</h3>
				<p>We transport your belongings safely and unload them at your new location. Furniture reassembly included.</p>
			</div>
		</div>
	</section>

	<!-- FAQ Section -->
	<section class="service-faq-section">
		<h2>Frequently Asked Questions</h2>
		<div class="service-faq-list">
			<details class="service-faq-item">
				<summary>How far in advance should I book my move?</summary>
				<p>We recommend booking 2-4 weeks in advance, especially during peak season (May-September). However, we often accommodate last-minute moves within 48 hours.</p>
			</details>
			<details class="service-faq-item">
				<summary>Do you provide packing materials?</summary>
				<p>Yes! We offer boxes, tape, bubble wrap, and packing paper. You can purchase materials separately or include full packing service in your estimate.</p>
			</details>
			<details class="service-faq-item">
				<summary>What items won't you move?</summary>
				<p>We cannot transport hazardous materials (paint, chemicals, propane), perishable food, plants, or pets. We're happy to move everything else!</p>
			</details>
			<details class="service-faq-item">
				<summary>Do you move pianos and safes?</summary>
				<p>Yes! We specialize in moving heavy and delicate items. Piano and safe moves require a custom quote due to special equipment needs.</p>
			</details>
			<details class="service-faq-item">
				<summary>What's your cancellation policy?</summary>
				<p>We require 48-hour notice for cancellations. Cancellations with less notice may incur a fee. Rescheduling is free with 24-hour notice.</p>
			</details>
		</div>
	</section>

</div>

<?php get_template_part('partials/sidebar', 'services'); ?>

</div><!-- .layout--with-sidebar -->

<!-- CTA Band -->
<section class="service-cta-band-section">
	<div class="l-container">
		<div class="service-cta-band">
			<h2>Ready for Your Move?</h2>
			<p>Get your free estimate in minutes. No hidden fees, no surprises.</p>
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
