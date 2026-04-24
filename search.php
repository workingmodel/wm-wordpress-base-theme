<?php
/**
 * The template for displaying search results
 *
 * @package WM_Base_Theme
 */

get_header();
?>

<main id="main-content" class="site-main">
  <div class="container">
    <header class="page-header">
      <h1 class="page-title">
        <?php
        printf(
          esc_html__('Search Results for: %s', 'wm-base-theme'),
          '<span>' . get_search_query() . '</span>'
        );
        ?>
      </h1>
    </header>

    <?php
    if (have_posts()) {
      while (have_posts()) {
        the_post();
        get_template_part('src/templates/content', 'search');
      }

      the_posts_navigation();
    } else {
      get_template_part('src/templates/content', 'none');
    }
    ?>
  </div>
</main>

<?php
get_footer();

