<?php
/**
 * The template for displaying all pages
 *
 * @package Autosvet
 * @since 1.0.0
 */

get_header();
?>

<div class="main-container">
    <div class="main-content" style="width: 100%;">
        <?php autosvet_breadcrumbs(); ?>
        
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                </header>
                
                <div class="entry-content">
                    <?php
                    the_content();
                    
                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . esc_html__('Страницы:', 'autosvet'),
                        'after'  => '</div>',
                    ));
                    ?>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</div>

<?php get_footer(); ?>


