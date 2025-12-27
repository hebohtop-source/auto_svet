<footer class="catalog-footer">
    <div class="footer-top">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="footer-logo">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <img src="<?php echo esc_url(autosvet_get_logo_url()); ?>" alt="<?php bloginfo('name'); ?>" class="footer-logo-img">
            <?php endif; ?>
            <span class="footer-logo-name"><?php bloginfo('name'); ?></span>
        </a>
        
        <nav class="footer-nav">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'footer',
                'menu_id'        => 'footer-menu',
                'container'      => false,
                'menu_class'     => 'footer-nav-list',
                'fallback_cb'    => 'autosvet_footer_fallback_menu',
            ));
            ?>
        </nav>
        
        <div class="social-links">
            <a href="https://wa.me/79175911018" target="_blank" class="social-link whatsapp" aria-label="WhatsApp">
                <div class="whatsapp-bg"></div>
                <div class="whatsapp-symbol"></div>
            </a>
            <a href="https://t.me/autosvet_tochka" target="_blank" class="social-icon telegram-icon" aria-label="Telegram">
                <div class="telegram-bg"></div>
                <div class="telegram-symbol"></div>
            </a>
        </div>
    </div>
    
    <div class="footer-bottom">
        <span class="copyright">© <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php _e('Все права защищены', 'autosvet'); ?></span>
        <a href="<?php echo esc_url(get_privacy_policy_url()); ?>" class="privacy-link"><?php _e('Политика в отношении обработки персональных данных', 'autosvet'); ?></a>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

