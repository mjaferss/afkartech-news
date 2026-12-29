<?php
/**
 * صف سفلي: اشتراكات + مقالات مكتوبة/مقروءة + الأكثر قراءة مرقمة.
 *
 * @package AfkarTech_News
 */

$afn_lang   = afn_lang();
$afn_action = afn_opt( 'subscribe_action', '' );
$afn_text   = afn_opt( 'subscribe_text_' . $afn_lang, ( 'ar' === $afn_lang ) ? 'كن جزءًا من قراءتنا المعمقة، اشترك ليصلك العدد والنشرة الأسبوعية.' : 'Be part of our in-depth reading. Subscribe for the issue and weekly newsletter.' );
?>
<section class="afn-bottom-trio">
	<div class="afn-subscribe afn-reveal" style="--afn-accent:<?php echo esc_attr( afn_section_color( 'subscriptions' ) ); ?>">
		<h2><?php echo esc_html( afn_section_title( 'subscriptions' ) ); ?></h2>
		<p><?php echo esc_html( $afn_text ); ?></p>
		<form method="post" action="<?php echo esc_url( $afn_action ? $afn_action : home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="afn-sub-email"><?php echo esc_html( afn_t( 'email_ph' ) ); ?></label>
			<input id="afn-sub-email" type="email" name="email" required placeholder="<?php echo esc_attr( afn_t( 'email_ph' ) ); ?>">
			<button type="submit"><?php echo esc_html( afn_t( 'subscribe' ) ); ?></button>
		</form>
	</div>

	<?php if ( '0' !== (string) afn_opt( 'articles_show', '1' ) ) : ?>
	<div class="afn-panel afn-reveal" style="--afn-accent:<?php echo esc_attr( afn_section_color( 'articles' ) ); ?>">
		<div class="afn-tabs" role="tablist">
			<h2 class="afn-section-title"><?php echo esc_html( afn_section_title( 'articles' ) ); ?></h2>
			<button class="afn-tab is-active" type="button" data-afn-tab="written"><?php echo esc_html( afn_t( 'written' ) ); ?></button>
			<button class="afn-tab" type="button" data-afn-tab="read"><?php echo esc_html( afn_t( 'read_tab' ) ); ?></button>
		</div>
		<div class="afn-tab-panel" data-afn-panel="written">
			<?php
			$afn_q = afn_section_query( 'articles' );
			while ( $afn_q->have_posts() ) {
				$afn_q->the_post();
				afn_mini_card( 'articles' );
			}
			wp_reset_postdata();
			?>
		</div>
		<div class="afn-tab-panel" data-afn-panel="read" hidden>
			<?php
			$afn_q = afn_section_query(
				'articles',
				array(
					'meta_key' => '_afn_views', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'orderby'  => 'meta_value_num',
					'order'    => 'DESC',
				)
			);
			while ( $afn_q->have_posts() ) {
				$afn_q->the_post();
				afn_mini_card( 'articles' );
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
	<?php endif; ?>

	<?php if ( '0' !== (string) afn_opt( 'mostread_show', '1' ) ) : ?>
	<div class="afn-panel afn-reveal" style="--afn-accent:<?php echo esc_attr( afn_section_color( 'mostread' ) ); ?>">
		<?php afn_section_head( 'mostread', '' ); ?>
		<ol class="afn-mostread">
			<?php
			$afn_q = afn_section_query(
				'mostread',
				array(
					'meta_key' => '_afn_views', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'orderby'  => 'meta_value_num',
					'order'    => 'DESC',
				)
			);
			$afn_i = 1;
			while ( $afn_q->have_posts() ) {
				$afn_q->the_post();
				?>
				<li>
					<span class="afn-rank"><?php echo esc_html( $afn_i ); ?></span>
					<div>
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						<span class="afn-mini-time"><?php echo esc_html( number_format_i18n( (int) get_post_meta( get_the_ID(), '_afn_views', true ) ) ); ?> <?php echo esc_html( afn_t( 'views' ) ); ?></span>
					</div>
				</li>
				<?php
				$afn_i++;
			}
			wp_reset_postdata();
			?>
		</ol>
	</div>
	<?php endif; ?>
</section>
