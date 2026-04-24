<?php
/**
 * Title: Section Divider
 * Slug: wm-base-theme/section-divider
 * Categories: wm-blocks
 * Description: Decorative section divider with optional label text.
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|md","bottom":"var:preset|spacing|md"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull">

  <!-- wp:columns {"isStackedOnMobile":false,"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|md"}}}} -->
  <div class="wp-block-columns are-vertically-aligned-center is-layout-flex">

    <!-- wp:column {"width":"40%"} -->
    <div class="wp-block-column" style="flex-basis:40%">
      <!-- wp:separator {"style":{"color":{"background":"#000000"}}} -->
      <hr class="wp-block-separator has-text-color has-background" style="background-color:#000000;color:#000000"/>
      <!-- /wp:separator -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column {"width":"20%"} -->
    <div class="wp-block-column" style="flex-basis:20%">
      <!-- wp:paragraph {"align":"center","fontSize":"small","style":{"color":{"text":"#888888"}}} -->
      <p class="has-text-align-center has-small-font-size" style="color:#888888">● ● ●</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column {"width":"40%"} -->
    <div class="wp-block-column" style="flex-basis:40%">
      <!-- wp:separator {"style":{"color":{"background":"#000000"}}} -->
      <hr class="wp-block-separator has-text-color has-background" style="background-color:#000000;color:#000000"/>
      <!-- /wp:separator -->
    </div>
    <!-- /wp:column -->

  </div>
  <!-- /wp:columns -->

</div>
<!-- /wp:group -->
