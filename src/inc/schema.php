<?php
/**
 * Schema.org / JSON-LD Structured Data
 *
 * Outputs structured data in wp_head based on template context.
 * Covers: WebSite, Organization, BreadcrumbList, Article.
 *
 * @package WM_Base_Theme
 */

/**
 * Output a JSON-LD <script> block.
 */
function wm_schema_output( array $schema ): void {
  echo '<script type="application/ld+json">' . "\n";
  echo wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT );
  echo "\n" . '</script>' . "\n";
}

/**
 * WebSite schema — output on every page.
 */
function wm_schema_website(): void {
  wm_schema_output( array(
    '@context' => 'https://schema.org',
    '@type'    => 'WebSite',
    'name'     => get_bloginfo( 'name' ),
    'url'      => home_url( '/' ),
  ) );
}

/**
 * Organization schema — output on front page.
 */
function wm_schema_organization(): void {
  $logo_id  = get_theme_mod( 'custom_logo' );
  $logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : null;

  $schema = array(
    '@context' => 'https://schema.org',
    '@type'    => 'Organization',
    'name'     => get_bloginfo( 'name' ),
    'url'      => home_url( '/' ),
    'description' => get_bloginfo( 'description' ),
  );

  if ( $logo_url ) {
    $schema['logo'] = array(
      '@type' => 'ImageObject',
      'url'   => $logo_url,
    );
  }

  wm_schema_output( $schema );
}

/**
 * BreadcrumbList schema — output on singular + archive pages.
 */
function wm_schema_breadcrumbs(): void {
  $items    = array();
  $position = 1;

  // Home
  $items[] = array(
    '@type'    => 'ListItem',
    'position' => $position++,
    'name'     => __( 'Home', 'wm-base-theme' ),
    'item'     => home_url( '/' ),
  );

  if ( is_singular() ) {
    // Category/taxonomy intermediate crumbs for posts
    if ( is_single() ) {
      $categories = get_the_category();
      if ( ! empty( $categories ) ) {
        $cat = $categories[0];
        $items[] = array(
          '@type'    => 'ListItem',
          'position' => $position++,
          'name'     => esc_html( $cat->name ),
          'item'     => esc_url( get_category_link( $cat->term_id ) ),
        );
      }
    }

    // Current page/post
    $items[] = array(
      '@type'    => 'ListItem',
      'position' => $position,
      'name'     => esc_html( get_the_title() ),
      'item'     => esc_url( get_permalink() ),
    );

  } elseif ( is_archive() ) {
    $items[] = array(
      '@type'    => 'ListItem',
      'position' => $position,
      'name'     => esc_html( get_the_archive_title() ),
      'item'     => esc_url( get_pagenum_link() ),
    );

  } elseif ( is_search() ) {
    $items[] = array(
      '@type'    => 'ListItem',
      'position' => $position,
      'name'     => sprintf( __( 'Search: %s', 'wm-base-theme' ), esc_html( get_search_query() ) ),
      'item'     => esc_url( get_search_link() ),
    );
  }

  if ( count( $items ) < 2 ) {
    return;
  }

  wm_schema_output( array(
    '@context'        => 'https://schema.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => $items,
  ) );
}

/**
 * Article schema — output on single posts.
 */
function wm_schema_article(): void {
  $post        = get_post();
  $author_id   = (int) $post->post_author;
  $thumbnail   = get_the_post_thumbnail_url( null, 'large' );
  $author_name = get_the_author_meta( 'display_name', $author_id );
  $author_url  = get_author_posts_url( $author_id );

  $schema = array(
    '@context'         => 'https://schema.org',
    '@type'            => 'Article',
    'headline'         => esc_html( get_the_title() ),
    'url'              => esc_url( get_permalink() ),
    'datePublished'    => get_the_date( 'c' ),
    'dateModified'     => get_the_modified_date( 'c' ),
    'author'           => array(
      '@type' => 'Person',
      'name'  => esc_html( $author_name ),
      'url'   => esc_url( $author_url ),
    ),
    'publisher'        => array(
      '@type' => 'Organization',
      'name'  => esc_html( get_bloginfo( 'name' ) ),
      'url'   => home_url( '/' ),
    ),
    'description'      => esc_html( wp_strip_all_tags( get_the_excerpt() ) ),
  );

  if ( $thumbnail ) {
    $schema['image'] = array(
      '@type' => 'ImageObject',
      'url'   => $thumbnail,
    );
  }

  wm_schema_output( $schema );
}

/**
 * Dispatch the right schema types for the current template.
 */
function wm_output_schema(): void {
  wm_schema_website();

  if ( is_front_page() ) {
    wm_schema_organization();
  }

  if ( is_singular() || is_archive() || is_search() ) {
    wm_schema_breadcrumbs();
  }

  if ( is_single() && get_post_type() === 'post' ) {
    wm_schema_article();
  }
}
add_action( 'wp_head', 'wm_output_schema', 5 );
