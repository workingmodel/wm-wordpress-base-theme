<?php
/**
 * Sidebar Template
 *
 * @package WM_Base_Theme
 */

if (!is_active_sidebar('sidebar-primary')) {
  return;
}
?>

<aside id="secondary" class="widget-area sidebar" role="complementary" aria-label="<?php esc_attr_e('Primary Sidebar', 'wm-base-theme'); ?>">
  <?php dynamic_sidebar('sidebar-primary'); ?>
</aside>
