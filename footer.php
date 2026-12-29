<?php
/**
 * تذييل المجلة.
 *
 * @package AfkarTech_News
 */

?>
</main>
<?php
if ( afn_is_pro() ) {
	afn_ad_slot( 'footer' ); }
?>
<footer class="afn-footer">
	<div class="afn-wrap afn-footer-grid">
		<div class="afn-footer-brand">
			<span class="afn-logo-text"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
			<p><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
			<?php
			if ( '1' === (string) afn_opt( 'social_show_footer', '1' ) ) {
				afn_social_icons( 'footer' ); }
			?>
		</div>
		<div>
			<h3><?php echo esc_html( afn_t( 'all_sections' ) ); ?></h3>
			<ul class="afn-footer-cats">
				<?php
				foreach ( get_categories(
					array(
						'parent'     => 0,
						'hide_empty' => true,
						'number'     => 8,
						'exclude'    => array( (int) get_option( 'default_category' ) ),
					)
				) as $afn_cat ) {
					echo '<li><a href="' . esc_url( get_category_link( $afn_cat->term_id ) ) . '">' . esc_html( $afn_cat->name ) . '</a></li>';
				}
				?>
			</ul>
		</div>
		<div>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
						'menu_class'     => 'afn-footer-menu',
					)
				);
			}
			?>
		</div>
	</div>
	<div class="afn-footer-bottom">
		<div class="afn-wrap">
			<span>
			<?php
				$afn_copy = afn_is_pro() ? (string) afn_opt( 'copyright_' . afn_lang(), '' ) : '';
				echo $afn_copy ? esc_html( $afn_copy ) : '&copy; ' . esc_html( date_i18n( 'Y' ) ) . ' ' . esc_html( get_bloginfo( 'name' ) );
			?>
				</span>
			<span class="afn-credit"><?php echo ( 'ar' === afn_lang() ) ? 'تطوير بواسطة أفكار العولمة' : 'Developed by Afkar Alawlama'; ?></span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
