<?php
/**
 * الخبر الرئيسي الكبير وبجانبه مقال ومصغران.
 *
 * @package AfkarTech_News
 */

$afn_q = afn_section_query( 'hero', array( 'posts_per_page' => 4 ) );
if ( ! $afn_q->have_posts() ) {
	return;
}
$afn_posts = $afn_q->posts;
?>
<section class="afn-hero">
	<div class="afn-hero-main">
		<?php
		$GLOBALS['post'] = $afn_posts[0]; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		setup_postdata( $afn_posts[0] );
		afn_overlay_card( 'hero', 'hero' );
		?>
	</div>
	<div class="afn-hero-side">
		<?php
		if ( isset( $afn_posts[1] ) ) {
			$GLOBALS['post'] = $afn_posts[1]; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			setup_postdata( $afn_posts[1] );
			afn_overlay_card( 'hero', 'medium' );
		}
		echo '<div class="afn-hero-minis">';
		foreach ( array_slice( $afn_posts, 2, 2 ) as $afn_p ) {
			$GLOBALS['post'] = $afn_p; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			setup_postdata( $afn_p );
			afn_mini_card( 'hero' );
		}
		echo '</div>';
		wp_reset_postdata();
		?>
	</div>
</section>
