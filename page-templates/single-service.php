<?php
/**
 * Template Name: Single Service
 * Description: Single service layout with hero, benefits, CTA.
 */
get_header(); ?>

<main class="service-page">
  <section class="hero section">
    <div class="container hero__content">
      <h1 class="hero__title"><?php the_title(); ?></h1>
      <?php if (has_excerpt()): ?><p class="hero__kicker"><?php the_excerpt(); ?></p><?php endif; ?>
      <div class="hero__cta">
        <a class="btn" href="/free-estimates-pricing/">Get estimate</a>
        <a class="btn btn--outline" href="/contact/">Speak to a mover</a>
      </div>
    </div>
    <?php if (has_post_thumbnail()): ?>
      <div class="hero__media"><?php the_post_thumbnail('hero'); ?></div>
    <?php endif; ?>
  </section>

  <section class="section">
    <div class="container prose">
      <?php the_content(); ?>
    </div>
  </section>

  <?php
  // Optional: related services (siblings)
  $siblings = get_pages(['child_of'=> wp_get_post_parent_id(get_the_ID()), 'parent'=> wp_get_post_parent_id(get_the_ID())]);
  if ($siblings): ?>
    <section class="section">
      <div class="container">
        <h2 class="h3">Related services</h2>
        <div class="service-grid">
          <?php foreach ($siblings as $p): if ($p->ID === get_the_ID()) continue; ?>
            <article class="service-card">
              <div class="service-card__body">
                <h3 class="h5"><a href="<?php echo get_permalink($p); ?>"><?php echo esc_html($p->post_title); ?></a></h3>
                <div class="service-card__cta"><a class="btn btn--subtle" href="<?php echo get_permalink($p); ?>">View</a></div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

</main>

<?php get_footer(); ?>
