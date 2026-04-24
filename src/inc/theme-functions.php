<?php
/**
 * Theme Helper Functions
 *
 * @package WM_Base_Theme
 */

/**
 * Register widget areas (sidebars).
 */
function wm_register_widgets(): void {
  $areas = array(
    array(
      'name'          => __( 'Primary Sidebar', 'wm-base-theme' ),
      'id'            => 'sidebar-primary',
      'description'   => __( 'Add widgets to the primary sidebar.', 'wm-base-theme' ),
      'before_widget' => '<section id="%1$s" class="widget %2$s">',
      'after_widget'  => '</section>',
      'before_title'  => '<h3 class="widget-title">',
      'after_title'   => '</h3>',
    ),
    array(
      'name'          => __( 'Footer — Column 1', 'wm-base-theme' ),
      'id'            => 'footer-1',
      'description'   => __( 'First footer widget column.', 'wm-base-theme' ),
      'before_widget' => '<section id="%1$s" class="widget %2$s">',
      'after_widget'  => '</section>',
      'before_title'  => '<h4 class="widget-title">',
      'after_title'   => '</h4>',
    ),
    array(
      'name'          => __( 'Footer — Column 2', 'wm-base-theme' ),
      'id'            => 'footer-2',
      'description'   => __( 'Second footer widget column.', 'wm-base-theme' ),
      'before_widget' => '<section id="%1$s" class="widget %2$s">',
      'after_widget'  => '</section>',
      'before_title'  => '<h4 class="widget-title">',
      'after_title'   => '</h4>',
    ),
    array(
      'name'          => __( 'Footer — Column 3', 'wm-base-theme' ),
      'id'            => 'footer-3',
      'description'   => __( 'Third footer widget column.', 'wm-base-theme' ),
      'before_widget' => '<section id="%1$s" class="widget %2$s">',
      'after_widget'  => '</section>',
      'before_title'  => '<h4 class="widget-title">',
      'after_title'   => '</h4>',
    ),
  );

  foreach ( $areas as $area ) {
    register_sidebar( $area );
  }
}
add_action( 'widgets_init', 'wm_register_widgets' );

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
 * Get Working Model logo SVG (inline)
 *
 * @param int $width Logo width in pixels.
 * @param int $height Logo height in pixels.
 * @return string SVG markup.
 */
function wm_get_logo_svg($width = 48, $height = 48) {
  // Working Model logo SVG - replace with actual logo SVG path if available
  return sprintf(
    '<svg width="%d" height="%d" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
      <path d="M12 12h24v24H12V12z" stroke="currentColor" stroke-width="2" fill="none"/>
      <path d="M18 18h12v12H18V18z" stroke="currentColor" stroke-width="1.5" fill="none"/>
      <path d="M24 6v36M6 24h36" stroke="currentColor" stroke-width="1" opacity="0.3"/>
    </svg>',
    $width,
    $height
  );
}

/**
 * Get Working Model logo URL (fallback for external file)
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
  // Check if SVG file exists, otherwise use inline SVG
  $logo_path = WM_THEME_PATH . '/imgs/wm-logo-blk.svg';
  $use_inline_svg = !file_exists($logo_path);
  
  $defaults = array(
    'show_text' => true,
    'text' => 'Brought to you by Working Model Inc',
    'link_url' => wm_get_website_url(),
    'logo_size' => 'w-12',
    'use_inline_svg' => $use_inline_svg,
    'logo_width' => 48,
    'logo_height' => 48,
  );
  
  $args = wp_parse_args($args, $defaults);
  
  ?>
  <div class="footer-logo-treatment">
    <?php if ($args['show_text']) { ?>
      <p class="text-base md:text-sm text-center mt-[60px]">
        <a href="<?php echo esc_url($args['link_url']); ?>" target="_blank" rel="noopener noreferrer" class="link-highlight">
          <?php echo esc_html($args['text']); ?>
        </a>
      </p>
    <?php } ?>
    <div class="block <?php echo esc_attr($args['logo_size']); ?> mx-auto mt-5">
      <?php if ($args['use_inline_svg']) { ?>
        <?php echo wm_get_logo_svg($args['logo_width'], $args['logo_height']); ?>
      <?php } else { ?>
        <img src="<?php echo esc_url(wm_get_logo_url()); ?>" alt="Working Model Logo" class="<?php echo esc_attr($args['logo_size']); ?> mx-auto" />
      <?php } ?>
    </div>
  </div>
  <?php
}

