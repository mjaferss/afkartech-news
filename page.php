<?php
/**
 * صفحة ثابتة.
 *
 * @package AfkarTech_News
 */

get_header();
?>
<div class="afn-wrap afn-single-wrap">
	<?php
	while ( have_posts() ) {
		the_post();
		?>
		<article <?php post_class( 'afn-single' ); ?>>
			<h1 class="afn-single-title"><?php the_title(); ?></h1>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="afn-single-media"><?php the_post_thumbnail( 'afn-hero' ); ?></figure>
			<?php endif; ?>
			<div class="afn-single-content"><?php the_content(); ?></div>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	}
	?>
</div>
<?php
if ( is_active_sidebar( 'sidebar-1' ) ) {
	echo '<div class="afn-wrap"><aside class="afn-sidebar">';
	dynamic_sidebar( 'sidebar-1' );
	echo '</aside></div>';
}
get_footer();
