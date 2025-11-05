<?php
/**
 * Template Name: Residential Moving Service
 * Description: Complete residential moving service page with vignette hero
 *
 * @package Bird_Dog_Moving
 */

get_header();
?>

<main class="service-page service-page--residential" id="main-content">

	<!-- Hero Section: Vignette with Home Moving -->
	<section class="hero-v2 hero-residential" aria-labelledby="hero-title">
		<div class="hero-v2__background">
			<?php
			bd_picture([
				'src_base'      => get_stylesheet_directory_uri() . '/assets/optimized/hero/residential-hero', // ADJUST basename
				'fallback_ext'  => 'jpg',
				'alt'           => 'Bird Dog Moving large capacity truck for residential moves',
				'width'         => 1536,
				'height'        => 864,
				'class'         => 'hero__media',
				'sizes'         => '100vw',
				'loading'       => 'eager',
				'decoding'      => 'async',
				'fetchpriority' => 'high',
			]);
			?>
			<div class="hero-v2__overlay"></div>
		</div>

		<div class="l-container hero-v2__container">
			<div class="hero-v2__content">
				<div class="hero-v2__badge">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
						<polyline points="9 22 9 12 15 12 15 22"></polyline>
					</svg>
					Residential Moving • Oklahoma City
				</div>

				<h1 id="hero-title" class="hero-v2__title">
					Professional <span class="hero-v2__title-accent">Home Moving</span> Services
				</h1>

				<p class="hero-v2__lead">
					From studio apartments to 5-bedroom homes, we handle every residential move with care and professionalism. Your trusted Oklahoma City movers.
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
						<strong>Studio-5BR</strong>
						<span>All Home Sizes</span>
					</div>
					<div class="trust-stat">
						<strong>Full Service</strong>
						<span>Pack to Unpack</span>
					</div>
					<div class="trust-stat">
						<strong>Licensed</strong>
						<span>Fully Insured</span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Features Section -->
	<section class="service-features">
		<div class="l-container">
			<header class="section-header">
				<h2>What's Included in Your Residential Move</h2>
				<p class="section-lead">Complete moving services tailored to your home</p>
			</header>

			<div class="features-grid">
				<div class="feature-card">
					<div class="feature-card__icon">
						<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
						</svg>
					</div>
					<h3>Professional Packing</h3>
					<p>Full or partial packing services with quality materials. We handle everything from dishes to clothing with expert care.</p>
				</div>

				<div class="feature-card">
					<div class="feature-card__icon">
						<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<rect x="3" y="3" width="7" height="7"></rect>
							<rect x="14" y="3" width="7" height="7"></rect>
							<rect x="14" y="14" width="7" height="7"></rect>
							<rect x="3" y="14" width="7" height="7"></rect>
						</svg>
					</div>
					<h3>Furniture Protection</h3>
					<p>Blankets, wrap, and padding for all furniture. Disassembly and reassembly of beds, tables, and more included.</p>
				</div>

				<div class="feature-card">
					<div class="feature-card__icon">
						<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M18 18.5a1.5 1.5 0 0 1-1.5-1.5 1.5 1.5 0 0 1 1.5-1.5 1.5 1.5 0 0 1 1.5 1.5 1.5 1.5 0 0 1-1.5 1.5m1.5-9 1.96 2.5H17V9.5m-11 9A1.5 1.5 0 0 1 4.5 17 1.5 1.5 0 0 1 6 15.5 1.5 1.5 0 0 1 7.5 17 1.5 1.5 0 0 1 6 18.5M20 8h-3V4H3c-1.11 0-2 .89-2 2v11h2a3 3 0 0 0 3 3 3 3 0 0 0 3-3h6a3 3 0 0 0 3 3 3 3 0 0 0 3-3h2v-5l-3-4z" fill="currentColor"/>
						</svg>
					</div>
					<h3>Fleet of Trucks</h3>
					<p>From cargo vans to 26-foot trucks, we have the right vehicle for any size home move.</p>
				</div>

				<div class="feature-card">
					<div class="feature-card__icon">
						<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
						</svg>
					</div>
					<h3>Fully Insured</h3>
					<p>Complete insurance coverage for your belongings throughout the entire move. Licensed and bonded.</p>
				</div>

				<div class="feature-card">
					<div class="feature-card__icon">
						<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<circle cx="12" cy="12" r="10"></circle>
							<polyline points="12 6 12 12 16 14"></polyline>
						</svg>
					</div>
					<h3>Flexible Scheduling</h3>
					<p>Evenings and weekends available. We work around your schedule to minimize disruption.</p>
				</div>

				<div class="feature-card">
					<div class="feature-card__icon">
						<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
							<circle cx="12" cy="10" r="3"></circle>
						</svg>
					</div>
					<h3>Local Expertise</h3>
					<p>We know OKC neighborhoods inside and out. From Nichols Hills to Moore, we navigate efficiently.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- Process Section -->
	<section class="service-process">
		<div class="l-container">
			<header class="section-header">
				<h2>How Your Residential Move Works</h2>
				<p class="section-lead">Simple, stress-free process from start to finish</p>
			</header>

			<div class="process-timeline">
				<div class="process-step">
					<div class="process-step__number">1</div>
					<div class="process-step__content">
						<h3>Free Estimate</h3>
						<p>Contact us for a no-obligation estimate. We'll ask about your home size, belongings, and any special requirements to provide accurate pricing.</p>
					</div>
				</div>

				<div class="process-step">
					<div class="process-step__number">2</div>
					<div class="process-step__content">
						<h3>Schedule Your Move</h3>
						<p>Choose a date and time that works for you. We'll confirm your crew, provide pre-move tips, and answer any questions.</p>
					</div>
				</div>

				<div class="process-step">
					<div class="process-step__number">3</div>
					<div class="process-step__content">
						<h3>Pack & Load</h3>
						<p>Our team arrives on time with all equipment. We protect your furniture, carefully pack remaining items, and load everything securely.</p>
					</div>
				</div>

				<div class="process-step">
					<div class="process-step__number">4</div>
					<div class="process-step__content">
						<h3>Safe Transport</h3>
						<p>We drive carefully to your new home, treating your belongings as if they were our own. GPS tracking available for peace of mind.</p>
					</div>
				</div>

				<div class="process-step">
					<div class="process-step__number">5</div>
					<div class="process-step__content">
						<h3>Unload & Setup</h3>
						<p>We unload everything at your new location, place items where you want them, and reassemble furniture. You're moved in and ready to settle.</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Pricing Section -->
	<section class="service-pricing">
		<div class="l-container">
			<header class="section-header">
				<h2>Transparent Residential Moving Pricing</h2>
				<p class="section-lead">No hidden fees, no surprises</p>
			</header>

			<div class="pricing-grid">
				<div class="pricing-card">
					<div class="pricing-card__header">
						<h3>Studio / 1BR</h3>
						<div class="pricing-card__price">
							<span class="amount">$120/hr</span>
							<span class="unit">2 movers + truck</span>
						</div>
					</div>
					<ul class="pricing-card__features">
						<li>2-3 hour minimum</li>
						<li>Basic furniture protection</li>
						<li>Local moves only</li>
						<li>Standard equipment</li>
					</ul>
					<a href="/contact/#estimate" class="c-button c-button--outline">Get Estimate</a>
				</div>

				<div class="pricing-card pricing-card--featured">
					<span class="pricing-card__badge">Most Popular</span>
					<div class="pricing-card__header">
						<h3>2-3BR Home</h3>
						<div class="pricing-card__price">
							<span class="amount">$150/hr</span>
							<span class="unit">3 movers + truck</span>
						</div>
					</div>
					<ul class="pricing-card__features">
						<li>4-6 hour typical duration</li>
						<li>Full furniture protection</li>
						<li>Packing materials included</li>
						<li>Assembly/disassembly</li>
					</ul>
					<a href="/contact/#estimate" class="c-button c-button--primary">Get Estimate</a>
				</div>

				<div class="pricing-card">
					<div class="pricing-card__header">
						<h3>4BR+ Home</h3>
						<div class="pricing-card__price">
							<span class="amount">Custom</span>
							<span class="unit">Quote required</span>
						</div>
					</div>
					<ul class="pricing-card__features">
						<li>4+ movers + truck(s)</li>
						<li>Full-day service</li>
						<li>Complete packing available</li>
						<li>Storage options</li>
					</ul>
					<a href="/contact/#estimate" class="c-button c-button--outline">Get Estimate</a>
				</div>
			</div>

			<p class="pricing-note">
				*Prices are estimates. Final cost depends on distance, access, and amount of belongings.
				<a href="/contact/#estimate">Get your free custom estimate</a>
			</p>
		</div>
	</section>

	<!-- FAQ Section -->
	<section class="service-faq">
		<div class="l-container">
			<header class="section-header">
				<h2>Residential Moving FAQs</h2>
			</header>

			<div class="faq-list">
				<details class="faq-item">
					<summary>How far in advance should I book my residential move?</summary>
					<p>We recommend booking 2-4 weeks in advance, especially during peak season (May-September). However, we often accommodate last-minute moves within 48 hours based on availability.</p>
				</details>

				<details class="faq-item">
					<summary>Do you provide packing materials?</summary>
					<p>Yes! We offer boxes, tape, bubble wrap, and packing paper. You can purchase materials separately or include full packing service in your quote for maximum convenience.</p>
				</details>

				<details class="faq-item">
					<summary>How long does a typical home move take?</summary>
					<p>Studio/1BR: 2-4 hours. 2-3BR: 4-7 hours. 4BR+: 7-12 hours. Actual time depends on the amount of belongings, distance, stairs, and access at both locations.</p>
				</details>

				<details class="faq-item">
					<summary>What items won't you move?</summary>
					<p>We cannot transport hazardous materials (paint, chemicals, propane), perishable food, plants, or pets. For safety and legal reasons, we also can't move firearms or ammunition.</p>
				</details>

				<details class="faq-item">
					<summary>Do you disassemble and reassemble furniture?</summary>
					<p>Yes! Beds, tables, desks, and other furniture requiring disassembly are included at no extra charge. We bring all necessary tools and hardware.</p>
				</details>

				<details class="faq-item">
					<summary>What's your cancellation policy?</summary>
					<p>We require 48-hour notice for cancellations to avoid fees. Rescheduling is free with 24-hour notice. We understand plans change and work with you when possible.</p>
				</details>
			</div>
		</div>
	</section>

	<!-- CTA Section -->
	<section class="service-cta">
		<div class="l-container">
			<div class="cta-box">
				<h2>Ready to Move? Let's Get Started</h2>
				<p>Get your free estimate in minutes. No hidden fees, no pressure—just honest pricing and professional service.</p>
				<div class="cta-actions">
					<a href="/contact/#estimate" class="c-button c-button--accent c-button--large">
						Get Free Estimate
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<line x1="5" y1="12" x2="19" y2="12"></line>
							<polyline points="12 5 19 12 12 19"></polyline>
						</svg>
					</a>
					<a href="tel:+14055354554" class="c-button c-button--ghost-light c-button--large">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
						</svg>
						Call (405) 535-4554
					</a>
				</div>
			</div>
		</div>
	</section>

</main>

<?php get_footer(); ?>
