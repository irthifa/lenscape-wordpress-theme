<?php
/**
 * Posts template for Lenscape theme.
 *
 * @package WordPress
 * @subpackage Lenscape
 * @since Lenscape 1.0
 */

?>

<?php
$post = $args['post'] ?? null;
$fallback = $args['fallback'] ?? null;

if ($post) {
  $image_url = get_the_post_thumbnail_url($post, 'large');
  $title = get_the_title($post);
  $author = get_the_author_meta('display_name', $post->post_author);
  $link = get_permalink($post);
} elseif ($fallback) {
  $image_url_mobile = lenscape_get_asset($fallback['image_mobile']);
  $image_url_desktop = lenscape_get_asset($fallback['image_desktop']);
  $title = 'Post Title';
  $author = 'Author';
  $link = '#';
}
?>

<figure class="relative story-card">
  <picture>
    <?php if ($fallback): ?>
      <source media="(min-width: 768px)" srcset="<?php echo esc_url($image_url_desktop); ?>" />
      <img class="w-full" src="<?php echo esc_url($image_url_mobile); ?>" alt="<?php echo esc_attr($title); ?>" />
    <?php else: ?>
      <source media="(min-width: 768px)" srcset="<?php echo esc_url($image_url); ?>" />
      <img class="w-full" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>" />
    <?php endif; ?>
  </picture>
  <div class="story-card__container">
    <h3 class="heading-tertiary text-white"><?php echo esc_html($title); ?></h3>
    <figcaption class="text-white fs-13 font-regular">by <?php echo esc_html($author); ?></figcaption>
    <div class="horizontal-line bg-white opacity-25 mt-16"></div>
    <a href="<?php echo esc_url($link); ?>" class="btn btn-secondary btn-secondary--white justify-between mt-23">
      read post
      <svg xmlns="http://www.w3.org/2000/svg" width="43" height="14">
        <g fill="none" fill-rule="evenodd" stroke="#000">
          <path d="M0 7h41.864M35.428 1l6 6-6 6" />
        </g>
      </svg>
    </a>
  </div>
</figure>

