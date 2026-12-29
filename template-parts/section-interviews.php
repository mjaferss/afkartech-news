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
		<?php afn_plain_card( 'interviews', true ); ?>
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
