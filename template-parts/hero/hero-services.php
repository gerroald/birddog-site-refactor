<?php
/**
 * Shared Services Hero (dark band with chips/cards)
 *
 * Usage:
 * get_template_part(
 *   'template-parts/hero/hero-services',
 *   null,
 *   [
 *     'title' => 'Residential Movers OKC',
 *     'kicker' => 'Local, licensed & insured—...',
 *     'primary_cta' => ['label' => 'Get Free Quote', 'url' => '/#quote'],
 *     'secondary_cta' => ['label' => 'Talk to a Coordinator', 'url' => '/contact/'],
 *     'chips' => ['Licensed & Insured', ...],
 *     'cards' => [
 *        ['label' => '4.9★', 'text' => '500+ local reviews'],
 *        ['label' => 'Same-Week', 'text' => 'openings available', 'accent' => true],
 *     ],
 *   ]
 * );
 *
 * @package Bird_Dog_Moving
 */

if (!defined('ABSPATH')) {
	exit;
}

$defaults = [
	'title'         => get_the_title(),
	'kicker'        => '',
	'eyebrow'       => '',
	'primary_cta'   => [
		'label' => __('Get Free Quote', 'gp-child-swiftrooter'),
		'url'   => '/contact/#estimate',
	],
	'secondary_cta' => [
		'label' => __('Talk to a Coordinator', 'gp-child-swiftrooter'),
		'url'   => '/contact/',
	],
	'chips'         => ['Licensed & Insured', 'Local Crews', 'Transparent Pricing'],
	'cards'         => [
		['label' => '4.9★', 'text' => '500+ local reviews', 'highlight' => true],
		['label' => 'Same-Week', 'text' => 'openings available', 'accent' => true, 'highlight' => true],
	],
	'panel_content' => '',
	'id'            => '',
];

$data = wp_parse_args($args ?? [], $defaults);
$hero_id = $data['id'] ?: 'svcs-hero-title-' . wp_unique_id();
$chips = array_filter((array) $data['chips'], 'strlen');
$cards = array_filter((array) $data['cards'], function ($card) {
	return !empty($card['label']) || !empty($card['text']);
});
$primary_cta = $data['primary_cta'];
$secondary_cta = $data['secondary_cta'];
$panel_content = $data['panel_content'];
?>

<section class="svcs__hero hero-services" aria-labelledby="<?php echo esc_attr($hero_id); ?>">
	<div class="svcs__hero-inner">
		<div class="svcs__hero-copy">
			<?php if (!empty($data['eyebrow'])): ?>
				<p class="svcs__eyebrow"><?php echo esc_html($data['eyebrow']); ?></p>
			<?php endif; ?>

			<?php if (!empty($data['title'])): ?>
				<h1 id="<?php echo esc_attr($hero_id); ?>" class="svcs__title">
					<?php echo wp_kses_post($data['title']); ?>
				</h1>
			<?php endif; ?>

			<?php if (!empty($data['kicker'])): ?>
				<p class="svcs__kicker"><?php echo esc_html($data['kicker']); ?></p>
			<?php endif; ?>

			<div class="svcs__hero-ctas">
				<?php if (!empty($primary_cta['label']) && !empty($primary_cta['url'])): ?>
					<a class="bd-btn bd-btn--accent" href="<?php echo esc_url($primary_cta['url']); ?>">
						<?php echo esc_html($primary_cta['label']); ?>
					</a>
				<?php endif; ?>

				<?php if (!empty($secondary_cta['label']) && !empty($secondary_cta['url'])): ?>
					<a class="bd-btn bd-btn--secondary" href="<?php echo esc_url($secondary_cta['url']); ?>">
						<?php echo esc_html($secondary_cta['label']); ?>
					</a>
				<?php endif; ?>
			</div>

			<?php if ($chips): ?>
				<ul class="svcs__chips" role="list">
					<?php foreach ($chips as $chip): ?>
						<li><?php echo esc_html($chip); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<?php if (!empty($panel_content)): ?>
			<div class="svcs__hero-art">
				<?php echo $panel_content; ?>
			</div>
		<?php elseif ($cards): ?>
			<div class="svcs__hero-art" aria-hidden="true">
			<?php foreach ($cards as $card): ?>
			<div class="svcs__hero-card<?php echo !empty($card['accent']) ? ' svcs__hero-card--accent' : ''; ?>">
				<?php if (!empty($card['label'])): ?>
					<?php
						$label_html = esc_html( $card['label'] );
						if ( ! empty( $card['highlight'] ) ) {
							$label_html = '<span class="hero-v3__highlight">' . $label_html . '</span>';
						}
					?>
					<strong><?php echo wp_kses_post( $label_html ); ?></strong>
				<?php endif; ?>
						<?php if (!empty($card['text'])): ?>
							<span><?php echo esc_html($card['text']); ?></span>
						<?php endif; ?>
					</div>
					<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
