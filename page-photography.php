<?php get_header(); ?>

<?php the_content(); ?></div>
<?php
$args = array(
    'post_type' => 'photo',
    'posts_per_page' => -1,
);

$photos = new WP_Query($args);

if ($photos->have_posts()) : ?>
<div class="custom-photo-gallery">
    <?php while ($photos->have_posts()) : $photos->the_post();
        $thumb_url = get_post_meta(get_the_ID(), 'photo_thumb_url', true);
        $full_url = get_post_meta(get_the_ID(), 'photo_full_url', true);
        $title = get_the_title();
        $caption = get_the_content();
		$permalink = get_permalink();
    ?>
    <div class="photo-thumbnail" 
     data-full-url="<?php echo esc_url($full_url); ?>" 
     data-title="<?php echo esc_attr($title); ?>" 
     data-caption="<?php echo esc_attr($caption); ?>"
	 data-permalink="<?php echo esc_url($permalink); ?>">
    <img src="<?php echo esc_url($thumb_url); ?>" 
         alt="<?php echo esc_attr($title); ?>" 
         title="<?php echo esc_attr($title); ?>">
    </div>
    <?php endwhile; ?>
</div>

<div id="photo-lightbox" class="hidden">
    <img id="lightbox-img" src="" alt="">
    <div id="lightbox-caption"></div>
	<a id="lightbox-comment" class="lightbox-comment-button" href="#">💬</a>
    <button id="lightbox-prev" class="lightbox-arrow">&larr;</button>
    <button id="lightbox-next" class="lightbox-arrow">&rarr;</button>
</div>


<?php endif; wp_reset_postdata(); ?>

<?php get_footer() ?>