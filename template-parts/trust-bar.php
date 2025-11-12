<?php
/**
 * Trust bar partial: displays accreditation badges and quick proof points.
 *
 * @package gp-child-swiftrooter
 */
?>
<div class="trust-bar" aria-label="Trusted by leading review platforms">
  <div class="trust-bar__item">
    <img
      src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/badges/bbb.svg' ); ?>"
      alt="BBB Accredited Business"
      loading="lazy"
      width="120"
      height="48"
    >
    <p>BBB Accredited</p>
  </div>
  <div class="trust-bar__item">
    <img
      src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/badges/google-reviews.png' ); ?>"
      alt="Over 100 five-star Google reviews"
      loading="lazy"
      width="120"
      height="48"
    >
    <p>100+ 5-Star Reviews</p>
  </div>
  <div class="trust-bar__item">
    <span class="trust-bar__icon" role="img" aria-label="Licensed and insured movers">
      <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M24 4L8 10V22C8 33 15.4 43 24 44C32.6 43 40 33 40 22V10L24 4Z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/>
        <path d="M18 24L22 28L30 20" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </span>
    <p>Licensed &amp; Insured</p>
  </div>
</div>

