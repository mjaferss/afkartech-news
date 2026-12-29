<?php
/**
 * أشهر 3 كتاب وآخر مقالاتهم.
 *
 * @package AfkarTech_News
 */

global $wpdb;
// phpcs:ignore WordPress.DB.DirectDatabaseQuery
$afn_author_ids = $wpdb->get_col(
	"SELECT post_author FROM {$wpdb->posts} WHERE post_type='post' AND post_status='publish' AND post_author>0 GROUP BY post_author ORDER BY COUNT(*) DESC LIMIT 3"
);
if ( ! $afn_author_ids ) {
	return;
}
?>
<section class="afn-authors afn-panel afn-reveal" style="--afn-accent:<?php echo esc_attr( afn_section_color( 'authors' ) ); ?>">
	<div class="afn-section-head">
		<h2 class="afn-section-title"><span class="afn-section-dot"></span><?php echo esc_html( afn_section_title( 'authors' ) ); ?>
			<small><?php echo esc_html( afn_t( 'latest_of' ) ); ?></small>
		</h2>
		<a class="afn-section-more" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( afn_t( 'all_authors' ) ); ?> &larr;</a>
	</div>
	<div class="afn-authors-grid">
		<?php
		foreach ( $afn_author_ids as $afn_author_id ) {
			$afn_author = get_userdata( $afn_author_id );
			if ( ! $afn_author ) {
				continue;
			}
			$afn_latest = get_posts(
				array(
					'author'         => $afn_author_id,
					'posts_per_page' => 1,
					'post_status'    => 'publish',
					'meta_query'     => afn_is_en() ? afn_en_meta_query() : array(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				)
			);
			?>
			<div class="afn-author">
				<a class="afn-author-avatar" href="<?php echo esc_url( get_author_posts_url( $afn_author_id ) ); ?>">
					<?php afn_initials_avatar( afn_en_author_name( $afn_author->display_name, $afn_author_id ), 'afn-initials-lg' ); ?>
				</a>
				<div class="afn-author-info">
					<a class="afn-author-name" href="<?php echo esc_url( get_author_posts_url( $afn_author_id ) ); ?>"><?php echo esc_html( afn_en_author_name( $afn_author->display_name, $afn_author_id ) ); ?></a>
					<?php if ( $afn_author->description && ! afn_is_en() ) : ?>
						<span class="afn-author-bio"><?php echo esc_html( wp_trim_words( $afn_author->description, 8 ) ); ?></span>
					<?php endif; ?>
					<?php if ( $afn_latest ) : ?>
						<a class="afn-author-latest" href="<?php echo esc_url( get_permalink( $afn_latest[0] ) ); ?>">
							<span class="afn-quote" aria-hidden="true">&rdquo;</span>
							<?php echo esc_html( get_the_title( $afn_latest[0] ) ); ?>
						</a>
						<span class="afn-mini-time"><?php echo esc_html( get_the_date( '', $afn_latest[0] ) ); ?></span>
					<?php endif; ?>
				</div>
			</div>
			<?php
		}
		?>
	</div>
</section>
