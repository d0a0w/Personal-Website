<?php
get_header();

while (have_posts()) :
    the_post();
?>

<main class="about-page">

    <header class="page-header">
        <h1><?php the_title(); ?></h1>
    </header>

    <section class="about-layout">

        <div class="about-image">
            <?php the_post_thumbnail('large'); ?>
        </div>

        <div class="about-text">
            <?php the_content(); ?>
        </div>

    </section>

<section class="contact-links">

    <a href="#" onclick="window.open('mailto:contact@dmitriwurst3@gmail.com'); return false;" class="contact-link">
        <img src="<?php echo get_template_directory_uri(); ?>/icons/mail.png" alt="Email">
    </a>

    <a href="https://instagram.com/dmitri.a.wurst" class="contact-link" target="_blank" rel="noopener">
        <img src="<?php echo get_template_directory_uri(); ?>/icons/instagram.png" alt="Instagram">
    </a>

    <a href="https://www.linkedin.com/in/dmitri-wurst/" class="contact-link" target="_blank" rel="noopener">
        <img src="<?php echo get_template_directory_uri(); ?>/icons/linkedin.png" alt="LinkedIn">
    </a>

</section>

</main>

<?php
endwhile;

get_footer();