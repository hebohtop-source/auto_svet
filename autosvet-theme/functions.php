<?php
/**
 * Functions and definitions
 *
 * @package Autosvet
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Setup theme features and supports
 */
function autosvet_setup() {
    // Add theme support for document title tag
    add_theme_support('title-tag');
    
    // Add theme support for post thumbnails
    add_theme_support('post-thumbnails');
    
    // Add theme support for HTML5 markup
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Add theme support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 48,
        'width'       => 48,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'autosvet'),
        'footer'  => __('Footer Menu', 'autosvet'),
    ));
    
    // Add theme support for automatic feed links
    add_theme_support('automatic-feed-links');
    
    // Set content width
    if (!isset($content_width)) {
        $content_width = 1200;
    }
    
    // Load theme textdomain
    load_theme_textdomain('autosvet', get_template_directory() . '/languages');
}
add_action('after_setup_theme', 'autosvet_setup');

/**
 * Enqueue scripts and styles
 */
function autosvet_scripts() {
    // Enqueue styles
    wp_enqueue_style('autosvet-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Enqueue Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700&display=swap', array(), null);
    
    // Enqueue Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
    
    // Enqueue main JavaScript
    wp_enqueue_script('autosvet-main', get_template_directory_uri() . '/js/main.js', array('jquery'), '1.0.0', true);
    
    // Localize script for AJAX
    wp_localize_script('autosvet-main', 'autosvetAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('autosvet-nonce'),
    ));
    
    // Enqueue comment reply script on single posts
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'autosvet_scripts');

/**
 * Register widget areas
 */
function autosvet_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'autosvet'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here to appear in your sidebar.', 'autosvet'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Widget Area', 'autosvet'),
        'id'            => 'footer-1',
        'description'   => __('Add widgets here to appear in your footer.', 'autosvet'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'autosvet_widgets_init');

/**
 * Get custom logo URL
 */
function autosvet_get_logo_url() {
    $custom_logo_id = get_theme_mod('custom_logo');
    if ($custom_logo_id) {
        return wp_get_attachment_image_url($custom_logo_id, 'full');
    }
    return get_template_directory_uri() . '/assets/images/logo.png';
}

/**
 * Get site phone
 */
function autosvet_get_phone() {
    return get_theme_mod('phone', '+7 (917)-591-10-18');
}

/**
 * Get site email
 */
function autosvet_get_email() {
    return get_theme_mod('email', 'sipserz33@gmail.com');
}

/**
 * Get site address
 */
function autosvet_get_address() {
    return get_theme_mod('address', 'г. Балашиха ул. Некрасова д 13 А');
}

/**
 * Get site working hours
 */
function autosvet_get_working_hours() {
    return get_theme_mod('working_hours', 'Пн - Пт: 9.00 - 18.00');
}

/**
 * Customize theme settings
 */
function autosvet_customize_register($wp_customize) {
    // Add Section for Contact Information
    $wp_customize->add_section('autosvet_contact', array(
        'title'    => __('Контактная информация', 'autosvet'),
        'priority' => 30,
    ));
    
    // Phone
    $wp_customize->add_setting('phone', array(
        'default'           => '+7 (917)-591-10-18',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('phone', array(
        'label'   => __('Телефон', 'autosvet'),
        'section' => 'autosvet_contact',
        'type'    => 'text',
    ));
    
    // Email
    $wp_customize->add_setting('email', array(
        'default'           => 'sipserz33@gmail.com',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('email', array(
        'label'   => __('Email', 'autosvet'),
        'section' => 'autosvet_contact',
        'type'    => 'email',
    ));
    
    // Address
    $wp_customize->add_setting('address', array(
        'default'           => 'г. Балашиха ул. Некрасова д 13 А',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('address', array(
        'label'   => __('Адрес', 'autosvet'),
        'section' => 'autosvet_contact',
        'type'    => 'text',
    ));
    
    // Working Hours
    $wp_customize->add_setting('working_hours', array(
        'default'           => 'Пн - Пт: 9.00 - 18.00',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('working_hours', array(
        'label'   => __('Режим работы', 'autosvet'),
        'section' => 'autosvet_contact',
        'type'    => 'text',
    ));
    
    // Map URL
    $wp_customize->add_setting('map_url', array(
        'default'           => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2249.980608557997!2d37.64065271587002!3d55.67023348053641!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x414ab3b3b3b3b3b3%3A0x414ab3b3b3b3b3b3!2z0YPQu9C40LLQvdC-0LLQutCw0LLRjCDQvNC-0L_RgdC-0LLRgdGC0LLQsCwgMjUsINCc0L7RgdGM0LLQvtCy0YHQutCw!5e0!3m2!1sru!2sru!4v1678888888888!5m2!1sru!2sru',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('map_url', array(
        'label'       => __('URL карты Google Maps (iframe)', 'autosvet'),
        'section'     => 'autosvet_contact',
        'type'        => 'url',
        'description' => __('Вставьте URL для iframe карты Google Maps', 'autosvet'),
    ));
    
    // Hero Subtitle
    $wp_customize->add_setting('hero_subtitle', array(
        'default'           => 'Большой ассортимент, низкие цены, наличие на складе, быстрая отгрузка.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('hero_subtitle', array(
        'label'   => __('Подзаголовок главной секции', 'autosvet'),
        'section' => 'autosvet_contact',
        'type'    => 'text',
    ));
    
    // Wholesale Text
    $wp_customize->add_setting('wholesale_text', array(
        'default'           => 'Мы предлагаем выгодные условия для оптовых клиентов: индивидуальные цены, скидки от объёма и быструю отгрузку по всей России. В наличии большой ассортимент светотехники и аксессуаров для грузовиков и спецтехники. Предоставляем гарантию, работаем по договору и обеспечиваем персональное сопровождение каждого заказа.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('wholesale_text', array(
        'label'   => __('Текст секции "Оптовикам"', 'autosvet'),
        'section' => 'autosvet_contact',
        'type'    => 'textarea',
    ));
    
    // About Text
    $wp_customize->add_setting('about_text', array(
        'default'           => '«АвтоСвет и Точка» — компания, специализирующаяся на продаже светотехники и автоаксессуаров для грузовиков, спецтехники и коммерческого транспорта. Мы предлагаем широкий ассортимент товаров в наличии: фонари, габариты, лампы, ковры, чехлы, ламбрекены, замки, диски и другие необходимые аксессуары. Мы ценим скорость и качество, поэтому обеспечиваем быструю отгрузку, честные цены, гарантию на товар и консультацию 24/7. Уже более 2000 клиентов по всей России выбирают нас за надёжность, удобство и внимательное отношение.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('about_text', array(
        'label'   => __('Текст секции "О компании"', 'autosvet'),
        'section' => 'autosvet_contact',
        'type'    => 'textarea',
    ));
}
add_action('customize_register', 'autosvet_customize_register');

/**
 * Handle contact form submission
 */
function autosvet_handle_contact_form() {
    check_ajax_referer('autosvet-nonce', 'nonce');
    
    $name    = sanitize_text_field($_POST['name']);
    $phone   = sanitize_text_field($_POST['phone']);
    $message = sanitize_textarea_field($_POST['message']);
    
    if (empty($name) || empty($phone)) {
        wp_send_json_error(array('message' => 'Пожалуйста, заполните все обязательные поля.'));
    }
    
    // Send email
    $to      = get_option('admin_email');
    $subject = 'Новая заявка с сайта ' . get_bloginfo('name');
    $body    = "Имя: $name\n";
    $body   .= "Телефон: $phone\n";
    if (!empty($message)) {
        $body .= "Комментарий: $message\n";
    }
    
    $headers = array('Content-Type: text/html; charset=UTF-8');
    
    $sent = wp_mail($to, $subject, nl2br($body), $headers);
    
    if ($sent) {
        wp_send_json_success(array('message' => 'Сообщение отправлено! Мы свяжемся с вами в ближайшее время.'));
    } else {
        wp_send_json_error(array('message' => 'Ошибка при отправке сообщения. Пожалуйста, попробуйте позже.'));
    }
}
add_action('wp_ajax_autosvet_contact_form', 'autosvet_handle_contact_form');
add_action('wp_ajax_nopriv_autosvet_contact_form', 'autosvet_handle_contact_form');

/**
 * Get cart count (placeholder - can be integrated with WooCommerce)
 */
function autosvet_get_cart_count() {
    if (function_exists('WC') && WC()->cart) {
        return WC()->cart->get_cart_contents_count();
    }
    return 0;
}

/**
 * Breadcrumbs
 */
function autosvet_breadcrumbs() {
    if (is_front_page()) {
        return;
    }
    
    echo '<div class="breadcrumb-nav">';
    echo '<span class="breadcrumb-item"><a href="' . esc_url(home_url('/')) . '">Главная</a></span>';
    
    if (is_category() || is_single()) {
        echo '<div class="breadcrumb-arrow"></div>';
        echo '<span class="breadcrumb-item active">';
        if (is_single()) {
            the_category(' / ');
        } else {
            single_cat_title();
        }
        echo '</span>';
    } elseif (is_page()) {
        echo '<div class="breadcrumb-arrow"></div>';
        echo '<span class="breadcrumb-item active">' . get_the_title() . '</span>';
    } elseif (is_search()) {
        echo '<div class="breadcrumb-arrow"></div>';
        echo '<span class="breadcrumb-item active">Результаты поиска</span>';
    }
    
    echo '</div>';
}

/**
 * Custom excerpt length
 */
function autosvet_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'autosvet_excerpt_length');

/**
 * Custom excerpt more
 */
function autosvet_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'autosvet_excerpt_more');

/**
 * Fallback menu if no menu is assigned
 */
function autosvet_fallback_menu() {
    echo '<ul class="nav-list">';
    echo '<li class="nav-item"><a href="' . esc_url(home_url('/')) . '" class="nav-link">Главная</a></li>';
    echo '<li class="nav-item"><a href="' . esc_url(home_url('/catalog')) . '" class="nav-link">Каталог</a></li>';
    echo '<li class="nav-item"><a href="' . esc_url(home_url('/#wholesale')) . '" class="nav-link">Оптовикам</a></li>';
    echo '<li class="nav-item"><a href="' . esc_url(home_url('/#about')) . '" class="nav-link">О компании</a></li>';
    echo '<li class="nav-item"><a href="' . esc_url(home_url('/#contacts')) . '" class="nav-link">Контакты</a></li>';
    echo '</ul>';
}

/**
 * Fallback footer menu if no menu is assigned
 */
function autosvet_footer_fallback_menu() {
    echo '<a href="' . esc_url(home_url('/')) . '" class="footer-nav-item">Главная</a>';
    echo '<a href="' . esc_url(home_url('/catalog')) . '" class="footer-nav-item">Каталог</a>';
    echo '<a href="' . esc_url(home_url('/#wholesale')) . '" class="footer-nav-item">Оптовикам</a>';
    echo '<a href="' . esc_url(home_url('/#about')) . '" class="footer-nav-item">О компании</a>';
    echo '<a href="' . esc_url(home_url('/#contacts')) . '" class="footer-nav-item">Контакты</a>';
}

