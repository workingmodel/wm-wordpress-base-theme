<?php
/**
 * WooCommerce: Shop / Product Archive
 *
 * Override of woocommerce/templates/archive-product.php
 *
 * @package WM_Base_Theme
 * @see     https://woocommerce.com/document/template-structure/
 * @version 3.3.0
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="main-content" class="site-main wm-wc-archive">
  <div class="container">

    <?php do_action( 'woocommerce_before_main_content' ); ?>

    <header class="wm-wc-archive__header">
      <?php
      if ( apply_filters( 'woocommerce_show_page_title', true ) ) {
        woocommerce_page_title();
      }

      do_action( 'woocommerce_archive_description' );
      ?>
    </header>

    <?php if ( woocommerce_product_loop() ) : ?>

      <?php
      do_action( 'woocommerce_before_shop_loop' );
      woocommerce_product_loop_start();

      if ( wc_get_loop_prop( 'total' ) ) {
        while ( have_posts() ) {
          the_post();
          do_action( 'woocommerce_shop_loop' );
          wc_get_template_part( 'content', 'product' );
        }
      }

      woocommerce_product_loop_end();
      do_action( 'woocommerce_after_shop_loop' );
      ?>

    <?php else : ?>

      <?php do_action( 'woocommerce_no_products_found' ); ?>

    <?php endif; ?>

    <?php do_action( 'woocommerce_after_main_content' ); ?>

  </div>
</main>

<?php get_footer();
