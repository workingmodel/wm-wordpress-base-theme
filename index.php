<?php
/**
 * The main template file
 *
 * @package WM_Base_Theme
 */

get_header();
?>

<main id="main" class="site-main">
  <?php
  if (have_posts()) {
    while (have_posts()) {
      the_post();
      get_template_part('src/templates/content', get_post_type());
    }
  } else {
    get_template_part('src/templates/content', 'none');
  }
  ?>
</main>

<?php
get_footer();

