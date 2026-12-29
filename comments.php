<?php
/**
 * التعليقات.
 *
 * @package AfkarTech_News
 */

if ( post_password_required() ) {
	return;
}
?>
<section class="afn-comments">
	<h2 class="afn-section-title"><span class="afn-section-dot"></span><?php echo esc_html( afn_t( 'comments' ) ); ?> (<?php echo esc_html( get_comments_number() ); ?>)</h2>
	<?php if ( have_comments() ) : ?>
		<ol class="afn-comment-list">
			<?php wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 48 ) ); ?>
		</ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
