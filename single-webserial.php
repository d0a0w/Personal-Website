<?php get_header(); ?>

<main class="writing-container">

  <?php
  if ( have_posts() ) :
    while ( have_posts() ) : the_post();

      $status = get_post_meta(get_the_ID(), '_webserial_status', true);

      $chapters_query = new WP_Query([
        'post_type' => 'webserial_chapter',
        'meta_key' => '_parent_webserial_id',
        'meta_value' => get_the_ID(),
        'orderby' => 'date',
        'order' => 'ASC',
        'posts_per_page' => -1,
      ]);

      $latest_chapter = null;
      if ($chapters_query->have_posts()) {
        $chapters_query->last_post = $chapters_query->posts[count($chapters_query->posts) - 1];
        $latest_chapter = $chapters_query->last_post;
      }

      $first_chapter = $chapters_query->have_posts() ? $chapters_query->posts[0] : null;
  ?>

      <article class="webserial-main">
        <h1><?php the_title(); ?></h1>
        <p><strong>Status:</strong> <?php echo esc_html( ucfirst($status) ); ?></p>

        <nav class="webserial-menu">
          <?php if ($latest_chapter): ?>
            <a href="<?php
              $parent_webserial = get_post_meta($latest_chapter->ID, '_parent_webserial_id', true);
              $parent_serial = get_post($parent_webserial);
              $parent_slug = sanitize_title_with_dashes($parent_serial->post_title);
              $latest_chapter_url = home_url("/{$parent_slug}/" . get_post_field('post_name', $latest_chapter->ID));
              echo esc_url($latest_chapter_url);
            ?>">Latest Chapter</a>
          <?php endif; ?>

          <a id="toc-toggle" onclick="toggleTOC()">Table of Contents</a>

          <?php if ($first_chapter): ?>
            <a href="<?php
              $parent_webserial = get_post_meta($first_chapter->ID, '_parent_webserial_id', true);
              $parent_serial = get_post($parent_webserial);
              $parent_slug = sanitize_title_with_dashes($parent_serial->post_title);
              $first_chapter_url = home_url("/{$parent_slug}/" . get_post_field('post_name', $first_chapter->ID));
              echo esc_url($first_chapter_url);
            ?>">First Chapter</a>
          <?php endif; ?>
        </nav>

        <section id="table-of-contents" class="toc-section" style="display: none;">
  <ul class="chapter-list" style="width:120%;">
    <?php
    if ($chapters_query->have_posts()) :
        $arc_name = '';

        while ($chapters_query->have_posts()) : $chapters_query->the_post();
            $current_arc_name = get_post_meta(get_the_ID(), '_arc_name', true);

            if ($current_arc_name !== $arc_name) {
                if (!empty($arc_name)) {
                    echo '</ul>';
                }

                echo "<li class='arc-name'><strong>{$current_arc_name}</strong></li>";
                echo "<ul class='arc-chapters'>";
                $arc_name = $current_arc_name;
            }

            $parent_webserial = get_post_meta(get_the_ID(), '_parent_webserial_id', true);
            $parent_serial = get_post($parent_webserial);
            $parent_slug = sanitize_title_with_dashes($parent_serial->post_title);
            $chapter_url = home_url("/{$parent_slug}/" . get_post_field('post_name', get_the_ID()));

    ?>
        <li class="chapter-item">
          <a href="<?php echo esc_url($chapter_url); ?>"><?php the_title(); ?></a>
        </li>
    <?php
        endwhile;
        wp_reset_postdata();
        echo '</ul>';
    else:
        echo '<li>No chapters yet.</li>';
    endif;
    ?>
  </ul>
</section>

        <section class="webserial-synopsis">
          <?php the_content(); ?>
        </section>

        <footer class="comments-section" style="border-radius: 5px;">
          <style>a {color: #7851a9; text-decoration: none;} a:hover{color: #a67ff9; text-decoration: none;}</style>
          <?php
          if (comments_open() || get_comments_number()) {
            comments_template();
          }
          ?>
        </footer>
      </article>

  <?php
    endwhile;
  endif;
  ?>

</main>

<script>
  function toggleTOC() {
    var toc = document.getElementById('table-of-contents');
    if (toc.style.display === 'none') {
      toc.style.display = 'block';
    } else {
      toc.style.display = 'none';
    }
  }
</script>

<?php get_footer(); ?>
