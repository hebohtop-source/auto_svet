<?php
/**
 * The main template file
 *
 * @package Autosvet
 * @since 1.0.0
 */

get_header();
?>

<div class="main-container">
    
    <!-- ЛЕВЫЙ САЙДБАР -->
    <div class="sidebar">
        <?php
        // Get categories for sidebar
        $categories = get_categories(array(
            'orderby' => 'name',
            'order'   => 'ASC',
            'hide_empty' => false,
        ));
        
        if (!empty($categories)) {
            foreach ($categories as $category) {
                $category_link = get_category_link($category->term_id);
                ?>
                <div class="sidebar-item" data-category-id="<?php echo esc_attr($category->term_id); ?>">
                    <a href="<?php echo esc_url($category_link); ?>" class="category-content">
                        <span class="category-text"><?php echo esc_html($category->name); ?></span>
                        <?php
                        // Get category icon if exists
                        $icon_url = get_template_directory_uri() . '/assets/images/icons/default.svg';
                        if (file_exists(get_template_directory() . '/assets/images/icons/' . $category->slug . '.svg')) {
                            $icon_url = get_template_directory_uri() . '/assets/images/icons/' . $category->slug . '.svg';
                        }
                        ?>
                        <div class="category-icon">
                            <img src="<?php echo esc_url($icon_url); ?>" alt="<?php echo esc_attr($category->name); ?>" class="custom-icon">
                        </div>
                    </a>
                    <div class="chevron-right"></div>
                </div>
                <?php
            }
        }
        ?>
    </div>
    
    <!-- ПРАВЫЙ КОНТЕНТ -->
    <div class="main-content">
        
        <?php if (is_front_page()) : ?>
            
            <!-- HERO СЕКЦИЯ -->
            <section class="hero-section">
                        <h1 class="hero-title"><?php bloginfo('name'); ?></h1>
                <p class="hero-subtitle"><?php echo get_theme_mod('hero_subtitle', get_bloginfo('description')); ?></p>
                
                <div class="hero-buttons">
                    <a href="<?php echo esc_url(home_url('/catalog')); ?>" class="btn-primary">
                        <span class="btn-primary-text">Каталог продукции</span>
                    </a>
                    <a href="#contacts" class="btn-secondary" onclick="scrollToSection('#contacts'); return false;">
                        <span class="btn-secondary-text">Получить консультацию</span>
                    </a>
                </div>
                
                <div class="slider-indicators">
                    <div class="slider-line"></div>
                    <div class="slider-dot active"></div>
                    <div class="slider-dot"></div>
                    <div class="slider-dot"></div>
                    <div class="slider-dot"></div>
                    <div class="slider-dot"></div>
                </div>
            </section>
            
            <!-- СЕКЦИЯ КАТЕГОРИЙ -->
            <section class="categories-section">
                <div class="section-header">
                    <div class="section-icon"></div>
                    <h2 class="section-title categories-title">Категории</h2>
                </div>
                
                <div class="categories-grid" id="categories-grid">
                    <?php
                    // Get featured categories
                    $featured_categories = get_categories(array(
                        'orderby' => 'name',
                        'order'   => 'ASC',
                        'number'  => 4,
                        'hide_empty' => false,
                    ));
                    
                    foreach ($featured_categories as $category) {
                        $category_link = get_category_link($category->term_id);
                        $thumbnail_id = get_term_meta($category->term_id, 'thumbnail_id', true);
                        $image_url = $thumbnail_id ? wp_get_attachment_image_url($thumbnail_id, 'medium') : get_template_directory_uri() . '/assets/images/categories/default.png';
                        ?>
                        <a href="<?php echo esc_url($category_link); ?>" class="category-card">
                            <h3 class="category-card-title"><?php echo esc_html($category->name); ?></h3>
                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($category->name); ?>">
                        </a>
                        <?php
                    }
                    ?>
                </div>
            </section>
            
            <!-- СЕКЦИЯ ПОПУЛЯРНЫХ ТОВАРОВ -->
            <section class="products-section">
                <div class="section-header">
                    <div class="section-icon"></div>
                    <h2 class="section-title products-title">Популярные товары</h2>
                </div>
                
                <div class="products-grid" id="popular-products">
                    <?php
                    // Get recent posts/products
                    $popular_posts = new WP_Query(array(
                        'post_type'      => 'post',
                        'posts_per_page' => 8,
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    ));
                    
                    if ($popular_posts->have_posts()) {
                        while ($popular_posts->have_posts()) {
                            $popular_posts->the_post();
                            ?>
                            <article class="product-card">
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
                            <?php
                        }
                        wp_reset_postdata();
                    }
                    ?>
                </div>
            </section>
            
            <!-- СЕКЦИЯ ДЛЯ ОПТОВИКОВ -->
            <section class="wholesale-section" id="wholesale">
                <div class="section-header">
                    <div class="section-icon"></div>
                    <h2 class="section-title wholesale-title">Оптовикам</h2>
                </div>
                
                <p class="wholesale-description">
                    <?php echo get_theme_mod('wholesale_text', 'Мы предлагаем выгодные условия для оптовых клиентов: индивидуальные цены, скидки от объёма и быструю отгрузку по всей России. В наличии большой ассортимент светотехники и аксессуаров для грузовиков и спецтехники. Предоставляем гарантию, работаем по договору и обеспечиваем персональное сопровождение каждого заказа.'); ?>
                </p>
                
                <div class="advantages-section">
                    <h3 class="advantages-title">Преимущества</h3>
                    
                    <div class="advantages-grid">
                        <div class="advantage-card">
                            <div class="advantage-icon">
                                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/advantages/discount.svg" alt="Скидки" class="advantage-custom-icon">
                            </div>
                            <p class="advantage-text">Скидки от 20 000 ₽</p>
                        </div>
                        
                        <div class="advantage-card">
                            <div class="advantage-icon">
                                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/advantages/shipping.svg" alt="Быстрая отгрузка" class="advantage-custom-icon">
                            </div>
                            <p class="advantage-text">Быстрая отгрузка</p>
                        </div>
                        
                        <div class="advantage-card">
                            <div class="advantage-icon">
                                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/advantages/guarantee.svg" alt="Гарантия и возврат" class="advantage-custom-icon">
                            </div>
                            <p class="advantage-text">Гарантия и возврат</p>
                        </div>
                        
                        <div class="advantage-card">
                            <div class="advantage-icon">
                                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/advantages/support.svg" alt="24/7 поддержка" class="advantage-custom-icon">
                            </div>
                            <p class="advantage-text">24/7 поддержка</p>
                        </div>
                    </div>
                </div>
                
                <a href="#contacts" class="btn-primary" onclick="scrollToSection('#contacts'); return false;">
                    <span class="btn-primary-text">Оставьте заявку</span>
                </a>
            </section>
            
            <!-- СЕКЦИЯ О КОМПАНИИ -->
            <section class="about-section" id="about">
                <div class="about-content">
                    <div class="section-header">
                        <div class="section-icon"></div>
                        <h2 class="section-title about-title">О компании</h2>
                    </div>
                    
                    <p class="about-text">
                        <?php echo get_theme_mod('about_text', '«АвтоСвет и Точка» — компания, специализирующаяся на продаже светотехники и автоаксессуаров для грузовиков, спецтехники и коммерческого транспорта. Мы предлагаем широкий ассортимент товаров в наличии: фонари, габариты, лампы, ковры, чехлы, ламбрекены, замки, диски и другие необходимые аксессуары. Мы ценим скорость и качество, поэтому обеспечиваем быструю отгрузку, честные цены, гарантию на товар и консультацию 24/7. Уже более 2000 клиентов по всей России выбирают нас за надёжность, удобство и внимательное отношение.'); ?>
                    </p>
                </div>
                
                <div class="about-image"></div>
            </section>
            
            <!-- КОНТАКТНАЯ ФОРМА -->
            <section class="contact-form-section">
                <div class="contact-form-content">
                    <div class="section-header">
                        <div class="section-icon"></div>
                        <h2 class="contact-form-title">Есть вопросы?</h2>
                    </div>
                    
                    <div class="contact-form-fields">
                        <p class="contact-form-subtitle">Оставьте заявку — мы ответим в течение 15 минут</p>
                        
                        <form id="main-contact-form">
                            <div class="form-row">
                                <input type="text" class="form-input" name="name" placeholder="Имя" required>
                                <input type="tel" class="form-input" name="phone" placeholder="Телефон" required>
                            </div>
                            
                            <input type="text" class="form-input form-input-wide" name="message" placeholder="Комментарий">
                            
                            <div class="form-submit">
                                <button type="submit" class="submit-btn">
                                    <span class="submit-btn-text">Отправить</span>
                                </button>
                                <p class="privacy-text">Отправляя данные через форму, вы соглашаетесь с политикой обработки персональных данных</p>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
            
            <!-- КОНТАКТЫ С КАРТОЙ -->
            <section class="contacts-section" id="contacts">
                <div class="contacts-info">
                    <div class="section-header">
                        <div class="section-icon"></div>
                        <h2 class="section-title contacts-title">Контакты</h2>
                    </div>
                    
                    <div class="contact-details">
                        <div class="contact-item">
                            <div class="contact-icon">
                                <div class="icon-wrapper icon-address"></div>
                                <span class="icon-label">Адрес:</span>
                            </div>
                            <span class="contact-value"><?php echo esc_html(autosvet_get_address()); ?></span>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <div class="icon-wrapper icon-phone"></div>
                                <span class="icon-label">Телефон:</span>
                            </div>
                            <span class="contact-value"><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', autosvet_get_phone())); ?>"><?php echo esc_html(autosvet_get_phone()); ?></a></span>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <div class="icon-wrapper icon-email"></div>
                                <span class="icon-label">Почта:</span>
                            </div>
                            <span class="contact-value"><a href="mailto:<?php echo esc_attr(autosvet_get_email()); ?>"><?php echo esc_html(autosvet_get_email()); ?></a></span>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <div class="icon-wrapper icon-clock"></div>
                                <span class="icon-label">Режим работы:</span>
                            </div>
                            <span class="contact-value"><?php echo esc_html(autosvet_get_working_hours()); ?></span>
                        </div>
                    </div>
                    
                    <div class="social-icons">
                        <a href="https://wa.me/79175911018" target="_blank" class="social-icon whatsapp-icon">
                            <div class="whatsapp-bg"></div>
                            <div class="whatsapp-symbol"></div>
                        </a>
                        <a href="https://t.me/autosvet_tochka" target="_blank" class="social-icon telegram-icon">
                            <div class="telegram-bg"></div>
                            <div class="telegram-symbol"></div>
                        </a>
                    </div>
                </div>
                
                <div class="contact-map">
                    <div class="map-container">
                        <?php
                        $map_url = get_theme_mod('map_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2249.980608557997!2d37.64065271587002!3d55.67023348053641!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x414ab3b3b3b3b3b3%3A0x414ab3b3b3b3b3b3!2z0YPQu9C40LLQvdC-0LLQutCw0LLRjCDQvNC-0L_RgdC-0LLRgdGC0LLQsCwgMjUsINCc0L7RgdGM0LLQvtCy0YHQutCw!5e0!3m2!1sru!2sru!4v1678888888888!5m2!1sru!2sru');
                        ?>
                        <iframe 
                            src="<?php echo esc_url($map_url); ?>" 
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Карта как добраться до <?php bloginfo('name'); ?>">
                        </iframe>
                    </div>
                    <div class="map-info">
                        <h3 class="map-title">Как добраться</h3>
                        <ul class="map-instructions">
                            <li><i class="fas fa-subway"></i> Метро "Технопарк", 15 мин пешком</li>
                            <li><i class="fas fa-bus"></i> Автобусы: 25, 37, 42 - остановка "Улица Некрасова"</li>
                            <li><i class="fas fa-car"></i> Парковка на территории</li>
                            <li><i class="fas fa-wheelchair"></i> Доступная среда</li>
                        </ul>
                    </div>
                </div>
            </section>
            
        <?php else : ?>
            
            <!-- Стандартный вывод записей для других страниц -->
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <header class="entry-header">
                            <h1 class="entry-title"><?php the_title(); ?></h1>
                        </header>
                        
                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>
                    </article>
                <?php endwhile; ?>
            <?php else : ?>
                <p><?php _e('Записи не найдены.', 'autosvet'); ?></p>
            <?php endif; ?>
            
        <?php endif; ?>
        
    </div>
</div>

<?php get_footer(); ?>

