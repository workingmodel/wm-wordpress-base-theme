<?php
/**
 * The template for displaying pages
 *
 * @package WM_Base_Theme
 */

get_header();
?>

<main id="main-content" class="site-main">
  <?php while ( have_posts() ) : the_post(); ?>

    <?php
    // Use ACF page builder if active and has layouts, otherwise fall back to block/classic content.
    $has_page_builder = wm_acf_is_active() && have_rows( 'page_builder' );
    ?>

    <?php if ( $has_page_builder ) : ?>

      <?php while ( have_rows( 'page_builder' ) ) : the_row(); ?>

        <?php
        $layout   = get_row_layout();
        $template = WM_THEME_PATH . '/src/templates/acf-layouts/' . $layout . '.php';

        if ( file_exists( $template ) ) {
          include $template;
        }
        ?>

      <?php endwhile; ?>

    <?php else : ?>

      <div class="container">
        <?php get_template_part( 'src/templates/content', 'page' ); ?>
      </div>

    <?php endif; ?>

  <?php endwhile; ?>
</main>

<?php get_footer();
