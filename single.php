<?php
/**
 * صفحة المقال.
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
			<?php afn_category_badge( get_the_ID() ); ?>
			<h1 class="afn-single-title"><?php the_title(); ?></h1>
			<p class="afn-single-lead"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32 ) ); ?></p>
			<div class="afn-single-meta">
				<?php afn_initials_avatar( get_the_author() ); ?>
				<span><?php echo esc_html( afn_t( 'by' ) ); ?> <?php the_author_posts_link(); ?></span>
				<span class="afn-meta-dot"></span>
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<?php if ( afn_views_visible() ) : ?>
				<span class="afn-meta-dot"></span>
				<span><?php echo esc_html( number_format_i18n( afn_display_views( get_the_ID() ) ) ); ?> <?php echo esc_html( afn_t( 'views' ) ); ?></span>
				<?php endif; ?>
			</div>
			<?php if ( ! afn_video_embed( get_the_ID() ) && has_post_thumbnail() ) : ?>
				<figure class="afn-single-media"><?php the_post_thumbnail( 'afn-hero' ); ?></figure>
			<?php endif; ?>
			<?php
			if ( afn_is_pro() && '1' === (string) afn_opt( 'share_buttons', '1' ) ) {
				afn_share_buttons(); }
			?>
			<?php
			// صندوق الوظيفة لقسم الوظائف وحده: زر تقديم أو رسالة إغلاق.
			if ( afn_is_job_post( get_the_ID() ) ) {
				afn_job_box( get_the_ID() );
			}
			?>
			<div class="afn-single-content"><?php the_content(); ?></div>
			<?php
			if ( afn_is_pro() ) {
				afn_ad_slot( 'article' ); }
			?>
			<?php
			wp_link_pages();
			the_tags( '<div class="afn-tags">', '', '</div>' );
			if ( afn_is_pro() && '1' === (string) afn_opt( 'share_buttons', '1' ) ) {
				afn_share_buttons();
			}
			if ( afn_is_pro() && '1' === (string) afn_opt( 'author_box', '1' ) ) {
				afn_author_box();
			}
			if ( afn_is_pro() && '1' === (string) afn_opt( 'prev_next', '1' ) ) {
				afn_prev_next();
			}
			?>
		</article>

		<?php
		$afn_related = new WP_Query(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => afn_is_pro() ? max( 2, min( 8, (int) afn_opt( 'related_count', 4 ) ) ) : 4,
				'post__not_in'        => array( get_the_ID() ),
				'category__in'        => wp_get_post_categories( get_the_ID() ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'meta_query'          => afn_is_en() ? afn_en_meta_query() : array(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			)
		);
		if ( $afn_related->have_posts() ) {
			echo '<section class="afn-section"><h2 class="afn-section-title"><span class="afn-section-dot"></span>' . esc_html( afn_t( 'related' ) ) . '</h2><div class="afn-cards-grid">';
			while ( $afn_related->have_posts() ) {
				$afn_related->the_post();
				afn_plain_card( 'updated' );
			}
			echo '</div></section>';
			wp_reset_postdata();
		}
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
