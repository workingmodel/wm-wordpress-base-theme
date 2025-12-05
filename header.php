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

<div id="page" class="site">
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

