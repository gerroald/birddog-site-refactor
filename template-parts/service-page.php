<?php
/**
 * Shared service page layout.
 *
 * Expects a `$content` array defining hero, benefits, details, etc.
 *
 * @package gp-child-swiftrooter
 */

if ( ! isset( $content ) || ! is_array( $content ) ) {
	return;
}

$hero                 = $content['hero'] ?? array();
$hero_form            = $hero['form'] ?? array();
$benefits_heading     = $content['benefits_heading'] ?? '';
$benefits_lead        = $content['benefits_lead'] ?? '';
$benefits             = $content['benefits'] ?? array();
$service_heading      = $content['service_details_heading'] ?? '';
$service_lead         = $content['service_details_lead'] ?? '';
$service_details      = $content['service_details'] ?? array();
$tools_heading        = $content['tools_heading'] ?? '';
$tools_lead           = $content['tools_lead'] ?? '';
$tools                = $content['tools'] ?? array();
$process_heading      = $content['process_heading'] ?? '';
$process_lead         = $content['process_lead'] ?? '';
$process              = $content['process'] ?? array();
$authority_heading    = $content['authority_heading'] ?? '';
$authority_lead       = $content['authority_lead'] ?? '';
$authority_sections   = $content['authority_sections'] ?? array();
$testimonials_badge   = $content['testimonials_badge'] ?? '4.9 / 5 • 500+ Verified Reviews';
$testimonials_heading = $content['testimonials_heading'] ?? '';
$testimonials_lead    = $content['testimonials_lead'] ?? '';
$testimonials         = $content['testimonials'] ?? array();
$faqs_heading         = $content['faqs_heading'] ?? '';
$faqs_lead            = $content['faqs_lead'] ?? '';
$faqs                 = $content['faqs'] ?? array();
$final_heading        = $content['final_heading'] ?? '';
$final_lead           = $content['final_lead'] ?? '';

$trust_items = $content['trust'] ?? array(
	array(
		'label' => 'BBB A+',
		'text'  => 'Accredited & insured crews',
	),
	array(
		'label' => '4.9★',
		'text'  => '500+ Google reviews',
	),
	array(
		'label' => 'Locally Owned',
		'text'  => 'Serving OKC metro since 2015',
	),
);

?>

<main class="svc use-tokens" id="main-content">

	<section class="svc-hero" aria-labelledby="svc-hero-title" data-qa="hero">
		<div class="svc-hero__background">
			<?php
			if ( ! empty( $hero['image']['src_base'] ) && function_exists( 'bd_picture' ) ) {
				bd_picture(
					array(
						'src_base'      => $hero['image']['src_base'],
						'fallback_ext'  => 'png',
						'alt'           => $hero['image']['alt'] ?? '',
						'width'         => 1536,
						'height'        => 864,
						'class'         => 'svc-hero__img',
						'sizes'         => '100vw',
						'loading'       => 'eager',
						'decoding'      => 'async',
						'fetchpriority' => 'high',
					)
				);
			}
			?>
			<div class="svc-hero__overlay" aria-hidden="true"></div>
		</div>

		<div class="svc-hero__inner">
			<div class="svc-hero__copy">
				<?php if ( ! empty( $hero['eyebrow'] ) ) : ?>
					<p class="svc-hero__eyebrow"><?php echo esc_html( $hero['eyebrow'] ); ?></p>
				<?php endif; ?>

				<?php if ( ! empty( $hero['title'] ) ) : ?>
					<h1 id="svc-hero-title" class="svc-hero__title">
						<?php echo esc_html( $hero['title'] ); ?>
					</h1>
				<?php endif; ?>

				<?php if ( ! empty( $hero['lead'] ) ) : ?>
					<p class="svc-hero__lead"><?php echo esc_html( $hero['lead'] ); ?></p>
				<?php endif; ?>

				<div class="svc-hero__actions">
					<?php if ( ! empty( $hero['primary_cta'] ) ) : ?>
						<a class="svc-btn svc-btn--accent" href="<?php echo esc_url( $hero['primary_cta']['url'] ); ?>" data-qa="primary-cta"><?php echo esc_html( $hero['primary_cta']['label'] ); ?></a>
					<?php endif; ?>
					<?php if ( ! empty( $hero['secondary_cta'] ) ) : ?>
						<a class="svc-btn svc-btn--ghost" href="<?php echo esc_url( $hero['secondary_cta']['url'] ); ?>" data-qa="secondary-cta"><?php echo esc_html( $hero['secondary_cta']['label'] ); ?></a>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $hero['chips'] ) ) : ?>
					<ul class="svc-hero__chips" role="list">
						<?php foreach ( $hero['chips'] as $chip ) : ?>
							<li><?php echo esc_html( $chip ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $hero_form ) && ! empty( $hero_form['shortcode'] ) ) : ?>
				<aside class="svc-hero__aside">
					<div class="svc-hero__card">
						<?php if ( ! empty( $hero_form['title'] ) ) : ?>
							<h2 class="svc-hero__card-title"><?php echo esc_html( $hero_form['title'] ); ?></h2>
						<?php endif; ?>
						<?php if ( ! empty( $hero_form['lead'] ) ) : ?>
							<p class="svc-hero__card-lead"><?php echo esc_html( $hero_form['lead'] ); ?></p>
						<?php endif; ?>
						<div class="svc-hero__form">
							<?php
							// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							echo do_shortcode( $hero_form['shortcode'] );
							?>
						</div>
						<?php if ( ! empty( $hero_form['footnote'] ) ) : ?>
							<p class="svc-hero__card-footnote"><?php echo esc_html( $hero_form['footnote'] ); ?></p>
						<?php endif; ?>
					</div>
				</aside>
			<?php endif; ?>
		</div>
	</section>

	<section class="svc-trust" aria-label="<?php esc_attr_e( 'Bird Dog trust indicators', 'gp-child-swiftrooter' ); ?>">
		<div class="l-container">
			<ul class="svc-trust__list" role="list">
				<?php foreach ( $trust_items as $item ) : ?>
					<li class="svc-trust__item">
						<strong><?php echo esc_html( $item['label'] ); ?></strong>
						<span><?php echo esc_html( $item['text'] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="svc-why" aria-labelledby="svc-benefits-title">
		<div class="l-container">
			<div class="svc-section__intro">
				<h2 id="svc-benefits-title"><?php echo esc_html( $benefits_heading ); ?></h2>
				<p><?php echo esc_html( $benefits_lead ); ?></p>
			</div>
			<div class="svc-why__grid">
				<?php foreach ( $benefits as $benefit ) : ?>
					<article class="svc-why__card">
						<h3><?php echo esc_html( $benefit['title'] ); ?></h3>
						<p><?php echo esc_html( $benefit['desc'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="svc-services" aria-labelledby="svc-details-title">
		<div class="l-container">
			<div class="svc-section__intro">
				<h2 id="svc-details-title"><?php echo esc_html( $service_heading ); ?></h2>
				<p><?php echo esc_html( $service_lead ); ?></p>
			</div>
			<div class="svc-services__grid">
				<?php foreach ( $service_details as $detail ) : ?>
					<article class="svc-services__card">
						<h3><?php echo esc_html( $detail['title'] ); ?></h3>
						<ul>
							<?php foreach ( $detail['points'] as $point ) : ?>
								<li><?php echo esc_html( $point ); ?></li>
							<?php endforeach; ?>
						</ul>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="svc-tools" aria-labelledby="svc-tools-title">
		<div class="l-container">
			<div class="svc-section__intro">
				<h2 id="svc-tools-title"><?php echo esc_html( $tools_heading ); ?></h2>
				<p><?php echo esc_html( $tools_lead ); ?></p>
			</div>
			<div class="svc-tools__grid">
				<?php foreach ( $tools as $tool ) : ?>
					<article class="svc-tools__card">
						<div class="svc-tools__body">
							<h3><?php echo esc_html( $tool['title'] ); ?></h3>
							<p><?php echo esc_html( $tool['desc'] ); ?></p>
							<?php if ( ! empty( $tool['content'] ) ) : ?>
								<div class="svc-tools__embed">
									<?php
									// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									echo $tool['content'];
									?>
								</div>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $tool['cta']['label'] ) && ! empty( $tool['cta']['url'] ) ) : ?>
							<a class="svc-tools__cta" href="<?php echo esc_url( $tool['cta']['url'] ); ?>">
								<?php echo esc_html( $tool['cta']['label'] ); ?>
								<span aria-hidden="true">→</span>
							</a>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="svc-process" aria-labelledby="svc-process-title">
		<div class="l-container">
			<div class="svc-section__intro">
				<h2 id="svc-process-title"><?php echo esc_html( $process_heading ); ?></h2>
				<p><?php echo esc_html( $process_lead ); ?></p>
			</div>
			<div class="svc-process__grid">
				<?php foreach ( $process as $item ) : ?>
					<article class="svc-process__card">
						<span class="svc-process__step"><?php echo esc_html( $item['step'] ); ?></span>
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
						<p><?php echo esc_html( $item['desc'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="svc-authority" aria-labelledby="svc-authority-title">
		<div class="l-container">
			<div class="svc-section__intro">
				<h2 id="svc-authority-title"><?php echo esc_html( $authority_heading ); ?></h2>
				<p><?php echo esc_html( $authority_lead ); ?></p>
			</div>
			<div class="svc-authority__list">
				<?php foreach ( $authority_sections as $index => $section ) : ?>
					<article class="svc-authority__item <?php echo 0 === $index % 2 ? 'is-media-left' : ''; ?>">
						<div class="svc-authority__content">
							<h3><?php echo esc_html( $section['heading'] ); ?></h3>
							<p><?php echo esc_html( $section['body'] ); ?></p>
						</div>
						<div class="svc-authority__media" aria-hidden="true"></div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="svc-testimonials" aria-labelledby="svc-testimonials-title">
		<div class="l-container">
			<div class="svc-section__intro">
				<h2 id="svc-testimonials-title"><?php echo esc_html( $testimonials_heading ); ?></h2>
				<p><?php echo esc_html( $testimonials_lead ); ?></p>
			</div>
			<div class="svc-testimonials__badge"><?php echo esc_html( $testimonials_badge ); ?></div>
			<div class="svc-testimonials__grid">
				<?php foreach ( $testimonials as $testimonial ) : ?>
					<blockquote class="svc-testimonial">
						<p><?php echo esc_html( $testimonial['quote'] ); ?></p>
						<cite><?php echo esc_html( $testimonial['author'] ); ?></cite>
					</blockquote>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="svc-faq" aria-labelledby="svc-faq-title">
		<div class="l-container">
			<div class="svc-section__intro">
				<h2 id="svc-faq-title"><?php echo esc_html( $faqs_heading ); ?></h2>
				<p><?php echo esc_html( $faqs_lead ); ?></p>
			</div>
			<div class="svc-faq__list">
				<?php foreach ( $faqs as $index => $faq ) : ?>
					<details class="svc-faq__item" <?php echo 0 === $index ? 'open' : ''; ?>>
						<summary><?php echo esc_html( $faq['q'] ); ?></summary>
						<p><?php echo esc_html( $faq['a'] ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="svc-final" aria-labelledby="svc-final-title">
		<div class="l-container">
			<div class="svc-final__inner">
				<h2 id="svc-final-title"><?php echo esc_html( $final_heading ); ?></h2>
				<p><?php echo esc_html( $final_lead ); ?></p>
				<div class="svc-final__actions">
					<?php if ( ! empty( $hero['primary_cta'] ) ) : ?>
						<a class="svc-btn svc-btn--accent" href="<?php echo esc_url( $hero['primary_cta']['url'] ); ?>"><?php echo esc_html( $hero['primary_cta']['label'] ); ?></a>
					<?php endif; ?>
					<?php if ( ! empty( $hero['secondary_cta'] ) ) : ?>
						<a class="svc-btn svc-btn--ghost" href="<?php echo esc_url( $hero['secondary_cta']['url'] ); ?>"><?php echo esc_html( $hero['secondary_cta']['label'] ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

</main>

