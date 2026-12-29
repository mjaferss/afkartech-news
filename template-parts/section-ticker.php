<?php
/**
 * شريط الأخبار العاجلة.
 *
 * @package AfkarTech_News
 */

$afn_q = afn_section_query( 'ticker' );
if ( ! $afn_q->have_posts() ) {
	return;
}
?>
<section class="afn-ticker afn-reveal" style="--afn-accent:<?php echo esc_attr( afn_section_color( 'ticker' ) ); ?>">
	<span class="afn-ticker-label"><?php echo esc_html( afn_t( 'breaking' ) ); ?></span>
	<div class="afn-ticker-viewport">
		<div class="afn-ticker-track">
			<?php
			while ( $afn_q->have_posts() ) {
				$afn_q->the_post();
				echo '<a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a><span class="afn-ticker-dot"></span>';
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
