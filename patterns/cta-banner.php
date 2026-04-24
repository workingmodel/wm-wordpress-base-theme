<?php
/**
 * Title: CTA Banner
 * Slug: wm-base-theme/cta-banner
 * Categories: call-to-action, wm-blocks
 * Description: Full-width call-to-action section with heading and button.
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl","left":"var:preset|spacing|lg","right":"var:preset|spacing|lg"}},"color":{"background":"#000000"}},"textColor":"wm-white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-wm-white-color has-text-color has-background" style="background-color:#000000;padding-top:var(--wp--preset--spacing--xl);padding-right:var(--wp--preset--spacing--lg);padding-bottom:var(--wp--preset--spacing--xl);padding-left:var(--wp--preset--spacing--lg)">

  <!-- wp:heading {"textAlign":"center","fontSize":"xx-large","style":{"color":{"text":"#ffffff"}}} -->
  <h2 class="wp-block-heading has-text-align-center has-xx-large-font-size" style="color:#ffffff">Ready to Get Started?</h2>
  <!-- /wp:heading -->

  <!-- wp:paragraph {"align":"center","style":{"color":{"text":"#ffffff"},"spacing":{"margin":{"top":"var:preset|spacing|sm"}}}} -->
  <p class="has-text-align-center" style="color:#ffffff;margin-top:var(--wp--preset--spacing--sm)">Take the next step. We're ready when you are.</p>
  <!-- /wp:paragraph -->

  <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|md"}}}} -->
  <div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--md)">
    <!-- wp:button {"backgroundColor":"wm-yellow","textColor":"wm-black","style":{"border":{"width":"1px","color":"#ffe835"}}} -->
    <div class="wp-block-button"><a class="wp-block-button__link has-wm-black-color has-wm-yellow-background-color has-text-color has-background wp-element-button" style="border:1px solid #ffe835">Contact Us</a></div>
    <!-- /wp:button -->
  </div>
  <!-- /wp:buttons -->

</div>
<!-- /wp:group -->
