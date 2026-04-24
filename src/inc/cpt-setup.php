<?php
/**
 * Custom Post Type & Taxonomy Scaffold
 *
 * Usage:
 *   wm_register_cpt( 'project', 'Project', 'Projects', [...overrides] );
 *   wm_register_taxonomy( 'project_type', 'Type', 'Types', ['project'], [...overrides] );
 *
 * @package WM_Base_Theme
 */

/**
 * Register a custom post type with sensible WM defaults.
 *
 * @param string $slug     Post type slug (lowercase, underscores).
 * @param string $singular Singular label, e.g. 'Project'.
 * @param string $plural   Plural label, e.g. 'Projects'.
 * @param array  $args     Optional overrides for register_post_type().
 */
function wm_register_cpt( string $slug, string $singular, string $plural, array $args = [] ): void {
  $labels = array(
    'name'                  => $plural,
    'singular_name'         => $singular,
    'menu_name'             => $plural,
    'add_new'               => __( 'Add New', 'wm-base-theme' ),
    'add_new_item'          => sprintf( __( 'Add New %s', 'wm-base-theme' ), $singular ),
    'edit_item'             => sprintf( __( 'Edit %s', 'wm-base-theme' ), $singular ),
    'new_item'              => sprintf( __( 'New %s', 'wm-base-theme' ), $singular ),
    'view_item'             => sprintf( __( 'View %s', 'wm-base-theme' ), $singular ),
    'view_items'            => sprintf( __( 'View %s', 'wm-base-theme' ), $plural ),
    'search_items'          => sprintf( __( 'Search %s', 'wm-base-theme' ), $plural ),
    'not_found'             => sprintf( __( 'No %s found.', 'wm-base-theme' ), strtolower( $plural ) ),
    'not_found_in_trash'    => sprintf( __( 'No %s found in trash.', 'wm-base-theme' ), strtolower( $plural ) ),
    'all_items'             => sprintf( __( 'All %s', 'wm-base-theme' ), $plural ),
    'archives'              => sprintf( __( '%s Archives', 'wm-base-theme' ), $singular ),
    'attributes'            => sprintf( __( '%s Attributes', 'wm-base-theme' ), $singular ),
    'insert_into_item'      => sprintf( __( 'Insert into %s', 'wm-base-theme' ), strtolower( $singular ) ),
    'uploaded_to_this_item' => sprintf( __( 'Uploaded to this %s', 'wm-base-theme' ), strtolower( $singular ) ),
  );

  $defaults = array(
    'labels'             => $labels,
    'public'             => true,
    'show_ui'            => true,
    'show_in_menu'       => true,
    'show_in_rest'       => true,
    'menu_position'      => 5,
    'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
    'has_archive'        => true,
    'rewrite'            => array( 'slug' => str_replace( '_', '-', $slug ), 'with_front' => false ),
    'capability_type'    => 'post',
    'hierarchical'       => false,
  );

  register_post_type( $slug, array_replace_recursive( $defaults, $args ) );
}

/**
 * Register a custom taxonomy with sensible WM defaults.
 *
 * @param string   $slug       Taxonomy slug (lowercase, underscores).
 * @param string   $singular   Singular label, e.g. 'Type'.
 * @param string   $plural     Plural label, e.g. 'Types'.
 * @param string[] $post_types Post type slugs to attach to.
 * @param array    $args       Optional overrides for register_taxonomy().
 */
function wm_register_taxonomy( string $slug, string $singular, string $plural, array $post_types, array $args = [] ): void {
  $labels = array(
    'name'                       => $plural,
    'singular_name'              => $singular,
    'menu_name'                  => $plural,
    'all_items'                  => sprintf( __( 'All %s', 'wm-base-theme' ), $plural ),
    'edit_item'                  => sprintf( __( 'Edit %s', 'wm-base-theme' ), $singular ),
    'view_item'                  => sprintf( __( 'View %s', 'wm-base-theme' ), $singular ),
    'update_item'                => sprintf( __( 'Update %s', 'wm-base-theme' ), $singular ),
    'add_new_item'               => sprintf( __( 'Add New %s', 'wm-base-theme' ), $singular ),
    'new_item_name'              => sprintf( __( 'New %s Name', 'wm-base-theme' ), $singular ),
    'search_items'               => sprintf( __( 'Search %s', 'wm-base-theme' ), $plural ),
    'not_found'                  => sprintf( __( 'No %s found.', 'wm-base-theme' ), strtolower( $plural ) ),
    'no_terms'                   => sprintf( __( 'No %s', 'wm-base-theme' ), strtolower( $plural ) ),
    'items_list'                 => sprintf( __( '%s list', 'wm-base-theme' ), $plural ),
    'items_list_navigation'      => sprintf( __( '%s list navigation', 'wm-base-theme' ), $plural ),
    'back_to_items'              => sprintf( __( '← Go to %s', 'wm-base-theme' ), $plural ),
  );

  $defaults = array(
    'labels'            => $labels,
    'public'            => true,
    'show_ui'           => true,
    'show_in_menu'      => true,
    'show_in_rest'      => true,
    'show_admin_column' => true,
    'hierarchical'      => false,
    'rewrite'           => array( 'slug' => str_replace( '_', '-', $slug ), 'with_front' => false ),
  );

  register_taxonomy( $slug, $post_types, array_replace_recursive( $defaults, $args ) );
}

/**
 * Register all site CPTs and taxonomies here.
 *
 * Examples — uncomment and adjust:
 *
 * wm_register_cpt( 'project', 'Project', 'Projects' );
 * wm_register_taxonomy( 'project_type', 'Type', 'Types', ['project'] );
 *
 * wm_register_cpt( 'team_member', 'Team Member', 'Team Members', [
 *   'supports'    => ['title', 'editor', 'thumbnail'],
 *   'has_archive' => false,
 *   'menu_icon'   => 'dashicons-groups',
 * ] );
 *
 * wm_register_cpt( 'case_study', 'Case Study', 'Case Studies', [
 *   'menu_icon' => 'dashicons-portfolio',
 * ] );
 * wm_register_taxonomy( 'case_study_industry', 'Industry', 'Industries', ['case_study'] );
 */
function wm_register_post_types(): void {
  // Add registrations here.
}
add_action( 'init', 'wm_register_post_types' );
