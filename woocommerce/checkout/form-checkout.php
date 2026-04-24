<?php
/**
 * WooCommerce: Checkout Form
 *
 * Override of woocommerce/templates/checkout/form-checkout.php
 * Wraps the checkout in the theme container with standard WC hooks intact.
 *
 * @package WM_Base_Theme
 * @see     https://woocommerce.com/document/template-structure/
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;

// WooCommerce may redirect here from the cart — allow that to happen.
if ( ! is_checkout() ) {
  return;
}

// If not logged in and guest checkout disabled, redirect to login.
if ( WC()->cart->is_empty() && ! is_customize_preview() && apply_filters( 'woocommerce_checkout_redirect_empty_cart', true ) ) {
  wc_add_notice( __( 'Checkout is not available whilst your cart is empty.', 'wm-base-theme' ), 'notice' );
  wp_safe_redirect( wc_get_page_permalink( 'cart' ) );
  exit;
}

do_action( 'woocommerce_before_checkout_form', WC()->checkout() );
?>

<div class="wm-wc-checkout">
  <form name="checkout" method="post" class="checkout woocommerce-checkout"
    action="<?php echo esc_url( wc_get_checkout_url() ); ?>"
    enctype="multipart/form-data">

    <?php if ( $checkout->get_checkout_fields() ) : ?>

      <?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

      <div class="wm-wc-checkout__customer" id="customer_details">
        <div class="wm-wc-checkout__billing">
          <?php do_action( 'woocommerce_checkout_billing' ); ?>
        </div>
        <div class="wm-wc-checkout__shipping">
          <?php do_action( 'woocommerce_checkout_shipping' ); ?>
        </div>
      </div>

      <?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

    <?php endif; ?>

    <?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>

    <h3 id="order_review_heading"><?php esc_html_e( 'Your order', 'wm-base-theme' ); ?></h3>

    <?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

    <div id="order_review" class="woocommerce-checkout-review-order">
      <?php do_action( 'woocommerce_checkout_order_review' ); ?>
    </div>

    <?php do_action( 'woocommerce_checkout_after_order_review' ); ?>

  </form>
</div>

<?php do_action( 'woocommerce_after_checkout_form', WC()->checkout() ); ?>
