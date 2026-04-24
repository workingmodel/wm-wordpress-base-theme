<?php
/**
 * Breadcrumbs
 *
 * Native PHP breadcrumb — no plugin dependency.
 * Outputs an accessible <nav> with Schema.org BreadcrumbList microdata.
 *
 * Usage in any template:
 *   wm_breadcrumbs();
 *
 * @package WM_Base_Theme
 */

/**
 * Build the breadcrumb trail as an array of [ 'label' => string, 'url' => string|null ].
 * The last item has url = null (current page — no link).
 *
 * @return array<int, array{label: string, url: string|null}>
 */
function wm_get_breadcrumbs(): array {
  $crumbs = [];

  $home_label = apply_filters( 'wm_breadcrumb_home_label', __( 'Home', 'wm-base-theme' ) );
  $crumbs[]   = [ 'label' => $home_label, 'url' => home_url( '/' ) ];

  if ( is_front_page() ) {
    $crumbs[0]['url'] = null;
    return $crumbs;
  }

  if ( is_single() ) {
    $post_type = get_post_type();

    if ( $post_type === 'post' ) {
      $categories = get_the_category();
      if ( ! empty( $categories ) ) {
        $cat = $categories[0];
        // Walk up parent categories.
        $ancestor_ids = array_reverse( get_ancestors( $cat->term_id, 'category' ) );
        foreach ( $ancestor_ids as $id ) {
          $ancestor = get_category( $id );
          $crumbs[] = [ 'label' => esc_html( $ancestor->name ), 'url' => esc_url( get_category_link( $id ) ) ];
        }
        $crumbs[] = [ 'label' => esc_html( $cat->name ), 'url' => esc_url( get_category_link( $cat->term_id ) ) ];
      }
    } elseif ( $post_type !== 'post' ) {
      $post_type_obj = get_post_type_object( $post_type );
      if ( $post_type_obj && $post_type_obj->has_archive ) {
        $crumbs[] = [
          'label' => esc_html( $post_type_obj->labels->name ),
          'url'   => esc_url( get_post_type_archive_link( $post_type ) ),
        ];
      }
    }

    $crumbs[] = [ 'label' => esc_html( get_the_title() ), 'url' => null ];

  } elseif ( is_page() ) {
    $ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
    foreach ( $ancestors as $ancestor_id ) {
      $crumbs[] = [
        'label' => esc_html( get_the_title( $ancestor_id ) ),
        'url'   => esc_url( get_permalink( $ancestor_id ) ),
      ];
    }
    $crumbs[] = [ 'label' => esc_html( get_the_title() ), 'url' => null ];

  } elseif ( is_archive() ) {
    if ( is_post_type_archive() ) {
      $crumbs[] = [ 'label' => esc_html( post_type_archive_title( '', false ) ), 'url' => null ];
    } elseif ( is_tax() || is_category() || is_tag() ) {
      $term = get_queried_object();
      if ( $term instanceof WP_Term && $term->parent ) {
        $parent = get_term( $term->parent, $term->taxonomy );
        if ( $parent && ! is_wp_error( $parent ) ) {
          $crumbs[] = [
            'label' => esc_html( $parent->name ),
            'url'   => esc_url( get_term_link( $parent ) ),
          ];
        }
      }
      $crumbs[] = [ 'label' => esc_html( single_term_title( '', false ) ), 'url' => null ];
    } elseif ( is_author() ) {
      $crumbs[] = [ 'label' => esc_html( get_the_author() ), 'url' => null ];
    } elseif ( is_date() ) {
      if ( is_year() ) {
        $crumbs[] = [ 'label' => esc_html( get_the_date( 'Y' ) ), 'url' => null ];
      } elseif ( is_month() ) {
        $crumbs[] = [ 'label' => esc_html( get_the_date( 'F Y' ) ), 'url' => null ];
      } else {
        $crumbs[] = [ 'label' => esc_html( get_the_date() ), 'url' => null ];
      }
    }
  } elseif ( is_search() ) {
    $crumbs[] = [
      'label' => sprintf( __( 'Search: %s', 'wm-base-theme' ), esc_html( get_search_query() ) ),
      'url'   => null,
    ];
  } elseif ( is_404() ) {
    $crumbs[] = [ 'label' => __( '404 — Not Found', 'wm-base-theme' ), 'url' => null ];
  }

  return apply_filters( 'wm_breadcrumbs', $crumbs );
}

/**
 * Output the breadcrumb nav.
 *
 * @param array $args {
 *   @type string $class    CSS class on <nav>. Default 'wm-breadcrumbs'.
 *   @type string $sep      Separator string. Default '→'.
 *   @type bool   $schema   Whether to output Schema.org attributes. Default true.
 * }
 */
function wm_breadcrumbs( array $args = [] ): void {
  $args = wp_parse_args( $args, [
    'class'  => 'wm-breadcrumbs',
    'sep'    => '→',
    'schema' => true,
  ] );

  $crumbs = wm_get_breadcrumbs();

  if ( count( $crumbs ) < 2 ) {
    return;
  }

  $schema_nav   = $args['schema'] ? ' itemscope itemtype="https://schema.org/BreadcrumbList"' : '';
  $schema_item  = $args['schema'] ? ' itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"' : '';

  echo '<nav class="' . esc_attr( $args['class'] ) . '" aria-label="' . esc_attr__( 'Breadcrumb', 'wm-base-theme' ) . '"' . $schema_nav . '>' . "\n";
  echo '<ol class="wm-breadcrumbs__list">' . "\n";

  $total = count( $crumbs );
  foreach ( $crumbs as $i => $crumb ) {
    $position = $i + 1;
    $is_last  = ( $position === $total );

    echo '<li class="wm-breadcrumbs__item' . ( $is_last ? ' wm-breadcrumbs__item--current' : '' ) . '"' . $schema_item . '>';

    if ( $args['schema'] ) {
      echo '<meta itemprop="position" content="' . esc_attr( (string) $position ) . '">';
    }

    if ( $crumb['url'] && ! $is_last ) {
      echo '<a class="wm-breadcrumbs__link" href="' . esc_url( $crumb['url'] ) . '"';
      if ( $args['schema'] ) {
        echo ' itemprop="item"';
      }
      echo '><span' . ( $args['schema'] ? ' itemprop="name"' : '' ) . '>' . esc_html( $crumb['label'] ) . '</span></a>';
    } else {
      echo '<span class="wm-breadcrumbs__current"' . ( $args['schema'] ? ' itemprop="name"' : '' ) . ' aria-current="page">' . esc_html( $crumb['label'] ) . '</span>';
    }

    if ( ! $is_last ) {
      echo ' <span class="wm-breadcrumbs__sep" aria-hidden="true">' . esc_html( $args['sep'] ) . '</span> ';
    }

    echo '</li>' . "\n";
  }

  echo '</ol>' . "\n";
  echo '</nav>' . "\n";
}
