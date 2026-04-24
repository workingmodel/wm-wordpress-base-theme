<?php
/**
 * ACF Flexible Content Layout: Hero
 *
 * @package WM_Base_Theme
 */

$heading    = wm_get_field( 'heading' );
$subheading = wm_get_field( 'subheading' );
$btn_text   = wm_get_field( 'button_text' );
$btn_url    = wm_get_field( 'button_url' );
$background = wm_get_field( 'background' ) ?: 'light';

$classes = 'wm-layout-hero wm-layout-hero--' . esc_attr( $background );
if ( 'dark' === $background ) {
  $classes .= ' dark';
}
?>

<section class="<?php echo esc_attr( $classes ); ?>">
  <div class="container">

    <?php if ( $heading ) : ?>
      <h1 class="wm-layout-hero__heading"><?php echo esc_html( $heading ); ?></h1>
    <?php endif; ?>

    <?php if ( $subheading ) : ?>
      <p class="wm-layout-hero__subheading"><?php echo esc_html( $subheading ); ?></p>
    <?php endif; ?>

    <?php if ( $btn_text && $btn_url ) : ?>
      <div class="wm-layout-hero__actions">
        <a href="<?php echo esc_url( $btn_url ); ?>" class="btn btn--primary">
          <?php echo esc_html( $btn_text ); ?>
        </a>
      </div>
    <?php endif; ?>

  </div>
</section>
