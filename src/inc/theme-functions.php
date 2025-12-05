<?php
/**
 * Theme Helper Functions
 *
 * @package WM_Base_Theme
 */

/**
 * Get theme asset URL
 *
 * @param string $path Asset path relative to dist directory.
 * @return string Full URL to asset.
 */
function wm_asset_url($path) {
  return WM_THEME_URI . '/dist/' . ltrim($path, '/');
}

/**
 * Get theme asset path
 *
 * @param string $path Asset path relative to dist directory.
 * @return string Full filesystem path to asset.
 */
function wm_asset_path($path) {
  return WM_THEME_PATH . '/dist/' . ltrim($path, '/');
}

/**
 * Check if we're in development mode
 *
 * @return bool True if in development mode.
 */
function wm_is_dev() {
  return defined('WP_DEBUG') && WP_DEBUG;
}

/**
 * Get post excerpt with custom length
 *
 * @param int $length Excerpt length in words.
 * @param string $more More text.
 * @return string Excerpt.
 */
function wm_get_excerpt($length = 20, $more = '...') {
  $excerpt = get_the_excerpt();
  
  if (empty($excerpt)) {
    $excerpt = get_the_content();
    $excerpt = strip_shortcodes($excerpt);
    $excerpt = wp_strip_all_tags($excerpt);
  }
  
  $words = explode(' ', $excerpt);
  
  if (count($words) > $length) {
    $words = array_slice($words, 0, $length);
    $excerpt = implode(' ', $words) . $more;
  }
  
  return $excerpt;
}

/**
 * Sanitize output
 *
 * @param mixed $data Data to sanitize.
 * @return mixed Sanitized data.
 */
function wm_esc($data) {
  if (is_array($data)) {
    return array_map('wm_esc', $data);
  }
  
  return esc_html($data);
}

/**
 * Get Working Model logo URL
 *
 * @return string Logo URL.
 */
function wm_get_logo_url() {
  return get_template_directory_uri() . '/imgs/wm-logo-blk.svg';
}

/**
 * Get Working Model website URL
 *
 * @return string Website URL.
 */
function wm_get_website_url() {
  return 'https://workingmodel.co';
}

/**
 * Output footer logo treatment
 *
 * @param array $args Optional arguments.
 */
function wm_footer_logo($args = array()) {
  $defaults = array(
    'show_text' => true,
    'text' => 'Brought to you by',
    'logo_url' => wm_get_logo_url(),
    'link_url' => wm_get_website_url(),
    'logo_size' => 'w-12',
  );
  
  $args = wp_parse_args($args, $defaults);
  
  ?>
  <div class="footer-logo-treatment">
    <?php if ($args['show_text']) { ?>
      <p class="text-base md:text-sm text-center mt-[60px]"><?php echo esc_html($args['text']); ?></p>
    <?php } ?>
    <a href="<?php echo esc_url($args['link_url']); ?>" target="_blank" rel="noopener noreferrer" class="block <?php echo esc_attr($args['logo_size']); ?> mx-auto mt-5">
      <img src="<?php echo esc_url($args['logo_url']); ?>" alt="Working Model Logo" class="<?php echo esc_attr($args['logo_size']); ?> mx-auto" />
    </a>
  </div>
  <?php
}

