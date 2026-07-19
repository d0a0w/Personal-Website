<?php get_header() ?>
    <h1 style="align-self: center; font-weight: 400; text-align: center; margin: 0; padding: 0;">Dmitri Wurst's Official Website</h1>
    <div class="home-content">
    <div class="home-option photography">
        <a href="<?php echo site_url('/photography'); ?>">
            <div class="image-box">
                <img src="https://i.imgur.com/oziwaIG.jpeg" alt="Photography" class="home-image">
                <div class="overlay-text">Photography</div>
            </div>
        </a>
    </div>
    <div class="home-option writing">
        <a href="<?php echo site_url('/writing'); ?>">
            <div class="image-box">
                <img src="https://i.imgur.com/BXDNRhR.jpeg" alt="Writing" class="home-image">
                <div class="overlay-text">Writing</div>
            </div>
        </a>
    </div>

    <div class="home-option recent">
    <div class="recent-grid">
    <h2>Recent Posts</h2>
    <?php 
    $all_query = new WP_Query(array(
    	'posts_per_page' => 10,
        'post_type' => array('post', 'photo', 'webserial_chapter'),
        'orderby' => 'date',
        'order' => 'DESC'
	));
    $posts_to_display = array();
    $has_writing = false;
    $has_photo = false;
    if ($all_query->have_posts()) {
		while ($all_query->have_posts()) : $all_query->the_post();
        	$post_obj = get_post();
            $post_type = get_post_type();
            $categories = get_the_category();
            $category_names = array();
            foreach ($categories as $category) {
            	$category_names[] = $category->name;
            }
            if ($post_type === 'post') {
            	$type = !empty($category_names) ? implode(', ', $category_names) : 'Writing';
            } elseif ($post_type === 'webserial_chapter') {
                $parent_id = get_post_meta($post_obj->ID, '_parent_webserial_id', true);
            	if ($parent_id) {
                	$parent_title = get_the_title($parent_id);
                    $custom_label = get_post_meta($parent_id, '_webserial_custom_label', true);
                    $category = !empty($custom_label) ? $custom_label : 'Webserial';
                    $arc_name = get_post_meta($post_obj->ID, '_arc_name', true);
                    if (!empty($arc_name)) {
                    	$type = $parent_title . ', ' . $arc_name . ' — ' . $category;
                    } else {
                        $type = $parent_title . ' — ' . $category;
                    }
                } else {
                    $type = 'Webserial';
                 }
              } elseif ($post_type === 'photo') {
                $type = 'Photo';
              } else {
                $type = ucfirst($post_type);
              }
              if (!$has_writing && ($post_type === 'post' || $post_type === 'webserial_chapter')) {
              	$posts_to_display[] = array('post' => $post_obj, 'type' => $type);
                $has_writing = true;
                continue;
              }
              if (!$has_photo && $post_type === 'photo') {
              	$posts_to_display[] = array('post' => $post_obj, 'type' => $type);
                $has_photo = true;
                continue;
              }
              if (count($posts_to_display) < 3) {
              	$remaining_slots = 3 - count($posts_to_display);
                if (
                	($remaining_slots == 1 && (!$has_writing || !$has_photo))
                ) {
                	continue;
                }
                $posts_to_display[] = array('post' => $post_obj, 'type' => $type);
              }
              if (count($posts_to_display) >= 3 && $has_writing && $has_photo) break;
        endwhile;
        wp_reset_postdata();
    }

    foreach ($posts_to_display as $item) :
    	$post = $item['post'];
        $type = $item['type'];
        setup_postdata($post);
    ?>
    <a href="<?php the_permalink(); ?>" class="recent-row">
    	<div class="recent-main">
        	<span class="recent-title"><?php the_title(); ?></span>
        </div>
        <div class="post-meta">
        	<span class="post-date"><?php echo get_the_date(); ?></span>
            <span class="post-category"><?php echo esc_html($type); ?></span>
        </div>

    </a>
    <?php
    endforeach;
            
    wp_reset_postdata();
	?>
    </div>
    </div>
</div>
<?php get_footer() ?>