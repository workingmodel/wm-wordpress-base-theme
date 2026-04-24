<?php
/**
 * ACF Flexible Content Layout: Text Columns
 *
 * @package WM_Base_Theme
 */

$heading = wm_get_field( 'heading' );
$columns = wm_get_field( 'columns' );

if ( empty( $columns ) ) {
  return;
}

$col_count = count( $columns );
$col_class = 'wm-layout-text-columns__grid--' . $col_count;
?>

<section class="wm-layout-text-columns">
  <div class="container">

    <?php if ( $heading ) : ?>
      <h2 class="wm-layout-text-columns__heading"><?php echo esc_html( $heading ); ?></h2>
    <?php endif; ?>

    <div class="wm-layout-text-columns__grid <?php echo esc_attr( $col_class ); ?>">
      <?php foreach ( $columns as $column ) : ?>
        <div class="wm-layout-text-columns__col">
          <?php if ( ! empty( $column['column_heading'] ) ) : ?>
            <h3 class="wm-layout-text-columns__col-heading">
              <?php echo esc_html( $column['column_heading'] ); ?>
            </h3>
          <?php endif; ?>
          <?php if ( ! empty( $column['column_content'] ) ) : ?>
            <div class="wm-layout-text-columns__col-content">
              <?php echo wp_kses_post( $column['column_content'] ); ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>
