<?php
/**
 * Advanced Custom Fields Setup
 *
 * @package WM_Base_Theme
 */

/**
 * Check if ACF is active
 *
 * @return bool True if ACF is active.
 */
function wm_acf_is_active() {
  return class_exists('ACF');
}

/**
 * Point ACF JSON sync to src/acf-json/
 */
add_filter( 'acf/settings/save_json', function () {
  return WM_THEME_PATH . '/src/acf-json';
} );

add_filter( 'acf/settings/load_json', function ( array $paths ): array {
  $paths[] = WM_THEME_PATH . '/src/acf-json';
  return $paths;
} );

/**
 * Register ACF options page
 */
function wm_acf_options_page() {
  if (function_exists('acf_add_options_page')) {
    acf_add_options_page(array(
      'page_title' => 'Theme Options',
      'menu_title' => 'Theme Options',
      'menu_slug' => 'theme-options',
      'capability' => 'edit_posts',
      'redirect' => false,
    ));
  }
}
add_action('acf/init', 'wm_acf_options_page');

/**
 * Get ACF field value with fallback
 *
 * @param string $selector Field selector.
 * @param mixed $default Default value if field is empty.
 * @return mixed Field value or default.
 */
function wm_get_field($selector, $default = '') {
  if (!wm_acf_is_active()) {
    return $default;
  }
  
  $value = get_field($selector);
  return $value !== false && $value !== null ? $value : $default;
}

/**
 * Get ACF option field value with fallback
 *
 * @param string $selector Field selector.
 * @param mixed $default Default value if field is empty.
 * @return mixed Field value or default.
 */
function wm_get_option($selector, $default = '') {
  if (!wm_acf_is_active()) {
    return $default;
  }
  
  $value = get_field($selector, 'option');
  return $value !== false && $value !== null ? $value : $default;
}

/**
 * Check if ACF field exists and has value
 *
 * @param string $selector Field selector.
 * @return bool True if field exists and has value.
 */
function wm_has_field($selector) {
  if (!wm_acf_is_active()) {
    return false;
  }
  
  $value = get_field($selector);
  return $value !== false && $value !== null && $value !== '';
}

