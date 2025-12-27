<?php
/**
 * The template for displaying all single posts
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
                    <div class="entry-meta">
                        <span class="posted-on"><?php echo get_the_date(); ?></span>
                        <span class="byline"><?php _e('Автор:', 'autosvet'); ?> <?php the_author(); ?></span>
                    </div>
                </header>
                
                <?php if (has_post_thumbnail()) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>
                
                <div class="entry-content">
                    <?php
                    the_content();
                    
                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . esc_html__('Страницы:', 'autosvet'),
                        'after'  => '</div>',
                    ));
                    ?>
                </div>
                
                <footer class="entry-footer">
                    <div class="post-categories">
                        <?php the_category(', '); ?>
                    </div>
                    <?php the_tags('<div class="post-tags">' . __('Теги:', 'autosvet') . ' ', ', ', '</div>'); ?>
                </footer>
            </article>
            
            <?php
            // Navigation between posts
            the_post_navigation(array(
                'prev_text' => '<span class="nav-subtitle">' . esc_html__('Предыдущая запись:', 'autosvet') . '</span> <span class="nav-title">%title</span>',
                'next_text' => '<span class="nav-subtitle">' . esc_html__('Следующая запись:', 'autosvet') . '</span> <span class="nav-title">%title</span>',
            ));
            
            // Comments
            if (comments_open() || get_comments_number()) {
                comments_template();
            }
            ?>
        <?php endwhile; ?>
    </div>
</div>

<?php get_footer(); ?>


