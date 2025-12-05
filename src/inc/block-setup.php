<?php
/**
 * Gutenberg Block Setup
 *
 * @package WM_Base_Theme
 */

/**
 * Register custom block category
 *
 * @param array $categories Array of block categories.
 * @return array Modified categories array.
 */
function wm_block_category($categories) {
  return array_merge(
    array(
      array(
        'slug' => 'wm-blocks',
        'title' => __('WM Blocks', 'wm-base-theme'),
        'icon' => 'block-default',
      ),
    ),
    $categories
  );
}
add_filter('block_categories_all', 'wm_block_category', 10, 1);

/**
 * Register custom blocks
 */
function wm_register_blocks() {
  // Check if ACF is active for ACF blocks
  if (function_exists('acf_register_block_type')) {
    // Example: Register a custom ACF block
    // acf_register_block_type(array(
    //   'name' => 'wm-example-block',
    //   'title' => __('Example Block', 'wm-base-theme'),
    //   'description' => __('An example custom block.', 'wm-base-theme'),
    //   'render_template' => get_template_directory() . '/src/blocks/wm-example-block/template.php',
    //   'category' => 'wm-blocks',
    //   'icon' => 'block-default',
    //   'keywords' => array('example', 'custom'),
    //   'supports' => array(
    //     'align' => false,
    //     'anchor' => true,
    //   ),
    // ));
  }
}
add_action('acf/init', 'wm_register_blocks');

/**
 * Enqueue block editor assets
 */
function wm_block_editor_assets() {
  $manifest_path = WM_THEME_PATH . '/dist/.vite/manifest.json';
  $manifest = file_exists($manifest_path) ? json_decode(file_get_contents($manifest_path), true) : null;

  if ($manifest && isset($manifest['src/assets/scripts/main.ts'])) {
    $js_file = $manifest['src/assets/scripts/main.ts'];
    wp_enqueue_script(
      'wm-block-editor-script',
      WM_THEME_URI . '/dist/' . $js_file['file'],
      array('wp-blocks', 'wp-element', 'wp-editor'),
      WM_THEME_VERSION,
      true
    );
  }
}
add_action('enqueue_block_editor_assets', 'wm_block_editor_assets');

