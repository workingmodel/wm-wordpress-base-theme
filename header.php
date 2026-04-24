<?php
/**
 * The header template
 *
 * @package WM_Base_Theme
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-black focus:text-white">
  <?php esc_html_e('Skip to content', 'wm-base-theme'); ?>
</a>

<div id="page" class="site">
  <?php
  // Left and right background gutters with diagonal stripe patterns
  ?>
  <div class="fixed top-0 bottom-0 left-0 w-12 border-x border-x-[var(--pattern-fg)] gutter-pattern z-0" aria-hidden="true"></div>
  <div class="fixed top-0 bottom-0 right-0 w-12 border-x border-x-[var(--pattern-fg)] gutter-pattern-right z-0" aria-hidden="true"></div>
  
  <div class="main-content-wrapper">
  <header id="masthead" class="site-header">
    <div class="container">
      <?php
      if (has_custom_logo()) {
        the_custom_logo();
      } else {
        ?>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
          <?php bloginfo('name'); ?>
        </a>
        <?php
      }
      ?>

      <button
        data-dark-toggle
        class="dark-mode-toggle"
        aria-pressed="false"
        aria-label="Switch to dark mode"
        type="button"
      ></button>

      <nav id="site-navigation" class="main-navigation">
        <?php
        wp_nav_menu(array(
          'theme_location' => 'primary',
          'menu_id' => 'primary-menu',
          'container' => false,
        ));
        ?>
      </nav>
    </div>
  </header>

