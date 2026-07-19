<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
  <header class="entry-header">
    <h2 class="blog-post-title">
      <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
    </h2>
    <div class="meta">
      <span class="post-date"><?php echo get_the_date(); ?></span>
    </div>
  </header>

  <div class="content">
    <?php
    $content = get_the_content();
    $word_count = str_word_count(strip_tags(strip_shortcodes($content)));

    if ($word_count > 500) {
      $allowed_tags = wp_kses_allowed_html('post');
      $content = wp_kses($content, $allowed_tags);
      
      $words = preg_split('/(\s+)/', $content, -1, PREG_SPLIT_DELIM_CAPTURE);
      $out = '';
      $count = 0;

      foreach ($words as $word) {
        $out .= $word;
        if (trim($word) !== '') $count++;
        if ($count >= 200) break;
      }

      echo wpautop(trim($out) . '… <a class="read-more-button" href="' . get_permalink() . '">[Read More]</a>');
    } else {
      the_content();
    }
    ?>
  </div>
</article>