<?php
/**
 * Title: Three Column Cards
 * Slug: wm-base-theme/cards
 * Categories: wm-blocks
 * Description: Three-column card grid with icon, heading, and body text.
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|lg","bottom":"var:preset|spacing|lg"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide">

  <!-- wp:columns {"isStackedOnMobile":true,"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|md","left":"var:preset|spacing|md"}}}} -->
  <div class="wp-block-columns is-layout-flex">

    <!-- wp:column -->
    <div class="wp-block-column">
      <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|md","right":"var:preset|spacing|md","bottom":"var:preset|spacing|md","left":"var:preset|spacing|md"}},"border":{"width":"1px","color":"#000000"}},"layout":{"type":"flow"}} -->
      <div class="wp-block-group" style="border:1px solid #000000;padding:var(--wp--preset--spacing--md)">
        <!-- wp:heading {"level":3,"fontSize":"large"} -->
        <h3 class="wp-block-heading has-large-font-size">Feature One</h3>
        <!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p>Describe the first feature or benefit. Keep it focused — one clear idea per card works best.</p>
        <!-- /wp:paragraph -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column -->
    <div class="wp-block-column">
      <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|md","right":"var:preset|spacing|md","bottom":"var:preset|spacing|md","left":"var:preset|spacing|md"}},"border":{"width":"1px","color":"#000000"}},"layout":{"type":"flow"}} -->
      <div class="wp-block-group" style="border:1px solid #000000;padding:var(--wp--preset--spacing--md)">
        <!-- wp:heading {"level":3,"fontSize":"large"} -->
        <h3 class="wp-block-heading has-large-font-size">Feature Two</h3>
        <!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p>Describe the second feature or benefit. Keep it focused — one clear idea per card works best.</p>
        <!-- /wp:paragraph -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column -->
    <div class="wp-block-column">
      <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|md","right":"var:preset|spacing|md","bottom":"var:preset|spacing|md","left":"var:preset|spacing|md"}},"border":{"width":"1px","color":"#000000"}},"layout":{"type":"flow"}} -->
      <div class="wp-block-group" style="border:1px solid #000000;padding:var(--wp--preset--spacing--md)">
        <!-- wp:heading {"level":3,"fontSize":"large"} -->
        <h3 class="wp-block-heading has-large-font-size">Feature Three</h3>
        <!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p>Describe the third feature or benefit. Keep it focused — one clear idea per card works best.</p>
        <!-- /wp:paragraph -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:column -->

  </div>
  <!-- /wp:columns -->

</div>
<!-- /wp:group -->
