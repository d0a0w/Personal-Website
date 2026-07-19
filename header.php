<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head() ?>
</head>
<body>
    <header id="header">
        <div id="logo" class="logo">
            <h1 class="site-title"><?php bloginfo('name'); ?></h1>
        </div>
        <div class="menu-container">
            <?php wp_nav_menu(array(
                'theme_location' => 'main_menu',
                'container' => 'nav',
                'items_wrap' => '<ul class="head">%3$s</ul>',
                'container_class' => 'main-navigation',
                'menu_class' => 'menu',
                'depth' => 2,
                'fallback_cb' => false,    
            ));
            ?>
        </div>
    </header>