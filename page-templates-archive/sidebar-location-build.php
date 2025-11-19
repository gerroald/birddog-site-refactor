<!--You are building the Bird Dog Moving “Movers in Edmond, OK” page.

[Include my standard brand/design instructions here]

Then apply the following non-negotiable directive for all location pages:
<<PASTE DIRECTIVE ABOVE>>

# JSON-LD schema template for your neighborhood pages (with local favorites sidebar)

Use this on each **Bird Dog** location/neighborhood page. It models:

- The page (WebPage) about a Place (neighborhood).
- Your business (MovingCompany/LocalBusiness) serving that area.
- An ItemList of **LocalBusiness** entities (the sidebar “Local Favorites”), optionally with coupons/offers.
- Safe link attributes for sponsored listings.

### 1) Page-level JSON-LD (put once per neighborhood page)

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebPage",
      "@id": "https://birddogmoving.com/oklahoma-city/nichols-hills/",
      "url": "https://birddogmoving.com/oklahoma-city/nichols-hills/",
      "name": "Movers in Nichols Hills, OK | Bird Dog Moving",
      "isPartOf": {"@id": "https://birddogmoving.com/#site"},
      "about": {
        "@type": "Place",
        "name": "Nichols Hills, Oklahoma",
        "address": {"@type": "PostalAddress", "addressLocality": "Nichols Hills", "addressRegion": "OK", "addressCountry": "US"}
      },
      "mentions": [
        {"@id": "https://birddogmoving.com/#company"},
        {"@id": "https://birddogmoving.com/oklahoma-city/nichols-hills/#local-favorites"}
      ],
      "primaryImageOfPage": "https://birddogmoving.com/assets/img/nichols-hills-hero.jpg"
    },
    {
      "@type": ["MovingCompany","LocalBusiness"],
      "@id": "https://birddogmoving.com/#company",
      "name": "Bird Dog Moving",
      "areaServed": [
        {"@type": "City", "name": "Oklahoma City"},
        {"@type": "AdministrativeArea", "name": "Oklahoma"},
        {"@type": "Place", "name": "Nichols Hills"}
      ],
      "url": "https://birddogmoving.com/",
      "telephone": "+1-405-555-0123",
      "image": "https://birddogmoving.com/assets/img/logo.png",
      "priceRange": "$$",
      "sameAs": [
        "https://www.google.com/maps?cid=YOUR_CID",
        "https://www.facebook.com/birddogmoving",
        "https://www.instagram.com/birddogmoving"
      ],
      "hasOfferCatalog": {
        "@type": "OfferCatalog",
        "name": "Moving Services",
        "itemListElement": [
          {"@type": "Offer", "itemOffered": {"@type":"Service","name":"Residential Moving"}},
          {"@type": "Offer", "itemOffered": {"@type":"Service","name":"Apartment Moving"}},
          {"@type": "Offer", "itemOffered": {"@type":"Service","name":"Office Moving"}}
        ]
      }
    }
  ]
}
</script>

<!--**2) Sidebar “Local Favorites” as an ItemList (include on each page)**

<script type="application/ld+json" id="local-favorites-jsonld">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "@id": "https://birddogmoving.com/oklahoma-city/nichols-hills/#local-favorites",
  "name": "Local Favorites in Nichols Hills",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "item": {
        "@type": "LocalBusiness",
        "name": "The Garage Burgers & Beer",
        "url": "https://thegarageburgers.com/",
        "address": {"@type":"PostalAddress","addressLocality":"Nichols Hills","addressRegion":"OK","addressCountry":"US"},
        "areaServed": "Nichols Hills, OK",
        "offers": {
          "@type": "Offer",
          "price": "0",
          "priceCurrency": "USD",
          "category": "coupon",
          "description": "Welcome to the neighborhood: 10% off with Bird Dog Moving card.",
          "availabilityEnds": "2025-12-31"
        }
      }
    },
    {
      "@type": "ListItem",
      "position": 2,
      "item": {
        "@type":"LocalBusiness",
        "name":"Green House Floral",
        "url":"https://greenhousefloralokc.com/",
        "address":{"@type":"PostalAddress","addressLocality":"Nichols Hills","addressRegion":"OK","addressCountry":"US"},
        "areaServed":"Nichols Hills, OK"
      }
    }
  ]
}
</script>

<!--3) PHP snippet to render the sidebar list + safe links

<?php
// _sidebar-local-favorites.php
// Expected $locals array per page. Example:
/*
$locals = [
  [
    "name" => "The Garage Burgers & Beer",
    "url"  => "https://thegarageburgers.com/",
    "type" => "Restaurant",
    "coupon" => [
      "text" => "10% off with Bird Dog welcome card",
      "expires" => "2025-12-31"
    ],
    "sponsored" => true
  ],
  [
    "name" => "Green House Floral",
    "url"  => "https://greenhousefloralokc.com/",
    "type" => "Retail",
    "sponsored" => false
  ]
];
$neighborhood = "Nichols Hills";
$page_url = "https://birddogmoving.com/oklahoma-city/nichols-hills/";
*/
?>

<aside class="bd-sidebar bd-sidebar--favorites" aria-labelledby="local-favorites-heading">
  <h2 id="local-favorites-heading" class="bd-sidebar__title">Local Favorites in <?= htmlspecialchars($neighborhood) ?></h2>
  <ul class="bd-favorites">
    <?php foreach ($locals as $i => $b): ?>
      <li class="bd-favorites__item">
        <a class="bd-favorites__link"
           href="<?= htmlspecialchars($b['url']) ?>"
           <?php if (!empty($b['sponsored'])): ?>rel="sponsored nofollow"<?php else: ?>rel="noopener"<?php endif; ?>
           target="_blank">
           <?= htmlspecialchars($b['name']) ?>
        </a>
        <?php if (!empty($b['coupon'])): ?>
          <div class="bd-favorites__coupon"><?= htmlspecialchars($b['coupon']['text']) ?></div>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
</aside>

<?php
// JSON-LD builder for the ItemList
$itemList = [
  "@context" => "https://schema.org",
  "@type" => "ItemList",
  "@id" => $page_url . "#local-favorites",
  "name" => "Local Favorites in " . $neighborhood,
  "itemListElement" => []
];

foreach ($locals as $idx => $b) {
  $item = [
    "@type" => "ListItem",
    "position" => $idx + 1,
    "item" => [
      "@type" => "LocalBusiness",
      "name"  => $b["name"],
      "url"   => $b["url"],
      "areaServed" => $neighborhood . ", OK"
    ]
  ];
  if (!empty($b["coupon"])) {
    $item["item"]["offers"] = [
      "@type" => "Offer",
      "price" => "0",
      "priceCurrency" => "USD",
      "category" => "coupon",
      "description" => $b["coupon"]["text"],
      "availabilityEnds" => $b["coupon"]["expires"] ?? null
    ];
  }
  $itemList["itemListElement"][] = $item;
}
?>
<script type="application/ld+json">
<?= json_encode($itemList, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
</script>

<!--Gotcha — here’s a drop-in meta-directive you can paste at the top or bottom of any page-build prompt so your builder must include the LGMM Local Favorites sidebar on every location/neighborhood page. It’s non-negotiable, precise, and still leaves design freedom around the module.

⸻

LGMM (Local Favorites) — Non-Negotiable Sidebar Directive for Location Pages

This is a MANDATORY requirement for every location/neighborhood page.
You must include the LGMM Local Favorites sidebar and JSON-LD exactly as specified below.
You may style wrappers/spacing to match the theme, but do not alter the data model, rel attributes, or JSON-LD structure.
If a page is not a location/neighborhood page, ignore this directive.

Scope & Placement
   •   Place the LGMM sidebar in the right column (or below main content on mobile) of all location/neighborhood pages.
   •   Show 2–6 real local businesses (Tier 1–2 preferred). If none are ready, show a “Coming soon — local favorites being added” card but do not output JSON-LD until ≥1 item exists.

Editorial Rules
   •   Each item: name + link (new tab), optional short blurb (1 line), optional coupon.
   •   Rel attributes: paid/affiliate = rel="sponsored nofollow"; editorial mention = rel="noopener".
   •   Uniqueness: vary wording per page; don’t paste the exact same list to multiple neighborhoods.
   •   Quantity: 2–6 items; don’t exceed 8.

⸻

✅ WordPress/PHP Implementation (preferred)

1) Sidebar partial (_sidebar-local-favorites.php)
<?php
// Inputs required per page:
$neighborhood = $neighborhood ?? "Nichols Hills";
$page_url     = $page_url ?? "https://birddogmoving.com/oklahoma-city/nichols-hills/";
$locals       = $locals ?? [
  [
    "name" => "The Garage Burgers & Beer",
    "url"  => "https://thegarageburgers.com/",
    "type" => "Restaurant",
    "coupon" => ["text" => "10% off with Bird Dog welcome card", "expires" => "2025-12-31"],
    "sponsored" => true
  ],
  [
    "name" => "Green House Floral",
    "url"  => "https://greenhousefloralokc.com/",
    "type" => "Retail",
    "sponsored" => false
  ]
];
?>

<aside class="bd-sidebar bd-sidebar--favorites" aria-labelledby="local-favorites-heading">
  <h2 id="local-favorites-heading" class="bd-sidebar__title">
    Local Favorites in <?= htmlspecialchars($neighborhood) ?>
  </h2>

  <?php if (!empty($locals)) : ?>
  <ul class="bd-favorites">
    <?php foreach ($locals as $i => $b): ?>
      <li class="bd-favorites__item">
        <a class="bd-favorites__link"
           href="<?= htmlspecialchars($b['url']) ?>"
           <?php if (!empty($b['sponsored'])): ?>
             rel="sponsored nofollow"
           <?php else: ?>
             rel="noopener"
           <?php endif; ?>
           target="_blank">
           <?= htmlspecialchars($b['name']) ?>
        </a>
        <?php if (!empty($b['coupon']['text'])): ?>
          <div class="bd-favorites__coupon"><?= htmlspecialchars($b['coupon']['text']) ?></div>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php else: ?>
    <div class="bd-favorites__empty">Coming soon — local favorites being added.</div>
  <?php endif; ?>
</aside>

<!--2) JSON-LD builder (print only if $locals has ≥1 item)
<?php if (!empty($locals)): 
  $itemList = [
    "@context" => "https://schema.org",
    "@type" => "ItemList",
    "@id" => rtrim($page_url, "/") . "#local-favorites",
    "name" => "Local Favorites in " . $neighborhood,
    "itemListElement" => []
  ];

  foreach ($locals as $idx => $b) {
    $entry = [
      "@type" => "ListItem",
      "position" => $idx + 1,
      "item" => [
        "@type" => "LocalBusiness",
        "name"  => $b["name"],
        "url"   => $b["url"],
        "areaServed" => $neighborhood . ", OK",
      ]
    ];
    if (!empty($b["coupon"]["text"])) {
      $entry["item"]["offers"] = [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD",
        "category" => "coupon",
        "description" => $b["coupon"]["text"],
        "availabilityEnds" => $b["coupon"]["expires"] ?? null
      ];
    }
    $itemList["itemListElement"][] = $entry;
  }
?>
<script type="application/ld+json">
<?= json_encode($itemList, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
</script>
<?php endif; ?>
3) Page-level JSON-LD (graph) — include once per location page
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebPage",
      "@id": "PAGE_CANONICAL_URL",
      "url": "PAGE_CANONICAL_URL",
      "name": "Movers in {{CITY/NEIGHBORHOOD}}, OK | Bird Dog Moving",
      "isPartOf": {"@id": "https://birddogmoving.com/#site"},
      "about": {
        "@type": "Place",
        "name": "{{CITY/NEIGHBORHOOD}}, Oklahoma",
        "address": {"@type": "PostalAddress", "addressLocality": "{{CITY/NEIGHBORHOOD}}", "addressRegion": "OK", "addressCountry": "US"}
      },
      "mentions": [
        {"@id": "https://birddogmoving.com/#company"},
        {"@id": "PAGE_CANONICAL_URL#local-favorites"}
      ]
    },
    {
      "@type": ["MovingCompany","LocalBusiness"],
      "@id": "https://birddogmoving.com/#company",
      "name": "Bird Dog Moving",
      "url": "https://birddogmoving.com/",
      "telephone": "+1-405-535-4554",
      "areaServed": [{"@type":"City","name":"Oklahoma City"},{"@type":"AdministrativeArea","name":"Oklahoma"},{"@type":"Place","name":"{{CITY/NEIGHBORHOOD}}"}],
      "image": "https://birddogmoving.com/assets/img/logo.png",
      "priceRange": "$$",
      "sameAs": ["https://www.google.com/maps?cid=YOUR_CID","https://www.facebook.com/birddogmoving","https://www.instagram.com/birddogmoving"]
    }
  ]
}
</script>
<!--Acceptance tests (PHP path):
   •   Sidebar renders with 2–6 items (or the “coming soon” fallback).
   •   Sponsored items output rel="sponsored nofollow".
   •   JSON-LD only renders when ≥1 item exists; includes ItemList with @id = {page}#local-favorites.
   •   No other site components are altered without explicit approval.

⸻

✅ Static/Headless (no PHP) Fallback

When you can’t run PHP, hard-code the sidebar list and JSON-LD. Keep the same rules.
<aside class="bd-sidebar bd-sidebar--favorites" aria-labelledby="local-favorites-heading">
  <h2 id="local-favorites-heading" class="bd-sidebar__title">Local Favorites in {{CITY/NEIGHBORHOOD}}</h2>
  <ul class="bd-favorites">
    <li class="bd-favorites__item">
      <a class="bd-favorites__link" href="https://thegarageburgers.com/" rel="sponsored nofollow" target="_blank">
        The Garage Burgers & Beer
      </a>
      <div class="bd-favorites__coupon">10% off with Bird Dog welcome card</div>
    </li>
    <li class="bd-favorites__item">
      <a class="bd-favorites__link" href="https://greenhousefloralokc.com/" rel="noopener" target="_blank">
        Green House Floral
      </a>
    </li>
  </ul>
</aside>

<script type="application/ld+json" id="local-favorites-jsonld">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "@id": "PAGE_CANONICAL_URL#local-favorites",
  "name": "Local Favorites in {{CITY/NEIGHBORHOOD}}",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "item": {
        "@type": "LocalBusiness",
        "name": "The Garage Burgers & Beer",
        "url": "https://thegarageburgers.com/",
        "areaServed": "{{CITY/NEIGHBORHOOD}}, OK",
        "offers": {"@type":"Offer","price":"0","priceCurrency":"USD","category":"coupon","description":"10% off with Bird Dog welcome card","availabilityEnds":"2025-12-31"}
      }
    },
    {
      "@type": "ListItem",
      "position": 2,
      "item": {
        "@type": "LocalBusiness",
        "name": "Green House Floral",
        "url": "https://greenhousefloralokc.com/",
        "areaServed": "{{CITY/NEIGHBORHOOD}}, OK"
      }
    }
  ]
}
</script>
<!--Acceptance tests (static path):
   •   2–6 items render; sponsored vs editorial rel attributes correct.
   •   Single ItemList JSON-LD present; @id = {page}#local-favorites.
   •   No other components modified.

⸻

Guardrails (apply to all implementations)
   •   Do not exceed 8 items.
   •   Do not output JSON-LD when there are zero items.
   •   Do not change rel logic, @type values, or @id pattern.
   •   Do not reuse identical lists on multiple neighborhoods; vary content or copy.
   •   Do not modify any other page or component without explicit approval.

⸻

If you want, I can also give you a tiny WP shortcode wrapper (e.g., [bd_lgmm neighborhood="Nichols Hills"]) that calls the partial and prints JSON-LD only when items exist.

Common Partials (drop these once into your theme)

_sidebar-local-favorites.php  ✅ LGMM
<?php
// Required per page before include():
// $neighborhood (string), $page_url (canonical URL), $locals (array of businesses)
$neighborhood = $neighborhood ?? "CITY OR NEIGHBORHOOD";
$page_url     = rtrim($page_url ?? get_permalink(), "/");

?>
<aside class="bd-sidebar bd-sidebar--favorites" aria-labelledby="local-favorites-heading">
  <h2 id="local-favorites-heading" class="bd-sidebar__title">
    Local Favorites in <?= htmlspecialchars($neighborhood) ?>
  </h2>

  <?php if (!empty($locals)): ?>
  <ul class="bd-favorites">
    <?php foreach ($locals as $i => $b): ?>
      <li class="bd-favorites__item">
        <a class="bd-favorites__link"
           href="<?= htmlspecialchars($b['url']) ?>"
           <?php if (!empty($b['sponsored'])): ?>rel="sponsored nofollow"<?php else: ?>rel="noopener"<?php endif; ?>
           target="_blank"><?= htmlspecialchars($b['name']) ?></a>
        <?php if (!empty($b['coupon']['text'])): ?>
          <div class="bd-favorites__coupon"><?= htmlspecialchars($b['coupon']['text']) ?></div>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php else: ?>
    <div class="bd-favorites__empty">Coming soon — local favorites being added.</div>
  <?php endif; ?>
</aside>

<?php if (!empty($locals)):
  $itemList = [
    "@context" => "https://schema.org",
    "@type" => "ItemList",
    "@id" => $page_url . "#local-favorites",
    "name" => "Local Favorites in " . $neighborhood,
    "itemListElement" => []
  ];
  foreach ($locals as $idx => $b) {
    $entry = [
      "@type" => "ListItem",
      "position" => $idx + 1,
      "item" => [
        "@type" => "LocalBusiness",
        "name"  => $b["name"],
        "url"   => $b["url"],
        "areaServed" => $neighborhood . ", OK"
      ]
    ];
    if (!empty($b["coupon"]["text"])) {
      $entry["item"]["offers"] = [
        "@type"=>"Offer","price"=>"0","priceCurrency"=>"USD","category"=>"coupon",
        "description"=>$b["coupon"]["text"],
        "availabilityEnds"=>$b["coupon"]["expires"] ?? null
      ];
    }
    $itemList["itemListElement"][] = $entry;
  }
?>
<script type="application/ld+json">
<?= json_encode($itemList, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) ?>
</script>
<?php endif; ?>
_map-lite.php  (static → on-click embed)
<section class="bd-location-map">
  <h3 class="section-title">Find Bird Dog Moving</h3>
  <div class="map-lite" id="map-lite">
    <img src="/assets/img/map-okc-static.jpg"
         alt="Map showing Bird Dog Moving service area in Oklahoma City"
         loading="lazy" decoding="async">
  </div>
</section>
<script>
  document.addEventListener('click', function(e){
    const el = e.target.closest('#map-lite'); if(!el) return;
    el.outerHTML = '<iframe src="https://www.google.com/maps?q=3509+NW+22nd+St,+Oklahoma+City,+OK+73107&output=embed" width="100%" height="380" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" aria-label="Interactive map to Bird Dog Moving Oklahoma City"></iframe>';
  });
</script>
A) City + Primary Service (WP/PHP)

Example: Residential Movers in Edmond
<?php
// Template: city-primary-service.php
$city            = "Edmond";
$primary_service = "Residential Moving";
$canonical       = home_url("/$city/")."residential-moving/"; // adjust to your routing
$neighborhood    = $city; // for LGMM; use city as scope here

// Example LGMM data for this page
$locals = [
  ["name"=>"Summit Fitness Edmond","url"=>"https://summitfitnessok.com/","sponsored"=>false],
  ["name"=>"Hideaway Pizza Edmond","url"=>"https://www.hideawaypizza.com/","sponsored"=>false],
  ["name"=>"Local Coffee Lab","url"=>"https://localcoffeelab.com/","sponsored"=>true,"coupon"=>["text"=>"Free pastry w/ Bird Dog card","expires"=>"2026-01-01"]],
];
$page_url = $canonical;
?>

<!-- Page-level JSON-LD graph -->
<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@graph":[
    {"@type":"WebPage","@id":"<?= $canonical ?>","url":"<?= $canonical ?>",
     "name":"<?= $primary_service ?> in <?= $city ?>, OK | Bird Dog Moving",
     "isPartOf":{"@id":"https://birddogmoving.com/#site"},
     "about":{"@type":"Place","name":"<?= $city ?>, Oklahoma",
       "address":{"@type":"PostalAddress","addressLocality":"<?= $city ?>","addressRegion":"OK","addressCountry":"US"}},
     "mentions":[{"@id":"https://birddogmoving.com/#company"},{"@id":"<?= $canonical ?>#local-favorites"}]
    },
    {"@type":["MovingCompany","LocalBusiness"],"@id":"https://birddogmoving.com/#company",
     "name":"Bird Dog Moving","url":"https://birddogmoving.com/","telephone":"+1-405-535-4554",
     "areaServed":[{"@type":"City","name":"Oklahoma City"},{"@type":"Place","name":"<?= $city ?>"}],
     "image":"https://birddogmoving.com/assets/img/logo.png","priceRange":"$$"}
  ]
}
</script>

<main class="alp-page alp-page--service-area">
  <header class="alp-hero alp-hero--local">
    <h1><?= $primary_service ?> in <?= $city ?>, OK</h1>
    <p class="alp-sub">Trusted local movers for homes and apartments in the <?= $city ?> area.</p>
    <div class="alp-ctas">
      <a href="/free-estimates-pricing/" class="alp-btn alp-btn--primary">Get Your Estimate</a>
      <a href="tel:+14055354554" class="alp-btn alp-btn--secondary">Call (405) 535-4554</a>
    </div>
  </header>

  <div class="alp-content grid grid--2col">
    <section class="alp-main">
      <section class="alp-section alp-section--benefits">
        <h2>Why Choose Bird Dog Moving in <?= $city ?>?</h2>
        <ul class="alp-bullets">
          <li>Licensed, insured, and local to the OKC metro</li>
          <li>Transparent pricing — no hidden fees</li>
          <li>Apartment, home, and senior moves handled with care</li>
          <li>Flexible scheduling and on-time crews</li>
        </ul>
      </section>

      <section class="alp-section alp-section--features">
        <h2>What’s Included</h2>
        <div class="alp-cards">
          <article class="alp-card"><h3>Load & Unload</h3><p>Professional packing, padding, and secure transport.</p></article>
          <article class="alp-card"><h3>Furniture Protection</h3><p>Floor runners, door jamb protectors, and shrink wrap.</p></article>
          <article class="alp-card"><h3>Simple Pricing</h3><p>Hourly or flat-rate options; see <a href="/free-estimates-pricing/">pricing</a>.</p></article>
        </div>
      </section>

      <section class="alp-section alp-section--local-proof">
        <h2>Local Know-How</h2>
        <p>We work across <?= $city ?> neighborhoods and the broader OKC metro—tight driveways, elevators, HOA rules—we’ve seen it all.</p>
        <p class="alp-meta">Also serving: Oklahoma City, Norman, Moore, and Yukon.</p>
      </section>

      <section class="alp-section alp-section--faqs" itemscope itemtype="https://schema.org/FAQPage">
        <h2><?= $city ?> Moving FAQs</h2>
        <div class="alp-faq" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <h3 itemprop="name">How soon can I book a move in <?= $city ?>?</h3>
          <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <p itemprop="text">We can often accommodate within a few days—call to check availability.</p>
          </div>
        </div>
        <div class="alp-faq" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <h3 itemprop="name">Do you offer flat-rate pricing?</h3>
          <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <p itemprop="text">Yes—after a quick walkthrough or item list, we can provide a flat quote.</p>
          </div>
        </div>
      </section>

      <?php include locate_template('_map-lite.php'); ?>
      <section class="alp-section alp-section--cta-final">
        <a href="/free-estimates-pricing/" class="alp-btn alp-btn--primary">Get My Free Estimate</a>
      </section>
    </section>

    <aside class="alp-sidebar">
      <?php
        // LGMM sidebar
        include locate_template('_sidebar-local-favorites.php');
      ?>
    </aside>
  </div>
</main>
<!--B) City + Sub-Primary (WP/PHP)

Example: Apartment Movers in Edmond

Changes from A: tighter H1, add sub-primary features, keep LGMM the same.-->
<?php
$city = "Edmond"; $sub_primary = "Apartment Moving";
$canonical = home_url("/$city/")."apartment-moving/";
$neighborhood = $city;
$locals = $locals ?? []; $page_url = $canonical;
?>
<script type="application/ld+json">
{"@context":"https://schema.org","@graph":[
 {"@type":"WebPage","@id":"<?= $canonical ?>","url":"<?= $canonical ?>",
  "name":"<?= $sub_primary ?> in <?= $city ?>, OK | Bird Dog Moving",
  "isPartOf":{"@id":"https://birddogmoving.com/#site"},
  "about":{"@type":"Place","name":"<?= $city ?>, Oklahoma",
           "address":{"@type":"PostalAddress","addressLocality":"<?= $city ?>","addressRegion":"OK","addressCountry":"US"}},
  "mentions":[{"@id":"https://birddogmoving.com/#company"},{"@id":"<?= $canonical ?>#local-favorites"}]
 },
 {"@type":["MovingCompany","LocalBusiness"],"@id":"https://birddogmoving.com/#company","name":"Bird Dog Moving","url":"https://birddogmoving.com/","telephone":"+1-405-535-4554"}
]}
</script>

<main class="alp-page alp-page--service-area">
  <header class="alp-hero alp-hero--local">
    <h1><?= $sub_primary ?> in <?= $city ?>, OK</h1>
    <p class="alp-sub">Fast, careful movers for walk-ups, elevators, and tight parking.</p>
    <div class="alp-ctas">
      <a href="/free-estimates-pricing/" class="alp-btn alp-btn--primary">Get Your Estimate</a>
      <a href="/services/residential-moving/" class="alp-btn alp-btn--secondary">See Residential Moving</a>
    </div>
  </header>

  <div class="alp-content grid grid--2col">
    <section class="alp-main">
      <section class="alp-section">
        <h2>Designed for Apartment Moves</h2>
        <ul class="alp-bullets">
          <li>Elevator, stair, and dock coordination</li>
          <li>COI on request for property managers</li>
          <li>Furniture protection for narrow halls</li>
        </ul>
      </section>

      <section class="alp-section">
        <h2>Where We Work</h2>
        <p><?= $city ?> plus Oklahoma City, Norman, Moore, and more.</p>
      </section>

      <section class="alp-section alp-section--faqs" itemscope itemtype="https://schema.org/FAQPage">
        <h2>Apartment Moving FAQs</h2>
        <div class="alp-faq" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <h3 itemprop="name">Can you move after 5 pm or on weekends?</h3>
          <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <p itemprop="text">Yes—off-peak and weekend slots available on request.</p>
          </div>
        </div>
      </section>

      <?php include locate_template('_map-lite.php'); ?>
      <section class="alp-section alp-section--cta-final">
        <a href="/free-estimates-pricing/" class="alp-btn alp-btn--primary">Start My Quote</a>
      </section>
    </section>

    <aside class="alp-sidebar">
      <?php include locate_template('_sidebar-local-favorites.php'); ?>
    </aside>
  </div>
</main>
<!--C) Neighborhood + Primary (WP/PHP)

Example: Residential Movers in Nichols Hills

Same as (A) but $neighborhood = "Nichols Hills" and copy references a neighborhood. LGMM will show neighborhood businesses.
<?php
$neighborhood = "Nichols Hills"; $city = "Oklahoma City";
$primary_service = "Residential Moving";
$canonical = home_url("/oklahoma-city/$neighborhood/")."residential-moving/"; // adjust routing
$page_url = $canonical;
// $locals = [...] // neighborhood-level picks
?>
<!-- Use the same structure as Template A; update strings to neighborhood -->
<?php
$neighborhood = "Nichols Hills"; $city = "Oklahoma City";
$primary_service = "Residential Moving";
$canonical = home_url("/oklahoma-city/$neighborhood/")."residential-moving/"; // adjust routing
$page_url = $canonical;
// $locals = [...] // neighborhood-level picks
?>
<!-- Use the same structure as Template A; update strings to neighborhood
(Reuse Template A; swap $neighborhood in copy: “Local Favorites in Nichols Hills”, “We move across Nichols Hills, Belle Isle, etc.”)

⸻

D) Neighborhood + Sub-Primary (WP/PHP)

Example: Apartment Movers in Nichols Hills

Reuse Template B; scope copy and $neighborhood. Keep LGMM as neighborhood-level list.

⸻

Static/Headless HTML Fallback (minimal, city+primary)-->
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Residential Moving in {{CITY}}, OK | Bird Dog Moving</title>
<link rel="stylesheet" href="/assets/css/app.css">
<script type="application/ld+json">
{
 "@context":"https://schema.org","@graph":[
  {"@type":"WebPage","@id":"{{CANONICAL}}","url":"{{CANONICAL}}",
   "name":"Residential Moving in {{CITY}}, OK | Bird Dog Moving",
   "about":{"@type":"Place","name":"{{CITY}}, Oklahoma",
            "address":{"@type":"PostalAddress","addressLocality":"{{CITY}}","addressRegion":"OK","addressCountry":"US"}},
   "mentions":[{"@id":"https://birddogmoving.com/#company"},{"@id":"{{CANONICAL}}#local-favorites"}]
  },
  {"@type":["MovingCompany","LocalBusiness"],"@id":"https://birddogmoving.com/#company","name":"Bird Dog Moving","url":"https://birddogmoving.com/","telephone":"+1-405-535-4554"}
 ]}
</script>
</head>
<body class="alp-page alp-page--service-area">
<header class="alp-hero alp-hero--local">
  <h1>Residential Moving in {{CITY}}, OK</h1>
  <p class="alp-sub">Trusted local movers for homes and apartments in {{CITY}}.</p>
  <div class="alp-ctas">
    <a href="/free-estimates-pricing/" class="alp-btn alp-btn--primary">Get Your Estimate</a>
    <a href="tel:+14055354554" class="alp-btn alp-btn--secondary">Call (405) 535-4554</a>
  </div>
</header>

<div class="alp-content grid grid--2col">
  <section class="alp-main">
    <h2>Why Choose Bird Dog Moving in {{CITY}}?</h2>
    <ul class="alp-bullets">
      <li>Licensed, insured, and local to the OKC metro</li>
      <li>Transparent pricing — no hidden fees</li>
      <li>Apartment, home, and senior moves handled with care</li>
    </ul>

    <h2>Local Know-How</h2>
    <p>We work across {{CITY}} neighborhoods and the broader OKC metro.</p>

    <h2>{{CITY}} Moving FAQs</h2>
    <details><summary>How soon can I book?</summary><p>Often within a few days—call to check availability.</p></details>

    <!-- Map lite -->
    <section class="bd-location-map">
      <h3 class="section-title">Find Bird Dog Moving</h3>
      <div class="map-lite" id="map-lite"><img src="/assets/img/map-okc-static.jpg" alt="Map showing Bird Dog Moving service area in Oklahoma City" loading="lazy"></div>
    </section>
    <script>
      document.addEventListener('click',function(e){const el=e.target.closest('#map-lite');if(!el)return;el.outerHTML='<iframe src="https://www.google.com/maps?q=3509+NW+22nd+St,+Oklahoma+City,+OK+73107&output=embed" width="100%" height="380" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" aria-label="Interactive map to Bird Dog Moving Oklahoma City"></iframe>';});
    </script>

    <section class="alp-section alp-section--cta-final">
      <a href="/free-estimates-pricing/" class="alp-btn alp-btn--primary">Get My Free Estimate</a>
    </section>
  </section>

  <aside class="alp-sidebar">
    <h2 class="bd-sidebar__title">Local Favorites in {{CITY}}</h2>
    <ul class="bd-favorites">
      <li class="bd-favorites__item"><a class="bd-favorites__link" href="https://example1.com" rel="noopener" target="_blank">Local Shop One</a></li>
      <li class="bd-favorites__item"><a class="bd-favorites__link" href="https://example2.com" rel="sponsored nofollow" target="_blank">Local Cafe (10% off)</a><div class="bd-favorites__coupon">10% off with Bird Dog card</div></li>
    </ul>
    <script type="application/ld+json" id="local-favorites-jsonld">
    {"@context":"https://schema.org","@type":"ItemList","@id":"{{CANONICAL}}#local-favorites","name":"Local Favorites in {{CITY}}",
     "itemListElement":[
       {"@type":"ListItem","position":1,"item":{"@type":"LocalBusiness","name":"Local Shop One","url":"https://example1.com","areaServed":"{{CITY}}, OK"}},
       {"@type":"ListItem","position":2,"item":{"@type":"LocalBusiness","name":"Local Cafe","url":"https://example2.com","areaServed":"{{CITY}}, OK",
         "offers":{"@type":"Offer","price":"0","priceCurrency":"USD","category":"coupon","description":"10% off with Bird Dog card","availabilityEnds":"2026-01-01"}}}
     ]}
    </script>
	<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Residential Moving in {{CITY}}, OK | Bird Dog Moving</title>
<link rel="stylesheet" href="/assets/css/app.css">
<script type="application/ld+json">
{
 "@context":"https://schema.org","@graph":[
  {"@type":"WebPage","@id":"{{CANONICAL}}","url":"{{CANONICAL}}",
   "name":"Residential Moving in {{CITY}}, OK | Bird Dog Moving",
   "about":{"@type":"Place","name":"{{CITY}}, Oklahoma",
            "address":{"@type":"PostalAddress","addressLocality":"{{CITY}}","addressRegion":"OK","addressCountry":"US"}},
   "mentions":[{"@id":"https://birddogmoving.com/#company"},{"@id":"{{CANONICAL}}#local-favorites"}]
  },
  {"@type":["MovingCompany","LocalBusiness"],"@id":"https://birddogmoving.com/#company","name":"Bird Dog Moving","url":"https://birddogmoving.com/","telephone":"+1-405-535-4554"}
 ]}
</script>
</head>
<body class="alp-page alp-page--service-area">
<header class="alp-hero alp-hero--local">
  <h1>Residential Moving in {{CITY}}, OK</h1>
  <p class="alp-sub">Trusted local movers for homes and apartments in {{CITY}}.</p>
  <div class="alp-ctas">
    <a href="/free-estimates-pricing/" class="alp-btn alp-btn--primary">Get Your Estimate</a>
    <a href="tel:+14055354554" class="alp-btn alp-btn--secondary">Call (405) 535-4554</a>
  </div>
</header>

<div class="alp-content grid grid--2col">
  <section class="alp-main">
    <h2>Why Choose Bird Dog Moving in {{CITY}}?</h2>
    <ul class="alp-bullets">
      <li>Licensed, insured, and local to the OKC metro</li>
      <li>Transparent pricing — no hidden fees</li>
      <li>Apartment, home, and senior moves handled with care</li>
    </ul>

    <h2>Local Know-How</h2>
    <p>We work across {{CITY}} neighborhoods and the broader OKC metro.</p>

    <h2>{{CITY}} Moving FAQs</h2>
    <details><summary>How soon can I book?</summary><p>Often within a few days—call to check availability.</p></details>

    <!-- Map lite -->
    <section class="bd-location-map">
      <h3 class="section-title">Find Bird Dog Moving</h3>
      <div class="map-lite" id="map-lite"><img src="/assets/img/map-okc-static.jpg" alt="Map showing Bird Dog Moving service area in Oklahoma City" loading="lazy"></div>
    </section>
    <script>
      document.addEventListener('click',function(e){const el=e.target.closest('#map-lite');if(!el)return;el.outerHTML='<iframe src="https://www.google.com/maps?q=3509+NW+22nd+St,+Oklahoma+City,+OK+73107&output=embed" width="100%" height="380" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" aria-label="Interactive map to Bird Dog Moving Oklahoma City"></iframe>';});
    </script>

    <section class="alp-section alp-section--cta-final">
      <a href="/free-estimates-pricing/" class="alp-btn alp-btn--primary">Get My Free Estimate</a>
    </section>
  </section>

  <aside class="alp-sidebar">
    <h2 class="bd-sidebar__title">Local Favorites in {{CITY}}</h2>
    <ul class="bd-favorites">
      <li class="bd-favorites__item"><a class="bd-favorites__link" href="https://example1.com" rel="noopener" target="_blank">Local Shop One</a></li>
      <li class="bd-favorites__item"><a class="bd-favorites__link" href="https://example2.com" rel="sponsored nofollow" target="_blank">Local Cafe (10% off)</a><div class="bd-favorites__coupon">10% off with Bird Dog card</div></li>
    </ul>
    <script type="application/ld+json" id="local-favorites-jsonld">
    {"@context":"https://schema.org","@type":"ItemList","@id":"{{CANONICAL}}#local-favorites","name":"Local Favorites in {{CITY}}",
     "itemListElement":[
       {"@type":"ListItem","position":1,"item":{"@type":"LocalBusiness","name":"Local Shop One","url":"https://example1.com","areaServed":"{{CITY}}, OK"}},
       {"@type":"ListItem","position":2,"item":{"@type":"LocalBusiness","name":"Local Cafe","url":"https://example2.com","areaServed":"{{CITY}}, OK",
         "offers":{"@type":"Offer","price":"0","priceCurrency":"USD","category":"coupon","description":"10% off with Bird Dog card","availabilityEnds":"2026-01-01"}}}
     ]}
    </script>
  </aside>
</div>
</body></html>

⸻

<!--Notes / Guardrails (applies to all variants)
   •   Headings: One H1; H2s for sections (Benefits, Features, Local Proof, FAQs).
   •   Interlinks: Include at least one link to /free-estimates-pricing/ and one to a related service.
   •   LGMM: 2–6 items; sponsored = rel="sponsored nofollow"; editorial = rel="noopener". No JSON-LD when list is empty.
   •   Map: Use _map-lite.php (static → embed) right before final CTA.
   •   Uniqueness: Vary at least the Local Proof paragraph and one FAQ per city/neighborhood.-->

</aside>
</div>
</body></html>