<?php
/**
 * الصفحة الرئيسية للمجلة — أقسام مرتبة من المخصص.
 *
 * @package AfkarTech_News
 */

get_header();

$afn_ordered = array();
foreach ( afn_sections() as $afn_key => $afn_def ) {
	if ( '0' === (string) afn_opt( $afn_key . '_show', '1' ) ) {
		continue;
	}
	$afn_ordered[ $afn_key ] = (int) afn_opt( $afn_key . '_order', $afn_def['order'] );
}
asort( $afn_ordered );

echo '<div class="afn-wrap afn-home">';
foreach ( array_keys( $afn_ordered ) as $afn_key ) {
	get_template_part( 'template-parts/section', $afn_key );
}
if ( afn_is_pro() ) {
	afn_ad_slot( 'home' );
}
echo '</div>';

get_footer();
