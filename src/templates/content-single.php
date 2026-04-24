<?php
/**
 * Template part for displaying single posts
 *
 * @package WM_Base_Theme
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>
  <header class="entry-header">
    <?php the_title('<h1 class="entry-title">', '</h1>'); ?>

    <div class="entry-meta">
      <span class="posted-on">
        <?php echo esc_html(get_the_date()); ?>
      </span>
      <?php if (get_the_category_list()) { ?>
        <span class="cat-links">
          <?php echo get_the_category_list(', '); ?>
        </span>
      <?php } ?>
    </div>
  </header>

  <?php if ( has_post_thumbnail() ) : ?>
    <div class="post-thumbnail">
      <?php the_post_thumbnail( 'large', [
        'fetchpriority' => 'high',
        'decoding'      => 'async',
      ] ); ?>
    </div>
  <?php endif; ?>

  <div class="entry-content">
    <?php
    the_content();

    wp_link_pages(array(
      'before' => '<div class="page-links">' . esc_html__('Pages:', 'wm-base-theme'),
      'after' => '</div>',
    ));
    ?>
  </div>

  <footer class="entry-footer">
    <?php
    if (get_the_tag_list()) {
      echo '<div class="tags-links">';
      echo get_the_tag_list('', ', ');
      echo '</div>';
    }
    ?>
  </footer>
</article>

