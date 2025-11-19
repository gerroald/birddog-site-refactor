<?php
/**
 * Template Name: Resources with Calculator (Guides, Tools & Blog)
 * Description: Educational hub with featured guides, calculators, and latest posts.
 */

get_header();

// —— Config: edit these arrays or wire to ACF/theme mods later —— //
$featured_guides = [
  [
    'title' => 'Cost of Moving in Oklahoma (2025)',
    'url'   => '/resources/cost-of-moving-oklahoma-2025/',
    'excerpt' => 'A deep dive into what drives moving costs across OKC and the state—crew sizes, access, mileage, and timing—plus practical ways to save without cutting corners.',
    'img'   => get_stylesheet_directory_uri() . '/assets/img/resources/cost-2025.webp',
  ],
  [
    'title' => 'OKC Moving Guide (Local Tips)',
    'url'   => '/resources/okc-moving-guide/',
    'excerpt' => 'Neighborhood intel, building rules, elevator windows, and parking permits—your field guide to smooth moves in the Oklahoma City metro.',
    'img'   => get_stylesheet_directory_uri() . '/assets/img/resources/okc-guide.webp',
  ],
  [
    'title' => 'DIY vs Professional Movers: The Apartment Edition',
    'url'   => '/resources/diy-vs-professional-movers-apartment-okc-2025/',
    'excerpt' => 'When a DIY apartment move works—and when hiring licensed pros is the smarter, cheaper play. Stairs, elevators, and security deposits included.',
    'img'   => get_stylesheet_directory_uri() . '/assets/img/resources/diy-vs-pro.webp',
  ],
];

$calculator_cards = [
  [
    'title'   => 'Moving Cost Estimator',
    'url'     => '/tools/moving-cost-estimator/',
    'blurb'   => 'Fast, transparent ranges based on crew size, hours, and access.',
    'badge'   => 'Popular',
  ],
  [
    'title'   => 'Apartment Move Calculator',
    'url'     => '/tools/apartment-move-calculator/',
    'blurb'   => 'Built for walk-ups, elevators, and tight turns—OKC tested.',
    'badge'   => 'New',
  ],
  [
    'title'   => 'Commercial Move Planner',
    'url'     => '/tools/commercial-move-planner/',
    'blurb'   => 'Timeline + scope inputs for efficient office relocations.',
    'badge'   => 'Pro',
  ],
];

// Blog feed: pull latest 3 posts from your b-route blog.
// Adjust category/tax if you silo via a custom taxonomy.
$blog_args = [
  'post_type'      => 'post',
  'posts_per_page' => 3,
  'ignore_sticky_posts' => true,
];
$blog_q = new WP_Query($blog_args);
?>

<main id="primary" class="resrc">
  <!-- HERO -->
  <section class="resrc__hero" aria-labelledby="resrc-hero-title">
    <div class="resrc__hero-inner">
      <h1 id="resrc-hero-title" class="resrc__title">Moving Tips, Tools & Resources</h1>
      <p class="resrc__kicker">Expert guides for Oklahoma City moves—paired with calculators that turn knowledge into action.</p>
      <div class="resrc__hero-ctas">
        <a class="bd-btn bd-btn--accent resrc__cta" href="#resrc-guides">Explore Guides</a>
        <a class="bd-btn bd-btn--secondary resrc__cta" href="#resrc-tools">Try Calculators</a>
      </div>
    </div>
  </section>

  <!-- FEATURED GUIDES -->
  <section class="resrc__section" id="resrc-guides" aria-labelledby="resrc-guides-title">
    <div class="resrc__section-head">
      <h2 id="resrc-guides-title" class="resrc__section-title">Featured Guides</h2>
      <p class="resrc__section-sub">Longform, research-driven articles you won’t find on generic moving blogs.</p>
    </div>

    <div class="resrc__grid resrc__grid--guides">
      <?php foreach ($featured_guides as $g): ?>
        <article class="resrc-card resrc-card--guide">
          <div class="resrc-card__media">
            <img src="<?php echo esc_url($g['img']); ?>" alt="" width="640" height="360" loading="lazy" />
          </div>
          <div class="resrc-card__body">
            <h3 class="resrc-card__title">
              <a href="<?php echo esc_url($g['url']); ?>"><?php echo esc_html($g['title']); ?></a>
            </h3>
            <p class="resrc-card__excerpt"><?php echo esc_html($g['excerpt']); ?></p>
            <a class="resrc-card__link" href="<?php echo esc_url($g['url']); ?>">
              Read the Guide <span aria-hidden="true">→</span>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- TOOLS & CALCULATORS -->
  <section class="resrc__section resrc__section--alt" id="resrc-tools" aria-labelledby="resrc-tools-title">
    <div class="resrc__section-head">
      <h2 id="resrc-tools-title" class="resrc__section-title">Tools & Calculators</h2>
      <p class="resrc__section-sub">Purpose-built for OKC: estimate hours, crew sizes, and timelines.</p>
    </div>

    <div class="resrc__grid resrc__grid--tools">
      <?php foreach ($calculator_cards as $c): ?>
        <article class="resrc-card resrc-card--tool">
          <div class="resrc-card__badge"><?php echo esc_html($c['badge']); ?></div>
          <div class="resrc-card__body">
            <h3 class="resrc-card__title">
              <a href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['title']); ?></a>
            </h3>
            <p class="resrc-card__excerpt"><?php echo esc_html($c['blurb']); ?></p>
            <a class="resrc-card__link" href="<?php echo esc_url($c['url']); ?>">
              Launch Tool <span aria-hidden="true">↗</span>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- FROM THE BLOG -->
  <section class="resrc__section" id="resrc-blog" aria-labelledby="resrc-blog-title">
    <div class="resrc__section-head">
      <h2 id="resrc-blog-title" class="resrc__section-title">From the Blog</h2>
      <p class="resrc__section-sub">Recent pieces from our b-route—local knowledge, seasonal tips, field notes.</p>
    </div>

    <div class="resrc__grid resrc__grid--blog">
      <?php if ( $blog_q->have_posts() ): while ( $blog_q->have_posts() ): $blog_q->the_post(); ?>
        <article class="resrc-post">
          <a class="resrc-post__title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
          <div class="resrc-post__meta">
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
            <span class="resrc-post__dot">•</span>
            <span><?php echo esc_html( wp_strip_all_tags( get_the_category_list(', ') ) ); ?></span>
          </div>
          <p class="resrc-post__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26, '…' ) ); ?></p>
          <a class="resrc-post__link" href="<?php the_permalink(); ?>">Read Post →</a>
        </article>
      <?php endwhile; wp_reset_postdata(); else: ?>
        <p class="resrc__empty">New posts are on the way—check back soon.</p>
      <?php endif; ?>
    </div>

    <div class="resrc__more">
      <a class="bd-btn bd-btn--primary" href="/blog/">View All Posts</a>
    </div>
  </section>

  <!-- FINAL CTA -->
  <section class="resrc__final-cta" aria-label="Get a free estimate">
    <div class="resrc__final-inner">
      <h2 class="resrc__final-title">Ready to Make Your Move?</h2>
      <p class="resrc__final-sub">Get an instant estimate from licensed OKC movers—transparent pricing, no surprises.</p>
      <div class="resrc__final-actions">
        <a class="bd-btn bd-btn--accent" href="/contact/">Get Free Estimate</a>
        <a class="bd-btn bd-btn--secondary" href="tel:4055354554">Call (405) 535-4554</a>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>