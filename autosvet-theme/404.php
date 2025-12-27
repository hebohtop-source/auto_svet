<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Autosvet
 * @since 1.0.0
 */

get_header();
?>

<div class="main-container">
    <div class="main-content" style="width: 100%; text-align: center; padding: 60px 20px;">
        <header class="page-header">
            <h1 class="page-title"><?php _e('Ошибка 404', 'autosvet'); ?></h1>
            <p><?php _e('Страница не найдена.', 'autosvet'); ?></p>
        </header>
        
        <div style="margin-top: 40px;">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-primary">
                <span class="btn-primary-text"><?php _e('Вернуться на главную', 'autosvet'); ?></span>
            </a>
        </div>
    </div>
</div>

<?php get_footer(); ?>


