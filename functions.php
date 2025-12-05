<?php
/**
 * WM Base Theme Functions
 *
 * @package WM_Base_Theme
 */

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

/**
 * Theme version
 */
define('WM_THEME_VERSION', '1.0.0');
define('WM_THEME_PATH', get_template_directory());
define('WM_THEME_URI', get_template_directory_uri());

/**
 * Theme setup
 */
function wm_theme_setup() {
  // Add theme support
  add_theme_support('automatic-feed-links');
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('html5', array(
    'search-form',
    'comment-form',
    'comment-list',
    'gallery',
    'caption',
    'style',
    'script',
  ));
  add_theme_support('custom-logo');
  add_theme_support('responsive-embeds');
  add_theme_support('align-wide');
  add_theme_support('editor-styles');
  add_editor_style('dist/css/main.css');

  // Register navigation menus
  register_nav_menus(array(
    'primary' => __('Primary Menu', 'wm-base-theme'),
    'footer' => __('Footer Menu', 'wm-base-theme'),
  ));

  // Set content width
  $GLOBALS['content_width'] = 1200;
}
add_action('after_setup_theme', 'wm_theme_setup');

/**
 * Enqueue scripts and styles
 */
function wm_enqueue_assets() {
  // Get manifest for versioned assets
  $manifest_path = WM_THEME_PATH . '/dist/.vite/manifest.json';
  $manifest = file_exists($manifest_path) ? json_decode(file_get_contents($manifest_path), true) : null;

  // Enqueue main stylesheet
  if ($manifest) {
    // Check for styles entry point
    $css_file = null;
    if (isset($manifest['src/assets/styles/main.scss'])) {
      $css_file = $manifest['src/assets/styles/main.scss'];
    } elseif (isset($manifest['styles'])) {
      $css_file = $manifest['styles'];
    }
    
    if ($css_file && isset($css_file['file'])) {
      wp_enqueue_style(
        'wm-main-style',
        WM_THEME_URI . '/dist/' . $css_file['file'],
        array(),
        WM_THEME_VERSION
      );
    }
  }
  
  // Fallback for development (if manifest doesn't exist or CSS not found)
  if (!wp_style_is('wm-main-style', 'enqueued')) {
    wp_enqueue_style(
      'wm-main-style',
      WM_THEME_URI . '/dist/css/styles.css',
      array(),
      WM_THEME_VERSION
    );
  }

  // Enqueue main script
  if ($manifest && isset($manifest['src/assets/scripts/main.ts'])) {
    $js_file = $manifest['src/assets/scripts/main.ts'];
    wp_enqueue_script(
      'wm-main-script',
      WM_THEME_URI . '/dist/' . $js_file['file'],
      array(),
      WM_THEME_VERSION,
      true
    );
  } else {
    // Fallback for development
    wp_enqueue_script(
      'wm-main-script',
      WM_THEME_URI . '/dist/js/main.js',
      array(),
      WM_THEME_VERSION,
      true
    );
  }

  // Localize script for WordPress data
  wp_localize_script('wm-main-script', 'wmTheme', array(
    'ajaxUrl' => admin_url('admin-ajax.php'),
    'nonce' => wp_create_nonce('wm-theme-nonce'),
    'themeUri' => WM_THEME_URI,
  ));
}
add_action('wp_enqueue_scripts', 'wm_enqueue_assets');

/**
 * Enqueue admin assets
 */
function wm_enqueue_admin_assets($hook) {
  $manifest_path = WM_THEME_PATH . '/dist/.vite/manifest.json';
  $manifest = file_exists($manifest_path) ? json_decode(file_get_contents($manifest_path), true) : null;

  if ($manifest && isset($manifest['src/assets/scripts/admin.ts'])) {
    $js_file = $manifest['src/assets/scripts/admin.ts'];
    wp_enqueue_script(
      'wm-admin-script',
      WM_THEME_URI . '/dist/' . $js_file['file'],
      array(),
      WM_THEME_VERSION,
      true
    );
  }
}
add_action('admin_enqueue_scripts', 'wm_enqueue_admin_assets');

/**
 * Include theme files
 */
require_once WM_THEME_PATH . '/src/inc/theme-functions.php';
require_once WM_THEME_PATH . '/src/inc/acf-setup.php';
require_once WM_THEME_PATH . '/src/inc/block-setup.php';

