<?php
/**
 * Core Web Vitals & Performance Defaults
 *
 * @package WM_Base_Theme
 */

/**
 * Add loading="lazy" to images output via the_content() and wp_get_attachment_image()
 * except when explicitly overridden with fetchpriority="high".
 */
add_filter( 'wp_get_attachment_image_attributes', function ( array $attr ): array {
  // Don't overwrite explicit priority images (e.g. LCP hero).
  if ( isset( $attr['fetchpriority'] ) && $attr['fetchpriority'] === 'high' ) {
    return $attr;
  }

  if ( ! isset( $attr['loading'] ) ) {
    $attr['loading'] = 'lazy';
  }

  return $attr;
}, 10, 1 );

/**
 * Add loading="lazy" to <img> tags in post content that don't already have it.
 */
add_filter( 'the_content', function ( string $content ): string {
  if ( ! str_contains( $content, '<img' ) ) {
    return $content;
  }

  return preg_replace_callback(
    '/<img([^>]+)>/i',
    function ( array $matches ): string {
      $tag = $matches[0];

      // Skip if already has loading or fetchpriority="high".
      if ( str_contains( $tag, 'loading=' ) || str_contains( $tag, 'fetchpriority="high"' ) ) {
        return $tag;
      }

      return str_replace( '<img', '<img loading="lazy"', $tag );
    },
    $content
  );
}, 10 );

/**
 * Output <link rel="preconnect"> hints in wp_head.
 *
 * Add domains your project loads third-party assets from.
 * Examples: fonts.googleapis.com, fonts.gstatic.com, cdn.your-cdn.com
 *
 * @filter wm_preconnect_origins  array of origin URLs
 */
add_action( 'wp_head', function (): void {
  $origins = apply_filters( 'wm_preconnect_origins', [
    // 'https://fonts.googleapis.com',
    // 'https://fonts.gstatic.com',
  ] );

  foreach ( $origins as $origin ) {
    $origin = esc_url( $origin );
    if ( $origin ) {
      echo '<link rel="preconnect" href="' . $origin . '" crossorigin>' . "\n";
    }
  }
}, 2 );
