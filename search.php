<?php
/**
 * نتائج البحث.
 *
 * @package AfkarTech_News
 */

get_header();
?>
<div class="afn-wrap afn-home">
	<h1 class="afn-section-title"><?php echo esc_html( afn_t( 'results_for' ) ); ?>: <?php echo esc_html( get_search_query() ); ?></h1>
	<?php if ( have_posts() ) : ?>
		<div class="afn-cards-grid">
			<?php
			while ( have_posts() ) {
				the_post();
				afn_plain_card( 'updated' );
			}
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="afn-empty"><?php echo esc_html( afn_t( 'no_posts' ) ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
