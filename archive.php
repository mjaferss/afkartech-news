<?php
/**
 * أرشيف الأقسام والكتّاب.
 *
 * @package AfkarTech_News
 */

get_header();
?>
<div class="afn-wrap afn-home">
	<header class="afn-archive-head">
		<?php the_archive_title( '<h1 class="afn-section-title">', '</h1>' ); ?>
		<?php the_archive_description( '<div class="afn-archive-desc">', '</div>' ); ?>
	</header>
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
