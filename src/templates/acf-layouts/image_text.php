<?php
/**
 * ACF Flexible Content Layout: Image + Text
 *
 * @package WM_Base_Theme
 */

$heading         = wm_get_field( 'heading' );
$content         = wm_get_field( 'content' );
$image           = wm_get_field( 'image' );
$image_position  = wm_get_field( 'image_position' ) ?: 'right';
$btn_text        = wm_get_field( 'button_text' );
$btn_url         = wm_get_field( 'button_url' );

if ( empty( $content ) && empty( $image ) ) {
  return;
}

$layout_class = 'wm-layout-image-text wm-layout-image-text--image-' . esc_attr( $image_position );
?>

<section class="<?php echo esc_attr( $layout_class ); ?>">
  <div class="container">
    <div class="wm-layout-image-text__inner">

      <div class="wm-layout-image-text__text">
        <?php if ( $heading ) : ?>
          <h2 class="wm-layout-image-text__heading"><?php echo esc_html( $heading ); ?></h2>
        <?php endif; ?>

        <?php if ( $content ) : ?>
          <div class="wm-layout-image-text__content">
            <?php echo wp_kses_post( $content ); ?>
          </div>
        <?php endif; ?>

        <?php if ( $btn_text && $btn_url ) : ?>
          <a href="<?php echo esc_url( $btn_url ); ?>" class="btn btn--primary">
            <?php echo esc_html( $btn_text ); ?>
          </a>
        <?php endif; ?>
      </div>

      <?php if ( $image ) : ?>
        <div class="wm-layout-image-text__image">
          <?php echo wp_get_attachment_image( $image['ID'], 'large', false, array( 'alt' => esc_attr( $image['alt'] ) ) ); ?>
        </div>
      <?php endif; ?>

    </div>
  </div>
</section>
