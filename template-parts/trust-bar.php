<?php
/**
 * Trust bar partial shared across layouts.
 *
 * @package gp-child-swiftrooter
 */

$items = $args['items'] ?? array(
	array(
		'label' => 'BBB Accredited',
		'text'  => 'Licensed & insured crews',
	),
	array(
		'label' => '4.9★ Google Rating',
		'text'  => '500+ Oklahoma reviews',
	),
	array(
		'label' => 'Same-Week Scheduling',
		'text'  => 'Responsive local coordinators',
	),
);
?>

<section class="svc-trust" aria-label="<?php esc_attr_e( 'Bird Dog trust indicators', 'gp-child-swiftrooter' ); ?>">
	<div class="l-container">
		<ul class="svc-trust__list" role="list">
			<?php foreach ( $items as $item ) : ?>
				<li class="svc-trust__item">
					<strong><?php echo esc_html( $item['label'] ); ?></strong>
					<span><?php echo esc_html( $item['text'] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
