<?php
/**
 * Comments under an article.
 */
defined( 'ABSPATH' ) || exit;
if ( post_password_required() ) {
	return;
}
?>
<section class="yw-cm" id="comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="yw-sec-ti"><?php echo esc_html( ywp_t( 'Comments' ) ); ?> (<?php echo esc_html( number_format_i18n( get_comments_number() ) ); ?>)</h2>
		<ol>
			<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 36 ) ); ?>
		</ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>
	<?php comment_form( array( 'title_reply' => ywp_t( 'Leave a comment' ), 'title_reply_before' => '<h2 class="yw-sec-ti" id="reply-title">', 'title_reply_after' => '</h2>' ) ); ?>
</section>
