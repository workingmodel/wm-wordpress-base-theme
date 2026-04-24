<?php
/**
 * WooCommerce: Cart
 *
 * Override of woocommerce/templates/cart/cart.php
 * Wraps WooCommerce's cart form in the theme container.
 *
 * @package WM_Base_Theme
 * @see     https://woocommerce.com/document/template-structure/
 * @version 7.9.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' );
?>

<div class="wm-wc-cart">
  <form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">

    <?php do_action( 'woocommerce_before_cart_table' ); ?>

    <table class="wm-wc-cart__table shop_table shop_table_responsive cart woocommerce-cart-form__contents" cellspacing="0">
      <thead>
        <tr>
          <th class="product-remove"><span class="screen-reader-text"><?php esc_html_e( 'Remove item', 'wm-base-theme' ); ?></span></th>
          <th class="product-thumbnail"><span class="screen-reader-text"><?php esc_html_e( 'Thumbnail', 'wm-base-theme' ); ?></span></th>
          <th class="product-name"><?php esc_html_e( 'Product', 'wm-base-theme' ); ?></th>
          <th class="product-price"><?php esc_html_e( 'Price', 'wm-base-theme' ); ?></th>
          <th class="product-quantity"><?php esc_html_e( 'Quantity', 'wm-base-theme' ); ?></th>
          <th class="product-subtotal"><?php esc_html_e( 'Subtotal', 'wm-base-theme' ); ?></th>
        </tr>
      </thead>
      <tbody>
        <?php do_action( 'woocommerce_before_cart_contents' ); ?>

        <?php
        foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
          $_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
          $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

          if ( ! $_product || ! $_product->exists() || 0 === $cart_item['quantity'] || ! apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
            continue;
          }

          $product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
          ?>
          <tr class="woocommerce-cart-form__cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">

            <td class="product-remove">
              <?php echo apply_filters( 'woocommerce_cart_item_remove_link', sprintf( '<a href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">&times;</a>', esc_url( wc_get_cart_remove_url( $cart_item_key ) ), esc_html__( 'Remove this item', 'wm-base-theme' ), esc_attr( $product_id ), esc_attr( $_product->get_sku() ) ), $cart_item_key ); ?>
            </td>

            <td class="product-thumbnail">
              <?php
              $thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );
              if ( $product_permalink ) {
                echo '<a href="' . esc_url( $product_permalink ) . '">' . $thumbnail . '</a>';
              } else {
                echo $thumbnail;
              }
              ?>
            </td>

            <td class="product-name" data-title="<?php esc_attr_e( 'Product', 'wm-base-theme' ); ?>">
              <?php
              if ( $product_permalink ) {
                echo '<a href="' . esc_url( $product_permalink ) . '">' . wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) ) . '</a>';
              } else {
                echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) );
              }
              do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key );
              echo wc_get_formatted_cart_item_data( $cart_item );
              if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
                echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__( 'Available on backorder', 'wm-base-theme' ) . '</p>', $product_id ) );
              }
              ?>
            </td>

            <td class="product-price" data-title="<?php esc_attr_e( 'Price', 'wm-base-theme' ); ?>">
              <?php echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); ?>
            </td>

            <td class="product-quantity" data-title="<?php esc_attr_e( 'Quantity', 'wm-base-theme' ); ?>">
              <?php
              if ( $_product->is_sold_individually() ) {
                $min_quantity = 1;
                $max_quantity = 1;
              } else {
                $min_quantity = 0;
                $max_quantity = $_product->get_max_purchase_quantity();
              }
              $product_quantity = woocommerce_quantity_input( array(
                'input_name'   => "cart[{$cart_item_key}][qty]",
                'input_value'  => $cart_item['quantity'],
                'max_value'    => $max_quantity,
                'min_value'    => $min_quantity,
                'product_name' => $_product->get_name(),
              ), $_product, false );
              echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item );
              ?>
            </td>

            <td class="product-subtotal" data-title="<?php esc_attr_e( 'Subtotal', 'wm-base-theme' ); ?>">
              <?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); ?>
            </td>

          </tr>
          <?php
        }
        ?>

        <?php do_action( 'woocommerce_cart_contents' ); ?>

        <tr>
          <td colspan="6" class="actions">
            <?php if ( wc_coupons_enabled() ) : ?>
              <div class="coupon">
                <label for="coupon_code" class="screen-reader-text"><?php esc_html_e( 'Coupon:', 'wm-base-theme' ); ?></label>
                <input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e( 'Coupon code', 'wm-base-theme' ); ?>" />
                <button type="submit" class="button" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'wm-base-theme' ); ?>"><?php esc_html_e( 'Apply coupon', 'wm-base-theme' ); ?></button>
                <?php do_action( 'woocommerce_cart_coupon' ); ?>
              </div>
            <?php endif; ?>

            <button type="submit" class="button" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'wm-base-theme' ); ?>"><?php esc_html_e( 'Update cart', 'wm-base-theme' ); ?></button>

            <?php do_action( 'woocommerce_cart_actions' ); ?>
            <?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
          </td>
        </tr>

        <?php do_action( 'woocommerce_after_cart_contents' ); ?>
      </tbody>
    </table>

    <?php do_action( 'woocommerce_after_cart_table' ); ?>

  </form>

  <div class="cart-collaterals">
    <?php do_action( 'woocommerce_cart_collaterals' ); ?>
  </div>
</div>

<?php do_action( 'woocommerce_after_cart' ); ?>
