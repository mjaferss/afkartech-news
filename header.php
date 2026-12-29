<?php
/**
 * ترويسة المجلة: شريط علوي، شعار وبحث وعدد، ناف بار مع المزيد.
 *
 * @package AfkarTech_News
 */

$afn_lang       = afn_lang();
$afn_dark       = afn_opt( 'dark_default', 'light' );
$afn_issue      = afn_opt( 'issue_text_' . $afn_lang, ( 'ar' === $afn_lang ) ? 'العدد 142 — مايو 2025' : 'Issue 142 — May 2025' );
$afn_issue_link = afn_opt( 'issue_link', '' );
$afn_weather    = afn_opt( 'weather_text', '' );
if ( 'en' === $afn_lang && preg_match( '/[\x{0600}-\x{06FF}]/u', (string) $afn_weather ) ) {
	$afn_weather = afn_opt( 'weather_text_en', '' );
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="<?php echo esc_attr( 'dark' === $afn_dark ? 'dark' : 'light' ); ?>" data-theme-default="<?php echo esc_attr( $afn_dark ); ?>">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>
(function(){try{var t=localStorage.getItem('afn-theme');if(!t){var d=document.documentElement.getAttribute('data-theme-default');t=(d==='auto')?(window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light'):d;}document.documentElement.setAttribute('data-theme',t||'light');}catch(e){}})();
</script>
<?php wp_head(); ?>
</head>
<body <?php body_class( 'afn-lang-' . $afn_lang ); ?>>
<?php wp_body_open(); ?>
<header class="afn-header">
	<?php if ( ! afn_is_pro() || '1' === (string) afn_opt( 'show_topbar', '1' ) ) : ?>
	<div class="afn-topbar">
		<div class="afn-wrap afn-topbar-inner">
			<span class="afn-topbar-date"><?php echo esc_html( afn_today() ); ?></span>
			<?php if ( $afn_weather ) : ?>
				<span class="afn-topbar-weather"><?php echo esc_html( $afn_weather ); ?></span>
			<?php endif; ?>
			<nav class="afn-topbar-nav" aria-label="topbar">
				<?php
				if ( has_nav_menu( 'topbar' ) ) {
					wp_nav_menu( array( 'theme_location' => 'topbar', 'container' => false, 'depth' => 1 ) );
				}
				?>
				<?php
				if ( '1' === (string) afn_opt( 'social_show_topbar', '0' ) ) {
					afn_social_icons( 'topbar' );
				}
				?>
				<a class="afn-lang-switch" href="<?php echo esc_url( add_query_arg( 'afn_lang', ( 'ar' === $afn_lang ) ? 'en' : 'ar' ) ); ?>"><?php echo ( 'ar' === $afn_lang ) ? 'EN' : 'العربية'; ?></a>
			</nav>
		</div>
	</div>
	<?php endif; ?>

	<div class="afn-wrap afn-masthead">
		<div class="afn-brand">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				?>
				<a class="afn-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="afn-logo-mark" aria-hidden="true"><?php echo esc_html( 'en' === $afn_lang ? 'S' : 'م' ); ?></span>
					<span class="afn-logo-text"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
				</a>
				<?php
			}
			$afn_desc = get_bloginfo( 'description' );
			if ( $afn_desc ) {
				echo '<p class="afn-tagline">' . esc_html( $afn_desc ) . '</p>';
			}
			?>
		</div>
		<form class="afn-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<input type="search" name="s" placeholder="<?php echo esc_attr( afn_t( 'search_ph' ) ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
			<button type="submit" aria-label="<?php echo esc_attr( afn_t( 'search' ) ); ?>">
				<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
			</button>
		</form>
		<?php if ( $afn_issue ) : ?>
			<a class="afn-issue" href="<?php echo esc_url( $afn_issue_link ? $afn_issue_link : home_url( '/' ) ); ?>">
				<span class="afn-issue-title"><?php echo esc_html( $afn_issue ); ?></span>
				<span class="afn-issue-link"><?php echo esc_html( afn_t( 'read_issue' ) ); ?> &larr;</span>
			</a>
		<?php endif; ?>
	</div>

	<nav class="afn-navbar" aria-label="primary">
		<div class="afn-wrap afn-navbar-inner">
			<button class="afn-burger" type="button" aria-expanded="false" aria-label="menu">
				<span></span><span></span><span></span>
			</button>
			<ul class="afn-nav-list">
				<li class="afn-nav-home"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( afn_t( 'home' ) ); ?></a></li>
				<?php
				$afn_top_cats = get_categories(
					array(
						'parent'     => 0,
						'hide_empty' => false,
						'number'     => afn_is_pro() ? max( 3, min( 14, (int) afn_opt( 'nav_cats_count', 8 ) ) ) : 8,
						'exclude'    => array( (int) get_option( 'default_category' ) ),
					)
				);
				foreach ( $afn_top_cats as $afn_cat ) {
					echo '<li><a href="' . esc_url( get_category_link( $afn_cat->term_id ) ) . '">' . esc_html( $afn_cat->name ) . '</a></li>';
				}
				?>
			</ul>
			<div class="afn-more">
				<button class="afn-more-btn" type="button" aria-expanded="false" aria-haspopup="true">
					<?php echo esc_html( afn_t( 'more' ) ); ?>
					<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
				</button>
				<div class="afn-mega" role="menu">
					<div class="afn-mega-grid">
						<?php
						$afn_all_cats = get_categories(
							array(
								'parent'     => 0,
								'hide_empty' => false,
								'exclude'    => array( (int) get_option( 'default_category' ) ),
							)
						);
						foreach ( $afn_all_cats as $afn_cat ) {
							$afn_children = get_categories(
								array(
									'parent'     => $afn_cat->term_id,
									'hide_empty' => false,
								)
							);
							echo '<div class="afn-mega-col">';
							echo '<a class="afn-mega-parent" href="' . esc_url( get_category_link( $afn_cat->term_id ) ) . '">' . esc_html( $afn_cat->name ) . '</a>';
							if ( $afn_cat->description ) {
								echo '<span class="afn-mega-desc">' . esc_html( $afn_cat->description ) . '</span>';
							}
							foreach ( $afn_children as $afn_child ) {
								echo '<a class="afn-mega-child" href="' . esc_url( get_category_link( $afn_child->term_id ) ) . '">' . esc_html( $afn_child->name ) . '</a>';
							}
							echo '</div>';
						}
						?>
					</div>
					<a class="afn-mega-all" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( afn_t( 'all_sections' ) ); ?> &larr;</a>
				</div>
			</div>
			<button class="afn-theme-toggle" type="button" aria-label="<?php echo esc_attr( afn_t( 'dark' ) ); ?>">
				<svg class="afn-icon-moon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8Z"/></svg>
				<svg class="afn-icon-sun" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
			</button>
		</div>
	</nav>
</header>
<?php if ( afn_is_pro() ) { afn_ad_slot( 'header' ); } ?>
<main class="afn-main">
