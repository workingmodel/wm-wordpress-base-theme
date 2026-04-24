<?php
/**
 * React Island Helpers
 *
 * Renders mount points for React island components.
 * The islands.ts entry hydrates each [data-island] element on the client.
 *
 * @package WM_Base_Theme
 */

/**
 * Output a React island mount point.
 *
 * @param string $component  Component name matching the registry key in islands.ts.
 * @param array  $props      Props to pass as JSON — must be JSON-serialisable.
 * @param string $tag        Wrapper HTML tag (default: div).
 * @param string $class      Additional CSS classes on the wrapper.
 */
function wm_render_react_component(
  string $component,
  array  $props = [],
  string $tag   = 'div',
  string $class = ''
): void {
  $allowed_tags = [ 'div', 'span', 'section', 'aside' ];
  $tag          = in_array( $tag, $allowed_tags, true ) ? $tag : 'div';

  $attrs  = 'data-island="' . esc_attr( $component ) . '"';
  $attrs .= ' data-props="' . esc_attr( wp_json_encode( $props ) ) . '"';

  if ( $class ) {
    $attrs .= ' class="' . esc_attr( $class ) . '"';
  }

  echo "<{$tag} {$attrs}></{$tag}>\n";
}

/**
 * Enqueue the islands JS bundle when any island mount point is present on the page.
 * This avoids loading React/island code on pages that don't use it.
 *
 * To use: call wm_enqueue_islands() from the template before get_footer().
 */
function wm_enqueue_islands(): void {
  $manifest = wm_get_manifest();

  if ( $manifest && isset( $manifest['src/assets/scripts/islands.ts'] ) ) {
    $file = $manifest['src/assets/scripts/islands.ts'];
    wp_enqueue_script(
      'wm-islands',
      WM_THEME_URI . '/dist/' . $file['file'],
      [],
      WM_THEME_VERSION,
      true
    );
  }
}
