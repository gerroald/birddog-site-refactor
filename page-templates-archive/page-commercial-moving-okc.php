<?php
/** Template Name: NEW Commercial & Office Moving (OKC) */
defined('ABSPATH')||exit; get_header();
$getf=function($k,$d=''){return function_exists('get_field')?(get_field($k)?:$d):$d;}; $esc=fn($s)=>esc_html($s);
$page_id=get_queried_object_id();
$city=$getf('city','Oklahoma City'); $state=$getf('state','OK'); $service=$getf('service_name','Business & Office Movers');
$kicker=$getf('kicker','Precision • Minimal Downtime • Professional'); $hero_id=$getf('hero_image',0);
$hero=$hero_id?wp_get_attachment_image_url($hero_id,'full'):''; $p_l=$getf('primary_cta_label','Get a Business Move Quote');
$p_u=$getf('primary_cta_url','#quote'); $s_l=$getf('secondary_cta_label','Call Now'); $s_u=$getf('secondary_cta_url','tel:14055354554');
$faq=$getf('faq_shortcode',''); $calc=$getf('calculator_shortcode','');
$industries=$getf('industries',['Corporate Offices & Coworking','Retail & Boutiques','Medical & Dental','Warehouses & Storage']);
$c_head=$getf('contact_cta_heading','Talk to a Commercial Move Coordinator');
$c_body=$getf('contact_cta_body','Schedule a walkthrough, get a labeled plan, and move after-hours to avoid downtime.');
$c_b1=$getf('contact_cta_btn1',$p_l); $c_b1u=$getf('contact_cta_btn1_url',$p_u); $c_b2=$getf('contact_cta_btn2',$s_l); $c_b2u=$getf('contact_cta_btn2_url',$s_u);
?>
<section class="svcs__hero" aria-labelledby="svcs-hero-title">
  <div class="svcs__hero-inner">
    <div class="svcs__hero-copy">
      <h1 id="svcs-hero-title" class="svcs__title"><?php echo $esc($service);?> in <?php echo $esc($city);?></h1>
      <p class="svcs__kicker"><?php echo $esc("Seamless office relocations across {$city}, {$state} — planned, protected, and on your schedule.");?></p>
      <div class="svcs__hero-ctas">
        <a class="bd-btn bd-btn--accent" href="<?php echo esc_url($p_u);?>"><?php echo $esc($p_l);?></a>
        <a class="bd-btn bd-btn--secondary" href="<?php echo esc_url($s_u);?>"><?php echo $esc($s_l);?></a>
      </div>
      <ul class="svcs__chips" role="list">
        <li>Licensed &amp; Insured</li>
        <li>Local Crews</li>
        <li>Transparent Pricing</li>
      </ul>
    </div>
    <div class="svcs__hero-art" aria-hidden="true">
      <div class="svcs__hero-card">
        <strong>4.9★</strong>
        <span>500+ local reviews</span>
      </div>
      <div class="svcs__hero-card svcs__hero-card--accent">
        <strong>Same-Week</strong>
        <span>openings available</span>
      </div>
    </div>
  </div>
</section>

<main id="primary" class="site-main svcs">
  <div class="l-container l-grid l-grid--sidebar">
    <article class="content">
      <section class="section section--intro">
        <h2>Seamless Relocations With Minimal Downtime</h2>
        <p>Moving your business is no small task. At <strong>Bird Dog’s Delivery &amp; Moving Services</strong>, we plan, pack, move, and set up with precision—so your team gets back to work fast.</p>
      </section>
      <section class="section section--why">
        <h2>Why Choose Bird Dog for Your Business Move?</h2>
        <ul class="feature-list">
          <li><strong>Quick turnaround:</strong> Streamlined process to minimize downtime.</li>
          <li><strong>Specialized handling:</strong> Heavy office furniture, fragile electronics, modular workstations—done right.</li>
          <li><strong>Flexible scheduling:</strong> After-hours and weekend moves to avoid disruption.</li>
          <li><strong>Trusted professionals:</strong> Licensed and insured <em>office movers <?php echo $esc($city);?></em> businesses rely on.</li>
        </ul>
      </section>
      <section class="section section--process">
        <h2>How It Works</h2>
        <ol class="process-steps">
          <li><strong>Consultation &amp; Planning:</strong> Timeline, access, and labeling plan that fits your building’s rules.</li>
          <li><strong>Packing &amp; Moving:</strong> Electronics protected, desks/cubicles disassembled, all transported with the right equipment.</li>
          <li><strong>Unpacking &amp; Setup:</strong> Workstations placed and reassembled so teams can plug in and go.</li>
        </ol>
      </section>
      <?php if(!empty($calc)):?>
      <section class="section section--calculator" id="quote">
        <h2>Get a Business Move Quote</h2>
        <div class="calculator-slot"><?php echo do_shortcode($calc);?></div>
      </section>
      <?php endif;?>
      <section class="section section--industries">
        <h2>Industries We Serve</h2>
        <ul class="icon-list"><?php foreach((array)$industries as $ind):?><li><?php echo esc_html($ind);?></li><?php endforeach;?></ul>
      </section>
      <?php if(shortcode_exists('bd_testimonial')):?>
        <section class="section section--testimonial"><?php echo do_shortcode('[bd_testimonial context="commercial"]');?></section>
      <?php else:?>
        <section class="section section--testimonial"><blockquote class="quote"><p>“They worked after hours, handled electronics carefully, and had us ready the next day.”</p><cite>— OKC Business Owner</cite></blockquote></section>
      <?php endif;?>
      <?php if(!empty($faq)):?><section class="section section--faqs"><h2>Commercial Moving FAQs</h2><?php echo do_shortcode($faq);?></section><?php endif;?>
      <section class="section section--cta-final">
        <div class="cta-strip">
          <h3>Ready to move your office in <?php echo $esc($city);?>?</h3>
          <div class="cta-actions">
            <a class="btn btn-primary" href="<?php echo esc_url($p_u);?>"><?php echo $esc($p_l);?></a>
            <a class="btn btn-outline" href="<?php echo esc_url($s_u);?>"><?php echo $esc($s_l);?></a>
          </div>
        </div>
      </section>
    </article>

    <aside class="sidebar">
      <section class="sidebar-card">
        <h3>Business Relocation Support</h3>
        <ul>
          <li>Pre-move walkthrough &amp; labeling</li>
          <li>Building coordination (elevators &amp; docks)</li>
          <li>After-hours &amp; weekend scheduling</li>
          <li>Furniture &amp; electronics protection</li>
        </ul>
      </section>
      <section class="sidebar-card sidebar-card--cta">
        <h3><?php echo $esc($c_head);?></h3>
        <p><?php echo $esc($c_body);?></p>
        <div class="stack gap-sm">
          <a class="btn btn-primary w-full" href="<?php echo esc_url($c_b1u);?>"><?php echo $esc($c_b1);?></a>
          <a class="btn btn-outline w-full" href="<?php echo esc_url($c_b2u);?>"><?php echo $esc($c_b2);?></a>
        </div>
      </section>
    </aside>
  </div>
</main>
<?php
$org=get_bloginfo('name'); $base=home_url('/'); $phone=$getf('phone','+1-405-535-4554');
$schema=["@context"=>"https://schema.org","@graph"=>[
 ["@type"=>"LocalBusiness","@id"=>$base."#localbusiness","name"=>$org,"url"=>$base,"telephone"=>$phone,"areaServed"=>["@type"=>"City","name"=>"{$city}, {$state}"]],
 ["@type"=>"Service","name"=>"Commercial & Office Moving in {$city}","serviceType"=>"CommercialMoving","provider"=>["@id"=>$base."#localbusiness"],"areaServed"=>["@type"=>"City","name"=>"{$city}, {$state}"]]
]];
?>
<script type="application/ld+json"><?php echo wp_json_encode($schema, JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT);?></script>
<?php get_footer(); ?>


