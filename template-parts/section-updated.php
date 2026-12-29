<?php
/**
 * أخبار محدثة.
 *
 * @package AfkarTech_News
 */

$afn_q = afn_section_query( 'updated' );
if ( ! $afn_q->have_posts() ) {
	return;
}
?>
<section class="afn-section">
	<?php afn_section_head( 'updated', afn_t( 'view_all' ) ); ?>
	<div class="afn-cards-grid">
		<?php
		while ( $afn_q->have_posts() ) {
			$afn_q->the_post();
			afn_plain_card( 'updated' );
		}
		wp_reset_postdata();
		?>
	</div>
</section>
