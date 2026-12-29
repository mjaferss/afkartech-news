<?php
/**
 * صفحة غير موجودة.
 *
 * @package AfkarTech_News
 */

get_header();
?>
<div class="afn-wrap afn-home afn-404">
	<h1><?php echo esc_html( afn_t( 'not_found' ) ); ?></h1>
	<?php get_search_form(); ?>
</div>
<?php
get_footer();
