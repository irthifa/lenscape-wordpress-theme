<?php
/**
 * Services template for Lenscape theme.
 *
 * @package WordPress
 * @subpackage Lenscape
 * @since Lenscape 1.0
 */

?>

<div class="container mblock-80 md:mblock-120">
  <div class="grid lg:grid-col-3 lg:col-gap-3 items-baseline row-gap-56 md:row-gap-72">
        <?php
$services = new WP_Query(array(
    'post_type' => 'service',
    'posts_per_page' => 3,
));

if ( $services->have_posts() ) :
    while ( $services->have_posts() ) : $services->the_post(); 
        $image_name = get_post_meta( get_the_ID(), '_service_icon', true );
$image_url = lenscape_get_asset("assets/images/features/desktop/$image_name");
$description = get_post_meta( get_the_ID(), '_service_description', true );
?>

<div class="flex flex-col items-center">
    <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" />
    <h3 class="heading-tertiary text-black text-center mt-48">
        <?php the_title(); ?>
    </h3>
    <p class="paragraph-primary mt-16 text-center w-310 md:w-457">
        <?php echo esc_html( $description ); ?>
    </p>
</div>
    <?php endwhile;
    wp_reset_postdata();
else : 
    $fallback_services = [
      'responsive.svg',
      'boost-exposure.svg',
      'drag-drop.svg'
    ];

    foreach ( $fallback_services as $filename ) : ?>
      <div class="flex flex-col items-center">
        <img src="<?php echo lenscape_get_asset("assets/images/features/desktop/$filename"); ?>" alt="" />
        <h3 class="heading-tertiary text-black text-center mt-48">Service</h3>
        <p class="paragraph-primary mt-16 text-center w-310 md:w-457">
          Service details – Lorem ipsum dolor sit amet consectetur adipiscing elit.
        </p>
      </div>
    <?php endforeach;
  endif; ?>
  </div>
</div>
