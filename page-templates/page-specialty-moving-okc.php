<?php
/** Template Name: NEW Specialty & Unique Moves (OKC) */
defined('ABSPATH')||exit; get_header();
$acf=function($k,$d=''){return function_exists('get_field')?(get_field($k)?:$d):$d;}; $esc=fn($s)=>esc_html($s);
$city=$acf('city','Oklahoma City'); $state=$acf('state','OK');
$service=$acf('service_name','Specialty & Unique Moves'); $kicker=$acf('kicker','Junk Removal • Heavy Items • Storage & Warehouse');
$hero_id=$acf('hero_image',0); $hero=$hero_id?wp_get_attachment_image_url($hero_id,'full'):'';
$p_l=$acf('primary_cta_label','Get a Specialty / Junk Removal Quote'); $p_u=$acf('primary_cta_url','#quote');
$s_l=$acf('secondary_cta_label','Call Now'); $s_u=$acf('secondary_cta_url','tel:14055354554');
$faq=$acf('faq_shortcode',''); $calc=$acf('calculator_shortcode','');

$accepted=$acf('accepted_items',['Furniture & mattresses (bagged)','Appliances (emptied/unhooked)','Boxed items & bagged trash','Yard waste (bagged)','Light renovation debris (bagged/bundled)']);
$not=$acf('not_accepted',['Hazardous waste / chemicals / solvents','Bio-waste / medical waste','Illegal items']);
$sd_h=$acf('sameday_heading','Same-Day / Next-Day Slots'); $sd_b=$acf('sameday_body','Availability varies by crew capacity—call to check.');
$sd_b1=$acf('sameday_btn1',$p_l); $sd_b1u=$acf('sameday_btn1_url',$p_u); $sd_b2=$acf('sameday_btn2',$s_l); $sd_b2u=$acf('sameday_btn2_url',$s_u);
?>
<section class="hero-v2 has-vignette has-blend needs-header-offset" <?php if($hero):?>style="background-image:url('<?php echo esc_url($hero);?>');"<?php endif;?>>
  <div class="hero-v2__overlay"></div>
  <div class="l-container hero-v2__content">
    <?php if($kicker):?><p class="hero-kicker">&nbsp;<?php echo $esc($kicker);?></p><?php endif;?>
    <h1 class="hero-title"><?php echo $esc($service);?> in <?php echo $esc($city);?></h1>
    <p class="hero-sub">Junk removal, heavy furniture &amp; appliances, warehouse and storage unit moves—done carefully, quickly, and at fair rates.</p>
    <div class="hero-ctas">
      <a class="btn btn-primary" href="<?php echo esc_url($p_u);?>"><?php echo $esc($p_l);?></a>
      <a class="btn btn-outline" href="<?php echo esc_url($s_u);?>"><?php echo $esc($s_l);?></a>
    </div>
  </div>
</section>

<main id="primary" class="site-main">
  <div class="l-container l-grid l-grid--sidebar">
    <article class="content">
      <section class="section section--intro">
        <h2>Junk Removal, Heavy Items, Warehouses &amp; Storage Units</h2>
        <p>Some jobs don’t fit the standard move. From clearing storage units to hauling appliances and oversized furniture, we handle the tough stuff with clean trucks, careful crews, and straightforward pricing.</p>
      </section>
      <section class="section section--services">
        <h2>Specialty Services We Offer</h2>
        <ul class="feature-list">
          <li><strong>Junk Removal &amp; Cleanouts:</strong> Garages, storage units, rentals, light construction debris, move-out cleanups.</li>
          <li><strong>Heavy &amp; Specialty Furniture:</strong> Sectionals, armoires, gym equipment, safes (weight/clearance permitting).</li>
          <li><strong>Appliance Moves:</strong> Washers, dryers, refrigerators—disconnect/recap by arrangement, safe transport, placement.</li>
          <li><strong>Warehouse / Micro-Moves:</strong> Backroom shifts, fixtures/pallets (non-forklift), short-distance redistribution.</li>
          <li><strong>Storage Unit Moves:</strong> Sort → haul → re-stack or clear-out—fast, labeled, photo-logged on request.</li>
          <li><strong>Store Pickups / Last-Mile Delivery:</strong> Curbside to room-of-choice with optional debris haul-away.</li>
        </ul>
      </section>
      <section class="section section--process">
        <h2>How It Works</h2>
        <ol class="process-steps">
          <li><strong>Consult &amp; Plan:</strong> What, where, access, building rules, timing.</li>
          <li><strong>Prep &amp; Protect:</strong> Pads, wrap, door/floor protection; staging area if needed.</li>
          <li><strong>Move / Haul / Dispose:</strong> Transport, placement, or responsible disposal (dump fees quoted up front).</li>
        </ol>
        <p><a class="btn btn-primary" href="<?php echo esc_url($p_u);?>">Get a Specialty / Junk Removal Quote</a></p>
      </section>
      <?php if(!empty($faq)):?><section class="section section--faqs"><h2>Specialty &amp; Junk Removal FAQs</h2><?php echo do_shortcode($faq);?></section><?php endif;?>
      <section class="section section--cta-final">
        <div class="cta-strip">
          <h3>Ready to clear it out or move it now in <?php echo $esc($city);?>?</h3>
          <div class="cta-actions">
            <a class="btn btn-primary" href="<?php echo esc_url($p_u);?>"><?php echo $esc($p_l);?></a>
            <a class="btn btn-outline" href="<?php echo esc_url($s_u);?>"><?php echo $esc($s_l);?></a>
          </div>
        </div>
      </section>
    </article>

    <aside class="sidebar">
      <section class="sidebar-card sidebar-card--cta">
        <h3><?php echo $esc($sd_h);?></h3>
        <p><?php echo $esc($sd_b);?></p>
        <div class="stack gap-sm">
          <a class="btn btn-primary w-full" href="<?php echo esc_url($sd_b1u);?>"><?php echo $esc($sd_b1);?></a>
          <a class="btn btn-outline w-full" href="<?php echo esc_url($sd_b2u);?>"><?php echo $esc($sd_b2);?></a>
        </div>
      </section>
      <section class="sidebar-card">
        <h3>Accepted Items</h3>
        <ul><?php foreach((array)$accepted as $i){ echo '<li>'.esc_html($i).'</li>'; }?></ul>
      </section>
      <section class="sidebar-card">
        <h3>We Cannot Take</h3>
        <ul><?php foreach((array)$not as $i){ echo '<li>'.esc_html($i).'</li>'; }?></ul>
      </section>
    </aside>
  </div>
</main>
<?php
$org=get_bloginfo('name'); $base=home_url('/'); $phone=$acf('phone','+1-405-535-4554');
$schema=["@context"=>"https://schema.org","@graph"=>[
 ["@type"=>"LocalBusiness","@id"=>$base."#localbusiness","name"=>$org,"url"=>$base,"telephone"=>$phone,"areaServed"=>["@type"=>"City","name"=>"{$city}, {$state}"]],
 ["@type"=>"Service","name"=>"Specialty & Unique Moves in {$city}","serviceType"=>"JunkRemovalService","provider"=>["@id"=>$base."#localbusiness"],"areaServed"=>["@type"=>"City","name"=>"{$city}, {$state}"]]
]];
?>
<script type="application/ld+json"><?php echo wp_json_encode($schema, JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT);?></script>
<?php get_footer(); ?>


