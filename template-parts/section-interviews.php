<?php
/**
 * حوارات.
 *
 * @package AfkarTech_News
 */

$afn_q = afn_section_query( 'interviews' );
if ( ! $afn_q->have_posts() ) {
	return;
}
$afn_posts = $afn_q->posts;
?>
<section class="afn-section">
	<?php afn_section_head( 'interviews', afn_t( 'all_interviews' ) ); ?>
	<div class="afn-interviews-grid">
		<?php
		$GLOBALS['post'] = $afn_posts[0]; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		setup_postdata( $afn_posts[0] );
		?>
		<article class="afn-interview-main afn-reveal" style="--afn-accent:<?php echo esc_attr( afn_section_color( 'interviews' ) ); ?>">
			<a class="afn-plain-media" href="<?php the_permalink(); ?>"><?php afn_thumb( get_the_ID(), 'afn-card' ); ?></a>
			<div class="afn-plain-body">
				<?php afn_category_badge( get_the_ID(), afn_section_color( 'interviews' ) ); ?>
				<h3 class="afn-plain-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
				<a class="afn-section-more" href="<?php the_permalink(); ?>"><?php echo esc_html( afn_t( 'watch_interview' ) ); ?> &larr;</a>
			</div>
		</article>
		<div class="afn-interview-list">
			<?php
			foreach ( array_slice( $afn_posts, 1 ) as $afn_p ) {
				$GLOBALS['post'] = $afn_p; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				setup_postdata( $afn_p );
				afn_mini_card( 'interviews' );
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
