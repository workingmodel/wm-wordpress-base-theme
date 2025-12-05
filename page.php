<?php
/**
 * The template for displaying pages
 *
 * @package WM_Base_Theme
 */

get_header();
?>

<main id="main" class="site-main">
  <div class="container">
    <?php
    while (have_posts()) {
      the_post();
      get_template_part('src/templates/content', 'page');
    }
    ?>
  </div>
</main>

<?php
get_footer();

