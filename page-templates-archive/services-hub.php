<?php
/**
 * Template Name: Services Hub (Route B)
 * Description: Card-first services index with inherited styles.
 */
get_header(); ?>

<main class="wrap section">
  <header class="stack center text-center section">
    <h1 class="h1"><?php the_title(); ?></h1>
    <?php if (has_excerpt()) : ?><p class="lead"><?php the_excerpt(); ?></p><?php endif; ?>
  </header>

  <section class="service-grid section">
    <?php
    // Use child pages of this hub as services
    $q = new WP_Query([
      'post_type' => 'page',
      'post_parent' => get_the_ID(),
      'orderby' => 'menu_order',
      'order' => 'ASC',
      'posts_per_page' => -1
    ]);

    if ($q->have_posts()):
      while ($q->have_posts()): $q->the_post(); ?>
        <article class="service-card">
          <?php if (has_post_thumbnail()): ?>
            <div class="service-card__media"><?php the_post_thumbnail('large'); ?></div>
          <?php endif; ?>
          <div class="service-card__body">
            <h2 class="service-card__title h4"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <p><?php echo wp_kses_post(get_the_excerpt()); ?></p>
            <div class="service-card__cta">
              <a class="btn" href="<?php the_permalink(); ?>">Learn more</a>
            </div>
          </div>
        </article>
      <?php endwhile; wp_reset_postdata();
    else:
      echo '<p>No services yet.</p>';
    endif; ?>
  </section>

  <section class="section center text-center">
    <a class="btn" href="/free-estimates-pricing/">Get a free estimate</a>
    <a class="btn btn--outline" href="/contact/">Contact us</a>
  </section>
</main>

<?php get_footer(); ?>
