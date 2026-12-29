<?php
/**
 * وثائق بريطانية داخل الصف الثلاثي.
 *
 * @package AfkarTech_News
 */

if ( '0' === (string) afn_opt( 'documents_show', '1' ) ) {
	return;
}
$afn_q = afn_section_query( 'documents', array( 'posts_per_page' => 1 ) );
?>
<div class="afn-panel afn-reveal" style="--afn-accent:<?php echo esc_attr( afn_section_color( 'documents' ) ); ?>">
	<?php afn_section_head( 'documents', '' ); ?>
	<?php
	if ( $afn_q->have_posts() ) {
		$afn_q->the_post();
		?>
		<a class="afn-caricature-media" href="<?php the_permalink(); ?>"><?php afn_thumb( get_the_ID(), 'afn-card' ); ?></a>
		<h3 class="afn-plain-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="afn-plain-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
		<div class="afn-doc-foot">
			<span class="afn-mini-time"><?php echo esc_html( get_the_date() ); ?></span>
			<a class="afn-section-more" href="<?php echo esc_url( afn_section_link( 'documents' ) ); ?>"><?php echo esc_html( afn_t( 'read_documents' ) ); ?> &larr;</a>
		</div>
		<?php
		wp_reset_postdata();
	}
	?>
</div>
