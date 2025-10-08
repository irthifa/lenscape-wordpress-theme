<?php
/**
 * Footer template for Lenscape theme.
 *
 * Handles the output of the #site-footer container and any closing markup.
 *
 * @package WordPress
 * @subpackage Lenscape
 * @since Lenscape 1.0
 */

?>
<footer class="footer bg-black site-footer" role="contentinfo">
    <div class="container">
      <div class="footer-grid">
        <a class="logo-link footer__logo" href="<?php echo esc_url(home_url('/')); ?>">
				<?php 
					if (has_custom_logo()) {
						the_custom_logo(); //outputs <img> with alt and src
					} else {
						echo '<img src="' . get_template_directory_uri() . '/assets/images/shared/desktop/logo.svg" alt="Site Logo" />';
					}
				?>	
			 <span class="uppercase text-white font-bolder font-shadow-white fs-25 tracking-wide lh-1">
					<?php bloginfo('name'); ?>
			 </span>
			 </a>

        <div class="footer__social">
            <?php
  if ( has_nav_menu( 'social' ) ) {
    wp_nav_menu([
      'theme_location' => 'social',
      'container'      => false,
      'items_wrap'     => '%3$s', // no <ul>
      'walker'         => new Lenscape_Social_Walker(),
    ]);
  } else {
    // Show default icons
    $default_icons = ['facebook', 'youtube', 'twitter', 'pinterest', 'instagram'];
    foreach ( $default_icons as $icon ) {
      echo '<a href="#" class="' . $icon . '-link">';
      echo Lenscape_SVG_Icons::get_svg( $icon );
      echo '</a>';
    }
  }
  ?>
        </div>

        <nav class="footer__navigation" aria-label="Footer Navigation">
  <?php
  if ( has_nav_menu( 'footer' ) ) {
    wp_nav_menu([
      'theme_location' => 'footer',
      'container'      => false,
      'items_wrap'     => '<ul class="flex">%3$s</ul>',
      'walker'         => new Lenscape_Footer_Walker(),
      'fallback_cb'    => false,
    ]);
  } else {
    lenscape_footer_nav_fallback();
  }
  ?>
</nav>

        <?php lenscape_cta_button('nav', 'footer__cta btn btn-secondary btn-secondary--white', true);?>

        <p class="footer__copyright fs-15 font-regular text-white">
          Copyright <?php echo date('Y'); ?>. All Rights Reserved.
        </p>
      </div>
    </div>
  </footer>


		<?php wp_footer(); ?>

	</body>
</html>
