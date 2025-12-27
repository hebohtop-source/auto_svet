<?php
/**
 * The template for displaying archive pages
 *
 * @package Autosvet
 * @since 1.0.0
 */

get_header();
?>

<div class="main-container">
    <div class="main-content" style="width: 100%;">
        <?php autosvet_breadcrumbs(); ?>
        
        <header class="page-header">
            <?php
            the_archive_title('<h1 class="page-title">', '</h1>');
            the_archive_description('<div class="archive-description">', '</div>');
            ?>
        </header>
        
        <?php if (have_posts()) : ?>
            <div class="products-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('product-card'); ?>>
                        <a href="<?php the_permalink(); ?>" class="product-image">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium', array('style' => 'width:100%;height:100%;object-fit:contain;padding:20px;')); ?>
                            <?php else : ?>
                                <div style="width:100%;height:100%;background:#F3F3FC;"></div>
                            <?php endif; ?>
                        </a>
                        <h3 class="product-name"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <div class="product-availability">В наличии</div>
                        <div class="product-price-container">
                            <div>
                                <span class="price-current">От 1 000 ₽</span>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="add-to-cart-btn">
                                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/icons/cart.svg" alt="В корзину" class="cart-custom-icon">
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
            
            <?php
            // Pagination
            the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => __('« Предыдущая', 'autosvet'),
                'next_text' => __('Следующая »', 'autosvet'),
            ));
            ?>
        <?php else : ?>
            <p><?php _e('Записи не найдены.', 'autosvet'); ?></p>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>


