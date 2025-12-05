<?php
/**
 * Template part for displaying search results
 *
 * @package WM_Base_Theme
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('search-result'); ?>>
  <header class="entry-header">
    <?php the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '">', '</a></h2>'); ?>
  </header>

  <div class="entry-summary">
    <?php echo wp_kses_post(wm_get_excerpt(30)); ?>
  </div>
</article>

