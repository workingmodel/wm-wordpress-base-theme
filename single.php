<?php
/**
 * The template for displaying single posts
 *
 * @package WM_Base_Theme
 */

get_header();
?>

<main id="main" class="site-main">
  <?php
  while (have_posts()) {
    the_post();
    get_template_part('src/templates/content', 'single');
  }
  ?>
</main>

<?php
get_footer();

