<?php
/**
 * ACF Flexible Content Layout: CTA Banner
 *
 * @package WM_Base_Theme
 */

$heading    = wm_get_field( 'heading' );
$subheading = wm_get_field( 'subheading' );
$btn_text   = wm_get_field( 'button_text' ) ?: 'Contact Us';
$btn_url    = wm_get_field( 'button_url' );
$background = wm_get_field( 'background' ) ?: 'dark';

$bg_classes = array(
  'dark'   => 'dark',
  'yellow' => 'bg-yellow',
  'light'  => '',
);

$section_class = 'wm-layout-cta-banner wm-layout-cta-banner--' . esc_attr( $background );
if ( isset( $bg_classes[ $background ] ) && $bg_classes[ $background ] ) {
  $section_class .= ' ' . $bg_classes[ $background ];
}
?>

<section class="<?php echo esc_attr( $section_class ); ?>">
  <div class="container">

    <?php if ( $heading ) : ?>
      <h2 class="wm-layout-cta-banner__heading"><?php echo esc_html( $heading ); ?></h2>
    <?php endif; ?>

    <?php if ( $subheading ) : ?>
      <p class="wm-layout-cta-banner__subheading"><?php echo esc_html( $subheading ); ?></p>
    <?php endif; ?>

    <?php if ( $btn_url ) : ?>
      <div class="wm-layout-cta-banner__actions">
        <a href="<?php echo esc_url( $btn_url ); ?>" class="btn btn--primary">
          <?php echo esc_html( $btn_text ); ?>
        </a>
      </div>
    <?php endif; ?>

  </div>
</section>
