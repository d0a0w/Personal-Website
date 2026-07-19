<?php get_header(); ?>

<main id="primary" class="site-main writing-page">
  <h1 class="page-title">Writing</h1>

  <?php
  $post_types = ['post', 'webserial', 'short_story', 'review'];

  $all_posts = get_posts([
    'post_type' => $post_types,
    'posts_per_page' => -1,
    'orderby' => 'date',
    'order' => 'DESC',
  ]);

  $ongoing = [];
  $normal = [];

  foreach ($all_posts as $post) {
    if (get_post_type($post) === 'webserial') {
      $status = get_post_meta($post->ID, '_webserial_status', true);
      if ($status === 'ongoing') {
        $ongoing[] = $post;
        continue;
      }
    }
    $normal[] = $post;
  }

  $sorted_posts = array_merge($ongoing, $normal);

  if (!empty($sorted_posts)) {
    echo '<section class="writing-timeline">';
    echo '<ul class="writing-list">';

    foreach ($sorted_posts as $post) {
      setup_postdata($post);

      $post_type = get_post_type($post);
      if ($post_type === 'webserial') {
        $date = get_webserial_date_range($post->ID);
      } else {
        $date = get_the_date('F j, Y', $post);
      }
      if ($post_type === 'webserial') {
        $status = get_post_meta($post->ID, '_webserial_status', true);
        $date = get_webserial_date_range($post->ID);

        if ($status === 'ongoing') {
          $date = preg_replace('/ – .*/', ' – Present', $date);
        }
      }
      $title = get_the_title($post);
      $link = get_permalink($post);

      $label = '';

      if ($post_type === 'post') {
        $categories = get_the_category($post->ID);
      
        $in_blog = false;
        $in_featured = false;
        $is_review = false;
      
        foreach ($categories as $cat) {
          $slug = strtolower($cat->slug);
          if ($slug === 'blog') $in_blog = true;
          if ($slug === 'featured') $in_featured = true;
          if ($slug === 'review') $is_review = true;
        }
      
        if ($in_blog && !$in_featured) {
          continue;
        }
      
        if ($is_review) {
          $label = 'Review';
        } elseif ($in_blog && $in_featured) {
          $label = 'Blog';
        } else {

          $label = $categories ? $categories[0]->name : 'Post';
        }
      }
      
      elseif ($post_type === 'webserial') {
        $custom_label = get_post_meta($post->ID, '_webserial_custom_label', true);
        $show_status = get_post_meta($post->ID, '_webserial_show_status', true);
        $status = get_post_meta($post->ID, '_webserial_status', true);

        $base_label = !empty($custom_label) ? $custom_label : 'Webserial';

        if ($show_status === '1' && !empty($status)) {
            $label = $base_label . ' (' . ucfirst($status) . ')';
        } else {
            $label = $base_label;
        }
      
      } elseif ($post_type === 'short_story') {
        $label = 'Short Story';
      
      } else {
        $label = ucfirst($post_type);
      }
      
      

    $synopsis = '';
    $excerpt = get_the_excerpt($post);
    if ($excerpt) {
        $synopsis = $excerpt;
    }

      echo "<li class='writing-item'>";
      echo "<a href='$link'>$title</a> <span class='meta'>($label, $date)</span>";
      if ($synopsis) {
        echo "<p class='synopsis'>" . esc_html($synopsis) . "</p>";
      }
      echo "</li>";
    }

    echo "<li class='writing-item blog-link-item'><a href='" . site_url('/blog') . "'>A blog in this day and age?!</a></li>";


    wp_reset_postdata();
    echo '</ul></section>';
  }
  ?>
</main>

<?php get_footer(); ?>
