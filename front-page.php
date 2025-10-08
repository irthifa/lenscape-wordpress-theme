<?php
/**
 * Front page template
 *
 * @package WordPress
 * @subpackage Lenscape
 * @since Lenscape 1.0
 */

get_header();

$default_posts = [
  [
    'image_mobile' => 'assets/images/stories/mobile/dummy17-375x375.jpg',
    'image_desktop' => 'assets/images/stories/desktop/dummy17-360x500.jpg',
  ],
  [
    'image_mobile' => 'assets/images/stories/mobile/dummy129-375x375.jpg',
    'image_desktop' => 'assets/images/stories/desktop/dummy129-360x500.jpg',
  ],
  [
    'image_mobile' => 'assets/images/stories/mobile/dummy211-375x375.jpg',
    'image_desktop' => 'assets/images/stories/desktop/dummy211-360x500.jpg',
  ],
  [
    'image_mobile' => 'assets/images/stories/mobile/dummy292-375x375.jpg',
    'image_desktop' => 'assets/images/stories/desktop/dummy292-360x500.jpg',
  ],
];
?>

<main class="main-content">
  <?php get_template_part( 'template-parts/banner' ); ?>
  
  <?php get_template_part( 'template-parts/services' ); ?>

  <section>
  <div class="grid lg:grid-col-4 sm:grid-col-2 grid-col-1">
    <?php
$user_posts = get_posts([
  'numberposts' => 4,
  'post_status' => 'publish',
  'meta_query' => [
    ['key' => '_thumbnail_id', 'compare' => 'EXISTS']
  ],
  'author' => get_current_user_id(),
]);

if (!empty($user_posts)) :
  foreach ($user_posts as $post) :
    setup_postdata($post);
    get_template_part('template-parts/post', null, ['post' => $post]);
  endforeach;
  wp_reset_postdata();
else :
  foreach ($default_posts as $fallback) :
    get_template_part('template-parts/post', null, ['fallback' => $fallback]);
  endforeach;
endif;
?>
  </div>
</section>

<?php get_template_part( 'template-parts/testimonials' ); ?>

</main>

<?php get_footer(); ?>