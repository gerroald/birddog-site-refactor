<?php
/**
 * Template Name: (Posts) BirdDog Article Template
 * Template Post Type: post
 *
 * Enhanced editorial layout with reading progress, table of contents,
 * and right-rail share / CTA components.
 *
 * @package gp-child-swiftrooter
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'bd_article_estimated_read_time' ) ) {
	/**
	 * Rough estimated read time + total word count.
	 *
	 * @param string $content Post content.
	 * @return array{int,int}
	 */
	function bd_article_estimated_read_time( $content ) {
		$wpm   = (int) apply_filters( 'bd/article_wpm', 225 ); // average read speed.
		$wpm   = $wpm > 0 ? $wpm : 225;
		$text  = wp_strip_all_tags( $content );
		$words = str_word_count( $text );
		$mins  = max( 1, (int) ceil( $words / $wpm ) );
		return array( $mins, $words );
	}
}

if ( ! function_exists( 'bd_article_headings_map' ) ) {
	/**
	 * Inject IDs into headings and return table-of-contents data.
	 *
	 * @param string $content Post content (filtered).
	 * @return array{string,array<int,array{level:string,id:string,text:string}>}
	 */
	function bd_article_headings_map( $content ) {
		if ( ! class_exists( 'DOMDocument' ) ) {
			return array( $content, array() );
		}

		$document = new DOMDocument();
		$previous = libxml_use_internal_errors( true );

		// phpcs:ignore WordPress.WP.AlternativeFunctions.dom_document_load_html
		$document->loadHTML( '<?xml encoding="utf-8" ?>' . $content );
		libxml_clear_errors();
		libxml_use_internal_errors( $previous );

		$xpath = new DOMXPath( $document );
		$nodes = $xpath->query( '//h2 | //h3' );

		$items = array();
		$index = 0;

		if ( $nodes instanceof DOMNodeList ) {
			foreach ( $nodes as $node ) {
				if ( ! $node instanceof DOMElement ) {
					continue;
				}

				$level = strtolower( $node->nodeName );
				$text  = trim( $node->textContent );

				if ( '' === $text ) {
					continue;
				}

				$slug = sanitize_title( $text );
				$id   = $node->getAttribute( 'id' );

				if ( ! $id ) {
					$id = sprintf( 'sec-%1$s-%2$d', $slug, ++$index );
					$node->setAttribute( 'id', $id );
				}

				$items[] = array(
					'level' => $level,
					'id'    => $id,
					'text'  => $text,
				);
			}
		}

		$html = $document->saveHTML( $document->documentElement );
		if ( $html ) {
			$html = preg_replace( '~^.*?<body>(.*)</body>.*$~si', '$1', $html );
		}

		if ( ! is_string( $html ) || '' === $html ) {
			$html = $content;
		}

		return array( $html, $items, isset( $nodes ) ? $nodes->length : 0 );
	}
}

if ( ! function_exists( 'bd_article_inject_highlights' ) ) {
	/**
	 * Automatically add inline pull quotes and CTA blocks to content.
	 *
	 * @param string $content Processed HTML content.
	 * @param array  $args    Optional CTA configuration.
	 * @return string
	 */
	function bd_article_inject_highlights( $content, $args = array() ) {
		$defaults = array(
			'cta_heading' => __( 'Planning a move?', 'gp-child-swiftrooter' ),
			'cta_body'    => __( 'Get a personal estimate in under 30 minutes. No pressure—just accurate ranges from our move coordinators.', 'gp-child-swiftrooter' ),
			'cta_primary' => array(
				'label' => __( 'Get My Estimate', 'gp-child-swiftrooter' ),
				'url'   => home_url( '/contact/#estimate' ),
			),
			'cta_secondary' => array(
				'label' => __( 'Call (405) 535-4554', 'gp-child-swiftrooter' ),
				'url'   => 'tel:+14055354554',
			),
		);

		$args = wp_parse_args( $args, $defaults );

		if ( ! class_exists( 'DOMDocument' ) ) {
			return $content;
		}

		$document = new DOMDocument();
		$previous = libxml_use_internal_errors( true );

		// phpcs:ignore WordPress.WP.AlternativeFunctions.dom_document_load_html
		$document->loadHTML( '<?xml encoding="utf-8" ?>' . $content );
		libxml_clear_errors();
		libxml_use_internal_errors( $previous );

		$xpath         = new DOMXPath( $document );
		$paragraphs    = $xpath->query( '//p' );
		$cta_inserted  = false;
		$pull_inserted = 0;

		if ( $paragraphs instanceof DOMNodeList ) {
			foreach ( $paragraphs as $index => $paragraph ) {
				if ( ! $paragraph instanceof DOMElement ) {
					continue;
				}

				$text = trim( $paragraph->textContent );
				if ( '' === $text ) {
					continue;
				}

				$word_count = str_word_count( $text );

				if ( ! $cta_inserted && $index >= 1 ) {
					$fragment = sprintf(
						'<aside class="bd-inline-cta" aria-label="%1$s"><div class="bd-inline-cta__body"><h3>%1$s</h3><p>%2$s</p><div class="bd-inline-cta__actions"><a class="bd-btn bd-btn--primary" href="%3$s">%4$s</a><a class="bd-btn bd-btn--ghost" href="%5$s">%6$s</a></div></div></aside>',
						esc_html( $args['cta_heading'] ),
						esc_html( $args['cta_body'] ),
						esc_url( $args['cta_primary']['url'] ),
						esc_html( $args['cta_primary']['label'] ),
						esc_url( $args['cta_secondary']['url'] ),
						esc_html( $args['cta_secondary']['label'] )
					);

					$cta_node = $document->createDocumentFragment();
					$cta_node->appendXML( $fragment );

					if ( $paragraph->parentNode ) {
						$paragraph->parentNode->insertBefore( $cta_node, $paragraph->nextSibling );
					}

					$cta_inserted = true;
				}

				if ( $pull_inserted >= 2 ) {
					continue;
				}

				if ( $word_count >= 35 && ! $paragraph->hasAttribute( 'class' ) ) {
					$existing = $paragraph->getAttribute( 'class' );
					$paragraph->setAttribute( 'class', trim( $existing . ' bd-callout bd-callout--quote' ) );
					$pull_inserted++;
				}
			}
		}

		$output = $document->saveHTML( $document->documentElement );
		if ( ! $output ) {
			return $content;
		}

		$output = preg_replace( '~^.*?<body>(.*)</body>.*$~si', '$1', $output );
		return is_string( $output ) && '' !== $output ? $output : $content;
	}
}

get_header();

?>
<main id="primary" class="site-main bd-article bd-article--style-classic">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
			$raw_content = apply_filters( 'the_content', get_the_content( null, false, get_the_ID() ) );
			list( $estimated_minutes, $total_words ) = bd_article_estimated_read_time( $raw_content );
			list( $content_with_ids, $toc_items, $heading_count ) = bd_article_headings_map( $raw_content );
			$content_enhanced = bd_article_inject_highlights( $content_with_ids );
			$has_toc          = (int) $heading_count > 0;
			$grid_classes     = $has_toc ? 'bd-article__grid' : 'bd-article__grid bd-article__grid--no-toc';
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'bd-article__wrap' ); ?>>
			<header class="bd-article__header">
				<div class="bd-article__eyebrow">
					<?php echo wp_kses_post( get_the_category_list( ' • ' ) ); ?>
				</div>

				<h1 class="bd-article__title"><?php the_title(); ?></h1>

				<div class="bd-article__meta">
					<span class="bd-article__author">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 32 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php the_author(); ?>
					</span>
					<span aria-hidden="true">•</span>
					<time class="bd-article__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
						<?php echo esc_html( get_the_date() ); ?>
					</time>
					<span aria-hidden="true">•</span>
					<span class="bd-article__readtime">
						<?php echo esc_html( sprintf( _n( '%d min read', '%d mins read', $estimated_minutes, 'gp-child-swiftrooter' ), $estimated_minutes ) ); ?>
					</span>
					<span aria-hidden="true">•</span>
					<span class="bd-article__wordcount">
						<?php echo esc_html( sprintf( _n( '%s word', '%s words', $total_words, 'gp-child-swiftrooter' ), number_format_i18n( $total_words ) ) ); ?>
					</span>
				</div>

				<div class="bd-article__progress" id="bdProgress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
					<span class="bd-article__progress-bar"></span>
					<span class="screen-reader-text" id="bdProgressLabel"><?php esc_html_e( 'Article progress: 0 percent', 'gp-child-swiftrooter' ); ?></span>
				</div>
			</header>

			<div class="<?php echo esc_attr( $grid_classes ); ?>">
				<?php if ( $has_toc ) : ?>
					<aside class="bd-article__toc" aria-label="<?php esc_attr_e( 'Table of contents', 'gp-child-swiftrooter' ); ?>">
						<div class="bd-article__toc-inner">
							<div class="bd-article__toc-title"><?php esc_html_e( 'On this page', 'gp-child-swiftrooter' ); ?></div>
							<nav>
								<ol>
									<?php foreach ( $toc_items as $item ) : ?>
										<li class="<?php echo esc_attr( $item['level'] ); ?>">
											<a href="#<?php echo esc_attr( $item['id'] ); ?>"><?php echo esc_html( $item['text'] ); ?></a>
										</li>
									<?php endforeach; ?>
								</ol>
							</nav>
						</div>
					</aside>
				<?php endif; ?>

				<div class="bd-article__content entry-content">
					<?php
					// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- content already filtered/sanitized above.
					echo $content_enhanced;
					?>
				</div>

				<aside class="bd-article__rail">
					<div class="bd-article__share">
						<span class="bd-article__share-label"><?php esc_html_e( 'Share', 'gp-child-swiftrooter' ); ?></span>
						<?php
						$share_url   = rawurlencode( get_permalink() );
						$share_title = rawurlencode( get_the_title() );
						?>
						<a class="bd-share bd-share--x" href="https://twitter.com/intent/tweet?url=<?php echo esc_attr( $share_url ); ?>&text=<?php echo esc_attr( $share_title ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on X', 'gp-child-swiftrooter' ); ?>">X</a>
						<a class="bd-share bd-share--fb" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_attr( $share_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Facebook', 'gp-child-swiftrooter' ); ?>">Facebook</a>
						<a class="bd-share bd-share--ln" href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo esc_attr( $share_url ); ?>&title=<?php echo esc_attr( $share_title ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on LinkedIn', 'gp-child-swiftrooter' ); ?>">LinkedIn</a>
					</div>

					<div class="bd-article__cta card">
						<div class="bd-article__cta-title"><?php esc_html_e( 'Get a fast estimate', 'gp-child-swiftrooter' ); ?></div>
						<p><?php esc_html_e( 'Ready to move in the OKC metro? Our team can help.', 'gp-child-swiftrooter' ); ?></p>
						<a class="bd-btn bd-btn--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
							<?php esc_html_e( 'Book Now', 'gp-child-swiftrooter' ); ?>
						</a>
					</div>
				</aside>
			</div>

			<footer class="bd-article__footer">
				<section class="bd-article__pulls">
					<?php
					// Pullquotes are handled by Gutenberg markup + CSS.
					?>
				</section>

				<section class="bd-article__authorbox">
					<div class="bd-authorbox__avatar">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 64 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<div class="bd-authorbox__meta">
						<div class="bd-authorbox__name"><?php the_author(); ?></div>
						<div class="bd-authorbox__bio">
							<?php echo wp_kses_post( get_the_author_meta( 'description' ) ); ?>
						</div>
					</div>
				</section>

				<section class="bd-article__meta-more">
					<div class="bd-article__tags">
						<?php the_tags( '', ' ', '' ); ?>
					</div>
					<div class="bd-article__cats">
						<?php echo wp_kses_post( get_the_category_list( ' ' ) ); ?>
					</div>
				</section>

				<?php if ( comments_open() || get_comments_number() ) : ?>
					<section class="bd-article__comments">
						<?php comments_template(); ?>
					</section>
				<?php endif; ?>
			</footer>
		</article>
	<?php endwhile; ?>
</main>

<?php
// Optional JSON-LD Article schema.
if ( apply_filters( 'bd/article_jsonld_enabled', false ) && is_singular( 'post' ) ) :
	$data = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'Article',
		'headline'        => get_the_title(),
		'datePublished'   => get_the_date( 'c' ),
		'dateModified'    => get_the_modified_date( 'c' ),
		'author'          => array(
			'@type' => 'Person',
			'name'  => get_the_author(),
		),
		'publisher'       => array(
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
		),
		'mainEntityOfPage'=> get_permalink(),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data ) . '</script>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
endif;

get_footer();

