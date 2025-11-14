<?php
/*
Template Name: Service — Generic (Parametric)
Description: Shared service page using existing components (hero bg, trust bar, why-choose, details grid, tools, steps, authority prose, testimonials, final CTA). Cursor-ready for Residential, Commercial, Apartments, Junk Removal, Specialty.
*/

get_header();

$page        = get_post();
$page_slug   = $page ? $page->post_name : '';
$brand       = get_bloginfo('name');
$phone_raw   = get_option('birddog_phone', '(405) 535-4554');
$phone_href  = preg_replace('/[^\d]/', '', $phone_raw);

function bd_icon($key = 'default', $size = 32) {
  $size = (int) $size;
  switch ($key) {
    case 'home':
      return "<svg width='$size' height='$size' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'><path d='M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z' fill='#0D9488'/></svg>";
    case 'box':
      return "<svg width='$size' height='$size' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'><path d='M21 16V8a2 2 0 0 0-1-1.73L12 2 4 6.27A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73L12 22l8-4.27A2 2 0 0 0 21 16z' fill='#0D9488'/></svg>";
    case 'sofa':
      return "<svg width='$size' height='$size' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'><path d='M7 7h10a2 2 0 0 1 2 2v5h1a1 1 0 1 1 0 2h-1v2H5v-2H4a1 1 0 1 1 0-2h1V9a2 2 0 0 1 2-2z' fill='#0D9488'/></svg>";
    case 'brief':
      return "<svg width='$size' height='$size' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'><path d='M9 6V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2h3a2 2 0 0 1 2 2v3H2V8a2 2 0 0 1 2-2h5zm0 0h6m13 5v7a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-7h20z' stroke='#0D9488' stroke-width='1.5' /></svg>";
    case 'server':
      return "<svg width='$size' height='$size' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'><rect x='3' y='3' width='18' height='6' rx='2' fill='#0D9488'/><rect x='3' y='15' width='18' height='6' rx='2' fill='#0D9488'/><circle cx='7' cy='6' r='1.5' fill='white'/><circle cx='7' cy='18' r='1.5' fill='white'/></svg>";
    case 'clock':
      return "<svg width='$size' height='$size' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'><path d='M12 2a10 10 0 1 0 .001 20.001A10 10 0 0 0 12 2zm1 5h-2v6l5 3 .9-1.45L13 12V7z' fill='#0D9488'/></svg>";
    case 'stairs':
      return "<svg width='$size' height='$size' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'><path d='M3 21h18v-2H5v-4h6v-4h6V7H9V3H3v18z' fill='#0D9488'/></svg>";
    case 'route':
      return "<svg width='$size' height='$size' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'><path d='M6 6a3 3 0 1 1 2.83 2H9c3 0 6 1 6 4 0 2 2 3 4 3h2v3h-2c-3 0-6-1-6-4 0-2-2-3-4-3H7.83A3 3 0 0 1 6 6z' fill='#0D9488'/><circle cx='6' cy='6' r='1.5' fill='white'/><circle cx='20' cy='18' r='1.5' fill='white'/></svg>";
    case 'bolt':
      return "<svg width='$size' height='$size' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'><path d='M13 2L3 14h7l-1 8 10-12h-7l1-8z' fill='#0D9488'/></svg>";
    case 'recycle':
      return "<svg width='$size' height='$size' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'><path d='M7 7l2.5-4.33L12 5 9.5 9.33H5l2-2.33zM15 7l2 2.33h-4.5L10 5l2.5-2.33L15 7zM7 17l-2-2.33h4.5L14 19l-2.5 2.33L9 17H7zM19 14l-2 2.33L14 14l2-2.33L19 14z' fill='#0D9488'/></svg>";
    case 'calendar':
      return "<svg width='$size' height='$size' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'><path d='M7 2v2H5a2 2 0 0 0-2 2v2h18V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7zm14 8H3v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V10z' fill='#0D9488'/></svg>";
    case 'piano':
      return "<svg width='$size' height='$size' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'><rect x='3' y='4' width='18' height='16' rx='4' fill='#0D9488'/><path d='M8 8v8M12 8v8M16 8v8' stroke='white' stroke-width='2'/></svg>";
    case 'shield':
      return "<svg width='$size' height='$size' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'><path d='M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z' fill='#0D9488'/></svg>";
    case 'hand':
      return "<svg width='$size' height='$size' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'><path d='M7 11V7a2 2 0 1 1 4 0v4-3a2 2 0 1 1 4 0v3-1a2 2 0 1 1 4 0v3c0 5-4 7-8 7s-8-2-8-7v-3a2 2 0 1 1 4 0v1z' fill='#0D9488'/></svg>";
    default:
      return "<svg width='$size' height='$size' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'><circle cx='12' cy='12' r='10' fill='#0D9488'/></svg>";
  }
}

$SERVICES = [
  'residential-movers-okc' => [
    'key'  => 'residential',
    'name' => 'Residential Moving',
    'hero' => [
      'title'    => 'Residential Movers OKC',
      'subtitle' => 'Local, licensed & insured—professional movers OKC families trust for a stress-free home move.',
      'img'      => get_stylesheet_directory_uri() . '/assets/optimized/hero/service-residential',
    ],
    'estimator_shortcode' => '[moving_estimator_message layout="medium" title="Get Residential Estimate" title_tag="h3"]',
    'details' => [
      ['icon' => 'home', 'title' => 'Whole-Home Moves', 'text' => 'From apartments to 5-bedroom homes—pads, runners, and careful loading every time.'],
      ['icon' => 'box', 'title' => 'Packing Options', 'text'  => 'Full or partial packing available. Ask about <a href="/packing-services-okc/">packing services OKC</a>.'],
      ['icon' => 'sofa', 'title' => 'Furniture Care',  'text' => 'Disassembly/reassembly and protective wrap—your furniture movers OKC.'],
    ],
    'faq_schema' => [
      [
        'q' => 'Do you offer packing for residential moves?',
        'a' => 'Yes. Choose full-home, fragile-only, or last-minute packing support so your belongings are labeled, wrapped, and ready for transport.',
      ],
      [
        'q' => 'Can you move large furniture or pianos?',
        'a' => 'Absolutely. Our residential movers bring the padding, ramps, and dollies required for bulky furniture, pianos, and heirloom pieces.',
      ],
      [
        'q' => 'Are you licensed and insured for home moves in OKC?',
        'a' => 'Yes. Bird Dog Moving is a licensed, insured moving company in Oklahoma City with trained crews and $2M+ coverage.',
      ],
    ],
  ],
  'commercial-movers-okc' => [
    'key'  => 'commercial',
    'name' => 'Commercial & Office Moving',
    'hero' => [
      'title'    => 'Office & Commercial Movers OKC',
      'subtitle' => 'Coordinated office moves with minimal downtime—trained crews, after-hours options.',
      'img'      => get_stylesheet_directory_uri() . '/assets/optimized/hero/service-commercial',
    ],
    'estimator_shortcode' => '[moving_estimator_message layout="medium" title="Get Office Move Estimate" title_tag="h3"]',
    'details' => [
      ['icon' => 'brief', 'title' => 'Office Relocations', 'text' => 'Cubicles, conference rooms, files—planned and protected.'],
      ['icon' => 'server', 'title' => 'IT & Equipment',     'text' => 'Careful handling for racks, printers, and specialty gear.'],
      ['icon' => 'clock', 'title'  => 'Off-Hours',          'text' => 'Evenings/weekends to reduce disruption.'],
    ],
    'faq_schema' => [
      [
        'q' => 'Do you offer after-hours or weekend office moves?',
        'a' => 'Yes. We routinely schedule evening and weekend commercial moves to minimize downtime for OKC businesses.',
      ],
      [
        'q' => 'Can you handle IT equipment and servers?',
        'a' => 'Our office movers pad, label, and secure racks, printers, and specialized equipment before transport.',
      ],
      [
        'q' => 'Will you coordinate with building management?',
        'a' => 'We work directly with property managers to reserve elevators, loading docks, and provide COI documents in advance.',
      ],
    ],
  ],
  'apartment-movers-okc' => [
    'key'  => 'apartment',
    'name' => 'Apartment Moving',
    'hero' => [
      'title'    => 'Apartment Movers OKC',
      'subtitle' => 'Stairs, elevators, loading zones—we navigate it daily across OKC.',
      'img'      => get_stylesheet_directory_uri() . '/assets/optimized/hero/service-apartment',
    ],
    'estimator_shortcode' => '[moving_estimator_message layout="medium" title="Get Apartment Estimate" title_tag="h3"]',
    'details' => [
      ['icon' => 'stairs', 'title' => 'Walk-ups & Elevators', 'text' => 'We coordinate with building management and parking windows.'],
      ['icon' => 'route',  'title' => 'Tight Access Pros',    'text' => 'Narrow halls and corners handled with finesse.'],
      ['icon' => 'bolt',   'title' => 'Same-Week Slots',      'text' => 'Ask about openings for fast turnarounds.'],
    ],
    'faq_schema' => [
      [
        'q' => 'Do you handle stairs and elevators?',
        'a' => 'Yes. Our apartment movers OKC teams work with stairs, elevators, loading zones, and tight hallways every day.',
      ],
      [
        'q' => 'How do estimates work for apartments?',
        'a' => 'Tell us your unit size, floors, and access. We provide a transparent quote with no pressure and no hidden fees.',
      ],
      [
        'q' => 'Can you move single items or just furniture?',
        'a' => 'Absolutely. Need a couch or dresser moved? Our team can handle one-off items or full apartment moves.',
      ],
      [
        'q' => 'What about parking and loading zones?',
        'a' => 'We plan load paths, reserve docks when required, and time elevator windows so moving day stays on schedule.',
      ],
      [
        'q' => 'Are you a licensed and insured moving company in Oklahoma City?',
        'a' => 'Yes. We are licensed, insured apartment movers in OKC and can provide certificates of insurance on request.',
      ],
    ],
  ],
  'junk-removal-okc' => [
    'key'  => 'junk',
    'name' => 'Junk Removal',
    'hero' => [
      'title'    => 'Junk Removal OKC',
      'subtitle' => 'Fast haul-away—garages, apartments, renovation debris, and more.',
      'img'      => get_stylesheet_directory_uri() . '/assets/optimized/hero/service-junk',
    ],
    'estimator_shortcode' => '[moving_estimator_message layout="medium" title="Get Junk Removal Estimate" title_tag="h3"]',
    'details' => [
      ['icon' => 'dump',     'title' => 'Cleanouts',           'text' => 'Garages, rentals, storage units—quick and tidy.'],
      ['icon' => 'recycle',  'title' => 'Responsible Disposal','text' => 'We prioritize donations and proper recycling.'],
      ['icon' => 'calendar', 'title' => 'Flexible Scheduling', 'text' => 'Weekday and weekend availability.'],
    ],
    'faq_schema' => [
      [
        'q' => 'What items do you take?',
        'a' => 'Furniture, mattresses, appliances, boxes, bagged trash, yard waste, and light construction debris. We can advise on restrictions for paint or chemicals.',
      ],
      [
        'q' => 'Do you offer same-day junk removal?',
        'a' => 'Often, yes—especially on weekdays. Call early to check crew availability for same-day service in OKC.',
      ],
      [
        'q' => 'How is junk removal pricing calculated?',
        'a' => 'Pricing is based on volume, weight, and access. We provide a clear estimate up front before we load anything.',
      ],
      [
        'q' => 'Do you donate or recycle items?',
        'a' => 'Whenever possible. We prioritize donation and responsible recycling before disposal.',
      ],
      [
        'q' => 'Is your team licensed and insured?',
        'a' => 'Yes. We’re licensed and insured for haul-away in the OKC area and protect floors and doorways during in-home removals.',
      ],
    ],
  ],
  'specialty-moving-okc' => [
    'key'  => 'specialty',
    'name' => 'Specialty & Delivery',
    'hero' => [
      'title'    => 'Specialty Moving OKC',
      'subtitle' => 'Pianos, antiques, safes, fitness gear—precision handling by trained pros.',
      'img'      => get_stylesheet_directory_uri() . '/assets/optimized/hero/service-specialty',
    ],
    'estimator_shortcode' => '[moving_estimator_message layout="medium" title="Get Specialty Estimate" title_tag="h3"]',
    'details' => [
      ['icon' => 'piano',  'title' => 'Pianos & Large Items',    'text' => 'Extra protection and proper equipment.'],
      ['icon' => 'shield', 'title' => 'High-Value Care',         'text' => 'Antiques and heirlooms handled with white-glove attention.'],
      ['icon' => 'hand',   'title' => 'Single-Item Delivery',    'text' => 'Need just one heavy item moved? We can help.'],
    ],
    'faq_schema' => [
      [
        'q' => 'Do you move pianos and safes?',
        'a' => 'Yes. Our specialty movers OKC teams use the right equipment and protection for pianos, safes, fitness gear, and other heavy or delicate items.',
      ],
      [
        'q' => 'How do you protect antiques and high-value pieces?',
        'a' => 'We blanket wrap, shrink wrap, and add corner guards, runners, and item-specific protection for antiques and artwork.',
      ],
      [
        'q' => 'Can you handle stairs or tight turns?',
        'a' => 'We plan the path in advance, protect surfaces, and assign the right crew size to navigate stairs and narrow spaces safely.',
      ],
      [
        'q' => 'Do you offer single-item delivery?',
        'a' => 'Yes—perfect for a piano, safe, or one heavy piece. Start with a free estimate and we’ll schedule quickly.',
      ],
      [
        'q' => 'Are you licensed and insured?',
        'a' => 'Yes. We’re licensed and insured movers in OKC and can provide a Certificate of Insurance (COI) when required.',
      ],
    ],
  ],
];

$service = $SERVICES[$page_slug] ?? $SERVICES['residential-movers-okc'];
$faq_schema = $service['faq_schema'] ?? [];

$faq_markup = '';
if ($service['key'] === 'apartment') {
  ob_start();
  ?>
  <section class="bd-faq service-faq" aria-labelledby="apt-faq-title">
    <div class="l-container">
      <h2 id="apt-faq-title" class="section__title">Apartment Moving FAQs</h2>
      <details class="contact-faq__item">
        <summary>Do you handle stairs and elevators?</summary>
        <div class="contact-faq__answer">
          <p>Yes. Our <strong>apartment movers OKC</strong> teams work with stairs, elevators, loading zones, and tight hallways every day. We coordinate with building management when needed.</p>
        </div>
      </details>
      <details class="contact-faq__item">
        <summary>How do estimates work for apartments?</summary>
        <div class="contact-faq__answer">
          <p>Tell us your unit size, floors, and access. We’ll provide a transparent quote—no pressure. Start with a <a href="/contact/">free moving estimate OKC</a> or see our <a href="/pricing/">transparent moving rates</a>.</p>
        </div>
      </details>
      <details class="contact-faq__item">
        <summary>Can you move single items or just furniture?</summary>
        <div class="contact-faq__answer">
          <p>Absolutely. Need a couch or dresser moved? Our team can handle one-off items, too. For oversized or delicate pieces, see <a href="/specialty-moving-okc/">specialty moving in OKC</a>.</p>
        </div>
      </details>
      <details class="contact-faq__item">
        <summary>What about parking and loading zones?</summary>
        <div class="contact-faq__answer">
          <p>We’ll plan load paths, reserve docks where required, and time elevator windows—so moving day stays on schedule.</p>
        </div>
      </details>
      <details class="contact-faq__item">
        <summary>Are you a licensed and insured moving company in Oklahoma City?</summary>
        <div class="contact-faq__answer">
          <p>Yes. We’re a licensed, insured <strong>moving company in Oklahoma City</strong>. Certificates of insurance available on request.</p>
        </div>
      </details>
    </div>
  </section>
  <?php
  $faq_markup = ob_get_clean();
}
if ($service['key'] === 'junk') {
  ob_start();
  ?>
  <section class="bd-faq service-faq" aria-labelledby="junk-faq-title">
    <div class="l-container">
      <h2 id="junk-faq-title" class="section__title">Junk Removal FAQs</h2>
      <details class="contact-faq__item">
        <summary>What items do you take?</summary>
        <div class="contact-faq__answer">
          <p>Furniture, mattresses, appliances, boxes, bagged trash, yard waste, and light construction debris. Ask about restrictions for paint, chemicals, or hazardous materials.</p>
        </div>
      </details>
      <details class="contact-faq__item">
        <summary>Do you offer same-day junk removal?</summary>
        <div class="contact-faq__answer">
          <p>Often, yes—especially on weekdays. Call early to check crew availability for same-day service in OKC.</p>
        </div>
      </details>
      <details class="contact-faq__item">
        <summary>How is pricing calculated?</summary>
        <div class="contact-faq__answer">
          <p>Pricing is based on volume, weight, and access. We’ll give you a clear estimate up front. See <a href="/pricing/">transparent moving &amp; junk removal rates</a> or <a href="/contact/">request a free estimate</a>.</p>
        </div>
      </details>
      <details class="contact-faq__item">
        <summary>Do you donate or recycle?</summary>
        <div class="contact-faq__answer">
          <p>Whenever possible. We prioritize donation and responsible recycling before disposal.</p>
        </div>
      </details>
      <details class="contact-faq__item">
        <summary>Is your team licensed and insured?</summary>
        <div class="contact-faq__answer">
          <p>Yes. We’re licensed &amp; insured for haul-away in the OKC area. We protect floors and doorways during in-home removals.</p>
        </div>
      </details>
    </div>
  </section>
  <?php
  $faq_markup = ob_get_clean();
}
if ($service['key'] === 'specialty') {
  ob_start();
  ?>
  <section class="bd-faq service-faq" aria-labelledby="spec-faq-title">
    <div class="l-container">
      <h2 id="spec-faq-title" class="section__title">Specialty Moving FAQs</h2>
      <details class="contact-faq__item">
        <summary>Do you move pianos and safes?</summary>
        <div class="contact-faq__answer">
          <p>Yes. Our <strong>specialty movers OKC</strong> teams use the right equipment and protection for pianos, safes, fitness gear, and other heavy or delicate items.</p>
        </div>
      </details>
      <details class="contact-faq__item">
        <summary>How do you protect antiques and high-value pieces?</summary>
        <div class="contact-faq__answer">
          <p>Blanket wrap, shrink wrap, corner guards, runners, and item-specific protection. We can create custom plans for heirlooms and artwork.</p>
        </div>
      </details>
      <details class="contact-faq__item">
        <summary>Can you handle stairs or tight turns?</summary>
        <div class="contact-faq__answer">
          <p>We plan the path in advance, protect surfaces, and assign the right crew size to navigate stairs and narrow spaces safely.</p>
        </div>
      </details>
      <details class="contact-faq__item">
        <summary>Do you offer single-item delivery?</summary>
        <div class="contact-faq__answer">
          <p>Yes—perfect for a piano, safe, or one heavy piece. Start with a <a href="/contact/">free estimate</a> and we’ll schedule quickly.</p>
        </div>
      </details>
      <details class="contact-faq__item">
        <summary>Are you licensed and insured?</summary>
        <div class="contact-faq__answer">
          <p>Yes. We’re licensed &amp; insured movers in OKC and can provide a Certificate of Insurance (COI) when required.</p>
        </div>
      </details>
    </div>
  </section>
  <?php
  $faq_markup = ob_get_clean();
}
?>

<main id="main" class="site-main" role="main">
  <section class="bd-hero">
    <?php
    $hero_base = $service['hero']['img'] ?? '';
    if ($hero_base) :
    ?>
      <picture class="bd-hero__bg" aria-hidden="true">
        <source type="image/webp" srcset="<?php echo esc_url($hero_base); ?>-sm.webp 640w, <?php echo esc_url($hero_base); ?>-md.webp 1024w, <?php echo esc_url($hero_base); ?>-lg.webp 1600w" sizes="(max-width:600px) 100vw, (max-width:1200px) 90vw, 1600px">
        <img src="<?php echo esc_url($hero_base); ?>-lg.jpg" srcset="<?php echo esc_url($hero_base); ?>-sm.jpg 640w, <?php echo esc_url($hero_base); ?>-md.jpg 1024w, <?php echo esc_url($hero_base); ?>-lg.jpg 1600w" sizes="(max-width:600px) 100vw, (max-width:1200px) 90vw, 1600px" alt="" width="1600" height="900" decoding="async" loading="eager">
      </picture>
    <?php endif; ?>
    <div class="l-container">
      <h1><?php echo esc_html($service['hero']['title']); ?></h1>
      <p class="bd-hero__subtitle"><?php echo wp_kses_post($service['hero']['subtitle']); ?> <?php /* SEO nudge once: local movers OKC, moving company in Oklahoma City */ ?></p>
      <div class="bd-hero__actions">
        <a class="bd-btn" href="/contact/">Get My Free Estimate</a>
        <a class="bd-btn bd-btn--secondary" href="tel:+1<?php echo esc_attr($phone_href); ?>">Call Us: <?php echo esc_html($phone_raw); ?></a>
      </div>
    </div>
  </section>

  <section class="section section--surface" aria-label="Trusted by leading review platforms">
    <div class="l-container">
      <div class="trust-bar" role="list">
        <div class="trust-bar__item" role="listitem">
          <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/img/badges/bbb.svg'); ?>" alt="BBB Accredited Business" loading="lazy" width="120" height="48">
          <p>BBB Accredited</p>
        </div>
        <div class="trust-bar__item" role="listitem">
          <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/img/badges/google-reviews.png'); ?>" alt="Over 100 five-star Google reviews" loading="lazy" width="120" height="48">
          <p>100+ 5-Star Reviews</p>
        </div>
        <div class="trust-bar__item" role="listitem">
          <span class="trust-bar__icon" role="img" aria-label="Licensed and insured movers"><?php echo bd_icon('shield', 48); ?></span>
          <p>Licensed &amp; Insured</p>
        </div>
      </div>
    </div>
  </section>

  <section class="service-why l-section section--surface" aria-labelledby="why-title">
    <div class="l-container">
      <h2 id="why-title" class="service-why__title">Why Choose Bird Dog for Your OKC Move</h2>
      <div class="service-why__grid" role="list">
        <div class="service-why-item" role="listitem">
          <div class="service-why-item__icon" aria-hidden="true"><?php echo bd_icon('shield'); ?></div>
          <div class="service-why-item__content">
            <h3>Licensed &amp; Insured</h3>
            <p>Your move is fully protected with proper licensing and comprehensive insurance coverage.</p>
          </div>
        </div>
        <div class="service-why-item" role="listitem">
          <div class="service-why-item__icon" aria-hidden="true"><?php echo bd_icon('route'); ?></div>
          <div class="service-why-item__content">
            <h3>Local Expertise</h3>
            <p>We know Oklahoma City neighborhoods, traffic patterns, and the most efficient routes.</p>
          </div>
        </div>
        <div class="service-why-item" role="listitem">
          <div class="service-why-item__icon" aria-hidden="true"><?php echo bd_icon('box'); ?></div>
          <div class="service-why-item__content">
            <h3>Transparent Pricing</h3>
            <p>Clear, upfront quotes with no hidden fees.</p>
          </div>
        </div>
        <div class="service-why-item" role="listitem">
          <div class="service-why-item__icon" aria-hidden="true"><?php echo bd_icon('hand'); ?></div>
          <div class="service-why-item__content">
            <h3>Professional Crews</h3>
            <p>Trained movers who handle your belongings with care and respect.</p>
          </div>
        </div>
        <div class="service-why-item" role="listitem">
          <div class="service-why-item__icon" aria-hidden="true"><?php echo bd_icon('clock'); ?></div>
          <div class="service-why-item__content">
            <h3>Flexible Scheduling</h3>
            <p>We work around your timeline, including evenings and weekends.</p>
          </div>
        </div>
      </div>
      <p style="margin-top:var(--space-md);max-width:70ch">Bird Dog Moving is a licensed and insured <?php echo esc_html(strtolower($service['name'])); ?> provider serving OKC. Our team of professional movers handles every job with care, ensuring a stress-free experience—local movers OKC with transparent, straightforward pricing.</p>
    </div>
  </section>

  <section class="service-types l-section section--light" aria-labelledby="types-title">
    <div class="l-container">
      <h2 id="types-title" class="service-types__title">What Our <?php echo esc_html($service['name']); ?> Includes</h2>
      <div class="service-types__grid">
        <?php foreach (($service['details'] ?? []) as $card) : ?>
          <div class="service-type-card">
            <div class="service-type-card__icon" aria-hidden="true"><?php echo bd_icon($card['icon'] ?? 'default', 48); ?></div>
            <h3><?php echo esc_html($card['title']); ?></h3>
            <p><?php echo wp_kses_post($card['text']); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section section--surface service-tools" id="estimate" aria-labelledby="tools-title">
    <div class="l-container">
      <header class="section__header section__header--centered">
        <h2 id="tools-title" class="section__title">Plan Your Move</h2>
        <p class="section__lead">Get an instant estimate, checklists, and local tips.</p>
      </header>
      <div class="svcs__grid svcs__grid--primary">
        <article class="svcs-card">
          <div class="svcs-card__body">
            <h3 class="svcs-card__title">Get an Estimate</h3>
            <p class="svcs-card__excerpt">Fast, no-pressure pricing for your <?php echo esc_html(strtolower($service['key']) === 'commercial' ? 'office' : 'home'); ?>.</p>
            <?php echo do_shortcode($service['estimator_shortcode']); ?>
          </div>
        </article>
        <article class="svcs-card">
          <div class="svcs-card__body">
            <h3 class="svcs-card__title">Moving Checklist</h3>
            <p class="svcs-card__excerpt">Stay on track from 6 weeks out to move day.</p>
            <a class="svcs-card__link" href="/resources/moving-checklist-okc/">Open Checklist →</a>
          </div>
        </article>
        <article class="svcs-card">
          <div class="svcs-card__body">
            <h3 class="svcs-card__title">Local Tips</h3>
            <p class="svcs-card__excerpt">Neighborhood parking, elevator windows, and more.</p>
            <a class="svcs-card__link" href="/blog/">See Moving Tips →</a>
          </div>
        </article>
      </div>
      <div class="svcs__hero-ctas" style="margin-top:var(--space-lg);">
        <a class="bd-btn bd-btn--accent" href="/pricing/">See transparent moving rates</a>
        <a class="bd-btn bd-btn--secondary" href="/contact/">Schedule your moving estimate</a>
      </div>
    </div>
  </section>

  <section class="section section--surface bd-section bd-section--pad" aria-labelledby="process-title">
    <div class="bd-container" style="max-width:1100px;margin:0 auto;">
      <header class="bd-section__header" style="text-align:center;margin-bottom:var(--space-2xl);">
        <h2 id="process-title" class="bd-section__title">How Our Service Works</h2>
        <p class="bd-section__lead">Three simple steps to a stress-free move.</p>
      </header>
      <div class="bd-services__grid bd-services__grid--cols-3" style="display:grid;gap:var(--space-lg);grid-template-columns:repeat(auto-fit,minmax(280px,1fr));">
        <article class="bd-card">
          <p class="bd-card__meta">Step 1</p>
          <h3 class="bd-card__title">Get Your Free Estimate</h3>
          <p class="bd-card__text">Tell us about your move and receive a transparent estimate with no obligation.</p>
        </article>
        <article class="bd-card">
          <p class="bd-card__meta">Step 2</p>
          <h3 class="bd-card__title">Schedule Your Move</h3>
          <p class="bd-card__text">Choose a date that works for you. We'll confirm details and send your crew.</p>
        </article>
        <article class="bd-card">
          <p class="bd-card__meta">Step 3</p>
          <h3 class="bd-card__title">Relax &amp; Settle In</h3>
          <p class="bd-card__text">Our professional crew handles the heavy lifting while you enjoy your new space.</p>
        </article>
      </div>
      <div class="bd-section__cta" style="margin-top:var(--space-2xl);text-align:center;">
        <a class="bd-btn bd-btn--primary" href="/contact/">Start Your Move Today</a>
      </div>
    </div>
  </section>

  <?php if (have_posts()) : while (have_posts()) :
    the_post();
    if (get_the_content()) :
  ?>
      <section class="service-prose l-section section--light" aria-labelledby="about-service-title">
        <div class="l-container">
          <h2 id="about-service-title">About Our <?php echo esc_html($service['name']); ?> in Oklahoma City</h2>
          <div class="service-prose__content"><?php the_content(); ?></div>
        </div>
      </section>
  <?php
    endif;
  endwhile;
endif;
?>

  <?php if ($faq_markup) : ?>
    <?php echo $faq_markup; ?>
  <?php endif; ?>

  <section class="section section--surface testimonials-v2">
    <div class="l-container">
      <header class="section__header section__header--centered">
        <div class="section__eyebrow">Reviews</div>
        <h2 class="section__title">What Our Customers Say</h2>
        <p class="section__lead">Real reviews from Oklahoma City neighbors</p>
      </header>
      <?php echo do_shortcode('[bd_reviews]'); ?>
    </div>
  </section>

  <section class="bd-cta">
    <div class="l-container">
      <h2>Ready for a Smooth Move? Get a Free Quote Today.</h2>
      <p>Your new place is waiting. Let our friendly, professional team make getting there the easiest part—free moving estimate OKC with <a href="/pricing/">transparent rates</a>.</p>
      <a class="bd-btn" href="/contact/">Get a Free Quote Now</a>
    </div>
  </section>
</main>

<?php
$service_schema = [
  '@context'    => 'https://schema.org',
  '@type'       => 'Service',
  'name'        => $service['name'],
  'serviceType' => $service['name'],
  'url'         => get_permalink(),
  'areaServed'  => [
    '@type' => 'City',
    'name'  => 'Oklahoma City',
  ],
  'provider'    => [
    '@type'        => 'MovingCompany',
    'name'         => $brand,
    'telephone'    => $phone_raw,
    'url'          => home_url('/'),
    'address'      => [
      '@type'           => 'PostalAddress',
      'addressLocality' => 'Oklahoma City',
      'addressRegion'   => 'OK',
    ],
    'contactPoint' => [
      '@type'         => 'ContactPoint',
      'telephone'     => $phone_raw,
      'contactType'   => 'customer service',
      'areaServed'    => 'US-OK',
      'availableLanguage' => [ 'English' ],
    ],
  ],
];

$breadcrumb_schema = [
  '@context'        => 'https://schema.org',
  '@type'           => 'BreadcrumbList',
  'itemListElement' => [
    [
      '@type'    => 'ListItem',
      'position' => 1,
      'name'     => 'Home',
      'item'     => home_url('/'),
    ],
    [
      '@type'    => 'ListItem',
      'position' => 2,
      'name'     => $service['name'],
      'item'     => get_permalink(),
    ],
  ],
];

$local_business_schema = [
  '@context' => 'https://schema.org',
  '@type'    => 'MovingCompany',
  'name'     => $brand,
  'url'      => home_url('/'),
  'telephone'=> $phone_raw,
  'areaServed' => [
    '@type' => 'City',
    'name'  => 'Oklahoma City',
  ],
];

$faq_schema_payload = [];
if ( ! empty( $faq_schema ) ) {
  $questions = [];
  foreach ( $faq_schema as $faq_item ) {
    if ( empty( $faq_item['q'] ) || empty( $faq_item['a'] ) ) {
      continue;
    }
    $questions[] = [
      '@type' => 'Question',
      'name'  => wp_strip_all_tags( $faq_item['q'] ),
      'acceptedAnswer' => [
        '@type' => 'Answer',
        'text'  => wp_strip_all_tags( $faq_item['a'] ),
      ],
    ];
  }
  if ( ! empty( $questions ) ) {
    $faq_schema_payload = [
      '@context'    => 'https://schema.org',
      '@type'       => 'FAQPage',
      'mainEntity'  => $questions,
    ];
  }
}

$json_options = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT;
?>
<script type="application/ld+json">
<?php echo wp_json_encode( $service_schema, $json_options ); ?>
</script>
<script type="application/ld+json">
<?php echo wp_json_encode( $breadcrumb_schema, $json_options ); ?>
</script>
<script type="application/ld+json">
<?php echo wp_json_encode( $local_business_schema, $json_options ); ?>
</script>
<?php if ( ! empty( $faq_schema_payload ) ) : ?>
<script type="application/ld+json">
<?php echo wp_json_encode( $faq_schema_payload, $json_options ); ?>
</script>
<?php endif; ?>

<?php get_footer(); ?>

