<?php
require_once get_stylesheet_directory() . '/business-info.php';

if (!class_exists('BirdDog_Header_Walker')) {
  class BirdDog_Header_Walker extends Walker_Nav_Menu {
    public function start_lvl(&$output, $depth = 0, $args = null) {
      $indent = str_repeat("\t", $depth);
      $output .= "\n$indent<ul class=\"submenu\" role=\"menu\">\n";
    }

    public function end_lvl(&$output, $depth = 0, $args = null) {
      $indent = str_repeat("\t", $depth);
      $output .= "$indent</ul>\n";
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
      $indent = ($depth) ? str_repeat("\t", $depth) : '';
      $classes = empty($item->classes) ? [] : (array) $item->classes;
      $classes[] = 'menu-item';
      $classes[] = 'menu-item-' . $item->ID;
      $has_children = in_array('menu-item-has-children', $classes, true);

      if ($has_children && $depth === 0) {
        $classes[] = 'has-submenu';
      }

      if (in_array('current-menu-item', $classes, true) || in_array('current-menu-ancestor', $classes, true)) {
        $classes[] = 'is-current';
      }

      $classes = apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth);
      $class_names = implode(' ', array_map('sanitize_html_class', array_unique($classes)));
      $class_names = apply_filters('nav_menu_css_class_string', $class_names, $item, $args, $depth);
      $item_id = apply_filters('nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth);
      $aria = $has_children && $depth === 0 ? ' aria-expanded="false"' : '';
      $id_attribute = $item_id ? ' id="' . esc_attr($item_id) . '"' : '';
      $output .= $indent . '<li' . $id_attribute . ' class="' . esc_attr($class_names) . '"' . $aria . '>';

      $atts = [];
      $atts['title']  = !empty($item->attr_title) ? $item->attr_title : '';
      $atts['target'] = !empty($item->target) ? $item->target : '';
      $atts['rel']    = !empty($item->xfn) ? $item->xfn : '';
      $atts['href']   = !empty($item->url) ? $item->url : '';

      $link_classes = 'hdr-nav__link';
      if (in_array('current-menu-item', $classes, true) || in_array('current-menu-ancestor', $classes, true)) {
        $link_classes .= ' is-active';
      }
      $atts['class'] = $link_classes;

      if ($has_children && $depth === 0) {
        $atts['aria-haspopup'] = 'true';
      }

      $attributes = '';
      foreach ($atts as $attr => $value) {
        if (!empty($value)) {
          $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
          $attributes .= ' ' . $attr . '="' . $value . '"';
        }
      }

      $title = apply_filters('the_title', $item->title, $item->ID);
      $title = apply_filters('nav_menu_item_title', $title, $item, $args, $depth);

      $item_output  = '<a' . $attributes . '>' . $title . '</a>';

      if ($has_children && $depth === 0) {
        $item_output .= '<button class="menu-toggle" type="button" aria-expanded="false"><span class="menu-toggle__icon" aria-hidden="true">▾</span><span class="sr-only">' . esc_html(sprintf(__('Toggle %s submenu', 'gp-child-swiftrooter'), $item->title)) . '</span></button>';
      }

      $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }

    public function end_el(&$output, $item, $depth = 0, $args = null) {
      $output .= "</li>\n";
    }
  }
}

function bird_dog_render_mobile_menu() {
  if (!has_nav_menu('primary')) {
    return;
  }

  $locations = get_nav_menu_locations();
  $menu_id = $locations['primary'] ?? null;

  if (!$menu_id) {
    return;
  }

  $items = wp_get_nav_menu_items($menu_id, ['order' => 'ASC']);
  if (!$items) {
    return;
  }

  $indexed = [];
  foreach ($items as $item) {
    $item->children = [];
    $indexed[$item->ID] = $item;
  }

  foreach ($items as $item) {
    if ($item->menu_item_parent && isset($indexed[$item->menu_item_parent])) {
      $indexed[$item->menu_item_parent]->children[] = $item;
    }
  }

  foreach ($items as $item) {
    if ((int) $item->menu_item_parent !== 0) {
      continue;
    }

    $title = apply_filters('the_title', $item->title, $item->ID);

    if (!empty($item->children)) {
      echo '<div class="accordion">';
      echo '<button type="button" aria-expanded="false">' . esc_html($title) . '</button>';
      echo '<div class="panel" aria-hidden="true">';
      foreach ($item->children as $child) {
        $child_title = apply_filters('the_title', $child->title, $child->ID);
        $child_url   = !empty($child->url) ? esc_url($child->url) : '#';
        echo '<a href="' . $child_url . '">' . esc_html($child_title) . '</a>';
      }
      echo '</div>';
      echo '</div>';
    } else {
      $url = !empty($item->url) ? esc_url($item->url) : '#';
      echo '<a class="drawer__link" href="' . $url . '">' . esc_html($title) . '</a>';
    }
  }
}

add_action('wp_enqueue_scripts', function () {
  $dir = get_stylesheet_directory();
  $uri = get_stylesheet_directory_uri();

  // Parent theme base
  wp_enqueue_style('generatepress', get_template_directory_uri() . '/style.css', [], null);

  $tokens_path = "$dir/assets/css/tokens.css";
  if (file_exists($tokens_path)) {
    wp_enqueue_style('tokens', $uri . '/assets/css/tokens.css', [], filemtime($tokens_path));
  }

  $tokens3_path = "$dir/assets/css/tokens-3.css";
  if (file_exists($tokens3_path)) {
    wp_enqueue_style('tokens-3', $uri . '/assets/css/tokens-3.css', ['tokens'], filemtime($tokens3_path));
  }

  $site_path = "$dir/assets/css/site.css";
  $base_deps = ['tokens-3'];
  if (file_exists($site_path)) {
    // PERFORMANCE: Defer non-critical CSS (216KB) - load as "print" then switch to "all"
    wp_enqueue_style('sr-site', $uri . '/assets/css/site.css', ['tokens-3'], filemtime($site_path), 'print');
    wp_add_inline_script('sr-site', 'this.media="all"');
    $base_deps = ['sr-site'];
  }

  $header_path = "$dir/assets/css/header.css";
  if (file_exists($header_path)) {
    wp_enqueue_style('sr-header', $uri . '/assets/css/header.css', $base_deps, filemtime($header_path));
  }

  // Ancillary styles
  $wpforms_path = "$dir/assets/css/wpforms-custom.css";
  if (file_exists($wpforms_path)) {
    wp_enqueue_style('sr-wpforms-custom', $uri . '/assets/css/wpforms-custom.css', $base_deps, filemtime($wpforms_path));
  }

  $cards_path = "$dir/assets/css/cards.css";
  if (file_exists($cards_path)) {
    wp_enqueue_style('sr-cards', $uri . '/assets/css/cards.css', $base_deps, filemtime($cards_path));
  }

  $graphite_path = "$dir/assets/css/graphite.css";
  if (file_exists($graphite_path)) {
    wp_enqueue_style('sr-graphite', $uri . '/assets/css/graphite.css', $base_deps, filemtime($graphite_path));
  }

  // Template specific
  if (is_page_template('page-templates/page-service-hub.php') ||
      is_page_template('page-templates/page-service-detail.php') ||
      is_page_template('page-templates/page-service-area.php')) {
    $services_path = "$dir/assets/css/templates/services.css";
    if (file_exists($services_path)) {
      wp_enqueue_style('sr-services', $uri . '/assets/css/templates/services.css', $base_deps, filemtime($services_path));
    }
  }

  if (is_page_template('page-templates/page-blog.php') || is_single() || is_home() || is_archive()) {
    $blog_path = "$dir/assets/css/templates/blog.css";
    if (file_exists($blog_path)) {
      wp_enqueue_style('sr-blog', $uri . '/assets/css/templates/blog.css', $base_deps, filemtime($blog_path));
    }
  }

  if (is_page_template('page-templates/page-about.php') || is_page_template('page-templates/page-contact.php')) {
    $about_path = "$dir/assets/css/templates/about-contact.css";
    if (file_exists($about_path)) {
      wp_enqueue_style('sr-about-contact', $uri . '/assets/css/templates/about-contact.css', $base_deps, filemtime($about_path));
    }
  }

  if (is_page_template('page-templates/page-home-CLEANED.php')) {
    $home_clean_path = "$dir/assets/css/homepage.css";
    if (file_exists($home_clean_path)) {
      wp_enqueue_style('sr-homepage', $uri . '/assets/css/homepage.css', $base_deps, filemtime($home_clean_path));
    }
  }

  $home_v2_path = "$dir/assets/css/homepage-v2.css";
  if (file_exists($home_v2_path)) {
    // PERFORMANCE: Defer homepage-v2 CSS (64KB) - non-critical for above-the-fold
    wp_enqueue_style('homepage-v2', $uri . '/assets/css/homepage-v2.css', ['tokens-3'], filemtime($home_v2_path), 'print');
    wp_add_inline_script('homepage-v2', 'this.media="all"');
  }

  // Core scripts
  $site_js = "$dir/assets/js/site.js";
  if (file_exists($site_js)) {
    wp_enqueue_script('sr-site', $uri . '/assets/js/site.js', [], filemtime($site_js), true);
  }

  $header_js = "$dir/assets/js/header.js";
  if (file_exists($header_js)) {
    wp_enqueue_script('sr-header', $uri . '/assets/js/header.js', [], filemtime($header_js), true);
  }

  if (is_page_template('page-templates/page-blog.php')) {
    $blog_js = "$dir/assets/js/blog.js";
    if (file_exists($blog_js)) {
      wp_enqueue_script('sr-blog', $uri . '/assets/js/blog.js', [], filemtime($blog_js), true);
    }
  }
}, 90);

/* Dequeue conflicting styles before final cascade */
add_action('wp_enqueue_scripts', function () {
  foreach (['sr-graphite','sr-cards','sr-header'] as $h) {
    if (wp_style_is($h, 'enqueued')) wp_dequeue_style($h);
  }
}, 98);

/* Enqueue Classic Header patch CSS last (priority 99) */
add_action('wp_enqueue_scripts', function () {
  $dir = get_stylesheet_directory();
  $uri = get_stylesheet_directory_uri();
  $patch_path = "$dir/assets/css/patch-p1.css";
  if (file_exists($patch_path)) {
    wp_enqueue_style('patch-p1', $uri . '/assets/css/patch-p1.css', ['homepage-v2'], filemtime($patch_path));
  }
  
  // Homepage bug fixes CSS (bug sprint fixes)
  $bug_fixes_path = "$dir/assets/css/homepage-bug-fixes.css";
  if (file_exists($bug_fixes_path)) {
    wp_enqueue_style('homepage-bug-fixes', $uri . '/assets/css/homepage-bug-fixes.css', ['patch-p1', 'homepage-v2'], filemtime($bug_fixes_path));
  }
}, 99);
add_action('wp_head', function () {
  if (is_front_page() || is_page(array('oklahoma-city-movers','services'))) {
    $img = get_stylesheet_directory_uri().'/assets/img/services/hero-default.webp';
    echo '<link rel="preload" as="image" href="'.esc_url($img).'" imagesizes="100vw" fetchpriority="high">';
  }
}, 1);
/* Late-priority URL-based dequeues for QA visibility */
add_action('wp_enqueue_scripts', function () {
  $request_uri = $_SERVER['REQUEST_URI'] ?? '';
  if (strpos($request_uri, '?no-tokens-3') !== false) wp_dequeue_style('tokens-3');
  if (strpos($request_uri, '?no-wpforms') !== false) wp_dequeue_style('sr-wpforms-custom');
  if (strpos($request_uri, '?no-patch-p1') !== false) wp_dequeue_style('patch-p1');
}, 100);

/* Dev-only CSS cache-bust for logged-in users */
add_filter('style_loader_src', function ($src, $handle) {
  if (!is_user_logged_in()) return $src;
  $child_handles = ['tokens', 'tokens-3', 'sr-site', 'sr-header', 'homepage-v2', 'patch-p1', 'sr-services'];
  if (in_array($handle, $child_handles, true)) {
    return add_query_arg('cb', time(), $src);
  }
  return $src;
}, 10, 2);

/* Reassert final cascade order (tokens → site → header → homepage-v2) */
add_action('wp_enqueue_scripts', function () {
  $order = ['tokens', 'tokens-3', 'sr-site', 'sr-header', 'homepage-v2'];
  foreach ($order as $h) {
    if (wp_style_is($h, 'enqueued')) {
      wp_dequeue_style($h); wp_enqueue_style($h);
    }
  }
}, 1000);

add_action('after_setup_theme', function () {
  register_nav_menus([
    'primary' => 'Primary Menu',
    'footer'  => 'Footer Menu',
  ]);
});

// Register service sidebar widget area
add_action('widgets_init', function () {
  register_sidebar([
    'name'          => 'Service Sidebar',
    'id'            => 'service-sidebar',
    'description'   => 'Appears on service area pages for weather, promos, and local content',
    'before_widget' => '<div class="service-sidebar__widget">',
    'after_widget'  => '</div>',
    'before_title'  => '<h3>',
    'after_title'   => '</h3>',
  ]);
  register_sidebar([
    'name'          => 'Bird Dog Services Sidebar',
    'id'            => 'bd-services-sidebar',
    'description'   => 'Appears on Services Hub and Single Service pages',
    'before_widget' => '<div class="bd-sidebar__widget">',
    'after_widget'  => '</div>',
    'before_title'  => '<h3 class="bd-sidebar__title">',
    'after_title'   => '</h3>',
  ]);
});
// Register sidebar for the location-service-specific-with-sidebar.php template
add_action('widgets_init', function(){
  register_sidebar([
    'name'          => 'Location Sidebar',
    'id'            => 'location-sidebar',
    'before_widget' => '<section class="widget %2$s">',
    'after_widget'  => '</section>',
    'before_title'  => '<h3 class="widget__title">',
    'after_title'   => '</h3>',
  ]);
});
// Include schema functions
require_once get_stylesheet_directory() . '/components/schema.php';

// Schema.org JSON-LD in wp_head
add_action('wp_head', function(){
  if(function_exists('sr_print_org_schema')) sr_print_org_schema();
});

// Head snippets (Analytics) in wp_head
add_action('wp_head', function(){
  if (defined('GA4_MEASUREMENT_ID') || defined('META_PIXEL_ID')) {
    get_template_part('components/head-snippets');
  }
});
// Append a small toggle button to parent items (primary menu only), after the <a>
add_filter('walker_nav_menu_start_el', function($item_output, $item, $depth, $args){
  if (($args->theme_location ?? '') !== 'primary') return $item_output;

  $classes = is_array($item->classes) ? $item->classes : [];
  $is_parent = in_array('menu-item-has-children', $classes, true);
  if (!$is_parent) return $item_output;

  $button = sprintf(
    '<button class="submenu-toggle" aria-label="%s" aria-expanded="false" aria-controls="submenu-%d" tabindex="-1">▾</button>',
    esc_attr__('Expand submenu', 'gp-child-swiftrooter'),
    (int) $item->ID
  );

  return $item_output . ' ' . $button;
}, 10, 4);

/*** BD: GP Free components (trust strip, callbar, FAB) ***/
add_shortcode('bd_trust', function () {
  ob_start(); ?>
  <section class="trust" aria-label="Trusted Badges" data-reveal>
    <div class="trust__logos">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/badges/bbb.svg" alt="BBB Accredited">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/badges/google.svg" alt="Google Reviews">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/badges/yelp.svg" alt="Yelp">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/badges/homeadvisor.svg" alt="HomeAdvisor">
    </div>
    <p class="trust__caption">Licensed &amp; insured • Five-star reviews • Serving OKC, Edmond &amp; Norman</p>
  </section>
  <?php
  return ob_get_clean();
});

add_shortcode('bd_callbar', function () {
  return '<div class="callbar" role="region" aria-label="Quick actions">
    <a class="c-button c-button--primary" href="'.esc_url(home_url('/contact/#estimate')).'">Get Free Estimate</a>
    <a class="c-button c-button--ghost" href="tel:4055354554">Call (405) 535-4554</a>
  </div>';
});

/* Auto-inject sticky bars without GP Premium */
add_action('wp_body_open', function () { echo do_shortcode('[bd_callbar]'); });

// Ensure moving cost estimator session cookie is set before output.
add_action('init', function () {
  if (!empty($_COOKIE['mce_session_id']) || headers_sent()) {
    return;
  }

  $cookie_path   = defined('COOKIEPATH') ? COOKIEPATH : '/';
  $cookie_domain = defined('COOKIE_DOMAIN') ? COOKIE_DOMAIN : '';
  $session_id    = 'sess-' . wp_generate_uuid4();

  setcookie('mce_session_id', $session_id, time() + (30 * DAY_IN_SECONDS), $cookie_path, $cookie_domain);
});

/**

/**
 * Quick hero form shortcode for simple lead capture
 */
add_shortcode('bd_quick_form', function ($atts) {
  $defaults = [
    'title'       => 'Quick Move Check',
    'subtitle'    => 'Share a few details and we will send options right away.',
    'button_text' => 'Start My Quote',
  ];
  $a = shortcode_atts($defaults, $atts);
  $form_id = 'bd-quick-form-' . wp_generate_uuid4();
  $distance_id = $form_id . '-distance';
  $rooms_id = $form_id . '-rooms';
  $movers_id = $form_id . '-movers';
  $ajax_url = esc_url(admin_url('admin-ajax.php'));

  ob_start(); ?>
  <form class="bd-quick-form" id="<?php echo esc_attr($form_id); ?>" novalidate>
    <div class="bd-quick-form__header">
      <h3><?php echo esc_html($a['title']); ?></h3>
      <?php if (!empty($a['subtitle'])): ?>
        <p><?php echo esc_html($a['subtitle']); ?></p>
      <?php endif; ?>
    </div>

    <div class="bd-quick-form__fields">
      <div class="bd-quick-form__field">
        <label for="<?php echo esc_attr($distance_id); ?>">Distance (miles)</label>
        <input type="number"
               name="distance"
               id="<?php echo esc_attr($distance_id); ?>"
               min="1"
               max="5000"
               step="1"
               placeholder="e.g. 25"
               required>
      </div>

      <div class="bd-quick-form__field">
        <label for="<?php echo esc_attr($rooms_id); ?>">Rooms to be moved</label>
        <select name="rooms" id="<?php echo esc_attr($rooms_id); ?>" required>
          <option value="studio">Studio / Efficiency</option>
          <option value="1">1 room</option>
          <option value="2" selected>2 rooms</option>
          <option value="3">3 rooms</option>
          <option value="4plus">4+ rooms</option>
        </select>
      </div>

      <div class="bd-quick-form__field">
        <label for="<?php echo esc_attr($movers_id); ?>">Movers needed</label>
        <select name="movers" id="<?php echo esc_attr($movers_id); ?>" required>
          <?php for ($i = 2; $i <= 6; $i++): ?>
            <option value="<?php echo esc_attr($i); ?>"><?php echo esc_html($i); ?> movers</option>
          <?php endfor; ?>
        </select>
      </div>
    </div>

    <?php wp_nonce_field('bd_quick_form', 'bd_quick_nonce'); ?>

    <div class="bd-quick-form__actions">
      <button type="submit" class="c-button c-button--primary bd-quick-form__submit">
        <?php echo esc_html($a['button_text']); ?>
      </button>
      <p class="bd-quick-form__status" role="status" aria-live="polite"></p>
    </div>
  </form>
  <script>
    (function () {
      const form = document.getElementById('<?php echo esc_js($form_id); ?>');
      if (!form || form.dataset.bound === 'true') return;
      form.dataset.bound = 'true';
      const statusEl = form.querySelector('.bd-quick-form__status');

      form.addEventListener('submit', function (event) {
        event.preventDefault();
        const formData = new FormData(form);
        formData.append('action', 'bd_submit_quick_form');
        statusEl.textContent = 'Sending...';
        form.classList.add('is-loading');

        fetch('<?php echo $ajax_url; ?>', {
          method: 'POST',
          credentials: 'same-origin',
          body: formData
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            statusEl.textContent = data.data.message;
            form.reset();
          } else {
            statusEl.textContent = (data.data && data.data.message) ? data.data.message : 'Unable to send right now. Please call us.';
          }
        })
        .catch(() => {
          statusEl.textContent = 'Network error. Please call (405) 535-4554.';
        })
        .finally(() => {
          form.classList.remove('is-loading');
        });
      });
    })();
  </script>
  <?php
  return ob_get_clean();
});

add_shortcode('bd_hero_move_form', function ($atts) {
  $defaults = [
    'title'       => 'Book My Move',
    'subtitle'    => 'Tell us about your move and we’ll reply with options right away.',
    'button_text' => 'Send My Details',
  ];
  $a = shortcode_atts($defaults, $atts);

  $fields = [
    'name'    => '',
    'email'   => '',
    'phone'   => '',
    'details' => '',
  ];
  $errors  = [];
  $success = false;

  if (!empty($_POST['bd_hero_move_form'])) {
    if (!isset($_POST['bd_hero_move_form_nonce']) || !wp_verify_nonce($_POST['bd_hero_move_form_nonce'], 'bd_hero_move_form')) {
      $errors[] = 'Something went wrong. Please refresh and try again.';
    } else {
      foreach ($fields as $key => $value) {
        $input = $_POST['bdhm_' . $key] ?? '';
        $fields[$key] = $key === 'details'
          ? sanitize_textarea_field(wp_unslash($input))
          : sanitize_text_field(wp_unslash($input));
      }

      if ($fields['name'] === '') {
        $errors[] = 'Please enter your name.';
      }
      if ($fields['email'] === '' || !is_email($fields['email'])) {
        $errors[] = 'Please provide a valid email address.';
      }
      if ($fields['phone'] === '') {
        $errors[] = 'Please provide a phone number.';
      }

      if (!$errors) {
        $subject = 'New Move Inquiry from Homepage Hero';
        $body = implode("\n", [
          'New moving request received from the homepage hero form:',
          '',
          'Name: ' . $fields['name'],
          'Email: ' . $fields['email'],
          'Phone: ' . $fields['phone'],
          'Details: ' . $fields['details'],
          '',
          'Submitted from: ' . home_url($_SERVER['REQUEST_URI'] ?? '/'),
        ]);
        $headers = ['Content-Type: text/plain; charset=UTF-8'];
        if ($fields['email']) {
          $headers[] = 'Reply-To: ' . $fields['name'] . ' <' . $fields['email'] . '>';
        }
        $recipients = ['birddogdelivery@gmail.com', 'locallyknownseo@gmail.com'];
        if (wp_mail($recipients, $subject, $body, $headers)) {
          $success = true;
          foreach ($fields as $key => $value) {
            $fields[$key] = '';
          }
        } else {
          $errors[] = 'We could not send your message. Please call us directly.';
        }
      }
    }
  }

  $status_text = '';
  if ($success) {
    $status_text = 'Thanks! We received your request and will reach out shortly.';
  } elseif ($errors) {
    $status_text = implode(' ', $errors);
  }

  $form_id = 'bd-hero-form-' . wp_generate_uuid4();
  $ids = [
    'name'    => $form_id . '-name',
    'email'   => $form_id . '-email',
    'phone'   => $form_id . '-phone',
    'details' => $form_id . '-details',
  ];

  ob_start(); ?>
  <form class="bd-quick-form bd-hero-move-form" method="post" novalidate>
    <div class="bd-quick-form__header">
      <h3><?php echo esc_html($a['title']); ?></h3>
      <?php if (!empty($a['subtitle'])): ?>
        <p><?php echo esc_html($a['subtitle']); ?></p>
      <?php endif; ?>
    </div>

    <div class="bd-quick-form__fields">
      <div class="bd-quick-form__field">
        <label for="<?php echo esc_attr($ids['name']); ?>">Name*</label>
        <input type="text" id="<?php echo esc_attr($ids['name']); ?>" name="bdhm_name" value="<?php echo esc_attr($fields['name']); ?>" required>
      </div>
      <div class="bd-quick-form__field">
        <label for="<?php echo esc_attr($ids['email']); ?>">Email*</label>
        <input type="email" id="<?php echo esc_attr($ids['email']); ?>" name="bdhm_email" value="<?php echo esc_attr($fields['email']); ?>" required>
      </div>
      <div class="bd-quick-form__field">
        <label for="<?php echo esc_attr($ids['phone']); ?>">Phone*</label>
        <input type="tel" id="<?php echo esc_attr($ids['phone']); ?>" name="bdhm_phone" value="<?php echo esc_attr($fields['phone']); ?>" required>
      </div>
      <div class="bd-quick-form__field">
        <label for="<?php echo esc_attr($ids['details']); ?>">Details</label>
        <textarea id="<?php echo esc_attr($ids['details']); ?>" name="bdhm_details" rows="3" placeholder="Tell us about rooms, stairs, or special items…"><?php echo esc_textarea($fields['details']); ?></textarea>
      </div>
    </div>

    <div class="bd-quick-form__actions">
      <button type="submit" class="c-button c-button--primary bd-quick-form__submit">
        <?php echo esc_html($a['button_text']); ?>
      </button>
      <p class="bd-quick-form__status" role="status" aria-live="polite"><?php echo esc_html($status_text); ?></p>
    </div>
    <input type="hidden" name="bd_hero_move_form" value="1">
    <?php wp_nonce_field('bd_hero_move_form', 'bd_hero_move_form_nonce'); ?>
  </form>
  <?php
  return ob_get_clean();
});

function bd_submit_quick_form() {
  if (!isset($_POST['bd_quick_nonce']) || !wp_verify_nonce($_POST['bd_quick_nonce'], 'bd_quick_form')) {
    wp_send_json_error(['message' => 'Invalid request.'], 400);
  }

  $distance = isset($_POST['distance']) ? floatval($_POST['distance']) : 0;
  $rooms    = sanitize_text_field($_POST['rooms'] ?? '');
  $movers   = isset($_POST['movers']) ? intval($_POST['movers']) : 0;

  $room_labels = [
    'studio' => 'Studio / Efficiency',
    '1'      => '1 room',
    '2'      => '2 rooms',
    '3'      => '3 rooms',
    '4plus'  => '4+ rooms',
  ];

  if ($distance <= 0 || $distance > 5000 || !isset($room_labels[$rooms]) || $movers < 1 || $movers > 12) {
    wp_send_json_error(['message' => 'Please provide valid move details.'], 400);
  }

  $distance_label = number_format_i18n($distance, 0);
  $subject = sprintf('Bird Dog quick move lead – %s, %s miles', $room_labels[$rooms], $distance_label);

  $message_lines = [
    "New quick-form submission from the homepage hero:",
    "• Distance: {$distance_label} miles",
    "• Rooms to be moved: {$room_labels[$rooms]}",
    "• Movers needed: {$movers}",
    "",
    "This alert was sent to birddogdelivery@gmail.com and gerroald.barron@gmail.com.",
    "Reply-to is not set because no contact info is collected. Call or text the lead back per CRM workflow."
  ];

  $recipients = ['birddogdelivery@gmail.com', 'gerroald.barron@gmail.com'];
  $headers = ['Content-Type: text/plain; charset=UTF-8'];

  $sent = wp_mail($recipients, $subject, implode("\n", $message_lines), $headers);

  if (!$sent) {
    wp_send_json_error(['message' => 'Could not send email. Please call support.'], 500);
  }

  wp_send_json_success(['message' => 'Thanks! We\'ll follow up with options shortly.']);
}
add_action('wp_ajax_bd_submit_quick_form', 'bd_submit_quick_form');
add_action('wp_ajax_nopriv_bd_submit_quick_form', 'bd_submit_quick_form');
/**
 * BDM autoloader: patterns, blocks, and block styles
 * Place in your child theme (e.g., /gp-child-swiftrooter/gp-child-swiftrooter.php)
 */

add_action('init', function () {

  /* ---------- SETTINGS ---------- */
  $theme_dir   = get_stylesheet_directory();
  $patternsDir = $theme_dir . '/patterns';
  $blocksDir   = $theme_dir . '/blocks';
  $stylesJson  = $theme_dir . '/block-styles.json';
  $category    = 'bdm';      // pattern category slug
  $categoryLbl = 'BDM Patterns';

  /* ---------- PATTERNS: auto-register *.html ---------- */
  if (is_dir($patternsDir)) {
    if (!WP_Block_Pattern_Categories_Registry::get_instance()->is_registered($category)) {
      register_block_pattern_category($category, ['label' => $categoryLbl]);
    }

    foreach (glob($patternsDir . '/*.html') as $file) {
      $slugBase = basename($file, '.html');
      $slug     = sanitize_title($slugBase);
      $content  = file_get_contents($file);

      // Optional HTML front-matter (at top of file):
      // <!--
      // Title: Services Hub
      // Categories: bdm, text
      // Description: Overview of residential & commercial services
      // -->
      $title = preg_match('/<!--\s*Title:\s*(.+?)\s*-->/si', $content, $m1)
        ? trim($m1[1])
        : ucwords(str_replace(['-','_'],' ', $slugBase));

      $cats = [$category];
      if (preg_match('/<!--\s*Categories:\s*(.+?)\s*-->/si', $content, $m2)) {
        $cats = array_filter(array_map('trim', explode(',', $m2[1])));
      }

      $desc = preg_match('/<!--\s*Description:\s*(.+?)\s*-->/si', $content, $m3)
        ? trim($m3[1])
        : '';

      $patternArgs = [
        'title'       => $title,
        'categories'  => $cats,
        'content'     => $content,
      ];
      if ($desc) $patternArgs['description'] = $desc;

      // Register once per slug
      $fullSlug = "bdm/{$slug}";
      if (!WP_Block_Patterns_Registry::get_instance()->is_registered($fullSlug)) {
        register_block_pattern($fullSlug, $patternArgs);
      }
    }
  }

  /* ---------- BLOCKS: auto-register each blocks*/
  if (is_dir($blocksDir)) {
    foreach (glob($blocksDir . '/*/block.json') as $json) {
      // Each directory can also contain render.php, editor.css, style.css, etc.
      register_block_type(dirname($json));
    }
  }
/* ==== Bird Dog launch shortcodes (no blocks needed) ==== */

/* 1) Pricing with description cards (3-up) */
add_shortcode('bd_pricing_pro', function($atts){
  $a = shortcode_atts([
    'h2' => 'Transparent, Simple Pricing',
    'p1_title'=>'2-Man Crew','p1_price'=>'$137.50/hr','p1_min'=>'2-hr min · $275',
    'p1_list'=>'26ft truck;Furniture wrap;Assembly/disassembly',
    'p2_title'=>'3-Man Crew','p2_price'=>'$187.50/hr','p2_min'=>'2-hr min · $375','p2_list'=>'Truck included;Protection;Pro crew',
    'p3_title'=>'4-Man Crew','p3_price'=>'$237.50/hr','p3_min'=>'2-hr min · $475','p3_list'=>'Faster move;All supplies;Set-up',
    'cta_label'=>'Get My Estimate','cta_href'=>'#estimate','feature'=>'1' /* which card to feature: 1/2/3 or 0 for none */
  ], $atts);
  $cards = [
    ['title'=>$a['p1_title'],'price'=>$a['p1_price'],'min'=>$a['p1_min'],'list'=>$a['p1_list']],
    ['title'=>$a['p2_title'],'price'=>$a['p2_price'],'min'=>$a['p2_min'],'list'=>$a['p2_list']],
    ['title'=>$a['p3_title'],'price'=>$a['p3_price'],'min'=>$a['p3_min'],'list'=>$a['p3_list']],
  ];
  ob_start(); ?>
  <section class="section section--light">
    <div class="l-container">
      <h2><?php echo esc_html($a['h2']); ?></h2>
      <div class="pricegrid" role="list">
        <?php foreach($cards as $i=>$c): $feat = ((int)$a['feature']===($i+1)) ? ' pricecard--feature':''; ?>
        <article class="pricecard<?php echo $feat; ?>" role="listitem">
          <h3 class="card__title"><?php echo esc_html($c['title']); ?></h3>
          <div class="pricecard__price"><?php echo esc_html($c['price']); ?></div>
          <p class="pricecard__desc"><?php echo esc_html($c['min']); ?></p>
          <?php $items = array_filter(array_map('trim', explode(';',$c['list']))); ?>
          <?php if($items): ?><ul class="pricecard__list">
            <?php foreach($items as $li): ?><li><?php echo esc_html($li); ?></li><?php endforeach; ?>
          </ul><?php endif; ?>
          <div style="margin-top:var(--space-md)"><a class="c-button c-button--primary" href="<?php echo esc_url($a['cta_href']); ?>"><?php echo esc_html($a['cta_label']); ?></a></div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php return ob_get_clean();
});

/* 2) Clean card grid baseline */
add_shortcode('bd_cards', function($atts, $content=''){
  // Usage: [bd_cards cols="3"]Title|Body||Title2|Body2[/bd_cards]
  $a = shortcode_atts(['cols'=>'3','title'=>''], $atts);
  $items=[]; foreach(explode('||', trim($content)) as $pair){ $p = array_map('trim', explode('|',$pair,2)); if(!empty($p[0])) $items[]=$p; }
  $cols = in_array($a['cols'],['2','3']) ? $a['cols'] : '3';
  ob_start(); ?>
  <section class="section section--light">
    <div class="l-container">
      <?php if($a['title']) echo '<h2>'.esc_html($a['title']).'</h2>'; ?>
      <div class="cards cards--<?php echo esc_attr($cols); ?>">
        <?php foreach($items as $it): ?>
          <article class="card">
            <h3 class="card__title"><?php echo esc_html($it[0]); ?></h3>
            <p class="card__body"><?php echo !empty($it[1])? wp_kses_post($it[1]) : ''; ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php return ob_get_clean();
});

/* 3) Feature box + three boxes below (standalone) */
add_shortcode('bd_feature_three', function($atts, $content=''){
  $a = shortcode_atts([
    'title'=>'Why Choose Bird Dog’s',
    'sub'=>'Local, licensed, and seriously careful with your stuff.'
  ], $atts);
  // child items via content: Box Title|Box text||...
  $items=[]; foreach(explode('||', trim($content)) as $pair){ $p = array_map('trim', explode('|',$pair,2)); if(!empty($p[0])) $items[]=$p; }
  ob_start(); ?>
  <section class="section section--surface">
    <div class="l-container">
      <div class="featurebox">
        <h2 class="featurebox__title"><?php echo esc_html($a['title']); ?></h2>
        <p class="featurebox__sub"><?php echo esc_html($a['sub']); ?></p>
        <div class="featurebox__grid">
          <?php foreach(array_slice($items,0,3) as $it): ?>
            <article class="card">
              <h3 class="card__title"><?php echo esc_html($it[0]); ?></h3>
              <p class="card__body"><?php echo !empty($it[1])? wp_kses_post($it[1]) : ''; ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>
  <?php return ob_get_clean();
});

/* 4) About: hero as content box (no big image) */
add_shortcode('bd_about_content_hero', function($atts){
  $a = shortcode_atts([
    'eyebrow'=>'Bird Dog’s Delivery & Moving, OKC',
    'h1'=>'About Our Team',
    'p'=>'Family-owned, licensed & insured. Transparent pricing and careful crews.',
    'cta_label'=>'Get My Estimate','cta_href'=>'#estimate'
  ], $atts);
  ob_start(); ?>
  <section class="section section--light">
    <div class="l-container contenthero">
      <div>
        <div class="contenthero__kicker"><?php echo esc_html($a['eyebrow']); ?></div>
        <h1 style="font:800 clamp(2rem,3vw + 1rem,3rem)/1.1 var(--font-sans); margin:.25rem 0 var(--space-sm); color:var(--color-text)"><?php echo esc_html($a['h1']); ?></h1>
        <p><?php echo esc_html($a['p']); ?></p>
        <div style="display:flex;gap:.75rem;flex-wrap:wrap">
          <a class="c-button c-button--primary" href="<?php echo esc_url($a['cta_href']); ?>"><?php echo esc_html($a['cta_label']); ?></a>
          <a class="c-button c-button--secondary" href="tel:+14055354554">Call (405) 535-4554</a>
        </div>
      </div>
      <aside class="contenthero__aside">
        <div class="shortcode-card" id="estimate"><?php echo do_shortcode('[moving_estimator mode="quick" layout="compact"]'); ?></div>
        <p class="card__body" style="margin-top:.5rem">Avg. response in 2 hours.</p>
      </aside>
    </div>
  </section>
  <?php return ob_get_clean();
});

/* 5) Trust section (dark) + benefits bullets */
add_shortcode('bd_trust_benefits_dark', function($atts, $content=''){
  $a = shortcode_atts(['title'=>'Trusted by OKC movers like you'], $atts);
  // content lines become bullets separated by ||
  $bullets = array_filter(array_map('trim', explode('||',$content)));
  ob_start(); ?>
  <section class="band--dark" aria-label="Trust & benefits">
    <div class="l-container">
      <h2 style="color:#fff"><?php echo esc_html($a['title']); ?></h2>
      <div class="benefits">
        <?php foreach($bullets as $b): ?>
          <div class="card" style="background:rgba(255,255,255,.05);border-color:rgba(255,255,255,.18);color:#fff">
            <div class="bullet"><div><?php echo esc_html($b); ?></div></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php return ob_get_clean();
});

/* 5.1) What We Move (dark) + list with bullets */
add_shortcode('bd_what_we_move_dark', function($atts, $content=''){
  $a = shortcode_atts(['title'=>'What We Move'], $atts);
  // content lines become bullets separated by ||
  $bullets = array_filter(array_map('trim', explode('||',$content)));
  ob_start(); ?>
  <section class="band--dark" aria-label="What We Move in OKC">
    <div class="l-container">
      <h2><?php echo esc_html($a['title']); ?></h2>
      <div class="benefits">
        <?php foreach($bullets as $b): ?>
          <div class="card">
            <div class="bullet"><?php echo esc_html($b); ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php return ob_get_clean();
});

/* 6) Split wrapper (great spacing helper around any two blocks) */
add_shortcode('bd_split', function($atts, $content=''){
  // Usage: [bd_split]LEFT_HTML||RIGHT_HTML[/bd_split]
  $parts = array_map('trim', explode('||', $content, 2));
  $left = $parts[0] ?? ''; $right = $parts[1] ?? '';
  ob_start(); ?>
  <section class="section section--light">
    <div class="l-container split">
      <div><?php echo do_shortcode($left); ?></div>
      <aside><?php echo do_shortcode($right); ?></aside>
    </div>
  </section>
  <?php return ob_get_clean();
});
/* ===========================================================
 * Bird Dog  –  Card Components as Shortcodes
 * =========================================================== */

/**   Floating content box */
add_shortcode('bd_cards_1', function ($atts) {
  $a = shortcode_atts([
    'title' => 'Moving Services That Fit Your Needs',
    'subtitle' => 'Professional packing, loading, and transport services.',
    'list' => 'Careful handling of fragile items||Full packing services available||Professional moving equipment',
    'cta1_text' => 'Get Free Estimate',
    'cta1_url' => '#estimate',
    'cta2_text' => 'See All Services',
    'cta2_url' => '/services/'
  ], $atts);
  $items = array_filter(array_map('trim', explode('||', $a['list'])));
  ob_start(); ?>
<div class="cards" style="grid-template-columns:1fr">
  <article class="card card--floating">
    <h3><?php echo esc_html($a['title']); ?></h3>
    <p class="sub"><?php echo esc_html($a['subtitle']); ?></p>
    <ul>
      <?php foreach($items as $item): ?>
        <li><?php echo esc_html($item); ?></li>
      <?php endforeach; ?>
    </ul>
    <div class="cta-row">
      <a class="c-button c-button--primary" href="<?php echo esc_url($a['cta1_url']); ?>"><?php echo esc_html($a['cta1_text']); ?></a>
      <a class="c-button c-button--secondary" href="<?php echo esc_url($a['cta2_url']); ?>"><?php echo esc_html($a['cta2_text']); ?></a>
    </div>
  </article>
</div>
<?php
return ob_get_clean();
});

/**   Price + Checklist + Commercial trio */
add_shortcode('bd_cards_2', function ($atts) {
  $a = shortcode_atts([
    'p1_ribbon' => 'Popular',
    'p1_overline' => 'Residential',
    'p1_title' => 'Local Moves',
    'p1_price' => 'Starting at $137.50/hr',
    'p1_list' => '2-man crew included||26ft truck with liftgate||Furniture protection',
    'p1_disclaimer' => 'Pricing based on 2-hour minimum.',
    'p1_cta_text' => 'Get Instant Estimate',
    'p1_cta_url' => '#estimate',
    'p2_title' => 'Packing Services',
    'p2_subtitle' => 'Professional packing for fragile items.',
    'p2_list' => 'All packing materials included||Careful wrapping & boxing||Furniture disassembly',
    'p2_cta_text' => 'View Services',
    'p2_cta_url' => '/services/',
    'p3_overline' => 'Commercial',
    'p3_title' => 'Office Moves',
    'p3_price' => 'Custom Estimates',
    'p3_list' => 'After-hours available||Specialized equipment||Minimal downtime',
    'p3_cta_text' => 'Request Bid',
    'p3_cta_url' => '/contact/'
  ], $atts);
  $p1_items = array_filter(array_map('trim', explode('||', $a['p1_list'])));
  $p2_items = array_filter(array_map('trim', explode('||', $a['p2_list'])));
  $p3_items = array_filter(array_map('trim', explode('||', $a['p3_list'])));
  ob_start(); ?>
<div class="cards">
  <article class="card card--price">
    <?php if($a['p1_ribbon']): ?><span class="ribbon"><?php echo esc_html($a['p1_ribbon']); ?></span><?php endif; ?>
    <div class="overline"><?php echo esc_html($a['p1_overline']); ?></div>
    <h3><?php echo esc_html($a['p1_title']); ?></h3>
    <div class="price"><?php echo esc_html($a['p1_price']); ?></div>
    <ul>
      <?php foreach($p1_items as $item): ?>
        <li><?php echo esc_html($item); ?></li>
      <?php endforeach; ?>
    </ul>
    <p class="disclaimer"><?php echo esc_html($a['p1_disclaimer']); ?></p>
    <div class="cta-row"><a class="c-button c-button--primary" href="<?php echo esc_url($a['p1_cta_url']); ?>"><?php echo esc_html($a['p1_cta_text']); ?></a></div>
  </article>

  <article class="card card--checklist card--outline">
    <h3><?php echo esc_html($a['p2_title']); ?></h3>
    <p class="sub"><?php echo esc_html($a['p2_subtitle']); ?></p>
    <ul>
      <?php foreach($p2_items as $item): ?>
        <li><?php echo esc_html($item); ?></li>
      <?php endforeach; ?>
    </ul>
    <div class="cta-row"><a class="c-button c-button--secondary" href="<?php echo esc_url($a['p2_cta_url']); ?>"><?php echo esc_html($a['p2_cta_text']); ?></a></div>
  </article>

  <article class="card card--price">
    <div class="overline"><?php echo esc_html($a['p3_overline']); ?></div>
    <h3><?php echo esc_html($a['p3_title']); ?></h3>
    <div class="price"><?php echo esc_html($a['p3_price']); ?></div>
    <ul>
      <?php foreach($p3_items as $item): ?>
        <li><?php echo esc_html($item); ?></li>
      <?php endforeach; ?>
    </ul>
    <div class="cta-row"><a class="c-button c-button--secondary" href="<?php echo esc_url($a['p3_cta_url']); ?>"><?php echo esc_html($a['p3_cta_text']); ?></a></div>
  </article>
</div>
<?php
return ob_get_clean();
});

/**  Split feature + Stat + Testimonial */
add_shortcode('bd_cards_3', function ($atts) {
  $a = shortcode_atts([
    'feature_img' => '',
    'feature_title' => 'Specialty Moving Services',
    'feature_text' => 'Piano moves, artwork, antiques, and more.',
    'feature_cta_text' => 'Learn More',
    'feature_cta_url' => '/services/',
    'stat_num' => '98%',
    'stat_title' => 'On-Time Arrivals',
    'stat_label' => 'Based on last 12 months',
    'testimonial_quote' => 'These guys are amazing! Professional, careful, and on time. Highly recommend!',
    'testimonial_author' => 'Sarah M. • ★★★★★ (Google)'
  ], $atts);
  ob_start(); ?>
<div class="cards">
  <article class="card card--split">
    <?php if($a['feature_img']): ?>
      <figure class="media"><img src="<?php echo esc_url($a['feature_img']); ?>" alt="<?php echo esc_attr($a['feature_title']); ?>"/></figure>
    <?php endif; ?>
    <div>
      <h3><?php echo esc_html($a['feature_title']); ?></h3>
      <p class="sub"><?php echo esc_html($a['feature_text']); ?></p>
      <a class="c-button c-button--secondary" href="<?php echo esc_url($a['feature_cta_url']); ?>"><?php echo esc_html($a['feature_cta_text']); ?></a>
    </div>
  </article>

  <article class="card card--stat">
    <div class="num"><?php echo esc_html($a['stat_num']); ?></div>
    <div><h3><?php echo esc_html($a['stat_title']); ?></h3><div class="label"><?php echo esc_html($a['stat_label']); ?></div></div>
  </article>

  <article class="card card--testimonial">
    <div class="quote-mark">"</div>
    <p><?php echo esc_html($a['testimonial_quote']); ?></p>
    <div class="who">— <?php echo esc_html($a['testimonial_author']); ?></div>
  </article>
</div>
<?php
return ob_get_clean();
});

/**   Promo strip */
add_shortcode('bd_cards_4', function ($atts) {
  $a = shortcode_atts([
    'title' => 'Special Moving Promotion',
    'subtitle' => 'Limited time offer — Book now and save',
    'cta_text' => 'Book Now',
    'cta_url' => '/contact/'
  ], $atts);
  ob_start(); ?>
<div class="cards" style="grid-template-columns:1fr">
  <article class="card card--promo">
    <div>
      <strong><?php echo esc_html($a['title']); ?></strong><br>
      <span class="sub"><?php echo esc_html($a['subtitle']); ?></span>
    </div>
    <a class="c-button c-button--primary" href="<?php echo esc_url($a['cta_url']); ?>"><?php echo esc_html($a['cta_text']); ?></a>
  </article>
</div>
<?php
return ob_get_clean();
});
/* ---------- Modern header ---------- */
add_shortcode('bd_modern_header', function(){
  ob_start(); ?>
  <header class="modern-header bdm_header">
    <div class="modern-header__container l-container">
      <a class="modern-header__logo" href="<?php echo esc_url(home_url('/')); ?>">
        <span aria-hidden="true"></span> Bird Dog's Delivery &amp; Moving Service
      </a>
      <nav aria-label="Primary" class="modern-header__nav">
        <ul class="modern-header__menu">
          <li><a href="<?php echo esc_url(home_url('/services/')); ?>">Services</a></li>
          <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About</a></li>
          <li><a href="<?php echo esc_url(home_url('/free-estimates-pricing/')); ?>">Pricing</a></li>
          <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></li>
        </ul>
      </nav>
      <div class="modern-header__actions">
        <a href="tel:+14055354554" class="modern-header__phone">(405) 535-4554</a>
        <a href="#estimate" class="c-button c-button--primary">Get Free Estimate</a>
      </div>
    </div>
	<!-- Fonts: no FOUT + faster paint -->
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="style" href="/assets/fonts/your-font.css">
<link rel="stylesheet" href="/assets/fonts/your-font.css" media="print" onload="this.media='all'">
<noscript><link rel="stylesheet" href="/assets/fonts/your-font.css"></noscript>

<!-- Preload hero image to kill the last flash -->
<link rel="preload" as="image" href="<?php echo esc_url( get_stylesheet_directory_uri().'/assets/img/bird-dog-moving-van-branded.jpg' ); ?>">

  </header>
  <?php return ob_get_clean();
});

/* ---------- Modern hero ---------- */
add_shortcode('bd_modern_hero', function($atts){
  $a = shortcode_atts([
    'badge' => '🏆 Oklahoma City #1 Rated Movers',
    'title' => 'Professional Moving Services You Can Trust',
    'subtitle' => 'Expert movers, transparent pricing, and careful handling for homes and businesses.',
    'cta1_label' => 'Get Free Estimate',
    'cta1_href' => '#estimate',
    'cta2_label' => 'Call Now',
    'cta2_href' => 'tel:+14055354554',
    'feature1_icon' => '⚡',
    'feature1_title' => 'Fast Service',
    'feature1_text' => 'Same-day moves available',
    'feature2_icon' => '🛡️',
    'feature2_title' => 'Licensed & Insured',
    'feature2_text' => 'Full protection coverage',
    'feature3_icon' => '⭐',
    'feature3_title' => '5-Star Rated',
    'feature3_text' => 'Trusted by OKC families'
  ], $atts);
  ob_start(); ?>
  <section class="modern-hero">
    <div class="l-container modern-hero__container">
      <div class="modern-hero__content">
        <div class="modern-hero__badge"><?php echo esc_html($a['badge']); ?></div>
        <h1 class="modern-hero__title"><?php echo esc_html($a['title']); ?></h1>
        <p class="modern-hero__lead"><?php echo esc_html($a['subtitle']); ?></p>
        <div class="modern-hero__actions">
          <a class="c-button c-button--primary" href="<?php echo esc_url($a['cta1_href']); ?>"><?php echo esc_html($a['cta1_label']); ?></a>
          <a class="c-button c-button--secondary" href="<?php echo esc_url($a['cta2_href']); ?>"><?php echo esc_html($a['cta2_label']); ?></a>
        </div>
      </div>
      <div class="modern-hero__features grid-3">
        <div class="c-card modern-hero__feature">
          <div class="modern-hero__feature-icon"><?php echo $a['feature1_icon']; ?></div>
          <strong><?php echo esc_html($a['feature1_title']); ?></strong>
          <p><?php echo esc_html($a['feature1_text']); ?></p>
        </div>
        <div class="c-card modern-hero__feature">
          <div class="modern-hero__feature-icon"><?php echo $a['feature2_icon']; ?></div>
          <strong><?php echo esc_html($a['feature2_title']); ?></strong>
          <p><?php echo esc_html($a['feature2_text']); ?></p>
        </div>
        <div class="c-card modern-hero__feature">
          <div class="modern-hero__feature-icon"><?php echo $a['feature3_icon']; ?></div>
          <strong><?php echo esc_html($a['feature3_title']); ?></strong>
          <p><?php echo esc_html($a['feature3_text']); ?></p>
        </div>
      </div>
    </div>
  </section>
  <?php return ob_get_clean();
});

/* ---------- Modern footer ---------- */
add_shortcode('bd_modern_footer', function(){
  ob_start(); ?>
  <footer class="modern-footer">
    <div class="l-container modern-footer__container">
      <div class="modern-footer__info">
        <div class="modern-footer__brand">
          <strong>Bird Dog Moving</strong><br />
          <small>Professional moving & delivery across Oklahoma City.</small>
        </div>
        <div class="modern-footer__contact">
          <div><strong>Phone:</strong> (405) 535-4554</div>
          <div><strong>Email:</strong> birddogmoving@gmail.com</div>
        </div>
      </div>
      <div class="modern-footer__legal">
        © <?php echo date('Y'); ?> Bird Dog Moving. Licensed & Insured.
      </div>
    </div>
  </footer>
  <?php return ob_get_clean();
});


  /* ---------- BLOCK STYLES: optional JSON config ---------- */
  // Create /gp-child-swiftrooter/block-styles.json with:
  // [
  //   {"block":"core/group","name":"bdm-band-plain","label":"BDM · Band · Plain"},
  //   {"block":"core/group","name":"bdm-band-tint","label":"BDM · Band · Tint"}
  // ]
  if (file_exists($stylesJson)) {
    $styles = json_decode(file_get_contents($stylesJson), true);
    if (is_array($styles)) {
      foreach ($styles as $s) {
        if (!empty($s['block']) && !empty($s['name']) && !empty($s['label'])) {
          // You can also pass 'inline_style' or 'style_handle' in $s if needed
          register_block_style($s['block'], [
            'name'         => sanitize_title($s['name']),
            'label'        => $s['label'],
            'inline_style' => $s['inline_style'] ?? '',
            'style_handle' => $s['style_handle'] ?? null,
          ]);
        }
      }
    }
  }

});

/* UI Fix Pack: Menu label line break for mobile */
add_filter('nav_menu_item_title', function($title, $item) {
  // Allow controlled line break for "Free Estimates! & Pricing" menu item
  if (is_string($title) && strip_tags($title) === 'Free Estimates! & Pricing') {
    return 'Free Estimates!<br>& Pricing';
  }
  return $title;
}, 10, 2);
// FINAL TONIGHT: add a last-in-cascade CSS override block (after all styles).
add_action('wp_enqueue_scripts', function () {
    if (is_admin()) return;

    // Ensure our core set is enqueued; this is harmless if already done.
    $uri = get_stylesheet_directory_uri();
    wp_enqueue_style('tokens-css',      $uri . '/assets/css/tokens.css',      [], null);
    wp_enqueue_style('site-css',        $uri . '/assets/css/site.css',        ['tokens-css'], null);
    wp_enqueue_style('header-css',      $uri . '/assets/css/header.css',      ['site-css'], null);
    wp_enqueue_style('homepage-v2-css', $uri . '/assets/css/homepage-v2.css', ['header-css'], null);

    // Inline overrides: loaded after homepage-v2-css => wins over any late enqueues.
    $css = <<<CSS
/* ===== SHIP-NIGHT OVERRIDES (loads last) ===== */

/* Header/Nav focus + current state (low specificity but last-in wins) */
.primary-nav a {
  display:inline-block; padding: var(--space-xs) var(--space-sm); border-radius: var(--radius-sm);
  transition: background-color .15s ease, color .15s ease, box-shadow .15s ease;
  text-decoration:none;
}
.primary-nav a:hover { background: var(--color-surface-hover, rgba(0,0,0,.04)); color: var(--color-text-strong, currentColor); }
.primary-nav a:focus-visible { outline:2px solid var(--color-focus, var(--color-accent)); outline-offset:2px; }
.primary-nav .current-menu-item > a,
.primary-nav .current_page_item > a,
.primary-nav .current-menu-ancestor > a {
  color: var(--color-accent-contrast, var(--color-text-inverse));
  background: var(--color-accent);
}

/* Dropdown behavior for keyboard + hover */
.primary-nav li:focus-within > .sub-menu,
.primary-nav li:hover > .sub-menu {
  visibility: visible; opacity: 1; pointer-events: auto;
}

/* Buttons (variants + sizes) */
.btn { 
  --btn-bg: var(--color-surface); --btn-fg: var(--color-text);
  --btn-bd: var(--color-border, color-mix(in oklab, var(--color-text), transparent 85%));
  --btn-radius: var(--radius-md); --btn-pad-y:.6rem; --btn-pad-x:1rem; --btn-fs: var(--fs-300, 1rem);
  display:inline-flex; align-items:center; justify-content:center; gap:.5rem;
  padding: var(--btn-pad-y) var(--btn-pad-x);
  border:1px solid var(--btn-bd); border-radius: var(--btn-radius);
  background: var(--btn-bg); color: var(--btn-fg); font-weight: var(--fw-semibold, 600);
  line-height:1.2; text-decoration:none; cursor:pointer;
  transition: transform .05s ease, background-color .15s ease, color .15s ease, box-shadow .15s ease, border-color .15s ease;
}
.btn:focus-visible { outline:2px solid var(--color-focus, var(--color-accent)); outline-offset:2px; }
.btn:active { transform: translateY(1px); }
.btn--sm { --btn-pad-y:.45rem; --btn-pad-x:.8rem; --btn-fs: var(--fs-200, .9375rem); }
.btn--lg { --btn-pad-y:.8rem; --btn-pad-x:1.25rem; --btn-fs: var(--fs-400, 1.0625rem); }

.btn--primary {
  --btn-bg: var(--color-accent);
  --btn-fg: var(--color-accent-contrast, var(--color-text-inverse));
  --btn-bd: color-mix(in oklab, var(--color-accent), black 10%);
}
.btn--primary:hover { filter: brightness(0.96); }
.btn--primary:active { filter: brightness(0.92); }

.btn--outline { --btn-bg: transparent; --btn-fg: var(--color-accent); --btn-bd: var(--color-accent); }
.btn--outline:hover { --btn-bg: color-mix(in oklab, var(--color-accent), transparent 85%); }

.btn--ghost { --btn-bg: transparent; --btn-fg: var(--color-text); --btn-bd: transparent; }
.btn--ghost:hover { --btn-bg: color-mix(in oklab, var(--color-text), transparent 92%); }

/* Hero stacking + readable overlay */
.hero-v2 { position: relative; isolation: isolate; }
.hero-v2__media { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; z-index:0; }
.hero-v2::before {
  content:""; position:absolute; inset:0;
  background: linear-gradient(to top, rgba(0,0,0,.55) 0%, rgba(0,0,0,.35) 40%, rgba(0,0,0,.25) 100%);
  z-index:1;
}
.hero-v2__content, .hero-v2 .btn { position:relative; z-index:2; color: var(--color-text-inverse); }

/* Service hub grid */
.service-grid { display:grid; grid-template-columns:1fr; gap: clamp(var(--space-md, 1rem), 2.8vw, var(--space-lg, 1.5rem)); }
@media (min-width:480px){ .service-grid { grid-template-columns: repeat(2,1fr); } }
@media (min-width:768px){ .service-grid { grid-template-columns: repeat(3,1fr); } }
@media (min-width:1280px){ .service-grid { grid-template-columns: repeat(4,1fr); } }

.service-card { display:flex; flex-direction:column; background:var(--color-surface);
  border:1px solid var(--color-border, rgba(0,0,0,.08)); border-radius:var(--radius-lg);
  box-shadow: var(--shadow-sm, 0 1px 2px rgba(0,0,0,.06)); overflow: clip;
  transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
}
.service-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md, 0 6px 20px rgba(0,0,0,.08)); }
.service-card__media { aspect-ratio: 16 / 9; background: var(--color-surface-2, #f6f7f9); display:block; }
.service-card__body { padding: var(--space-md); display:grid; gap:.5rem; }
.service-card__title { font-size: var(--fs-500, 1.125rem); margin:0; }
.service-card__excerpt { color: var(--color-text-muted); margin:0; }
.service-card__actions { margin-top:auto; padding: var(--space-md); display:flex; gap:.6rem; flex-wrap:wrap; }
.service-card a:focus-visible { outline:2px solid var(--color-focus, var(--color-accent)); outline-offset:2px; }

/* Sidebar layout */
.layout--with-sidebar { display:grid; grid-template-columns:1fr; gap: clamp(var(--space-md, 1rem), 2.5vw, var(--space-lg, 1.5rem)); }
@media (min-width:1024px){ .layout--with-sidebar { grid-template-columns:minmax(0,1fr) 320px; align-items:start; } }
.bd-sidebar { display:grid; gap: var(--space-md, 1rem); }
.bd-sidebar__widget { background:var(--color-surface); border:1px solid var(--color-border, rgba(0,0,0,.08)); border-radius: var(--radius-lg); padding: var(--space-md); box-shadow: var(--shadow-sm, 0 1px 2px rgba(0,0,0,.06)); }
/* ==== Hero overlay harden (safe + generic) ==== */
/* Covers multiple possible hero classnames on the home page */
.hero, .hero-v2, .home-hero, [data-hero] {
  position: relative;
  isolation: isolate; /* keep overlay/content above background */
}

.hero__background,
.hero__media,
.hero-v2__background,
.hero-v2__media,
.home-hero__media,
[data-hero] .hero__media {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  z-index: 0;
}

/* Readability overlay: sits above media, below content */
.hero::before,
.hero-v2::before,
.home-hero::before,
[data-hero]::before {
  content: "";
  position: absolute;
  inset: 0;
  /* Surgical: one !important to beat legacy patch css without raising specificity */
  background: linear-gradient(to top, rgba(0,0,0,.58) 0%, rgba(0,0,0,.38) 40%, rgba(0,0,0,.25) 100%) !important;
  z-index: 1;
  pointer-events: none;
}

/* Content always above overlay */
.hero__content,
.hero-v2__content,
.home-hero__content,
[data-hero] .hero__content {
  position: relative;
  z-index: 2;
  color: var(--color-text-inverse);
  text-shadow: 0 2px 14px rgba(0,0,0,.35);
}

/* Keep hero buttons clickable above overlay */
.hero .btn, .hero-v2 .btn, .home-hero .btn, [data-hero] .btn {
  position: relative;
  z-index: 2;
}
/* === Hero v2 overlay + stacking (explicit to your classes) === */
.hero-v2 {
  position: relative;
  isolation: isolate; /* new stacking context */
}

/* Keep background below everything */
.hero-v2__background {
  position: absolute;
  inset: 0;
  z-index: 0 !important;
}

/* Readability overlay above background, below content */
.hero-v2::before {
  content: "";
  position: absolute;
  inset: 0;
  /* One-time !important to beat legacy patch CSS if present */
  background: linear-gradient(to top, rgba(0,0,0,.58) 0%, rgba(0,0,0,.38) 40%, rgba(0,0,0,.25) 100%) !important;
  z-index: 3 !important;
  pointer-events: none;
}

/* Content & buttons above overlay */
.hero-v2__content,
.hero-v2 .btn {
  position: relative;
  z-index: 4 !important;
  color: var(--color-text-inverse);
  text-shadow: 0 2px 14px rgba(0,0,0,.35);
}

/* If the background uses an <img>/<video> inside, keep it covered */
.hero-v2__background > img,
.hero-v2__background > video {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
}
/* Lift all hero children above overlay EXCEPT the background */
.hero-v2 > :not(.hero-v2__background) {
  position: relative;
  z-index: 4; /* overlay is 3 */
}

/* keep the overlay beneath content/cards, and non-blocking */
.hero-v2::before { z-index: 3; pointer-events: none; }
/* --- Hero V2: layered vignette (bottom + sides) --- */
.hero-v2::before {
  /* Layer order: bottom fade, bottom radial lift, left & right vignettes */
  background:
    /* Strong bottom-to-top gradient */
    linear-gradient(
      to top,
      rgba(0,0,0,0.74) 0%,
      rgba(0,0,0,0.52) 35%,
      rgba(0,0,0,0.30) 60%,
      rgba(0,0,0,0.12) 80%,
      rgba(0,0,0,0.00) 100%
    ),
    /* Subtle bottom radial to deepen lower center */
    radial-gradient(120% 80% at 50% 100%, rgba(0,0,0,0.30) 0%, rgba(0,0,0,0.00) 60%),
    /* Left vignette */
    radial-gradient(60% 120% at 0% 50%, rgba(0,0,0,0.22) 0%, rgba(0,0,0,0.00) 55%),
    /* Right vignette */
    radial-gradient(60% 120% at 100% 50%, rgba(0,0,0,0.22) 0%, rgba(0,0,0,0.00) 55%) !important;
  background-repeat: no-repeat !important;
  background-size: 100% 100%, 100% 100%, 100% 100%, 100% 100% !important;
  opacity: 1 !important; /* ensure not reduced elsewhere */
}
/* === Hero V2: add brand-teal tint under the dark vignette === */
.hero-v2 { position: relative; isolation: isolate; }

/* Base image stays at z:0 via .hero-v2__background */

.hero-v2::after {
  content: "";
  position: absolute;
  inset: 0;
  /* Subtle brand tint; uses tokens (fallback only if accent missing) */
  background:
    radial-gradient(140% 100% at 50% 100%,
      color-mix(in oklab, var(--color-accent, teal), transparent 60%) 0%,
      transparent 65%)
    ,
    linear-gradient(90deg,
      color-mix(in oklab, var(--color-accent, teal), transparent 80%) 0%,
      transparent 30%,
      transparent 70%,
      color-mix(in oklab, var(--color-accent, teal), transparent 80%) 100%);
  z-index: 2;          /* below the dark vignette (::before), above the photo */
  pointer-events: none;
  mix-blend-mode: multiply;   /* pulls teal into the photo without flattening */
  opacity: .55;               /* adjust: .45–.65 depending on taste */
}

/* Dark vignette stays above tint, below content */
.hero-v2::before {
  z-index: 3 !important;
  background:
    linear-gradient(to top,
      rgba(0,0,0,.72) 0%,
      rgba(0,0,0,.50) 35%,
      rgba(0,0,0,.28) 60%,
      rgba(0,0,0,.10) 82%,
      rgba(0,0,0,0) 100%) !important,
    radial-gradient(120% 80% at 50% 100%, rgba(0,0,0,.25) 0%, rgba(0,0,0,0) 60%) !important;
  background-repeat: no-repeat !important;
  background-size: 100% 100% !important;
  pointer-events: none;
}

/* Everything that isn't the background floats above both overlays */
.hero-v2 > :not(.hero-v2__background) { position: relative; z-index: 4; }
/* === Bird Dog Hero V2 Final Cinematic Overlay === */
.hero-v2 {
  position: relative;
  isolation: isolate;
  overflow: hidden;
}

/* Van image stays normal at z:0 */
.hero-v2__background {
  position: absolute;
  inset: 0;
  z-index: 0;
}

/* TEAL brand tint base */
.hero-v2::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(
      to top right,
      color-mix(in srgb, var(--color-accent-teal, #0d9488) 50%, transparent),
      transparent 70%
    );
  opacity: 0.8; /* adjust: 0.4–0.7 if you want more/less teal */
  mix-blend-mode: multiply;
  z-index: 2;
  pointer-events: none;
}

/* DARK vignette for text readability */
.hero-v2::before {
  content: "";
  position: absolute;
  inset: 0;
  background: 
    linear-gradient(
      to top,
      rgba(0, 0, 0, 0.8) 0%,
      rgba(0, 0, 0, 0.55) 35%,
      rgba(0, 0, 0, 0.25) 70%,
      rgba(0, 0, 0, 0.10) 90%,
      rgba(0, 0, 0, 0.0) 100%
    ),
    radial-gradient(
      120% 85% at 50% 100%,
      rgba(0, 0, 0, 0.45) 0%,
      rgba(0, 0, 0, 0) 60%
    );
  background-blend-mode: overlay;
  z-index: 3;
  pointer-events: none;
}

/* Content floats above all overlays */
.hero-v2 > :not(.hero-v2__background) {
  position: relative;
  z-index: 4;
}
/* === HERO V2 — TEAL-PRIMARY + LIGHT BOTTOM VIGNETTE (final) === */
.hero-v2 { position: relative; isolation: isolate; overflow: hidden; }
.hero-v2__background { position: absolute; inset: 0; z-index: 0; }

/* 1) Brand teal wash (the look you liked) */
.hero-v2::after {
  content: "";
  position: absolute;
  inset: 0;
  /* Strong, simple teal gradient — uses your accent token */
  background: linear-gradient(
    120deg,
    color-mix(in oklab, var(--color-accent, #0d9488), transparent 15%) 0%,
    color-mix(in oklab, var(--color-accent, #0d9488), transparent 45%) 45%,
    color-mix(in oklab, var(--color-accent, #0d9488), transparent 70%) 100%
  ) !important;
  mix-blend-mode: multiply;   /* keeps the van/branding visible */
  opacity: .60 !important;    /* tweak .50–.70 to taste */
  z-index: 2 !important;
  pointer-events: none;
}

/* 2) Readability fade only at the bottom 40% */
.hero-v2::before {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(
    to top,
    rgba(0,0,0,.78) 0%,
    rgba(0,0,0,.58) 25%,
    rgba(0,0,0,.38) 40%,
    rgba(0,0,0,0) 60%
  ) !important;
  background-repeat: no-repeat !important;
  background-size: 100% 100% !important;
  z-index: 3 !important;
  pointer-events: none;
}

/* 3) Content/form always above overlays */
.hero-v2 > :not(.hero-v2__background) { position: relative; z-index: 4; }

/* Optional: tiny lift for highlights so the van logo reads cleanly */
.hero-v2__background img,
.hero-v2__background video { filter: contrast(1.88) brightness(1.94); }
/* === HERO V2 — force teal hue + readable bottom vignette === */
.hero-v2 {
  position: relative;
  isolation: isolate;
  /* Local token so we don't use --color-accent (yellow) */
  --hero-teal: var(--color-brand-teal, var(--brand-teal, #0AAFA0)); /* TODO: map to tokens.css */
}

/* Base photo stays at z:0 via .hero-v2__background */

/* ===== HERO V2 — hard reset + forced teal hue + clear bottom vignette ===== */

/* 0) Hard reset anything warm on the background coming from old styles */
.hero-v2__background,
.hero-v2__background img,
.hero-v2__background video {
  filter: none !important;                    /* kill sepia/hue-rotate/brightness overrides */
  mix-blend-mode: normal !important;
  position: absolute; inset: 0; z-index: 0;
  width: 100%; height: 100%; object-fit: cover;
}

/* make sure the hero is an isolated stack */
.hero-v2 { position: relative; isolation: isolate; overflow: hidden; }

/* 1) FORCE TEAL HUE (no darkening) — plain color layer, not gradient */
.hero-v2::after {
  content: "";
  position: absolute; inset: 0;
  background: var(--hero-teal, var(--color-brand-teal, #0AAFA0)) !important; /* ignore yellow --color-accent */
  mix-blend-mode: color !important;          /* hue only */
  opacity: .60 !important;                   /* adjust .45–.70 */
  z-index: 2 !important;
  pointer-events: none;
}

/* 2) CLEAR READABILITY VIGNETTE (bottom 55% only, no amber) */
.hero-v2::before {
  content: "";
  position: absolute; inset: 0;
  background: linear-gradient(
    to top,
    rgba(0,0,0,.85) 0%,
    rgba(0,0,0,.58) 30%,
    rgba(0,0,0,.36) 48%,
    rgba(0,0,0,.12) 60%,
    rgba(0,0,0,0) 62%
  ) !important;
  z-index: 3 !important;
  pointer-events: none;
}

/* 3) Keep all hero children above overlays (headline, buttons, estimator card) */
.hero-v2 > :not(.hero-v2__background) { position: relative; z-index: 4; }
/* === HERO V2: Localized readability halo for headline over branding === */

/* Target just the main text cluster */
.hero-v2__content {
  position: relative;
  z-index: 4; /* stay above vignette and hue overlays */
}

/* Soft dark-to-transparent scrim directly behind text only */
.hero-v2__content::before {
  content: "";
  position: absolute;
  inset: -1rem 40% -1rem -
/* === HERO V2: Localized readability halo for headline over branding === */

/* keep content above overlays */
.hero-v2__content { position: relative; z-index: 4; }

/* soft scrim *behind* the text cluster only */
.hero-v2__content::before {
  content: "";
  position: absolute;
  /* top | right | bottom | left — tune right inset to cover just the text */
  inset: -0.75rem 40% -0.75rem -0.75rem;
  z-index: -1;                 /* sits behind text but above ::before/::after */
  pointer-events: none;
  border-radius: 1rem;

  /* left-heavy dark → transparent blend, with a bit of vertical easing */
  background:
    radial-gradient(120% 120% at 0% 50%, rgba(0,0,0,.55) 0%, rgba(0,0,0,0) 65%),
    linear-gradient(90deg, rgba(0,0,0,.60) 0%, rgba(0,0,0,.38) 35%, rgba(0,0,0,0) 70%);
  /* slight feather so it feels natural */
  box-shadow: 0 10px 30px rgba(0,0,0,.18);
}

/* micro readability polish */
.hero-v2__content :where(h1,h2,.eyebrow,p) {
  color: var(--color-text-inverse);
  text-shadow: 0 2px 14px rgba(0,0,0,.35);
}

/* ensure buttons remain crisply above */
.hero-v2__content .btn { position: relative; z-index: 1; }

/* responsive tuning */
@media (max-width: 1023px){
  .hero-v2__content::before { inset: -0.5rem 28% -0.5rem -0.5rem; }
}
@media (max-width: 640px){
  .hero-v2__content::before { inset: -0.5rem -0.5rem -0.5rem -0.5rem; border-radius: .75rem; }
}
/* === HERO V2 — Readability-first overlay (left-heavy + bottom), teal kept === */

/* keep the teal hue layer you already have (::after at z:2) */

.hero-v2::before{
  content:"";
  position:absolute; inset:0;
  /* 1) left→right darkness ramp so text area is safe
     2) bottom vignette to support bullets/CTA
     3) keep top-right relatively clear */
  background:
    linear-gradient(90deg,
      rgba(0,0,0,.88) 0%,
      rgba(0,0,0,.78) 22%,
      rgba(0,0,0,.58) 40%,
      rgba(0,0,0,.32) 58%,
      rgba(0,0,0,.14) 72%,
      rgba(0,0,0,0) 82%
    ),
    radial-gradient(120% 85% at 50% 100%,
      rgba(0,0,0,.50) 0%,
      rgba(0,0,0,0) 60%
    );
  z-index:3; pointer-events:none;
}

/* Keep all hero children above overlays */
.hero-v2 > :not(.hero-v2__background){ position:relative; z-index:4; }

/* Local text-only scrim with gentle blur for maximum legibility */
.hero-v2__content{ position:relative; }

.hero-v2__content::before{
  content:"";
  position:absolute;
  /* top | right | bottom | left  — push right edge until just past the longest line */
  inset:-0.81rem 36% -0.81rem -0.16rem;
  border-radius: 1rem;
  background: rgba(0,0,0,.85);
  z-index:-1; pointer-events:none;
  /* blur only what’s behind the text (supported in modern WebKit/Chromium) */
  -webkit-backdrop-filter: blur(3px);
  backdrop-filter: blur(3px);
}

/* micro-polish: ensure headline/bullets are bright over the scrim */
.hero-v2__content :where(h1,h2,.eyebrow,p,li){ 
  color: var(--color-text-inverse);
  text-shadow: 0 2px 14px rgba(0,0,0,.35);
}

/* estimator card stays above/tint-free (you already lifted siblings with z:4) */
/* === HERO V2 — MAX READABILITY PRESET === */
/* Assumes your current hard reset + teal ::after is already in place */

.hero-v2 { position: relative; isolation: isolate; overflow: hidden; }

/* 1) Readability overlay (z:3): pushes from LEFT, BOTTOM, and a soft TOP lid */
.hero-v2::before{
  content:"";
  position:absolute; inset:0;
  background:
    /* TOP lid (subtle) */
    linear-gradient(to bottom,
      rgba(0,0,0,.45) 0%,
      rgba(0,0,0,0) 28%
    ),
    /* LEFT ramp (heavy to light across) */
    linear-gradient(90deg,
      rgba(0,0,0,.92) 0%,
      rgba(0,0,0,.85) 27%,
      rgba(0,0,0,.70) 47%,
      rgba(0,0,0,.38) 66%,
      rgba(0,0,0,.18) 82%,
      rgba(0,0,0,0) 90%
    ),
    /* BOTTOM bowl (lift readability up the image) */
    radial-gradient(125% 95% at 50% 110%,
      rgba(0,0,0,.68) 0%,
      rgba(0,0,0,.54) 35%,
      rgba(0,0,0,.32) 60%,
      rgba(0,0,0,0) 78%
    );
  background-repeat:no-repeat;
  background-size:100% 100%;
  z-index:3; pointer-events:none;
}

/* 2) Text block halo (behind text only, above overlays) */
.hero-v2__content{ position:relative; z-index:4; }
.hero-v2__content::before{
  content:"";
  position:absolute;
  /* top | right | bottom | left */
  inset:-0.75rem 30% -0.75rem -0.75rem;
  border-radius:1rem;
  background:
    radial-gradient(120% 120% at 0% 50%, rgba(0,0,0,.58) 0%, rgba(0,0,0,0) 60%),
    linear-gradient(90deg, rgba(0,0,0,.60) 0%, rgba(0,0,0,.34) 45%, rgba(0,0,0,0) 75%);
  -webkit-backdrop-filter: blur(3px);
  backdrop-filter: blur(3px);
  z-index:-1; pointer-events:none;
}

/* 3) Micro-readability polish */
.hero-v2__content :where(h1,h2,.eyebrow,p,li){
  color: var(--color-text-inverse);
  text-shadow: 0 2px 14px rgba(0,0,0,.35);
}
.hero-v2 .btn{ position:relative; z-index:5; } /* ensure buttons stay crisp */


CSS;
    wp_add_inline_style('homepage-v2-css', $css);
}, 2000);

// === Unified <picture> helper for AVIF→WebP→fallback ===
if (!function_exists('bd_picture')) {
  /**
   * Outputs a responsive <picture> with AVIF and WebP sources plus a fallback <img>.
   * $args: [
   *   'src_base' => '/wp-content/themes/gp-child-swiftrooter/assets/optimized/hero/home-hero', // no extension
   *   'fallback_ext' => 'jpg', // 'png'|'jpg'|'svg'
   *   'alt' => 'Descriptive alt',
   *   'width' => 1280,
   *   'height' => 720,
   *   'class' => 'hero-img',
   *   'sizes' => '(max-width:1024px) 100vw, 1280px',
   *   'loading' => 'lazy', // or 'eager'
   *   'decoding' => 'async',
   *   'fetchpriority' => null // or 'high'
   * ]
   */
  function bd_picture(array $args = []) {
    $d = array_merge([
      'src_base' => '',
      'fallback_ext' => 'jpg',
      'alt' => '',
      'width' => null,
      'height' => null,
      'class' => '',
      'sizes' => '100vw',
      'loading' => 'lazy',
      'decoding' => 'async',
      'fetchpriority' => null,
      'enable_sources' => true,
    ], $args);

    if (empty($d['src_base'])) return;

    $stylesheet_uri  = trailingslashit(get_stylesheet_directory_uri());
    $stylesheet_path = trailingslashit(get_stylesheet_directory());
    $relative_base   = null;
    if (strpos($d['src_base'], $stylesheet_uri) === 0) {
      $relative_base = $stylesheet_path . ltrim(substr($d['src_base'], strlen($stylesheet_uri)), '/');
    }

    $avif_path = $relative_base ? $relative_base . '.avif' : null;
    $webp_path = $relative_base ? $relative_base . '.webp' : null;
    $fallback_path = $relative_base ? $relative_base . '.' . $d['fallback_ext'] : null;

    $avif = ($avif_path && file_exists($avif_path)) ? esc_url($d['src_base'] . '.avif') : '';
    $webp = ($webp_path && file_exists($webp_path)) ? esc_url($d['src_base'] . '.webp') : '';
    $fallback = esc_url($d['src_base'] . '.' . $d['fallback_ext']);

    $attr = [];
    if ($d['width'])  $attr[] = 'width="' . intval($d['width']) . '"';
    if ($d['height']) $attr[] = 'height="' . intval($d['height']) . '"';
    if ($d['class'])  $attr[] = 'class="' . esc_attr($d['class']) . '"';
    if ($d['decoding']) $attr[] = 'decoding="' . esc_attr($d['decoding']) . '"';
    if ($d['loading'])  $attr[] = 'loading="' . esc_attr($d['loading']) . '"';
    if ($d['fetchpriority']) $attr[] = 'fetchpriority="' . esc_attr($d['fetchpriority']) . '"';

    echo '<picture>';
    if (!empty($d['enable_sources'])) {
      if ($avif) {
        echo '<source type="image/avif" srcset="' . $avif . '" sizes="' . esc_attr($d['sizes']) . '">';
      }
      if ($webp) {
        echo '<source type="image/webp" srcset="' . $webp . '" sizes="' . esc_attr($d['sizes']) . '">';
      }
    }
    echo '<img src="' . $fallback . '" alt="' . esc_attr($d['alt']) . '" ' . implode(' ', $attr) . ' />';
    echo '</picture>';

    // Optional: flag that a high-priority LCP hero was output; a head hook can preload once
    if (!empty($d['fetchpriority']) && $d['fetchpriority'] === 'high') {
      $GLOBALS['bd_preload_lcp_image'] = $fallback; // preload fallback URL (browser will negotiate AVIF/WebP from sources)
    }
  }
}

add_action('wp_head', function () {
  if ( ! is_page_template( array(
    'page-templates/page-residential-moving.php',
    'page-templates/page-apartment-moving.php',
    'page-templates/page-commercial-moving.php',
    'page-templates/page-junk-removal.php',
  ) ) ) {
    return;
  }

  $critical_css = '
.svc{display:grid;gap:clamp(3rem,6vw,4.5rem);padding-bottom:clamp(3rem,6vw,5rem);}
.svc-hero{position:relative;overflow:hidden;color:#0f172a;background:#0f172a;}
.svc-hero__background{position:absolute;inset:0;z-index:0;}
.svc-hero__background picture,.svc-hero__background img{width:100%;height:100%;object-fit:cover;display:block;}
.svc-hero__overlay{position:absolute;inset:0;background:linear-gradient(115deg,rgba(15,23,42,.92) 0%,rgba(15,23,42,.75) 42%,rgba(15,23,42,.35) 68%,rgba(15,23,42,.1) 100%);mix-blend-mode:multiply;}
.svc-hero__inner{position:relative;z-index:1;display:grid;gap:clamp(2rem,4vw,3.5rem);padding:clamp(3rem,8vw,6rem) clamp(1.5rem,6vw,5rem);max-width:1200px;margin:0 auto;}
.svc-hero__copy{display:grid;gap:clamp(1rem,2vw,1.5rem);max-width:640px;}
.svc-hero__eyebrow{letter-spacing:.14em;text-transform:uppercase;font-size:.75rem;font-weight:600;color:rgba(255,255,255,.72);}
.svc-hero__title{margin:0;font-size:clamp(2.3rem,4.1vw,3.8rem);line-height:1.05;color:#fff;}
.svc-hero__lead{font-size:clamp(1.05rem,2.2vw,1.25rem);color:rgba(255,255,255,.85);}
.svc-hero__actions{display:flex;flex-wrap:wrap;gap:.75rem;}
.svc-btn{display:inline-flex;align-items:center;justify-content:center;padding:.75rem 1.4rem;font-weight:600;border-radius:999px;text-decoration:none;transition:transform .15s ease,box-shadow .15s ease;}
.svc-btn--accent{background:#facc15;color:#0f172a;box-shadow:0 10px 35px rgba(250,204,21,.25);}
.svc-btn--ghost{background:rgba(15,23,42,.2);color:#fff;border:1px solid rgba(255,255,255,.32);}
.svc-hero__chips{display:flex;flex-wrap:wrap;gap:.5rem 1rem;color:rgba(255,255,255,.78);padding:0;margin:0;list-style:none;}
.svc-hero__chips li{display:flex;align-items:center;}
.svc-hero__chips li::before{content:"•";margin-right:.5rem;}
.svc-hero__cards{display:grid;gap:1rem;align-content:start;color:#0f172a;}
.svc-hero__card{background:#fff;border-radius:18px;padding:1.25rem;min-width:180px;box-shadow:0 20px 50px rgba(15,23,42,.18);display:grid;gap:.3rem;text-align:center;}
.svc-hero__card--alt{background:linear-gradient(135deg,#22d3ee,#0ea5e9);}
@media (min-width:768px){.svc-hero__inner{grid-template-columns:minmax(0,1fr) auto;align-items:center;}}
  ';

  echo '<style id="bd-service-critical-css">' . trim( preg_replace( '/\s+/', ' ', $critical_css ) ) . '</style>';
}, 8);

// Optional preload hook for LCP hero image (runs once per request if flagged)
add_action('wp_head', function(){
  if (!empty($GLOBALS['bd_preload_lcp_image'])) {
    $href = esc_url($GLOBALS['bd_preload_lcp_image']);
    echo '<link rel="preload" as="image" href="' . $href . '" imagesizes="100vw">' . "\n";
    unset($GLOBALS['bd_preload_lcp_image']);
  }
}, 2);
// In your theme's functions.php
add_action('wp_enqueue_scripts', function() {
  if ( ! is_user_logged_in() ) {
    wp_dequeue_style('cmp-admin-head');     // handle used by cmp plugin for head css
    wp_dequeue_script('cmp-admin-head');    // handle used by cmp plugin for head js
  }
}, 999);
add_action('wp_enqueue_scripts', function() {
  if ( ! is_page( array('pricing','contact') ) ) { // adjust to pages that actually use it
    wp_dequeue_style('moving-cost-estimator-calculator'); // check the exact handle
    wp_dequeue_style('moving-cost-estimator-theme');      // e.g., theme-birddog.css
    wp_dequeue_script('moving-cost-estimator-calculator-js');
  }
}, 20);

// BD FORMS: single-paste shortcodes + secure handler + inline assets (quick & dirty)
if (!function_exists('bd_forms_boot')) {
  function bd_forms_boot() {

    // Inline CSS (scoped)
    add_action('wp_enqueue_scripts', function () {
      $css = <<<CSS
.bd-forms{all:initial;font-family:inherit;color:inherit}
.bd-forms *{all:revert;box-sizing:border-box}
.bd-forms .sr-only{position:absolute!important;width:1px;height:1px;overflow:hidden;clip:rect(1px,1px,1px,1px);white-space:nowrap}
.bd-forms .is-hidden{position:absolute!important;left:-9999px;width:1px;height:1px;overflow:hidden}
.bd-forms .bd-form{margin:0}
.bd-forms .bd-form input,.bd-forms .bd-form select,.bd-forms .bd-form textarea,.bd-forms .bd-form button{font:inherit;color:inherit}
.bd-forms .bd-button{display:inline-flex;align-items:center;justify-content:center;padding:0 .875rem;background:var(--color-accent,#F59E0B);color:var(--color-text,#0F172A);border:0;border-radius:4px;cursor:pointer;font-weight:600}
.bd-forms .bd-form--hero .bd-fields{display:flex;gap:.5rem;flex-wrap:wrap;align-items:center;justify-content:center}
.bd-forms .bd-form--hero .bd-field{flex:1 1 220px;margin:0}
.bd-forms .bd-form--hero input{height:48px;border-radius:4px;padding:.5rem .75rem;border:1px solid var(--color-border,#E3E8EF);background:var(--color-surface,#fff);color:var(--color-text,#0F172A)}
.bd-forms .bd-form--hero .bd-button{height:48px;border-radius:4px}
.bd-hero .bd-form--hero{margin-top:.75rem}
@media (min-width:992px){.bd-hero .bd-form--hero{margin-top:1rem}}
.bd-forms .bd-form--full .bd-field{margin:0 0 .75rem}
.bd-forms .bd-form--full label{display:block;margin:0 0 .25rem;font-weight:600}
.bd-forms .bd-form--full input,.bd-forms .bd-form--full select,.bd-forms .bd-form--full textarea{width:100%;border:1px solid var(--color-border,#E3E8EF);background:var(--color-surface,#fff);color:var(--color-text,#0F172A);border-radius:4px;padding:.5rem .75rem}
.bd-forms .bd-form--full .bd-actions{margin-top:.5rem}
@media (min-width:768px){.bd-forms .bd-form--full .bd-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.75rem}}
CSS;
      // Attach to a known handle or fallback
      $handle = wp_style_is('sr-site','enqueued') ? 'sr-site' : (wp_style_is('generatepress','enqueued') ? 'generatepress' : 'wp-block-library');
      wp_add_inline_style($handle, $css);
    }, 100);

    // Inline JS (calculator bridge)
    add_action('wp_footer', function () {
      ?>
      <script id="bd-forms-bridge">
      (function(){
        function setVal(name,val){
          var el=document.querySelector('.bd-forms input[name="'+name+'"]');
          if(el) el.value=val;
        }
        window.bdCalcSync=function(data){
          if(!data) return;
          if(Object.prototype.hasOwnProperty.call(data,'estimate')) setVal('estimate',data.estimate);
          if(Object.prototype.hasOwnProperty.call(data,'distance_mi')) setVal('distance_mi',data.distance_mi);
          if(Object.prototype.hasOwnProperty.call(data,'item_count')) setVal('item_count',data.item_count);
        };
      })();
      </script>
      <?php
    }, 100);

    // Helpers
    function bd_forms_wpforms_swap_markup($wrapper_class){
      $use_wpforms = apply_filters('bd/forms/use_wpforms', false);
      $wpforms_id  = (int) apply_filters('bd/forms/wpforms_id', 0);
      if (!$use_wpforms || !$wpforms_id) return '';
      $shortcode = '[wpforms id="'. $wpforms_id .'" title="false" description="false"]';
      return '<div class="bd-forms"><div class="bd-form '.$wrapper_class.'">'. do_shortcode($shortcode) .'</div></div>';
    }
    function bd_forms_hidden_calc(){ return '<input type="hidden" name="estimate"><input type="hidden" name="distance_mi"><input type="hidden" name="item_count">'; }
    function bd_forms_honeypot(){ return '<label class="is-hidden" aria-hidden="true">Company<input type="text" name="company" tabindex="-1" autocomplete="off"></label>'; }

    // Shortcode: Hero inline (3-field default)
    add_shortcode('bd_hero_form', function($atts){
      $swap = bd_forms_wpforms_swap_markup('bd-form--hero');
      if ($swap) return $swap;
      $atts = shortcode_atts(['fields'=>'name,phone,email'], $atts, 'bd_hero_form');
      $fields = array_values(array_intersect(array_map('trim', explode(',', strtolower($atts['fields']))), ['name','phone','email']));
      if (empty($fields)) $fields = ['name','phone','email'];
      $action = esc_url(admin_url('admin-post.php'));
      ob_start(); ?>
      <div class="bd-forms">
        <form class="bd-form bd-form--hero" action="<?php echo $action; ?>" method="post" novalidate>
          <input type="hidden" name="action" value="bd_form_submit">
          <input type="hidden" name="form_type" value="hero">
          <?php wp_nonce_field('bd_form_submit','bd_nonce'); echo bd_forms_honeypot(); ?>
          <div class="bd-fields">
            <?php if (in_array('name',$fields,true)) : ?><div class="bd-field"><label class="sr-only" for="bdhf-name">Name</label><input id="bdhf-name" name="name" type="text" placeholder="Your name" required></div><?php endif; ?>
            <?php if (in_array('phone',$fields,true)) : ?><div class="bd-field"><label class="sr-only" for="bdhf-phone">Phone</label><input id="bdhf-phone" name="phone" type="tel" placeholder="(405) 555-1234" required></div><?php endif; ?>
            <?php if (in_array('email',$fields,true)) : ?><div class="bd-field"><label class="sr-only" for="bdhf-email">Email</label><input id="bdhf-email" name="email" type="email" placeholder="you@example.com" required></div><?php endif; ?>
            <div class="bd-field bd-field--submit"><button class="bd-button" type="submit">Get Estimate →</button></div>
          </div>
          <?php echo bd_forms_hidden_calc(); ?>
        </form>
      </div>
      <?php return ob_get_clean();
    });

    // Shortcode: Full estimate form
    add_shortcode('bd_full_quote_form', function($atts){
      $swap = bd_forms_wpforms_swap_markup('bd-form--full');
      if ($swap) return $swap;
      $action = esc_url(admin_url('admin-post.php'));
      ob_start(); ?>
      <div class="bd-forms">
        <form class="bd-form bd-form--full" action="<?php echo $action; ?>" method="post" novalidate>
          <input type="hidden" name="action" value="bd_form_submit">
          <input type="hidden" name="form_type" value="full">
          <?php wp_nonce_field('bd_form_submit','bd_nonce'); echo bd_forms_honeypot(); ?>
          <div class="bd-grid">
            <div class="bd-field"><label for="bdf-name">Name</label><input id="bdf-name" name="name" type="text" required></div>
            <div class="bd-field"><label for="bdf-email">Email</label><input id="bdf-email" name="email" type="email" required></div>
            <div class="bd-field"><label for="bdf-phone">Phone</label><input id="bdf-phone" name="phone" type="tel" required></div>
            <div class="bd-field"><label for="bdf-move_type">Move Type</label><select id="bdf-move_type" name="move_type" required><option value="">Select…</option><option>Residential</option><option>Commercial</option></select></div>
            <div class="bd-field"><label for="bdf-date">Move Date</label><input id="bdf-date" name="date" type="date"></div>
            <div class="bd-field"><label for="bdf-from">From ZIP</label><input id="bdf-from" name="from_zip" type="text" inputmode="numeric"></div>
            <div class="bd-field"><label for="bdf-to">To ZIP</label><input id="bdf-to" name="to_zip" type="text" inputmode="numeric"></div>
            <div class="bd-field"><label for="bdf-bed">Bedrooms</label><input id="bdf-bed" name="bedrooms" type="number" min="0" step="1"></div>
            <div class="bd-field"><label for="bdf-stairs">Stairs</label><select id="bdf-stairs" name="stairs"><option value="">Select…</option><option>No</option><option>Yes</option></select></div>
            <div class="bd-field bd-field--notes" style="grid-column:1/-1"><label for="bdf-notes">Notes</label><textarea id="bdf-notes" name="notes" rows="4"></textarea></div>
          </div>
          <?php echo bd_forms_hidden_calc(); ?>
          <div class="bd-actions"><button class="bd-button" type="submit">Request Estimate</button></div>
        </form>
      </div>
      <?php return ob_get_clean();
    });

    // Secure handler
    add_action('admin_post_nopriv_bd_form_submit', 'bd_handle_form');
    add_action('admin_post_bd_form_submit',        'bd_handle_form');
    function bd_handle_form(){
      if (!isset($_POST['bd_nonce']) || !wp_verify_nonce($_POST['bd_nonce'], 'bd_form_submit')) { wp_die('Security check failed', 403); }
      if (!empty($_POST['company'])) { wp_safe_redirect(home_url('/')); exit; } // honeypot
      $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'; $key = 'bd_form_rate_'.md5($ip);
      $count = (int) get_transient($key); if ($count >= 5) { wp_safe_redirect(home_url('/')); exit; }
      set_transient($key, $count + 1, 10 * MINUTE_IN_SECONDS);

      $g=function($k){ return isset($_POST[$k]) ? wp_unslash($_POST[$k]) : ''; };
      $data=[];
      $data['form_type']   = sanitize_text_field($g('form_type'));
      $data['name']        = sanitize_text_field($g('name'));
      $data['email']       = sanitize_email($g('email'));
      $data['phone']       = sanitize_text_field(preg_replace('/[^0-9+\\-().\\s]/','',(string)$g('phone')));
      $data['move_type']   = sanitize_text_field($g('move_type'));
      $data['date']        = sanitize_text_field($g('date'));
      $data['from_zip']    = sanitize_text_field($g('from_zip'));
      $data['to_zip']      = sanitize_text_field($g('to_zip'));
      $data['bedrooms']    = sanitize_text_field($g('bedrooms'));
      $data['stairs']      = sanitize_text_field($g('stairs'));
      $data['notes']       = sanitize_textarea_field($g('notes'));
      $data['estimate']    = sanitize_text_field($g('estimate'));
      $data['distance_mi'] = sanitize_text_field($g('distance_mi'));
      $data['item_count']  = sanitize_text_field($g('item_count'));

      $required = ['name','phone','email']; if ($data['form_type']==='full') $required[]='move_type';
      foreach ($required as $f){ if (empty($data[$f])) { wp_safe_redirect(home_url('/')); exit; } }

      $to = get_option('admin_email');
      $subject = sprintf('[Bird Dog] %s Form Submission', ucfirst($data['form_type'] ?: 'Lead'));
      $lines=[]; foreach ($data as $k=>$v){ $lines[] = $k.': '.$v; }
      wp_mail($to, $subject, implode("\n", $lines), ['Content-Type: text/plain; charset=UTF-8']);

      wp_safe_redirect(home_url('/thanks')); exit;
    }
  }
  bd_forms_boot();
}

/**
 * Lightweight Google reviews component (manual data for now).
 */
function bd_reviews_get_data() {
	return apply_filters(
		'bd_reviews_data',
		[
			[
				'name'   => 'John S.',
				'rating' => 5,
				'text'   => 'Bird Dog Moving was incredible from start to finish. The crew was professional, hard-working, and so careful with all our furniture.',
				'date'   => 'August 2025',
			],
			[
				'name'   => 'Sarah J.',
				'rating' => 5,
				'text'   => 'We moved across Edmond and the team kept everything organized. Transparent pricing and no surprises.',
				'date'   => 'July 2025',
			],
			[
				'name'   => 'Michael B.',
				'rating' => 5,
				'text'   => 'Showed up early, protected the house, and had us unloaded faster than expected. Definitely recommend.',
				'date'   => 'June 2025',
			],
			[
				'name'   => 'Laura P.',
				'rating' => 5,
				'text'   => 'Needed a last-minute move in OKC and they made room for us. Friendly crew and great communication.',
				'date'   => 'May 2025',
			],
			[
				'name'   => 'Evan R.',
				'rating' => 5,
				'text'   => 'Handled our piano and antique cabinet without a scratch. These guys really care about the details.',
				'date'   => 'April 2025',
			],
			[
				'name'   => 'Haley C.',
				'rating' => 5,
				'text'   => 'Bird Dog made our apartment move painless. Elevators, parking, everything was coordinated ahead of time.',
				'date'   => 'March 2025',
			],
		]
	);
}

function bd_reviews_render( $atts = [] ) {
	$atts = shortcode_atts(
		[
			'title'     => 'What Our Customers Say',
			'subtitle'  => 'Bird Dog is a moving company Oklahoma City families rely on.',
			'review_link' => '',
		],
		$atts,
		'bd_reviews'
	);

	$reviews = bd_reviews_get_data();
	if ( empty( $reviews ) ) {
		return '';
	}

	ob_start();
	?>
	<div class="bd-reviews" data-qa="reviews">
		<div class="bd-reviews__head">
			<h2 class="bd-reviews__title"><?php echo esc_html( $atts['title'] ); ?></h2>
			<p class="bd-reviews__lead"><?php echo esc_html( $atts['subtitle'] ); ?></p>
		</div>
		<div class="bd-reviews__grid">
			<?php foreach ( $reviews as $review ) : ?>
				<article class="bd-review-card" aria-label="<?php echo esc_attr( $review['name'] ); ?> review">
					<div class="bd-review-card__top">
						<div class="bd-review-card__avatar" aria-hidden="true">
							<?php echo esc_html( mb_substr( $review['name'], 0, 1 ) ); ?>
						</div>
						<div>
							<p class="bd-review-card__name"><?php echo esc_html( $review['name'] ); ?></p>
							<p class="bd-review-card__date"><?php echo esc_html( $review['date'] ); ?></p>
						</div>
					</div>
					<div class="bd-review-card__stars" aria-label="<?php echo esc_attr( $review['rating'] ); ?> out of 5 stars">
						<?php
						for ( $i = 1; $i <= 5; $i++ ) {
							$filled = $i <= (int) $review['rating'];
							printf(
								'<span class="bd-review-card__star %1$s" aria-hidden="true">%2$s</span>',
								$filled ? 'is-filled' : '',
								'★'
							);
						}
						?>
					</div>
					<p class="bd-review-card__text"><?php echo esc_html( $review['text'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
		<?php if ( ! empty( $atts['review_link'] ) ) : ?>
			<div class="bd-reviews__cta">
				<a class="bd-btn bd-btn--secondary" href="<?php echo esc_url( $atts['review_link'] ); ?>" target="_blank" rel="noopener">Leave a Google Review</a>
			</div>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'bd_reviews', 'bd_reviews_render' );

// BirdDog article template assets.
if ( ! function_exists( 'bd_enqueue_article_assets' ) ) {
  /**
   * Enqueue CSS/JS for the BirdDog article template.
   */
  function bd_enqueue_article_assets() {
    if ( ! is_singular( 'post' ) ) {
      return;
    }

    $post_id  = get_queried_object_id();
    $template = $post_id ? get_page_template_slug( $post_id ) : '';

    if ( 'single-bd-article.php' !== $template ) {
      return;
    }

    $dir = get_stylesheet_directory();
    $uri = get_stylesheet_directory_uri();

    $css_path = '/assets/css/bd-article.css';
    $js_path  = '/assets/js/bd-article.js';

    if ( file_exists( $dir . $css_path ) ) {
      wp_enqueue_style( 'bd-article', $uri . $css_path, array(), filemtime( $dir . $css_path ) );
    }

    if ( file_exists( $dir . $js_path ) ) {
      wp_enqueue_script( 'bd-article', $uri . $js_path, array( 'jquery' ), filemtime( $dir . $js_path ), true );
    }
  }
  add_action( 'wp_enqueue_scripts', 'bd_enqueue_article_assets' );
  add_filter('script_loader_tag', function($tag, $handle) {
    if (strpos($handle, 'contact-form') !== false) {
        return str_replace(' src', ' defer src', $tag);
    }
    return $tag;
}, 10, 2);
}
