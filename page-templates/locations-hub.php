<?php
/**
 * Template Name: Locations Hub
 * Description: Lists child city pages.
 */
get_header(); ?>

<main class="location-page">
  <header class="section center text-center">
    <h1 class="h1"><?php the_title(); ?></h1>
    <?php if (has_excerpt()): ?><p class="lead"><?php the_excerpt(); ?></p><?php endif; ?>
  </header>

  <section class="container section">
    <div class="service-grid">
      <?php
      $q = new WP_Query([
        'post_type' => 'page',
        'post_parent' => get_the_ID(),
        'orderby' => 'menu_order',
        'order' => 'ASC',
        'posts_per_page' => -1
      ]);
      if ($q->have_posts()): while ($q->have_posts()): $q->the_post(); ?>
        <article class="location-card">
          <div class="location-card__body">
            <h2 class="h4"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <p><?php echo wp_kses_post(get_the_excerpt()); ?></p>
          </div>
        </article>
      <?php endwhile; wp_reset_postdata(); else: ?>
        <p>No locations published yet.</p>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
