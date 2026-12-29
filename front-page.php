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

// المقالات والأكثر قراءة والاشتراكات صف واحد متحاذٍ يُرسم مرة واحدة
// عند ترتيب أول قسم ظاهر منها، وإخفاء أحدها لا يخفي الباقي.
$afn_bottom    = array( 'articles', 'mostread', 'subscriptions' );
$afn_bottom_at = null;
foreach ( array_keys( $afn_ordered ) as $afn_key ) {
	if ( in_array( $afn_key, $afn_bottom, true ) ) {
		$afn_bottom_at = $afn_key;
		break;
	}
}
// الوثائق داخل صف الكاريكاتير؛ إن أُخفي الكاريكاتير تظهر الوثائق وحدها.
$afn_docs_standalone = isset( $afn_ordered['documents'] ) && ! isset( $afn_ordered['caricature'] );

echo '<div class="afn-wrap afn-home">';
foreach ( array_keys( $afn_ordered ) as $afn_key ) {
	if ( in_array( $afn_key, $afn_bottom, true ) ) {
		if ( $afn_key === $afn_bottom_at ) {
			get_template_part( 'template-parts/section', 'subscriptions' );
		}
		continue;
	}
	if ( 'documents' === $afn_key && ! $afn_docs_standalone ) {
		continue;
	}
	get_template_part( 'template-parts/section', $afn_key );
}
if ( afn_is_pro() ) {
	afn_ad_slot( 'home' );
}
echo '</div>';

get_footer();
