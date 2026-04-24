<?php
/**
 * Title: Hero
 * Slug: wm-base-theme/hero
 * Categories: featured, wm-blocks
 * Description: Full-width hero with headline, supporting copy, and CTA button.
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl","left":"var:preset|spacing|lg","right":"var:preset|spacing|lg"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull">

  <!-- wp:heading {"level":1,"fontSize":"xxx-large","fontFamily":"wm-headline"} -->
  <h1 class="wp-block-heading has-xxx-large-font-size has-wm-headline-font-family">Your Headline Here</h1>
  <!-- /wp:heading -->

  <!-- wp:paragraph {"fontSize":"large","style":{"spacing":{"margin":{"top":"var:preset|spacing|sm"}}}} -->
  <p class="has-large-font-size" style="margin-top:var(--wp--preset--spacing--sm)">Supporting copy that explains your value proposition clearly and concisely. Keep it to two or three lines.</p>
  <!-- /wp:paragraph -->

  <!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|md"}}}} -->
  <div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--md)">
    <!-- wp:button -->
    <div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Get Started</a></div>
    <!-- /wp:button -->
    <!-- wp:button {"className":"is-style-outline"} -->
    <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button">Learn More</a></div>
    <!-- /wp:button -->
  </div>
  <!-- /wp:buttons -->

</div>
<!-- /wp:group -->
