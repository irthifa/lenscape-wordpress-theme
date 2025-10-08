<?php
/**
 * Testimonials template for Lenscape theme.
 *
 * @package WordPress
 * @subpackage Lenscape
 * @since Lenscape 1.0
 */

?>

<div class="container mblock-80 md:mblock-120">
  <div class="grid lg:grid-col-3 lg:col-gap-3 items-baseline row-gap-56 md:row-gap-72">
        <?php
$testimonials = new WP_Query(array(
    'post_type' => 'testimonial',
    'posts_per_page' => 3,
));

if ( $testimonials->have_posts() ) :
    while ( $testimonials->have_posts() ) : $testimonials->the_post();
        $name = get_post_meta( get_the_ID(), '_testimonial_name', true );
        $comment = get_post_meta( get_the_ID(), '_testimonial_comment', true );
        $image_id = get_post_meta( get_the_ID(), '_testimonial_image_id', true );
        $image_url = wp_get_attachment_image_url( $image_id, 'full' );
?>

<div class="flex flex-col items-center">
    <?php if ( $image_url ) : ?>
        <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $name ); ?>" />
    <?php endif; ?>
    <h3 class="heading-tertiary text-black text-center mt-48">
        <?php echo esc_html( $name ); ?>
    </h3>
    <p class="paragraph-primary mt-16 text-center w-310 md:w-457">
        <?php echo esc_html( $comment ); ?>
    </p>
</div>

<?php
    endwhile;
    wp_reset_postdata();
else : 
    $fallback_testimonials = [
      '19.png',
      '43.png',
      '73.png'
    ];

    foreach ( $fallback_testimonials as $filename ) : ?>
      <div class="flex flex-col items-center">
        <img class="w-90" src="<?php echo lenscape_get_asset("assets/images/avatars/$filename"); ?>" alt="" />
        <h3 class="heading-tertiary text-black text-center mt-48">Lorem Name</h3>
        <p class="paragraph-primary mt-16 text-center w-310 md:w-457">
          Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
        </p>
      </div>
    <?php endforeach;
  endif; ?>
  </div>
</div>
