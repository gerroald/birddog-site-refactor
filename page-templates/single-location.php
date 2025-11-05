<?php
/**
 * Template Name: Single Location
 * Description: City page with main & sidebar (inherited styles).
 */
get_header(); ?>

<main class="location-page">
  <section class="section">
    <div class="container location-page__grid">
      <article class="prose">
        <h1><?php the_title(); ?></h1>
        <?php the_content(); ?>
        <p class="stack">
          <a class="btn" href="/free-estimates-pricing/">Get a free estimate</a>
          <a class="btn btn--outline" href="/contact/">Contact us</a>
        </p>
      </article>

      <aside class="stack">
        <?php
        // Optional includes if present:
        $sidebar = locate_template('sidebar-location-build.php', true, false);
        // Map block (lite embed) if you have a partial:
        if ($map = locate_template('partials/_map-lite.php', false, false)) {
            include $map;
        }
        ?>
      </aside>
    </div>
  </section>
</main>

<?php get_footer(); ?>
