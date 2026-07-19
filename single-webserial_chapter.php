<?php get_header(); ?>

<main id="main-content" class="writing-post-container">

  <?php
    $current_id = get_the_ID();
    $parent_id = get_post_meta($current_id, '_parent_webserial_id', true);

    if ($parent_id) {
        $chapters = get_posts(array(
            'post_type' => 'webserial_chapter',
            'posts_per_page' => -1,
            'meta_key' => '_parent_webserial_id',
            'meta_value' => $parent_id,
            'orderby' => 'menu_order',
            'order' => 'ASC',
        ));

        $chapter_ids = wp_list_pluck($chapters, 'ID');
        $current_index = array_search($current_id, $chapter_ids);
        $prev_id = $chapter_ids[$current_index - 1] ?? null;
        $next_id = $chapter_ids[$current_index + 1] ?? null;
    }
  ?>
    <div class="writing-nav">
        <a class="back-link" href="<?php echo get_permalink($parent_id); ?>">
        <span class="arrow">&larr;</span> <span class="link-text">Back</span></a>
        <button id="mode-toggle" aria-label="Toggle dark/light mode">🌒</button>
      </div>
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <header class="writing-header">
      <h1 class="writing-title"><?php the_title(); ?></h1>
    </header>
    <?php if ($parent_id): ?>
    <div class="chapter-nav-top">
    
      <div class="chapter-buttons-row">
        <?php if ($prev_id): ?>
          <a class="chapter-button prev" href="<?php echo get_permalink($prev_id); ?>"><span class="arrow">&larr;</span> <span class="link-text">Previous</span></a>
        <?php endif; ?>
        <?php if ($next_id): ?>
          <a class="chapter-button next" href="<?php echo get_permalink($next_id); ?>"><span class="link-text">Next</span> <span class="arrow">&rarr;</span></a>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>


    <section class="writing-content">
      <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
    </section>

    <?php if ($parent_id): ?>
      <div class="chapter-nav-bottom">
        <div class="chapter-buttons-row">
          <?php if ($prev_id): ?>
            <a class="chapter-button prev" href="<?php echo get_permalink($prev_id); ?>"><span class="arrow">&larr;</span> <span class="link-text">Previous</span></a>
          <?php endif; ?>
          <?php if ($next_id): ?>
            <a class="chapter-button next" href="<?php echo get_permalink($next_id); ?>"><span class="link-text">Next</span> <span class="arrow">&rarr;</span></a>
          <?php endif; ?>
        </div>
        <div class="home-link-bottom">
          <a class="chapter-home" href="<?php echo get_permalink($parent_id); ?>">
            <?php echo get_the_title($parent_id); ?> Home Page
          </a>
        </div>
      </div>
    <?php endif; ?>

    <footer class="writing-footer">
      <?php if (comments_open() || get_comments_number()) :
        comments_template();
      endif; ?>
    </footer>
  </article>

</main>

<script>
function goBack(e) {
  e.preventDefault();
  if (document.referrer) {
    window.location.href = document.referrer;
  } else {
    window.history.back();
  }
}
</script>

<?php get_footer(); ?>
