<?php
/**
 * Comments Template
 *
 * @package WM_Base_Theme
 */

if (post_password_required()) {
  return;
}
?>

<div id="comments" class="comments-area">

  <?php if (have_comments()) : ?>
    <h2 class="comments-title">
      <?php
      $comment_count = get_comments_number();
      if (1 === $comment_count) {
        printf(
          esc_html__('One thought on &ldquo;%1$s&rdquo;', 'wm-base-theme'),
          '<span>' . wp_kses_post(get_the_title()) . '</span>'
        );
      } else {
        printf(
          esc_html(
            _n(
              '%1$s thought on &ldquo;%2$s&rdquo;',
              '%1$s thoughts on &ldquo;%2$s&rdquo;',
              $comment_count,
              'wm-base-theme'
            )
          ),
          number_format_i18n($comment_count),
          '<span>' . wp_kses_post(get_the_title()) . '</span>'
        );
      }
      ?>
    </h2>

    <ol class="comment-list">
      <?php
      wp_list_comments(array(
        'style'      => 'ol',
        'short_ping' => true,
        'avatar_size' => 48,
      ));
      ?>
    </ol>

    <?php the_comments_pagination(array(
      'prev_text' => __('&larr; Older Comments', 'wm-base-theme'),
      'next_text' => __('Newer Comments &rarr;', 'wm-base-theme'),
    )); ?>

  <?php endif; ?>

  <?php if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) : ?>
    <p class="no-comments"><?php esc_html_e('Comments are closed.', 'wm-base-theme'); ?></p>
  <?php endif; ?>

  <?php
  comment_form(array(
    'title_reply_before' => '<h2 id="reply-title" class="comment-reply-title">',
    'title_reply_after'  => '</h2>',
    'title_reply'        => __('Leave a Reply', 'wm-base-theme'),
    'cancel_reply_link'  => __('Cancel reply', 'wm-base-theme'),
    'label_submit'       => __('Post Comment', 'wm-base-theme'),
    'fields' => array(
      'author' => '<p class="comment-form-author">'
        . '<label for="author">' . esc_html__('Name', 'wm-base-theme') . ' <span class="required" aria-hidden="true">*</span></label>'
        . '<input id="author" name="author" type="text" value="' . esc_attr($commenter['comment_author'] ?? '') . '" size="30" maxlength="245" autocomplete="name" required /></p>',
      'email'  => '<p class="comment-form-email">'
        . '<label for="email">' . esc_html__('Email', 'wm-base-theme') . ' <span class="required" aria-hidden="true">*</span></label>'
        . '<input id="email" name="email" type="email" value="' . esc_attr($commenter['comment_author_email'] ?? '') . '" size="30" maxlength="100" autocomplete="email" required />'
        . '<span class="comment-notes">' . esc_html__('Your email address will not be published.', 'wm-base-theme') . '</span></p>',
      'url'    => '<p class="comment-form-url">'
        . '<label for="url">' . esc_html__('Website', 'wm-base-theme') . '</label>'
        . '<input id="url" name="url" type="url" value="' . esc_attr($commenter['comment_author_url'] ?? '') . '" size="30" maxlength="200" autocomplete="url" /></p>',
    ),
    'comment_field' => '<p class="comment-form-comment">'
      . '<label for="comment">' . esc_html__('Comment', 'wm-base-theme') . ' <span class="required" aria-hidden="true">*</span></label>'
      . '<textarea id="comment" name="comment" cols="45" rows="6" maxlength="65525" required></textarea></p>',
  ));
  ?>

</div>
