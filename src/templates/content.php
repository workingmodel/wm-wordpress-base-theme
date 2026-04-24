<?php
/**
 * Template part for displaying posts
 *
 * @package WM_Base_Theme
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('post'); ?>>
  <header class="entry-header">
    <?php
    if (is_singular()) {
      the_title('<h1 class="entry-title">', '</h1>');
    } else {
      the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '">', '</a></h2>');
    }
    ?>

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

  <?php if ( has_post_thumbnail() && ! is_singular() ) : ?>
    <div class="post-thumbnail">
      <a href="<?php the_permalink(); ?>">
        <?php the_post_thumbnail( 'large', [
          'loading'  => 'lazy',
          'decoding' => 'async',
        ] ); ?>
      </a>
    </div>
  <?php endif; ?>

  <div class="entry-content">
    <?php
    if (is_singular()) {
      the_content();
    } else {
      echo wp_kses_post(wm_get_excerpt());
    }
    ?>
  </div>

  <?php if (is_singular()) { ?>
    <footer class="entry-footer">
      <?php
      if (get_the_tag_list()) {
        echo '<div class="tags-links">';
        echo get_the_tag_list('', ', ');
        echo '</div>';
      }
      ?>
    </footer>
  <?php } ?>
</article>

