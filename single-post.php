<?php get_header(); ?>

<main id="main-content" class="writing-post-container">

  <div class="writing-nav">
    <a href="#" class="back-link" onclick="goBack(event)"><span class="arrow">&larr;</span> <span class="link-text">Back</span></a>
    <button id="mode-toggle" aria-label="Toggle dark/light mode">🌒</button>
  </div>

  <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <header class="writing-header">
      <h1 class="writing-title"><?php the_title(); ?></h1>
    </header>

    <section class="writing-content">
      <?php
        while (have_posts()) : the_post();
          the_content();
        endwhile;
      ?>
    </section>

    <footer class="writing-footer">
      <?php
        if (comments_open() || get_comments_number()) :
          comments_template();
        endif;
      ?>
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
