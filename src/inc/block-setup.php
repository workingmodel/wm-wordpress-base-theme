<?php
/**
 * Gutenberg Block Setup
 *
 * @package WM_Base_Theme
 */

/**
 * Register custom block category
 */
function wm_block_category( array $categories ): array {
  return array_merge(
    array(
      array(
        'slug'  => 'wm-blocks',
        'title' => __( 'WM Blocks', 'wm-base-theme' ),
        'icon'  => 'block-default',
      ),
    ),
    $categories
  );
}
add_filter( 'block_categories_all', 'wm_block_category', 10, 1 );

/**
 * Register block styles
 */
function wm_register_block_styles(): void {
  register_block_style(
    'core/button',
    array(
      'name'  => 'outline',
      'label' => __( 'Outline', 'wm-base-theme' ),
    )
  );

  register_block_style(
    'core/separator',
    array(
      'name'  => 'thick',
      'label' => __( 'Thick', 'wm-base-theme' ),
    )
  );

  register_block_style(
    'core/quote',
    array(
      'name'  => 'wm-plain',
      'label' => __( 'Plain', 'wm-base-theme' ),
    )
  );
}
add_action( 'init', 'wm_register_block_styles' );

/**
 * Register ACF blocks (when ACF Pro is active)
 */
function wm_register_blocks(): void {
  if ( ! function_exists( 'acf_register_block_type' ) ) {
    return;
  }

  // Uncomment and duplicate for each custom ACF block:
  // acf_register_block_type( array(
  //   'name'             => 'wm-example-block',
  //   'title'            => __( 'Example Block', 'wm-base-theme' ),
  //   'description'      => __( 'An example custom block.', 'wm-base-theme' ),
  //   'render_template'  => WM_THEME_PATH . '/src/blocks/wm-example-block/template.php',
  //   'category'         => 'wm-blocks',
  //   'icon'             => 'block-default',
  //   'keywords'         => array( 'example', 'custom' ),
  //   'supports'         => array( 'align' => false, 'anchor' => true ),
  // ) );
}
add_action( 'acf/init', 'wm_register_blocks' );

/**
 * Enqueue block editor assets (uses shared manifest cache)
 */
function wm_block_editor_assets(): void {
  $manifest = wm_get_manifest();

  if ( $manifest && isset( $manifest['src/assets/scripts/main.ts'] ) ) {
    $js_file = $manifest['src/assets/scripts/main.ts'];
    wp_enqueue_script(
      'wm-block-editor-script',
      WM_THEME_URI . '/dist/' . $js_file['file'],
      array( 'wp-blocks', 'wp-element', 'wp-editor' ),
      WM_THEME_VERSION,
      true
    );
  }
}
add_action( 'enqueue_block_editor_assets', 'wm_block_editor_assets' );
