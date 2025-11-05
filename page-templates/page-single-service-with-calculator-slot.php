<?php
/**
 * Template Name: Single Service with Calculator (Polished)
 * Description: High-conversion service page with hero, value props, process, calculator hook, FAQ, and final CTA.
 */
get_header();

// Config (replace with ACF/theme_mods later)
$hero = [
  'title' => get_the_title(),
  'kicker'=> 'Licensed • Local • Transparent Pricing',
  'img_d' => get_stylesheet_directory_uri().'/assets/img/services/hero-default.webp',
  'img_m' => get_stylesheet_directory_uri().'/assets/img/services/hero-default-m.webp',
];

$highlights = [
  ['t'=>'Licensed & Insured', 'd'=>'Full COI on request; building-friendly compliance.'],
  ['t'=>'Local Crews',        'd'=>'Trained pros—OKC high-rises, elevators, tight turns.'],
  ['t'=>'Transparent Ranges','d'=>'Clear hours/crew estimates before you book.'],
];

$steps = [
  ['n'=>'01','t'=>'Plan','d'=>'We scope access, timing, and inventory.'],
  ['n'=>'02','t'=>'Prep','d'=>'Protective wrap, floor & doorway protection.'],
  ['n'=>'03','t'=>'Move','d'=>'Efficient load-in/out with labeled rooms.'],
  ['n'=>'04','t'=>'Settle','d'=>'Final placement & walkthrough.'],
];

// Toggle your calculator partial here if desired
$calc_enabled = get_theme_mod('bd_calc_enabled_service', false);
?>

<main class="svc">
  <!-- HERO (uses the same DOM <picture> pattern you deployed) -->
  <section class="svc__hero" aria-labelledby="svc-hero-title">
    <picture class="hero__media">
      <source type="image/webp" srcset="<?php echo esc_url($hero['img_m']); ?>" media="(max-width: 767px)">
      <source type="image/webp" srcset="<?php echo esc_url($hero['img_d']); ?>" media="(min-width: 768px)">
      <img src="<?php echo esc_url($hero['img_d']); ?>" alt="" width="1536" height="864" loading="eager" fetchpriority="high">
    </picture>
    <div class="svc__hero-box">
      <h1 id="svc-hero-title" class="svc__title">
        <span class="--color-accent-light"><?php echo esc_html($hero['title']); ?></span>
      </h1>
      <p class="svc__kicker"><?php echo esc_html($hero['kicker']); ?></p>
      <div class="svc__actions">
        <a class="bd-btn bd-btn--accent" href="#quote">Get Free Quote</a>
        <a class="bd-btn bd-btn--secondary" href="/contact/">Talk to a Coordinator</a>
      </div>
    </div>
  </section>

  <!-- VALUE PROPS -->
  <section class="svc__section svc__section--alt" aria-labelledby="svc-highlights">
    <div class="svc__inner">
      <h2 id="svc-highlights" class="svc__h2">Why This Service Works</h2>
      <div class="svc__grid svc__grid--3">
        <?php foreach($highlights as $h): ?>
          <article class="svc-card">
            <h3 class="svc-card__title"><?php echo esc_html($h['t']); ?></h3>
            <p class="svc-card__text"><?php echo esc_html($h['d']); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- PROCESS -->
  <section class="svc__section" aria-labelledby="svc-process">
    <div class="svc__inner">
      <h2 id="svc-process" class="svc__h2">How It Works</h2>
      <ol class="svc-steps">
        <?php foreach($steps as $s): ?>
          <li class="svc-step">
            <span class="svc-step__num"><?php echo esc_html($s['n']); ?></span>
            <div class="svc-step__body">
              <strong><?php echo esc_html($s['t']); ?></strong>
              <p><?php echo esc_html($s['d']); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <!-- CALCULATOR HOOK (optional, uses your plugin/partial) -->
  <?php if ($calc_enabled): ?>
    <?php get_template_part('partials/calculator-residential'); // or your specific calc ?>
  <?php endif; ?>

  <!-- FAQ (slot) -->
  <section class="svc__section svc__section--alt" aria-labelledby="svc-faq">
    <div class="svc__inner">
      <h2 id="svc-faq" class="svc__h2">Frequently Asked Questions</h2>
      <div class="svc-faq">
        <?php
          // If you have ACF FAQs or shortcode, render here; fallback:
          echo do_shortcode('[bd_faq service="'.esc_attr(get_post_field('post_name')).'"]');
        ?>
      </div>
    </div>
  </section>

  <!-- FINAL CTA -->
  <section class="svc__final">
    <div class="svc__final-inner">
      <h2 class="svc__final-title">Ready to Get Moving?</h2>
      <p class="svc__final-sub">Lock your date, choose crew size, and get transparent ranges.</p>
      <div class="svc__final-actions">
        <a class="bd-btn bd-btn--accent" href="#quote">Get Free Quote</a>
        <a class="bd-btn bd-btn--secondary" href="tel:4055354554">Call (405) 535-4554</a>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>