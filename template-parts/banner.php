<?php
/**
 * Banner template for Lenscape theme.
 *
 * @package WordPress
 * @subpackage Lenscape
 * @since Lenscape 1.0
 */

?>

<section>
    <div class="grid grid-col-1 md:grid-small-big">
      <div class="flex items-center justify-center md:order-1 bg-black relative">
        <div class="header-content-wrapper mblock-80 pr-1">
          <div class="gradient-bar gradient-bar--long"></div>
          <h1 class="heading-primary text-white">
  <?php echo esc_html(get_theme_mod('lenscape_hero_heading', 'Lorem ipsum dolor sit amet consec.')); ?>
</h1>
<p class="paragraph-primary text-white mt-16 md:mt-21">
  <?php echo esc_html(get_theme_mod('lenscape_hero_paragraph', 'Lorem ipsum dolor sit amet consectetur adipiscing elit. Sit amet consectetur adipiscing elit quisque faucibus ex. Adipiscing elit.')); ?>
</p>

<?php lenscape_cta_button('banner', 'btn btn-secondary btn-secondary--white mt-23 md:mt-48', true); ?>
        </div>
      </div>
      <picture class="md:order-2">
  <source media="(min-width: 992px)" srcset="<?php echo lenscape_get_banner_image('lenscape_hero_image_desktop', 'assets/images/home/desktop/dummy-LightSignal.jpg'); ?>" />
  <source media="(min-width: 768px)" srcset="<?php echo lenscape_get_banner_image('lenscape_hero_image_tablet', 'assets/images/home/tablet/dummy-LightSignal.jpg'); ?>" />
  <source media="(min-width: 576px)" srcset="<?php echo lenscape_get_banner_image('lenscape_hero_image_desktop', 'assets/images/home/desktop/dummy-LightSignal.jpg'); ?>" />
  <img class="h-full w-full" src="<?php echo lenscape_get_banner_image('lenscape_hero_image_mobile', 'assets/images/home/mobile/dummy-LightSignal.jpg'); ?>" alt="" />
</picture>
    </div>
  </section>