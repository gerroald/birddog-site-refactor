<?php
/**
 * Template Name: Location + Service (Unified)
 * Description: Dual-use scaffold for service/location pages (OK for Residential pillar). Vignette hero, optional map/FAQ/calculator, JSON-LD.
 */
defined('ABSPATH') || exit;
get_header();

$acf = function($k,$d=''){ return function_exists('get_field') ? (get_field($k) ?: $d) : $d; };
$esc = fn($s)=>esc_html($s);

// Core
$city        = $acf('city','Oklahoma City');
$state       = $acf('state','OK');
$service     = $acf('service_name', get_the_title() ?: 'Residential Moving');
$kicker      = $acf('kicker','Stress-Free • Local Pros • Fair Pricing');
$hero_id     = $acf('hero_image',0);
$hero_url    = $hero_id ? wp_get_attachment_image_url($hero_id,'full') : '';
$primary_l   = $acf('primary_cta_label','Get Your Free Quote');
$primary_u   = $acf('primary_cta_url','#quote');
$secondary_l = $acf('secondary_cta_label','Call Now');
$secondary_u = $acf('secondary_cta_url','tel:14055354554');

// Slots
$faq_sc   = $acf('faq_shortcode','');
$calc_sc  = $acf('calculator_shortcode','');
$show_map = (bool)$acf('show_map', false);
$map_url  = $acf('map_embed_url','');

$hero_classes = 'hero-v2 has-vignette has-blend needs-header-offset';
?>
<section class="<?php echo esc_attr($hero_classes); ?>" <?php if($hero_url):?>style="background-image:url('<?php echo esc_url($hero_url); ?>');"<?php endif;?>>
  <div class="hero-v2__overlay"></div>
  <div class="l-container hero-v2__content">
    <?php if($kicker): ?><p class="hero-kicker">&nbsp;<?php echo $esc($kicker); ?></p><?php endif; ?>
    <h1 class="hero-title"><?php echo $esc($service); ?> in <?php echo $esc($city); ?></h1>
    <p class="hero-sub">Making home moves easy across <?php echo $esc("{$city}, {$state}"); ?> — careful crews, clear communication, fair rates.</p>
    <div class="hero-ctas">
      <?php if($primary_l && $primary_u): ?><a class="btn btn-primary" href="<?php echo esc_url($primary_u); ?>"><?php echo $esc($primary_l); ?></a><?php endif; ?>
      <?php if($secondary_l && $secondary_u): ?><a class="btn btn-outline" href="<?php echo esc_url($secondary_u); ?>"><?php echo $esc($secondary_l); ?></a><?php endif; ?>
    </div>
  </div>
</section>

<main id="primary" class="site-main">
  <div class="l-container l-grid l-grid--sidebar">
    <article class="content">
      <section class="section section--intro">
        <h2>Local Residential Movers in <?php echo $esc($city); ?></h2>
        <p>From apartments to single-family homes, we pack, move, and set up with care so you can settle in faster.</p>
      </section>

      <section class="section section--why">
        <h2>Why Choose Bird Dog</h2>
        <ul class="feature-list">
          <li><strong>Careful handling:</strong> trained crews, pads/wrap, door/floor protection.</li>
          <li><strong>Clear pricing:</strong> no surprises, written confirmations.</li>
          <li><strong>Right equipment:</strong> dollies, straps, and staging for efficiency.</li>
          <li><strong>Local &amp; insured:</strong> neighbors you can trust in <?php echo $esc($city); ?>.</li>
        </ul>
      </section>

      <section class="section section--process">
        <h2>How It Works</h2>
        <ol class="process-steps">
          <li><strong>Plan:</strong> quick consult, access, and timing.</li>
          <li><strong>Prep:</strong> protect spaces &amp; belongings.</li>
          <li><strong>Move:</strong> load, transport, place items room-by-room.</li>
        </ol>
      </section>

      <?php if(!empty($calc_sc)): ?>
      <section class="section section--calculator" id="quote">
        <h2>Get Your Residential Quote</h2>
        <div class="calculator-slot"><?php echo do_shortcode($calc_sc); ?></div>
      </section>
      <?php endif; ?>

      <?php if(!empty($faq_sc)): ?>
      <section class="section section--faqs">
        <h2>Residential Moving FAQs</h2>
        <?php echo do_shortcode($faq_sc); ?>
      </section>
      <?php endif; ?>

      <section class="section section--cta-final">
        <div class="cta-strip">
          <h3>Ready to move in <?php echo $esc($city); ?>?</h3>
          <div class="cta-actions">
            <a class="btn btn-primary" href="<?php echo esc_url($primary_u); ?>"><?php echo $esc($primary_l); ?></a>
            <a class="btn btn-outline" href="<?php echo esc_url($secondary_u); ?>"><?php echo $esc($secondary_l); ?></a>
          </div>
        </div>
      </section>
    </article>

    <aside class="sidebar">
      <?php if($show_map && $map_url): ?>
      <section class="sidebar-card">
        <h3>Service Area — <?php echo $esc($city); ?></h3>
        <div class="map-embed" style="aspect-ratio:4/3;">
          <iframe src="<?php echo esc_url($map_url); ?>" loading="lazy" width="100%" height="100%" style="border:0" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
      </section>
      <?php endif; ?>

      <section class="sidebar-card">
        <h3>Helpful Links</h3>
        <ul>
          <li><a href="/commercial-moving-okc/">Commercial &amp; Office</a></li>
          <li><a href="/specialty-moving-okc/">Specialty &amp; Unique</a></li>
          <li><a href="/contact/">Contact &amp; Quote</a></li>
        </ul>
      </section>
    </aside>
  </div>
</main>
<?php
$org  = get_bloginfo('name');
$base = home_url('/');
$phone= $acf('phone','+1-405-535-4554');
$schema = [
  "@context"=>"https://schema.org",
  "@graph"=>[
    ["@type"=>"LocalBusiness","@id"=>$base."#localbusiness","name"=>$org,"url"=>$base,"telephone"=>$phone,"areaServed"=>["@type"=>"City","name"=>"{$city}, {$state}"]],
    ["@type"=>"Service","name"=>"Residential Moving in {$city}","serviceType"=>"ResidentialMoving","provider"=>["@id"=>$base."#localbusiness"],"areaServed"=>["@type"=>"City","name"=>"{$city}, {$state}"]]
  ]
];
?>
<script type="application/ld+json"><?php echo wp_json_encode($schema, JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT);?></script>
<?php get_footer(); ?>


