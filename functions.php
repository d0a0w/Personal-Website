<?php

function load_menu() {
    register_nav_menus(array(
        'main_menu' => __('Main Menu', 'daw'),
    ));
}

add_action('after_setup_theme', 'load_menu');

function load_title() {
    add_theme_support('title-tag');
}

add_action('after_setup_theme', 'load_title');

function load_theme() {
    wp_enqueue_style('theme-style', get_stylesheet_uri());
}

add_action('wp_enqueue_scripts', 'load_theme');

function custom_chapter_title($title) {
    if (is_singular('webserial_chapter')) {
        global $post;
        $parent_webserial = get_post_meta($post->ID, '_parent_webserial_id', true);
        $webserial = get_post($parent_webserial);
        if ($webserial) {
            $title = get_the_title($post) . ' - ' . get_the_title($webserial);
        } else {
            $title = get_the_title($post) . ' - ' . get_bloginfo('name');
        }
    }
    
    return $title;
}
add_filter('pre_get_document_title', 'custom_chapter_title');


function photo_post_type() {
    register_post_type('photo',
        array(
            'labels' => array(
                'name' => 'Photos',
                'singular_name' => 'Photo',
            ),
            'public' => true,
            'has_archive' => true,
            'supports' => array('title', 'editor', 'comments'),
        )
    );
}
add_action('init', 'photo_post_type');


function webserial_post_type() {
    register_post_type('webserial',
        array(
            'labels' => array(
                'name' => __('Web Serials'),
                'singular_name' => __('Web Serial'),
                'add_new_item' => __('Add New Web Serial'),
                'edit_item' => __('Edit Web Serial'),
                'new_item' => __('New Web Serial'),
                'view_item' => __('View Web Serial'),
                'search_items' => __('Search Web Serials'),
                'not_found' => __('No web serials found'),
                'not_found_in_trash' => __('No web serials found in Trash')
            ),
            'public' => true,
            'has_archive' => true,
            'supports' => array('title', 'editor', 'comments', 'excerpt', 'custom-fields'),
            'menu_position' => 5,
            'menu_icon' => 'dashicons-book',
            'show_in_rest' => true
        )
    );
}
add_action('init', 'webserial_post_type');

function webserial_chapter_post_type() {
    register_post_type('webserial_chapter',
        array(
            'labels' => array(
                'name' => __('Chapters'),
                'singular_name' => __('Chapter'),
                'add_new_item' => __('Add New Chapter'),
                'edit_item' => __('Edit Chapter'),
                'new_item' => __('New Chapter'),
                'view_item' => __('View Chapter'),
                'search_items' => __('Search Chapters'),
                'not_found' => __('No chapters found'),
                'not_found_in_trash' => __('No chapters found in Trash')
            ),
            'public' => true,
            'has_archive' => false,
            'supports' => array('title', 'editor', 'excerpt', 'comments', 'custom-fields'),
            'menu_position' => 6,
            'menu_icon' => 'dashicons-media-document',
            'show_in_rest' => true,
            'rewrite' => false,
        )
    );
}
add_action('init', 'webserial_chapter_post_type');


function add_custom_meta_boxes() {
    add_meta_box(
        'photo_urls',
        'Photo URLs',
        'photo_meta_box_markup',
        'photo',
        'normal',
        'high'
    );

    add_meta_box(
        'webserial_status',
        'Serial Status',
        'render_webserial_status_box',
        'webserial',
        'side',
        'high'
    );

    add_meta_box(
        'parent_webserial',
        'Parent Web Serial',
        'render_parent_webserial_meta_box',
        'webserial_chapter',
        'side',
        'default'
    );

    add_meta_box(
        'arc_name_meta_box',
        'Arc Name',
        'render_arc_name_meta_box',
        'webserial_chapter',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'add_custom_meta_boxes');

function photo_meta_box_markup($post) {
    $full_url = get_post_meta($post->ID, 'photo_full_url', true);
    $thumb_url = get_post_meta($post->ID, 'photo_thumb_url', true);
    ?>
    <label for="photo_full_url">Full Image URL:</label><br/>
    <input type="text" name="photo_full_url" value="<?php echo esc_attr($full_url); ?>" size="80"/><br/><br/>
    <label for="photo_thumb_url">Thumbnail URL:</label><br/>
    <input type="text" name="photo_thumb_url" value="<?php echo esc_attr($thumb_url); ?>" size="80"/>
    <?php
}

function render_webserial_status_box($post) {
    $status = get_post_meta($post->ID, '_webserial_status', true);
    $custom_label = get_post_meta($post->ID, '_webserial_custom_label', true);
    $show_status = get_post_meta($post->ID, '_webserial_show_status', true);
    if ($show_status === '') {
        $show_status = '1';
    }
    ?>
    <div style="margin-bottom: 15px;">
        <label for="webserial_custom_label" style="display: block; margin-bottom: 5px; font-weight: bold;">Custom Label:</label>
        <input type="text" name="webserial_custom_label" id="webserial_custom_label" value="<?php echo esc_attr($custom_label); ?>" style="width: 100%;" placeholder="e.g., Poetry Collection, Novel, etc."/>
        <small style="color: #666;">Leave blank to use "Webserial"</small>
    </div>
    <div style="margin-bottom: 15px;">
        <label for="webserial_show_status" style="display: flex; align-items: center; cursor: pointer;">
            <input type="checkbox" name="webserial_show_status" id="webserial_show_status" value="1" <?php checked($show_status, '1'); ?>>
            <span style="margin-left: 8px;">Show Status</span>
        </label>
        <small style="color: #666; display: block; margin-top: 5px;">Toggle to display/hide status label</small>
    </div>
    <div>
        <label for="webserial_status">Select status:</label>
        <select name="webserial_status" id="webserial_status">
            <option value="ongoing" <?php selected($status, 'ongoing'); ?>>Ongoing</option>
            <option value="hiatus" <?php selected($status, 'hiatus'); ?>>Hiatus</option>
            <option value="complete" <?php selected($status, 'complete'); ?>>Complete</option>
        </select>
    </div>
    <?php
}

function render_parent_webserial_meta_box($post) {
    $selected_serial = get_post_meta($post->ID, '_parent_webserial_id', true);
    $webserials = get_posts(array(
        'post_type' => 'webserial',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
    ));
    ?>
    <label for="parent_webserial">Select the parent web serial:</label>
    <select name="parent_webserial" id="parent_webserial" style="width: 100%;">
        <option value="">— Select a web serial —</option>
        <?php foreach ($webserials as $serial): ?>
            <option value="<?php echo esc_attr($serial->ID); ?>" <?php selected($selected_serial, $serial->ID); ?>>
                <?php echo esc_html($serial->post_title); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php
}

function save_photo_meta_box($post_id, $post, $update) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    if (isset($_POST['photo_full_url'])) {
        update_post_meta($post_id, 'photo_full_url', sanitize_text_field($_POST['photo_full_url']));
    }
    if (isset($_POST['photo_thumb_url'])) {
        update_post_meta($post_id, 'photo_thumb_url', sanitize_text_field($_POST['photo_thumb_url']));
    }
}
add_action('save_post', 'save_photo_meta_box', 10, 3);

function save_webserial_status_meta($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['webserial_status'])) {
        update_post_meta($post_id, '_webserial_status', sanitize_text_field($_POST['webserial_status']));
    }

    if (isset($_POST['webserial_custom_label']) && !empty($_POST['webserial_custom_label'])) {
        update_post_meta($post_id, '_webserial_custom_label', sanitize_text_field($_POST['webserial_custom_label']));
    } else {
        delete_post_meta($post_id, '_webserial_custom_label');
    }

    if (isset($_POST['webserial_show_status'])) {
        update_post_meta($post_id, '_webserial_show_status', '1');
    } else {
        update_post_meta($post_id, '_webserial_show_status', '0');
    }
}
add_action('save_post', 'save_webserial_status_meta');

function save_parent_webserial_meta($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['parent_webserial'])) {
        $parent_id = intval($_POST['parent_webserial']);
        update_post_meta($post_id, '_parent_webserial_id', $parent_id);
    }
}
add_action('save_post', 'save_parent_webserial_meta');

function get_webserial_date_range($webserial_id) {
    $chapters = get_posts([
        'post_type' => 'webserial_chapter',
        'posts_per_page' => -1,
        'meta_key' => '_parent_webserial_id',
        'meta_value' => $webserial_id,
        'orderby' => 'date',
        'order' => 'ASC',
        'fields' => 'ids',
    ]);

    if (empty($chapters)) {
        return get_the_date('F j, Y', $webserial_id);
    }

    $first_id = $chapters[0];
    $last_id  = $chapters[count($chapters) - 1];

    $start_date = get_the_date('F j, Y', $first_id);
    $end_date   = get_the_date('F j, Y', $last_id);

    if ($start_date === $end_date) {
        return $start_date;
    }

    return $start_date . ' – ' . $end_date;
}

function custom_chapter_rewrite_rules($rules) {
    $new_rules = array();

    $webserials = get_posts(array(
        'post_type' => 'webserial',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
    ));

    foreach ($webserials as $webserial) {
        $parent_slug = sanitize_title_with_dashes($webserial->post_title);

        $new_rules["{$parent_slug}/([^/]+)/?$"] = 'index.php?post_type=webserial_chapter&name=$matches[1]';
    }

    return $new_rules + $rules;
}
add_filter('rewrite_rules_array', 'custom_chapter_rewrite_rules');

function render_arc_name_meta_box($post) {
    $arc_name = get_post_meta($post->ID, '_arc_name', true);
    ?>
    <label for="arc_name">Arc Name (Optional):</label><br/>
    <input type="text" name="arc_name" value="<?php echo esc_attr($arc_name); ?>" style="width: 100%;"/>
    <?php
}

function save_arc_name_meta($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    
    if (isset($_POST['arc_name'])) {
        update_post_meta($post_id, '_arc_name', sanitize_text_field($_POST['arc_name']));
    }
}
add_action('save_post', 'save_arc_name_meta');

function load_more_blog_posts() {
    $paged = $_GET['page'] ?? 1;
    $query = new WP_Query([
      'post_type' => 'post',
      'posts_per_page' => 5,
      'paged' => $paged
    ]);
  
    if ($query->have_posts()) {
      while ($query->have_posts()) {
        $query->the_post();
        get_template_part('template-parts/content', get_post_format());
      }
    }
    wp_die();
  }
  add_action('wp_ajax_load_more_blog_posts', 'load_more_blog_posts');
  add_action('wp_ajax_nopriv_load_more_blog_posts', 'load_more_blog_posts');
  

function enqueue_photo_gallery_scripts() {
    if ( is_page('photography') ) {
        wp_enqueue_script(
            'photo-gallery-js',
            get_template_directory_uri() . '/photo-gallery.js',
            array(),
            null,
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'enqueue_photo_gallery_scripts');

function enqueue_reader_mode_script() {
    if ( is_single() || in_category('writing') ) {
        wp_enqueue_script(
            'reader-mode-toggle',
            get_template_directory_uri() . '/lightmode.js',
            array(),
            null,
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'enqueue_reader_mode_script');