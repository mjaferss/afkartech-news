<?php
/**
 * نموذج البحث.
 *
 * @package AfkarTech_News
 */
?>
<form class="afn-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="afn-search-field"><?php echo esc_html( afn_t( 'search' ) ); ?></label>
	<input id="afn-search-field" type="search" name="s" placeholder="<?php echo esc_attr( afn_t( 'search_ph' ) ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
	<button type="submit" aria-label="<?php echo esc_attr( afn_t( 'search' ) ); ?>">
		<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
	</button>
</form>
