<?php
/** Expects:
 * $neighborhood (string)
 * $page_url     (string) canonical URL for this page
 * $locals       (array)  businesses with keys: name, url, type?, sponsored?, coupon?['text','expires'] 
 */
?>
<aside class="bd-sidebar bd-sidebar--favorites" aria-labelledby="local-favorites-heading">
  <h2 id="local-favorites-heading" class="bd-sidebar__title">
    Local Favorites in <?= htmlspecialchars($neighborhood) ?>
  </h2>

  <ul class="bd-favorites">
    <?php foreach ($locals as $i => $b): ?>
<li class="bd-favorites__item" <?php if (!empty($b['sponsored'])) echo 'data-sponsored="1"'; ?>>        <a class="bd-favorites__link"
           href="<?= htmlspecialchars($b['url']) ?>"
           <?php if (!empty($b['sponsored'])): ?>rel="sponsored nofollow noopener"<?php else: ?>rel="noopener"<?php endif; ?>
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
// Minimal JSON-LD (ItemList) for the favorites block
$graph = [
  '@context' => 'https://schema.org',
  '@type'    => 'ItemList',
  '@id'      => rtrim($page_url,'/').'#local-favorites',
  'name'     => 'Local Favorites in '.$neighborhood,
  'itemListElement' => array_values(array_map(function($b,$idx) use($neighborhood){
    $item = [
      '@type' => 'LocalBusiness',
      'name'  => $b['name'],
      'url'   => $b['url'],
      'areaServed' => $neighborhood . ', OK'
    ];
    if (!empty($b['coupon']['text'])) {
      $item['offers'] = [
        '@type' => 'Offer',
        'price' => '0',
        'priceCurrency' => 'USD',
        'category' => 'coupon',
        'description' => $b['coupon']['text'],
      ];
      if (!empty($b['coupon']['expires'])) $item['offers']['availabilityEnds'] = $b['coupon']['expires'];
    }
    return [
      '@type' => 'ListItem',
      'position' => $idx+1,
      'item' => $item
    ];
  }, $locals, array_keys($locals)))
];
?>
<script type="application/ld+json"><?= wp_json_encode($graph, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?></script>