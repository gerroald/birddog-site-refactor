<?php
/**
 * Sidebar for Services Hub and Single Service pages
 */
?>
<aside class="bd-sidebar" role="complementary" aria-label="Service sidebar">
  <?php if (is_active_sidebar('bd-services-sidebar')): ?>
    <?php dynamic_sidebar('bd-services-sidebar'); ?>
  <?php else: ?>
    <!-- Fallback CTA when no widgets active -->
    <div class="bd-sidebar__widget bd-sidebar__cta">
      <h3 class="bd-sidebar__title">Need an Estimate?</h3>
      <p>Get a free, no-obligation estimate for your move today.</p>
      <a href="/contact/#estimate" class="c-button c-button--primary" style="width: 100%; justify-content: center;">
        Get Free Estimate
      </a>
    </div>

    <div class="bd-sidebar__widget bd-sidebar__phone">
      <h3 class="bd-sidebar__title">Call Us Now</h3>
      <p>Speak with our team directly for immediate assistance.</p>
      <a href="tel:<?php echo esc_attr(get_option('birddog_phone', '(405) 535-4554')); ?>" class="c-button c-button--secondary" style="width: 100%; justify-content: center;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px;">
          <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
        </svg>
        <?php echo esc_html(get_option('birddog_phone', '(405) 535-4554')); ?>
      </a>
    </div>
  <?php endif; ?>
</aside>
