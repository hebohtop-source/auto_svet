<?php
/**
 * Custom search form
 *
 * @package Autosvet
 * @since 1.0.0
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <input type="search" class="search-input" placeholder="<?php esc_attr_e('Поиск товаров...', 'autosvet'); ?>" value="<?php echo get_search_query(); ?>" name="s" />
</form>


