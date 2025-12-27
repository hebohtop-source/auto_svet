<?php
/**
 * The template for displaying comments
 *
 * @package Autosvet
 * @since 1.0.0
 */

if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area">
    <?php if (have_comments()) : ?>
        <h2 class="comments-title">
            <?php
            $comments_number = get_comments_number();
            if ($comments_number === 1) {
                printf(
                    _x('Один комментарий к &ldquo;%1$s&rdquo;', 'comments title', 'autosvet'),
                    get_the_title()
                );
            } else {
                printf(
                    _nx(
                        '%1$s комментарий к &ldquo;%2$s&rdquo;',
                        '%1$s комментариев к &ldquo;%2$s&rdquo;',
                        $comments_number,
                        'comments title',
                        'autosvet'
                    ),
                    number_format_i18n($comments_number),
                    get_the_title()
                );
            }
            ?>
        </h2>
        
        <ol class="comment-list">
            <?php
            wp_list_comments(array(
                'style'      => 'ol',
                'short_ping' => true,
            ));
            ?>
        </ol>
        
        <?php
        the_comments_pagination(array(
            'prev_text' => __('&laquo; Предыдущие', 'autosvet'),
            'next_text' => __('Следующие &raquo;', 'autosvet'),
        ));
        ?>
    <?php endif; ?>
    
    <?php if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) : ?>
        <p class="no-comments"><?php _e('Комментарии закрыты.', 'autosvet'); ?></p>
    <?php endif; ?>
    
    <?php
    comment_form(array(
        'title_reply'          => __('Оставить комментарий', 'autosvet'),
        'title_reply_to'       => __('Оставить комментарий для %s', 'autosvet'),
        'cancel_reply_link'    => __('Отменить ответ', 'autosvet'),
        'label_submit'         => __('Отправить комментарий', 'autosvet'),
        'comment_notes_before' => '',
        'comment_notes_after'  => '',
    ));
    ?>
</div>


