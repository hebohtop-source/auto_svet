<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="main-header">
    <div class="header-container">
        <!-- Левый блок - логотип -->
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <img src="<?php echo esc_url(autosvet_get_logo_url()); ?>" alt="<?php bloginfo('name'); ?>" class="logo-img">
            <?php endif; ?>
            <div class="logo-text">
                <span class="logo-name"><?php bloginfo('name'); ?></span>
            </div>
        </a>
        
        <!-- Центральный блок - навигация -->
        <nav class="main-nav" id="main-nav">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_id'        => 'primary-menu',
                'container'      => false,
                'menu_class'     => 'nav-list',
                'fallback_cb'    => 'autosvet_fallback_menu',
                'link_before'    => '',
                'link_after'     => '',
                'items_wrap'     => '<ul class="nav-list">%3$s</ul>',
            ));
            ?>
        </nav>
        
        <!-- Правый блок - действия -->
        <div class="header-actions">
            <!-- Поиск -->
            <div class="search-container">
                <i class="fas fa-search search-icon"></i>
                <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                    <input type="search" class="search-input" placeholder="<?php esc_attr_e('Поиск товаров...', 'autosvet'); ?>" value="<?php echo get_search_query(); ?>" name="s" />
                </form>
            </div>
            
            <!-- Корзина -->
            <a href="<?php echo function_exists('wc_get_cart_url') ? esc_url(wc_get_cart_url()) : '#'; ?>" class="cart-btn">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/icons/cart.svg" alt="Корзина" class="cart-custom-icon">
                <span class="cart-count" id="cart-count"><?php echo absint(autosvet_get_cart_count()); ?></span>
            </a>
            
            <!-- Меню для мобильных -->
            <button class="menu-toggle" aria-label="Меню" id="menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</header>

<div class="nav-overlay" id="nav-overlay"></div>

