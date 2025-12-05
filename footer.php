<?php
/**
 * The footer template
 *
 * @package WM_Base_Theme
 */
?>
  <footer id="colophon" class="site-footer">
    <div class="container">
      <?php
      wp_nav_menu(array(
        'theme_location' => 'footer',
        'menu_id' => 'footer-menu',
        'container' => false,
      ));
      ?>
      <p class="site-info">
        &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.
      </p>
      
      <?php
      // Footer logo treatment - "Brought to you by" with Working Model logo
      wm_footer_logo();
      ?>
    </div>
  </footer>
  </div><!-- .relative z-10 ml-12 mr-12 -->
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>

