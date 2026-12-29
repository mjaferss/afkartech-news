<?php
/**
 * صف سفلي بعمودين متحاذيين: مقالات (عمودان داخليان) + عمود الأكثر قراءة وأسفله الاشتراكات.
 * طول عمود المقالات لا يتعدى طول العمود الثاني.
 *
 * @package AfkarTech_News
 */

$afn_lang   = afn_lang();
$afn_action = afn_opt( 'subscribe_action', '' );
$afn_text   = afn_opt( 'subscribe_text_' . $afn_lang, ( 'ar' === $afn_lang ) ? 'كن جزءًا من قراءتنا المعمقة، اشترك ليصلك العدد والنشرة الأسبوعية.' : 'Be part of our in-depth reading. Subscribe for the issue and weekly newsletter.' );
// الأكثر قراءة: 10 فقط في الصفحة مهما كانت قيمة محفوظة قديمة.
$afn_per = 10;
?>
<section class="afn-bottom-layout">
	<?php if ( '0' !== (string) afn_opt( 'articles_show', '1' ) ) : ?>
	<div class="afn-panel afn-articles-panel afn-reveal" style="--afn-accent:<?php echo esc_attr( afn_section_color( 'articles' ) ); ?>">
		<div class="afn-tabs" role="tablist">
			<h2 class="afn-section-title"><?php echo esc_html( afn_section_title( 'articles' ) ); ?></h2>
			<button class="afn-tab is-active" type="button" role="tab" aria-selected="true" data-afn-tab="written"><?php echo esc_html( afn_t( 'written' ) ); ?></button>
			<button class="afn-tab" type="button" role="tab" aria-selected="false" data-afn-tab="read"><?php echo esc_html( afn_t( 'read_tab' ) ); ?></button>
		</div>
		<div class="afn-tab-panel afn-articles-grid" data-afn-panel="written">
			<?php
			$afn_q = afn_section_query( 'articles' );
			while ( $afn_q->have_posts() ) {
				$afn_q->the_post();
				afn_mini_card( 'articles' );
			}
			wp_reset_postdata();
			?>
		</div>
		<div class="afn-tab-panel afn-articles-grid" data-afn-panel="read" hidden>
			<?php
			$afn_q = afn_section_query(
				'articles',
				array(
					'meta_key' => '_afn_views', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'orderby'  => 'meta_value_num',
					'order'    => 'DESC',
				)
			);
			if ( ! $afn_q->have_posts() ) {
				$afn_q = afn_section_query( 'articles' );
			}
			while ( $afn_q->have_posts() ) {
				$afn_q->the_post();
				afn_mini_card( 'articles' );
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
	<?php endif; ?>

	<div class="afn-bottom-side">
		<?php if ( '0' !== (string) afn_opt( 'mostread_show', '1' ) ) : ?>
		<div class="afn-panel afn-reveal" style="--afn-accent:<?php echo esc_attr( afn_section_color( 'mostread' ) ); ?>">
			<?php afn_section_head( 'mostread', '' ); ?>
			<?php
			// نجلب حتى 5 صفحات دفعة واحدة؛ التنقل بينها في نفس المكان دون إعادة تحميل.
			$afn_views_query = array(
				'relation' => 'OR',
				array(
					'key'     => '_afn_views',
					'compare' => 'EXISTS',
				),
				array(
					'key'     => '_afn_views',
					'compare' => 'NOT EXISTS',
				),
			);
			if ( function_exists( 'afn_is_en' ) && afn_is_en() ) {
				$afn_views_query = array(
					'relation' => 'AND',
					afn_en_meta_query(),
					$afn_views_query,
				);
			}
			$afn_q     = afn_section_query(
				'mostread',
				array(
					'posts_per_page' => $afn_per * 5,
					'meta_query'     => $afn_views_query, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					'orderby'        => array(
				'meta_value_num' => 'DESC',
				'date'           => 'DESC',
				),
				)
			);
			$afn_items = array();
			while ( $afn_q->have_posts() ) {
				$afn_q->the_post();
				$afn_items[] = array(
					'title' => get_the_title(),
					'url'   => get_permalink(),
					'views' => afn_display_views( get_the_ID() ),
				);
			}
			wp_reset_postdata();
			usort(
				$afn_items,
				function ( $a, $b ) {
					return $b['views'] <=> $a['views'];
				}
			);
			$afn_pages = array_chunk( $afn_items, $afn_per );
			?>
			<div class="afn-mostread-wrap" data-afn-mostread data-afn-per-page="10">
				<?php foreach ( $afn_pages as $afn_p => $afn_page_items ) : ?>
				<ol class="afn-mostread" data-afn-page="<?php echo esc_attr( $afn_p + 1 ); ?>"<?php echo $afn_p ? ' hidden style="display:none"' : ''; ?>>
					<?php foreach ( $afn_page_items as $afn_i => $afn_item ) : ?>
					<li>
						<span class="afn-rank"><?php echo esc_html( $afn_p * $afn_per + $afn_i + 1 ); ?></span>
						<div>
							<a href="<?php echo esc_url( $afn_item['url'] ); ?>"><?php echo esc_html( $afn_item['title'] ); ?></a>
							<?php
							if ( afn_views_visible() ) :
								?>
								<span class="afn-mini-time"><?php echo esc_html( number_format_i18n( $afn_item['views'] ) ); ?> <?php echo esc_html( afn_t( 'views' ) ); ?></span><?php endif; ?>
						</div>
					</li>
					<?php endforeach; ?>
				</ol>
				<?php endforeach; ?>
				<?php if ( count( $afn_pages ) > 1 ) : ?>
				<nav class="afn-pagination" aria-label="<?php echo esc_attr( 'ar' === $afn_lang ? 'صفحات الأكثر قراءة' : 'Most read pages' ); ?>">
					<button type="button" class="afn-page-btn" data-afn-prev disabled><?php echo esc_html( 'ar' === $afn_lang ? 'السابق' : 'Prev' ); ?></button>
					<?php foreach ( $afn_pages as $afn_p => $afn_page_items ) : ?>
					<button type="button" class="afn-page-btn<?php echo $afn_p ? '' : ' is-active'; ?>" data-afn-goto="<?php echo esc_attr( $afn_p + 1 ); ?>"><?php echo esc_html( $afn_p + 1 ); ?></button>
					<?php endforeach; ?>
					<button type="button" class="afn-page-btn" data-afn-next><?php echo esc_html( 'ar' === $afn_lang ? 'التالي' : 'Next' ); ?></button>
				</nav>
				<?php endif; ?>
			</div>
		</div>
		<?php endif; ?>

		<?php if ( '0' !== (string) afn_opt( 'subscriptions_show', '1' ) ) : ?>
		<div class="afn-subscribe afn-reveal" style="--afn-accent:<?php echo esc_attr( afn_section_color( 'subscriptions' ) ); ?>">
			<h2><?php echo esc_html( afn_section_title( 'subscriptions' ) ); ?></h2>
			<p><?php echo esc_html( $afn_text ); ?></p>
			<?php if ( $afn_action ) : ?>
			<form method="post" action="<?php echo esc_url( $afn_action ); ?>">
				<label class="screen-reader-text" for="afn-sub-email"><?php echo esc_html( afn_t( 'email_ph' ) ); ?></label>
				<input id="afn-sub-email" type="email" name="email" required placeholder="<?php echo esc_attr( afn_t( 'email_ph' ) ); ?>">
				<button type="submit"><?php echo esc_html( afn_t( 'subscribe' ) ); ?></button>
			</form>
			<?php endif; ?>
		</div>
		<?php endif; ?>
	</div>
</section>
