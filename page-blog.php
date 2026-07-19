<?php
/* Template Name: Blog */
get_header();
?>

<main id="main-content" class="blog-infinite-wrapper">

  <section class="blog-content-area">
    <h1 class="page-title">Blog</h1>
    <div id="blog-posts" class="blog-posts">
      <?php
      $query = new WP_Query([
        'post_type' => 'post',
        'posts_per_page' => 5,
        'paged' => 1
      ]);

      if ($query->have_posts()):
        while ($query->have_posts()): $query->the_post();
          get_template_part('template-parts/content', get_post_format());
        endwhile;
      endif;

      wp_reset_postdata();
      ?>
    </div>
    <div id="load-more-trigger"></div>
  </section>

  <aside class="blog-sidebar">
    <h2>Browse</h2>
    <ul class="blog-post-links">
      <?php
      $recent = new WP_Query(['post_type' => 'post', 'posts_per_page' => 30, 'orderby' => 'date', 'order' => 'DESC']);
      while ($recent->have_posts()) : $recent->the_post();
        echo '<li><a href="' . get_permalink() . '">' . get_the_title() . '</a></li>';
      endwhile;
      wp_reset_postdata();
      ?>
    </ul>
  </aside>

</main>

<script>
let page = 2;
let loading = false;
const loadMoreTrigger = document.querySelector("#load-more-trigger");

const observer = new IntersectionObserver(async (entries) => {
  if (entries[0].isIntersecting && !loading) {
    loading = true;
    const res = await fetch(`<?php echo site_url(); ?>/wp-admin/admin-ajax.php?action=load_more_blog_posts&page=${page}`);
    const html = await res.text();
    if (html.trim().length) {
      document.getElementById("blog-posts").insertAdjacentHTML("beforeend", html);
      page++;
      loading = false;
    } else {
      observer.unobserve(loadMoreTrigger);
    }
  }
}, { rootMargin: "200px" });

observer.observe(loadMoreTrigger);
</script>

<?php get_footer(); ?>
