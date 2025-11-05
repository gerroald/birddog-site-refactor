<footer class="site-footer" role="contentinfo">
    <div class="l-container">
        <div class="footer__grid">

            <!-- Column 1: Quick Links (Site Nav) -->
            <div class="footer__column">
                <h3 class="footer__heading">Quick Links</h3>
                <ul class="footer__menu">
                    <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About Us</a></li>
                    <li><a href="<?php echo esc_url(home_url('/services/')); ?>">Our Services</a></li>
                    <li><a href="<?php echo esc_url(home_url('/service-areas/')); ?>">Service Areas</a></li>
                    <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></li>
                    <li><a href="<?php echo esc_url(home_url('/contact/#estimate')); ?>">Get Free Estimate</a></li>
                </ul>
            </div>

            <!-- Column 2: Service Areas (Local SEO Gold) -->
            <div class="footer__column">
                <h3 class="footer__heading">Service Areas</h3>
                <ul class="footer__menu">
                    <li><a href="<?php echo esc_url(home_url('/service-area/oklahoma-city/')); ?>">Oklahoma City</a></li>
                    <li><a href="<?php echo esc_url(home_url('/service-area/edmond/')); ?>">Edmond</a></li>
                    <li><a href="<?php echo esc_url(home_url('/service-area/norman/')); ?>">Norman</a></li>
                    <li><a href="<?php echo esc_url(home_url('/service-area/moore/')); ?>">Moore</a></li>
                    <li><a href="<?php echo esc_url(home_url('/service-area/yukon/')); ?>">Yukon</a></li>
                    <li><a href="<?php echo esc_url(home_url('/service-area/midwest-city/')); ?>">Midwest City</a></li>
                </ul>
            </div>

            <!-- Column 3: Resources/Content -->
            <div class="footer__column">
                <h3 class="footer__heading">Resources</h3>
                <ul class="footer__menu">
                    <li><a href="<?php echo esc_url(home_url('/blog/moving-cost-guide-2025/')); ?>">Moving Cost Guide 2025</a></li>
                    <li><a href="<?php echo esc_url(home_url('/moving-checklist/')); ?>">Moving Checklist</a></li>
                    <li><a href="<?php echo esc_url(home_url('/packing-tips/')); ?>">Packing Tips</a></li>
                    <li><a href="<?php echo esc_url(home_url('/faq/')); ?>">Moving FAQ</a></li>
                    <li><a href="<?php echo esc_url(home_url('/blog/')); ?>">Moving Blog</a></li>
                </ul>
            </div>

            <!-- Column 4: Contact Info -->
            <div class="footer__column footer__column--contact">
                <h3 class="footer__heading">Contact Us</h3>
                <div class="footer__contact">
                    <p class="footer__contact-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                        <a href="tel:+14055354554">(405) 535-4554</a>
                    </p>
                    <p class="footer__contact-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                        <a href="mailto:info@birddogmoving.com">info@birddogmoving.com</a>
                    </p>
                    <p class="footer__contact-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                        <span>Oklahoma City, OK</span>
                    </p>
                    <p class="footer__hours">
                        <strong>Hours:</strong><br>
                        Mon-Sat: 8AM-6PM<br>
                        Sunday: Closed
                    </p>
                </div>
            </div>

        </div>

        <!-- Bottom Bar -->
        <div class="footer__bottom">
            <p class="footer__copyright">
                &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.
                | <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a>
                | <a href="<?php echo esc_url(home_url('/terms-of-service/')); ?>">Terms</a>
            </p>
            <p class="footer__tagline">
                Professional moving services in Oklahoma City and surrounding areas.
            </p>
        </div>
    </div>
</footer>

<script>
// Mobile footer accordions
if (window.innerWidth <= 600) {
  document.querySelectorAll('.footer__column').forEach(col => {
    const heading = col.querySelector('.footer__heading');
    if (heading) {
      // Contact column open by default
      if (col.classList.contains('footer__column--contact')) {
        col.classList.add('is-open');
      }

      heading.addEventListener('click', () => {
        col.classList.toggle('is-open');
      });
    }
  });
}
</script>

<?php wp_footer(); ?>
</body>
</html>
