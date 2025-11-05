<?php
/**
 * Template Name: Commercial Moving Service
 * Description: Complete commercial/office moving service page with vignette hero
 *
 * @package Bird_Dog_Moving
 */

get_header();
?>

<main class="service-page service-page--commercial" id="main-content">

	<!-- Hero Section: Vignette with Office Move -->
	<section class="hero-v2 hero-commercial" aria-labelledby="hero-title">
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
				     alt="Professional office building aerial view"
				     width="1536" height="864"
				     loading="eager" fetchpriority="high">
			</picture>
			<div class="hero-v2__overlay"></div>
		</div>

		<div class="l-container hero-v2__container">
			<div class="hero-v2__content">
				<div class="hero-v2__badge">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
						<line x1="3" y1="9" x2="21" y2="9"></line>
						<line x1="9" y1="21" x2="9" y2="9"></line>
					</svg>
					Commercial Moving • Oklahoma City
				</div>

				<h1 id="hero-title" class="hero-v2__title">
					Professional <span class="hero-v2__title-accent">Office Relocations</span>
				</h1>

				<p class="hero-v2__lead">
					Minimize downtime and maximize efficiency with our commercial moving services. From small offices to entire corporate headquarters—we've got you covered.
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
						<strong>After Hours</strong>
						<span>Weekend Moves</span>
					</div>
					<div class="trust-stat">
						<strong>IT Safe</strong>
						<span>Equipment Care</span>
					</div>
					<div class="trust-stat">
						<strong>Minimal</strong>
						<span>Downtime</span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Features Section -->
	<section class="service-features">
		<div class="l-container">
			<header class="section-header">
				<h2>Commercial Moving Services That Keep Your Business Running</h2>
				<p class="section-lead">Minimize downtime, maximize efficiency</p>
			</header>

			<div class="features-grid">
				<div class="feature-card">
					<div class="feature-card__icon">
						<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<circle cx="12" cy="12" r="10"></circle>
							<path d="M12 6v6l4 2"></path>
						</svg>
					</div>
					<h3>After-Hours Service</h3>
					<p>Move on weekends or overnight to avoid disrupting business operations. We work around your schedule.</p>
				</div>

				<div class="feature-card">
					<div class="feature-card__icon">
						<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
							<line x1="8" y1="21" x2="16" y2="21"></line>
							<line x1="12" y1="17" x2="12" y2="21"></line>
						</svg>
					</div>
					<h3>IT Equipment Care</h3>
					<p>Specialized handling for servers, computers, and sensitive technology. Cable management and reconnection included.</p>
				</div>

				<div class="feature-card">
					<div class="feature-card__icon">
						<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
							<polyline points="14 2 14 8 20 8"></polyline>
							<line x1="16" y1="13" x2="8" y2="13"></line>
							<line x1="16" y1="17" x2="8" y2="17"></line>
							<polyline points="10 9 9 9 8 9"></polyline>
						</svg>
					</div>
					<h3>Detailed Planning</h3>
					<p>Pre-move consultation, floor plan mapping, and labeling system ensure everything goes to the right place.</p>
				</div>

				<div class="feature-card">
					<div class="feature-card__icon">
						<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
						</svg>
					</div>
					<h3>Full Packing Services</h3>
					<p>Professional packing of files, supplies, and equipment. We label everything for easy unpacking and setup.</p>
				</div>

				<div class="feature-card">
					<div class="feature-card__icon">
						<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
							<path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
						</svg>
					</div>
					<h3>Secure & Insured</h3>
					<p>Full insurance coverage and background-checked movers. Your confidential materials stay protected.</p>
				</div>

				<div class="feature-card">
					<div class="feature-card__icon">
						<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
							<polyline points="9 22 9 12 15 12 15 22"></polyline>
						</svg>
					</div>
					<h3>Furniture Assembly</h3>
					<p>Disassembly and reassembly of modular furniture, cubicles, and conference tables. Setup at new location included.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- Process Section -->
	<section class="service-process">
		<div class="l-container">
			<header class="section-header">
				<h2>Your Commercial Move Process</h2>
				<p class="section-lead">Strategic planning for seamless relocation</p>
			</header>

			<div class="process-timeline">
				<div class="process-step">
					<div class="process-step__number">1</div>
					<div class="process-step__content">
						<h3>Site Survey & Planning</h3>
						<p>We visit both locations to assess furniture, equipment, and access. Create detailed floor plans and moving strategy to minimize downtime.</p>
					</div>
				</div>

				<div class="process-step">
					<div class="process-step__number">2</div>
					<div class="process-step__content">
						<h3>Custom Quote & Timeline</h3>
						<p>Receive detailed proposal with pricing, crew size, and timeline. We coordinate with your IT team and building management.</p>
					</div>
				</div>

				<div class="process-step">
					<div class="process-step__number">3</div>
					<div class="process-step__content">
						<h3>Pre-Move Organization</h3>
						<p>We provide labels, boxes, and packing materials. Optional pre-packing services available to prepare for move day.</p>
					</div>
				</div>

				<div class="process-step">
					<div class="process-step__number">4</div>
					<div class="process-step__content">
						<h3>Move Day Execution</h3>
						<p>Professional crew arrives at scheduled time. We systematically pack, load, and transport using your approved floor plan.</p>
					</div>
				</div>

				<div class="process-step">
					<div class="process-step__number">5</div>
					<div class="process-step__content">
						<h3>Setup & Final Walkthrough</h3>
						<p>Furniture placed per floor plan, IT equipment reconnected, and final walkthrough to ensure everything is ready for business.</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Industries Section -->
	<section class="service-industries">
		<div class="l-container">
			<header class="section-header">
				<h2>Industries We Serve</h2>
				<p class="section-lead">Specialized experience across Oklahoma City businesses</p>
			</header>

			<div class="industries-grid">
				<div class="industry-card">
					<h3>Law Firms</h3>
					<p>Confidential document handling, file organization, and library moving expertise.</p>
				</div>

				<div class="industry-card">
					<h3>Medical Offices</h3>
					<p>Careful equipment handling, patient file security, and regulatory compliance.</p>
				</div>

				<div class="industry-card">
					<h3>Tech Companies</h3>
					<p>Server room relocation, workstation setup, and cable management services.</p>
				</div>

				<div class="industry-card">
					<h3>Financial Services</h3>
					<p>Secure document transport, safe moving, and confidential material protection.</p>
				</div>

				<div class="industry-card">
					<h3>Retail Spaces</h3>
					<p>Inventory management, fixture moving, and minimal business interruption.</p>
				</div>

				<div class="industry-card">
					<h3>Nonprofits</h3>
					<p>Budget-conscious solutions without compromising quality or efficiency.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- FAQ Section -->
	<section class="service-faq">
		<div class="l-container">
			<header class="section-header">
				<h2>Commercial Moving FAQs</h2>
			</header>

			<div class="faq-list">
				<details class="faq-item">
					<summary>How much notice do you need for a commercial move?</summary>
					<p>We recommend 4-8 weeks for larger offices to allow proper planning. However, we can often accommodate urgent moves within 1-2 weeks based on availability and office size.</p>
				</details>

				<details class="faq-item">
					<summary>Can you move us after hours or on weekends?</summary>
					<p>Yes! Most commercial moves happen evenings, overnight, or weekends to minimize business disruption. We're flexible and work around your operational schedule.</p>
				</details>

				<details class="faq-item">
					<summary>Do you handle IT equipment and servers?</summary>
					<p>Absolutely. We specialize in moving servers, workstations, and sensitive technology. We can coordinate with your IT team for disconnection/reconnection or handle basic setup ourselves.</p>
				</details>

				<details class="faq-item">
					<summary>How do you minimize downtime during the move?</summary>
					<p>Strategic planning is key. We create detailed floor plans, pre-label everything, and work systematically. Most offices are operational within 24-48 hours of the move.</p>
				</details>

				<details class="faq-item">
					<summary>What's included in your commercial moving quote?</summary>
					<p>Our quotes include labor, trucks, equipment, basic furniture disassembly/assembly, and insurance. Optional services like packing, IT setup, and storage are quoted separately.</p>
				</details>

				<details class="faq-item">
					<summary>Do you provide storage if needed?</summary>
					<p>Yes! We offer short-term and long-term storage solutions for furniture, files, and equipment during transitions or renovations.</p>
				</details>
			</div>
		</div>
	</section>

	<!-- CTA Section -->
	<section class="service-cta">
		<div class="l-container">
			<div class="cta-box">
				<h2>Ready to Plan Your Office Move?</h2>
				<p>Let's discuss your needs and create a custom moving plan that minimizes disruption and maximizes efficiency.</p>
				<div class="cta-actions">
					<a href="/contact/#estimate" class="c-button c-button--accent c-button--large">
						Get Free Consultation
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
