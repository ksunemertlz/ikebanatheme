<?php
// Если запись защищена паролем — комментарии не показываем
if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area">

    <?php if ( have_comments() ) : ?>

        <h3 class="comments-title">
            <?php
            printf(
                _n(
                    'Один комментарий',
                    'Комментариев: %s',
                    get_comments_number()
                ),
                number_format_i18n( get_comments_number() )
            );
            ?>
        </h3>

        <ol class="comment-list">
            <?php
            wp_list_comments( array(
                'style'      => 'ol',
                'short_ping' => true,
                'avatar_size'=> 50,
            ) );
            ?>
        </ol>

        <?php the_comments_pagination( array(
            'prev_text' => '← Предыдущие',
            'next_text' => 'Следующие →',
        ) ); ?>

    <?php endif; ?>

    <?php
    // Если комментарии закрыты
    if ( ! comments_open() && get_comments_number() ) :
    ?>
        <p class="no-comments">Комментарии закрыты.</p>
    <?php endif; ?>

    <?php
    // Форма комментариев
    comment_form( array(
        'title_reply'        => 'Оставить комментарий',
        'label_submit'       => 'Отправить',
        'comment_notes_before' => '',
        'comment_notes_after'  => '',
    ) );
    ?>

</div>
