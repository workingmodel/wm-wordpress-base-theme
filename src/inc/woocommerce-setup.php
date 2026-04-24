<?php
/**
 * WooCommerce Setup
 *
 * Enables WooCommerce support and overrides default behaviour to fit the WM theme.
 * Template overrides live in woocommerce/ at the theme root (WC convention).
 *
 * @package WM_Base_Theme
 */

if ( ! class_exists( 'WooCommerce' ) ) {
  return;
}

/**
 * Declare WooCommerce support.
 */
add_action( 'after_setup_theme', function (): void {
  add_theme_support( 'woocommerce', array(
    'thumbnail_image_width' => 600,
    'single_image_width'    => 900,
    'product_grid'          => array(
      'default_rows'    => 3,
      'min_rows'        => 1,
      'default_columns' => 3,
      'min_columns'     => 1,
      'max_columns'     => 4,
    ),
  ) );

  add_theme_support( 'wc-product-gallery-zoom' );
  add_theme_support( 'wc-product-gallery-lightbox' );
  add_theme_support( 'wc-product-gallery-slider' );
} );

/**
 * Disable WooCommerce's default block/classic stylesheets.
 * The theme handles all styling via Tailwind + SCSS.
 */
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

/**
 * Remove WooCommerce's default <div class="woocommerce-notices-wrapper"> breadcrumbs
 * and wrap — re-add inside our own templates as needed.
 */
add_action( 'init', function (): void {
  remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
  remove_action( 'woocommerce_after_main_content',  'woocommerce_output_content_wrapper_end', 10 );
  remove_action( 'woocommerce_sidebar',             'woocommerce_get_sidebar', 10 );
} );

/**
 * Adjust the number of products per row in the shop loop.
 * Change to match your grid column count.
 */
add_filter( 'loop_shop_columns', fn() => 3 );

/**
 * Adjust products per page.
 */
add_filter( 'loop_shop_per_page', fn() => 12 );

/**
 * Add the WooCommerce notices container inside our content wrapper.
 */
add_action( 'woocommerce_before_main_content', function (): void {
  echo '<div class="wm-wc-wrapper">';
  echo '<div class="container">';
} );

add_action( 'woocommerce_after_main_content', function (): void {
  echo '</div>';
  echo '</div>';
} );
