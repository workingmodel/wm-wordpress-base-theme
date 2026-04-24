<?php
/**
 * Title: Text and Image
 * Slug: wm-base-theme/text-image
 * Categories: wm-blocks
 * Description: Two-column layout with body copy on the left and an image on the right.
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|lg","bottom":"var:preset|spacing|lg"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide">

  <!-- wp:columns {"isStackedOnMobile":true,"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|lg"}}}} -->
  <div class="wp-block-columns are-vertically-aligned-center is-layout-flex">

    <!-- wp:column {"width":"50%"} -->
    <div class="wp-block-column" style="flex-basis:50%">

      <!-- wp:heading {"fontSize":"xx-large"} -->
      <h2 class="wp-block-heading has-xx-large-font-size">Section Heading</h2>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"var:preset|spacing|sm"}}}} -->
      <p style="margin-top:var(--wp--preset--spacing--sm)">Lead with the most important idea. Follow with context or detail that earns the reader's continued attention. Keep paragraphs short.</p>
      <!-- /wp:paragraph -->

      <!-- wp:paragraph -->
      <p>Second paragraph with supporting detail or a specific example. Concrete beats abstract every time.</p>
      <!-- /wp:paragraph -->

      <!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|md"}}}} -->
      <div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--md)">
        <!-- wp:button -->
        <div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Learn More</a></div>
        <!-- /wp:button -->
      </div>
      <!-- /wp:buttons -->

    </div>
    <!-- /wp:column -->

    <!-- wp:column {"width":"50%"} -->
    <div class="wp-block-column" style="flex-basis:50%">
      <!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"width":"1px","color":"#000000"}}} -->
      <figure class="wp-block-image size-large" style="border:1px solid #000000"><img src="" alt="" /></figure>
      <!-- /wp:image -->
    </div>
    <!-- /wp:column -->

  </div>
  <!-- /wp:columns -->

</div>
<!-- /wp:group -->
