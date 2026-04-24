<?php
/**
 * WooCommerce: Single Product
 *
 * Override of woocommerce/templates/single-product.php
 *
 * @package WM_Base_Theme
 * @see     https://woocommerce.com/document/template-structure/
 * @version 1.6.4
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="main-content" class="site-main wm-wc-single">
  <div class="container">

    <?php do_action( 'woocommerce_before_main_content' ); ?>

    <?php while ( have_posts() ) : ?>
      <?php the_post(); ?>
      <?php wc_get_template_part( 'content', 'single-product' ); ?>
    <?php endwhile; ?>

    <?php do_action( 'woocommerce_after_main_content' ); ?>

  </div>
</main>

<?php get_footer();
