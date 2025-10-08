<?php
/*
Template Name: Posts Listing
*/
get_header();
?>

<main class="main-content">

  <?php
  // Get the most recent post
  $featured_post = get_posts([
    'numberposts' => 1,
    'orderby' => 'date',
    'order' => 'DESC',
    'post_status' => 'publish',
    'meta_query' => [
      ['key' => '_thumbnail_id', 'compare' => 'EXISTS']
    ],
  ]);

  if (!empty($featured_post)) :
    $post = $featured_post[0];
    setup_postdata($post);
    $image_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
  ?>

  <!-- Featured Story Section -->
  <section>
    <div class="hero-background relative">
      <div class="grid grid-col-1 md:grid-small-big">
        <div class="flex items-center justify-center md:order-1 bg-black">
          <div class="header-content-wrapper mblock-50">
            <h4 class="uppercase font-bold fs-12 text-white tracking-wide">Featured Story</h4>
            <h1 class="heading-primary text-white mt-12 md:mt-21 stories-top-heading">
              <?php the_title(); ?>
            </h1>
            <div class="flex mt-12">
              <time datetime="<?php echo get_the_date('c'); ?>" class="fs-13 text-white font-regular opacity-75">
                <?php echo get_the_date(); ?>
              </time>
              <p class="fs-13 text-white font-regular">&nbsp; by <?php the_author(); ?></p>
            </div>
            <p class="paragraph-primary text-white mt-25">
              <?php echo wp_trim_words(get_the_excerpt(), 40); ?>
            </p>
            <a href="<?php the_permalink(); ?>" class="btn btn-secondary btn-secondary--white mt-23 relative z-10">
              Read the post
              <svg xmlns="http://www.w3.org/2000/svg" width="43" height="14">
                <g fill="none" fill-rule="evenodd" stroke="#000">
                  <path d="M0 7h41.864M35.428 1l6 6-6 6" />
                </g>
              </svg>
            </a>
            <div class="radial-gradient hide-for-mobile"></div>
          </div>
        </div>
        <div class="md:order-2">
          <img class="w-full" src="<?php echo esc_url($image_url); ?>" alt="<?php the_title_attribute(); ?>">
        </div>
      </div>
    </div>
  </section>

  <?php
    wp_reset_postdata();
  endif;
  ?>

  <!-- Filter Controls -->
  <section class="mt-64 mb-48">
    <form method="GET" class="flex flex-wrap gap-24 items-center">
      <!-- Category Filter -->
      <div>
        <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
        <?php
        $categories = get_categories();
        if (!empty($categories)) :
        ?>
          <select name="category" id="category" class="mt-4 p-8 border rounded">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat) : ?>
              <option value="<?php echo esc_attr($cat->slug); ?>" <?php selected($_GET['category'] ?? '', $cat->slug); ?>>
                <?php echo esc_html($cat->name); ?>
              </option>
            <?php endforeach; ?>
          </select>
        <?php endif; ?>
      </div>

      <!-- Date Filter -->
      <div>
        <label for="date" class="block text-sm font-medium text-gray-700">Posted After</label>
        <input type="date" name="date" id="date" class="mt-4 p-8 border rounded" value="<?php echo esc_attr($_GET['date'] ?? ''); ?>">
      </div>

      <button type="submit" class="btn btn-primary mt-32">Filter</button>
    </form>
  </section>

  <!-- Post Grid -->
  <section>
    <div class="grid lg:grid-col-4 sm:grid-col-2 grid-col-1">
    <?php
    $exclude_id = !empty($featured_post) ? $featured_post[0]->ID : null;

    $query_args = [
      'numberposts' => -1,
      'orderby' => 'date',
      'order' => 'DESC',
      'post_status' => 'publish',
      'meta_query' => [
        ['key' => '_thumbnail_id', 'compare' => 'EXISTS']
      ],
      'exclude' => $exclude_id ? [$exclude_id] : [],
    ];

    if (!empty($_GET['category'])) {
      $query_args['category_name'] = sanitize_text_field($_GET['category']);
    }

    if (!empty($_GET['date'])) {
      $query_args['date_query'] = [
        ['after' => sanitize_text_field($_GET['date'])]
      ];
    }

    $posts = get_posts($query_args);

    if (!empty($posts)) :
      foreach ($posts as $post) :
        setup_postdata($post);
        get_template_part('template-parts/post', null, ['post' => $post]);
      endforeach;
      wp_reset_postdata();
    else :
      echo '<p class="text-gray-600">No stories match your filters.</p>';
    endif;
    ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>