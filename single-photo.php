<?php get_header(); ?>

<main id="main" class="photo-single-container">
    <?php
    if (have_posts()) :
        while (have_posts()) : the_post();
            $full_url = get_post_meta(get_the_ID(), 'photo_full_url', true);
            $thumb_url = get_post_meta(get_the_ID(), 'photo_thumb_url', true);
            ?>
            
            <article class="photo-single">
                <h1 class="photo-title"><?php the_title(); ?></h1>

                <?php if ($thumb_url && $full_url): ?>
                    <div class="photo-full-wrapper">
                        <img
                            src="<?php echo esc_url($thumb_url); ?>"
                            data-full-src="<?php echo esc_url($full_url); ?>"
                            alt="<?php the_title_attribute(); ?>"
                            class="photo-full placeholder"
                        />
                    </div>
                <?php endif; ?>

                <div class="photo-caption">
                    <?php the_content(); ?>
                </div>

                <div class="photo-back-link">
                    <a href="<?php echo site_url('/photography'); ?>">&larr; Back to Gallery</a>
                </div>
            </article>

            <script>
                document.addEventListener("DOMContentLoaded", () => {
                    const img = document.querySelector(".photo-full");
                    const fullSrc = img.getAttribute("data-full-src");

                    const highResImg = new Image();
                    highResImg.src = fullSrc;
                    highResImg.onload = () => {
                        img.src = fullSrc;
                        img.classList.remove('placeholder');
                    };
                });
            </script>

            <?php
        endwhile;
    endif;
    ?>
</main>
    <footer class="writing-post-container">
      <?php
        if (comments_open() || get_comments_number()) :
          comments_template();
        endif;
      ?>
    </footer>
<?php get_footer(); ?>
