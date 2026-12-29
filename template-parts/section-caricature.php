<?php
/**
 * كاريكاتير وبجانبه بريد القراء ووثائق بريطانية.
 *
 * @package AfkarTech_News
 */

$afn_q        = afn_section_query( 'caricature', array( 'posts_per_page' => 1 ) );
$afn_comments = get_comments(
	array(
		'number' => 20,
		'status' => 'approve',
	)
);
if ( afn_is_en() ) {
	$afn_comments = array_values(
		array_filter(
			$afn_comments,
			static function ( $afn_c ) {
				return ! preg_match( '/[\x{0600}-\x{06FF}]/u', $afn_c->comment_content . $afn_c->comment_author );
			}
		)
	);
}
$afn_comments = array_slice( $afn_comments, 0, 2 );
?>
<section class="afn-trio">
	<div class="afn-panel afn-reveal" style="--afn-accent:<?php echo esc_attr( afn_section_color( 'caricature' ) ); ?>">
		<?php afn_section_head( 'caricature', afn_t( 'all_caricature' ) ); ?>
		<?php
		if ( $afn_q->have_posts() ) {
			$afn_q->the_post();
			?>
			<a class="afn-caricature-media" href="<?php the_permalink(); ?>"><?php afn_thumb( get_the_ID(), 'afn-card' ); ?></a>
			<h3 class="afn-plain-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<span class="afn-mini-time"><?php echo esc_html( get_the_author() ); ?> — <?php echo esc_html( get_the_date() ); ?></span>
			<?php
			wp_reset_postdata();
		}
		?>
	</div>

	<div class="afn-panel afn-reveal" style="--afn-accent:<?php echo esc_attr( afn_section_color( 'caricature' ) ); ?>">
		<div class="afn-section-head">
			<h2 class="afn-section-title"><span class="afn-section-dot"></span><?php echo esc_html( afn_t( 'readers_mail' ) ); ?></h2>
		</div>
		<?php if ( $afn_comments ) : ?>
			<?php foreach ( $afn_comments as $afn_comment ) : ?>
				<blockquote class="afn-mail-item">
					<?php afn_initials_avatar( $afn_comment->comment_author ); ?>
					<div>
						<p><?php echo esc_html( wp_trim_words( $afn_comment->comment_content, 22 ) ); ?></p>
						<cite><?php echo esc_html( $afn_comment->comment_author ); ?></cite>
					</div>
				</blockquote>
			<?php endforeach; ?>
		<?php else : ?>
			<p class="afn-empty"><?php echo esc_html( afn_t( 'no_posts' ) ); ?></p>
		<?php endif; ?>
		<a class="afn-btn afn-btn-block" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( afn_t( 'share_opinion' ) ); ?></a>
	</div>

	<?php get_template_part( 'template-parts/section', 'documents-inner' ); ?>
</section>
