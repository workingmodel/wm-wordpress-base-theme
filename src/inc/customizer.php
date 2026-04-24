<?php
/**
 * WordPress Customizer Integration
 *
 * Registers theme options in the WordPress Customizer.
 * Access via WP Admin → Appearance → Customize.
 *
 * @package WM_Base_Theme
 */

/**
 * Register Customizer panels, sections, settings, and controls.
 */
add_action( 'customize_register', function ( WP_Customize_Manager $wp_customize ): void {

  // ─── Panel: Theme Options ────────────────────────────────────────────────

  $wp_customize->add_panel( 'wm_theme_options', array(
    'title'    => __( 'Theme Options', 'wm-base-theme' ),
    'priority' => 130,
  ) );

  // ─── Section: Brand ──────────────────────────────────────────────────────

  $wp_customize->add_section( 'wm_brand', array(
    'title' => __( 'Brand', 'wm-base-theme' ),
    'panel' => 'wm_theme_options',
  ) );

  // Accent colour
  $wp_customize->add_setting( 'wm_accent_color', array(
    'default'           => '#ffe835',
    'sanitize_callback' => 'sanitize_hex_color',
    'transport'         => 'postMessage',
  ) );
  $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'wm_accent_color', array(
    'label'   => __( 'Accent Colour', 'wm-base-theme' ),
    'section' => 'wm_brand',
  ) ) );

  // ─── Section: Contact ────────────────────────────────────────────────────

  $wp_customize->add_section( 'wm_contact', array(
    'title' => __( 'Contact', 'wm-base-theme' ),
    'panel' => 'wm_theme_options',
  ) );

  $contact_fields = array(
    'wm_phone'   => __( 'Phone Number', 'wm-base-theme' ),
    'wm_email'   => __( 'Email Address', 'wm-base-theme' ),
    'wm_address' => __( 'Address', 'wm-base-theme' ),
  );

  foreach ( $contact_fields as $key => $label ) {
    $wp_customize->add_setting( $key, array(
      'default'           => '',
      'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( $key, array(
      'label'   => $label,
      'section' => 'wm_contact',
      'type'    => 'text',
    ) );
  }

  // ─── Section: Social Links ───────────────────────────────────────────────

  $wp_customize->add_section( 'wm_social', array(
    'title' => __( 'Social Links', 'wm-base-theme' ),
    'panel' => 'wm_theme_options',
  ) );

  $social_fields = array(
    'wm_social_instagram' => __( 'Instagram URL', 'wm-base-theme' ),
    'wm_social_linkedin'  => __( 'LinkedIn URL', 'wm-base-theme' ),
    'wm_social_twitter'   => __( 'X / Twitter URL', 'wm-base-theme' ),
    'wm_social_facebook'  => __( 'Facebook URL', 'wm-base-theme' ),
    'wm_social_youtube'   => __( 'YouTube URL', 'wm-base-theme' ),
  );

  foreach ( $social_fields as $key => $label ) {
    $wp_customize->add_setting( $key, array(
      'default'           => '',
      'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( $key, array(
      'label'   => $label,
      'section' => 'wm_social',
      'type'    => 'url',
    ) );
  }

  // ─── Section: Footer ─────────────────────────────────────────────────────

  $wp_customize->add_section( 'wm_footer', array(
    'title' => __( 'Footer', 'wm-base-theme' ),
    'panel' => 'wm_theme_options',
  ) );

  $wp_customize->add_setting( 'wm_footer_text', array(
    'default'           => sprintf( '© %d %s. All rights reserved.', gmdate( 'Y' ), get_bloginfo( 'name' ) ),
    'sanitize_callback' => 'wp_kses_post',
  ) );
  $wp_customize->add_control( 'wm_footer_text', array(
    'label'   => __( 'Footer Copyright Text', 'wm-base-theme' ),
    'section' => 'wm_footer',
    'type'    => 'textarea',
  ) );

} );

/**
 * Output accent colour CSS variable when it differs from the default.
 */
add_action( 'wp_head', function (): void {
  $accent = get_theme_mod( 'wm_accent_color', '#ffe835' );

  if ( $accent === '#ffe835' ) {
    return;
  }

  echo '<style id="wm-customizer-vars">:root { --color-accent: ' . esc_attr( $accent ) . '; }</style>' . "\n";
}, 20 );

/**
 * Customizer live preview (postMessage transport for accent colour).
 */
add_action( 'customize_preview_init', function (): void {
  $manifest = wm_get_manifest();

  if ( $manifest && isset( $manifest['src/assets/scripts/main.ts'] ) ) {
    wp_enqueue_script(
      'wm-customizer-preview',
      WM_THEME_URI . '/dist/' . $manifest['src/assets/scripts/main.ts']['file'],
      array( 'customize-preview' ),
      WM_THEME_VERSION,
      true
    );
  }
} );

// ─── Helper functions ────────────────────────────────────────────────────────

/**
 * Get a social URL. Returns empty string if not set.
 */
function wm_get_social( string $network ): string {
  return esc_url( get_theme_mod( 'wm_social_' . $network, '' ) );
}

/**
 * Get contact field value.
 */
function wm_get_contact( string $field ): string {
  return esc_html( get_theme_mod( 'wm_' . $field, '' ) );
}

/**
 * Get footer copyright text.
 */
function wm_get_footer_text(): string {
  $default = sprintf( '© %d %s. All rights reserved.', gmdate( 'Y' ), get_bloginfo( 'name' ) );
  return wp_kses_post( get_theme_mod( 'wm_footer_text', $default ) );
}
