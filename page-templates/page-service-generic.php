<?php
/*
Template Name: Service — Generic (Parametric)
Description: Shared service page using existing components. Consumes service data blueprints and renders the standard conversion-first layout.
*/

get_header();

$page       = get_post();
$page_slug  = $page ? $page->post_name : '';
$brand      = get_bloginfo( 'name' );
$phone_raw  = get_option( 'birddog_phone', '(405) 535-4554' );
$phone_href = preg_replace( '/[^\d]/', '', $phone_raw );
$variant_qv = get_query_var( 'bd_service_variant' );
$variant_bg = $GLOBALS['bd_service_variant'] ?? '';

if ( ! function_exists( 'bd_load_service_blueprint' ) ) {
	function bd_load_service_blueprint( $variant ) {
		static $cache = array();

		if ( empty( $variant ) ) {
			return null;
		}

		$slug = sanitize_title( $variant );

		if ( isset( $cache[ $slug ] ) ) {
			return $cache[ $slug ];
		}

		$file = get_stylesheet_directory() . '/services/data/' . $slug . '.php';
		if ( file_exists( $file ) ) {
			$cache[ $slug ] = require $file;
			return $cache[ $slug ];
		}

		return null;
	}
}

$variant_candidates = array_filter(
	array(
		$variant_qv,
		$variant_bg,
		$page_slug,
		'page-' . $page_slug,
	)
);

$service_data = null;
foreach ( $variant_candidates as $candidate ) {
	$service_data = bd_load_service_blueprint( $candidate );
	if ( $service_data ) {
		$active_variant = sanitize_title( $candidate );
		break;
	}
}

if ( ! isset( $active_variant ) ) {
	$service_data  = bd_load_service_blueprint( 'residential-moving' );
	$active_variant = 'residential-moving';
}

$content    = $service_data['content'] ?? array();
$faq_schema = $service_data['faq_schema'] ?? array();
$service_name = $service_data['name'] ?? ( $content['hero']['title'] ?? get_the_title() );

require get_stylesheet_directory() . '/template-parts/service-page.php';

$service_schema = array(
	'@context'    => 'https://schema.org',
	'@type'       => 'Service',
	'name'        => $service_name,
	'provider'    => array(
		'@type'     => 'MovingCompany',
		'name'      => $brand,
		'url'       => home_url( '/' ),
		'telephone' => $phone_raw,
	),
	'areaServed'  => array(
		'@type' => 'City',
		'name'  => 'Oklahoma City',
	),
	'url'         => get_permalink(),
);

$breadcrumb_schema = array(
	'@context'        => 'https://schema.org',
	'@type'           => 'BreadcrumbList',
	'itemListElement' => array(
		array(
			'@type'    => 'ListItem',
			'position' => 1,
			'name'     => 'Home',
			'item'     => home_url( '/' ),
		),
		array(
			'@type'    => 'ListItem',
			'position' => 2,
			'name'     => $service_name,
			'item'     => get_permalink(),
		),
	),
);

$local_business_schema = array(
	'@context' => 'https://schema.org',
	'@type'    => 'MovingCompany',
	'name'     => $brand,
	'url'      => home_url( '/' ),
	'telephone'=> $phone_raw,
	'areaServed' => array(
		'@type' => 'City',
		'name'  => 'Oklahoma City',
	),
);

$faq_schema_payload = array();
if ( ! empty( $faq_schema ) ) {
	$questions = array();
	foreach ( $faq_schema as $faq_item ) {
		if ( empty( $faq_item['q'] ) || empty( $faq_item['a'] ) ) {
			continue;
		}
		$questions[] = array(
			'@type' => 'Question',
			'name'  => wp_strip_all_tags( $faq_item['q'] ),
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => wp_strip_all_tags( $faq_item['a'] ),
			),
		);
	}
	if ( ! empty( $questions ) ) {
		$faq_schema_payload = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $questions,
		);
	}
}

$json_options = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT;
?>
<script type="application/ld+json">
<?php echo wp_json_encode( $service_schema, $json_options ); ?>
</script>
<script type="application/ld+json">
<?php echo wp_json_encode( $breadcrumb_schema, $json_options ); ?>
</script>
<script type="application/ld+json">
<?php echo wp_json_encode( $local_business_schema, $json_options ); ?>
</script>
<?php if ( ! empty( $faq_schema_payload ) ) : ?>
<script type="application/ld+json">
<?php echo wp_json_encode( $faq_schema_payload, $json_options ); ?>
</script>
<?php endif; ?>

<?php get_footer(); ?>
