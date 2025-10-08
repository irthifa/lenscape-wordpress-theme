<?php
/**
 * Single post template
 *
 * @package WordPress
 * @subpackage Lenscape
 * @since Lenscape 1.0
 */

get_header(); ?>

<main class="container mx-auto px-16 py-48">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article class="max-w-3xl mx-auto">
      <!-- Back to posts Link -->
      <?php
$posts_page = get_page_by_path('posts');
if ($posts_page) :
?>
  <a href="<?php echo esc_url(get_permalink($posts_page)); ?>" class="text-sm text-blue-600 hover:underline mb-32 inline-block">
    ← Back to Posts
  </a>
<?php endif; ?>

      <!-- Post Title -->
      <h1 class="heading-primary text-black mb-24"><?php the_title(); ?></h1>

      <!-- Post Meta -->
      <div class="text-sm text-gray-500 mb-16">
        <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
        <?php
        $categories = get_the_category();
        if (!empty($categories)) :
          echo ' • ';
          foreach ($categories as $index => $cat) {
            echo '<a href="' . esc_url(get_category_link($cat->term_id)) . '" class="hover:underline">' . esc_html($cat->name) . '</a>';
            if ($index < count($categories) - 1) echo ', ';
          }
        endif;
        ?>
      </div>

      <!-- Featured Image -->
      <?php if (has_post_thumbnail()) : ?>
        <img src="<?php echo get_the_post_thumbnail_url(null, 'large'); ?>" alt="<?php the_title_attribute(); ?>" class="w-full mb-32 rounded-lg" />
      <?php endif; ?>

      <!-- Post Content -->
      <div class="text-body text-black leading-relaxed">
        <?php the_content(); ?>
      </div>

      <!-- Author -->
      <p class="mt-32 text-sm text-gray-500">Written by <?php the_author(); ?></p>

      <!-- Comments -->
       <?php comments_template(); ?>
    </article>
  <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
