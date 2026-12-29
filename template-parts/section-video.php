<?php
/**
 * قسم الفيديو: مقالات لها رابط فيديو.
 *
 * @package AfkarTech_News
 */

$afn_q = afn_section_query(
	'video',
	array(
		'meta_key' => '_afn_video_url', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
	)
);
if ( ! $afn_q->have_posts() ) {
	return;
}
?>
<section class="afn-section">
	<?php afn_section_head( 'video', afn_t( 'view_all' ) ); ?>
	<div class="afn-cards-grid afn-cards-3">
		<?php
		while ( $afn_q->have_posts() ) {
			$afn_q->the_post();
			?>
			<article class="afn-plain afn-reveal" style="--afn-accent:<?php echo esc_attr( afn_section_color( 'video' ) ); ?>">
				<?php afn_video_embed( get_the_ID() ); ?>
				<div class="afn-plain-body">
					<h3 class="afn-plain-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<span class="afn-mini-time"><?php echo esc_html( afn_time_ago( get_the_ID() ) ); ?></span>
				</div>
			</article>
			<?php
		}
		wp_reset_postdata();
		?>
	</div>
</section>
