<?php
/**
 * النسخة الإنجليزية للمقالات: عنوان ومقتطف ومحتوى إنجليزي لكل مقال.
 * عند اختيار الإنجليزية تظهر المقالات ذات النسخة الإنجليزية فقط،
 * ولا يختلط عربي في الواجهة الإنجليزية.
 *
 * @package AfkarTech_News
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * هل الواجهة إنجليزية الآن؟
 *
 * @return bool
 */
function afn_is_en() {
	if ( ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || is_feed() ) {
		return false; // لا نغيّر بيانات REST أو الخلاصات.
	}
	return 'en' === afn_lang();
}

/**
 * قيمة حقل إنجليزي لمقال.
 *
 * @param int    $post_id رقم المقال.
 * @param string $key title|excerpt|content.
 * @return string
 */
function afn_en_field( $post_id, $key ) {
	return trim( (string) get_post_meta( $post_id, '_afn_' . $key . '_en', true ) );
}

/**
 * هل للمقال نسخة إنجليزية؟
 *
 * @param int $post_id رقم المقال.
 * @return bool
 */
function afn_has_en( $post_id ) {
	return '' !== afn_en_field( $post_id, 'title' );
}

/**
 * شرط استعلام: مقالات لها عنوان إنجليزي فقط.
 *
 * @return array
 */
function afn_en_meta_query() {
	return array(
		array(
			'key'     => '_afn_title_en',
			'value'   => '',
			'compare' => '!=',
		),
	);
}

/**
 * عنوان المقال بالإنجليزية عند اختيارها.
 *
 * @param string $title العنوان الأصلي.
 * @param int    $post_id رقم المقال.
 * @return string
 */
function afn_en_title( $title, $post_id = 0 ) {
	if ( ! afn_is_en() || is_admin() ) {
		return $title;
	}
	$en = $post_id ? afn_en_field( $post_id, 'title' ) : '';
	return '' !== $en ? $en : $title;
}
add_filter( 'the_title', 'afn_en_title', 10, 2 );

/**
 * مقتطف المقال بالإنجليزية عند اختيارها.
 *
 * @param string $excerpt المقتطف الأصلي.
 * @param mixed  $post المقال.
 * @return string
 */
function afn_en_excerpt( $excerpt, $post = null ) {
	if ( ! afn_is_en() || is_admin() ) {
		return $excerpt;
	}
	$id = $post ? ( is_object( $post ) ? $post->ID : (int) $post ) : get_the_ID();
	if ( ! $id ) {
		return $excerpt;
	}
	$en = afn_en_field( $id, 'excerpt' );
	if ( '' === $en ) {
		$content = afn_en_field( $id, 'content' );
		$en      = $content ? wp_trim_words( wp_strip_all_tags( $content ), 28 ) : '';
	}
	return '' !== $en ? $en : $excerpt;
}
add_filter( 'get_the_excerpt', 'afn_en_excerpt', 10, 2 );
add_filter( 'the_excerpt', 'afn_en_excerpt', 10, 2 );

/**
 * محتوى المقال بالإنجليزية عند اختيارها.
 *
 * @param string $content المحتوى الأصلي.
 * @return string
 */
function afn_en_content( $content ) {
	if ( ! afn_is_en() || is_admin() ) {
		return $content;
	}
	$id = get_the_ID();
	$en = $id ? afn_en_field( $id, 'content' ) : '';
	if ( '' === $en ) {
		return $content;
	}
	return wpautop( do_shortcode( wp_kses_post( $en ) ) );
}
add_filter( 'the_content', 'afn_en_content', 5 );

/**
 * الاستعلام الرئيسي بالإنجليزية: مقالات مترجمة فقط.
 *
 * @param WP_Query $query الاستعلام.
 */
function afn_en_main_query( $query ) {
	if ( is_admin() || ! afn_is_en() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_home() || $query->is_archive() || $query->is_search() || $query->is_author() || $query->is_category() || $query->is_tag() ) {
		$query->set( 'meta_query', afn_en_meta_query() ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	}
}
add_action( 'pre_get_posts', 'afn_en_main_query' );

/**
 * اسم تصنيف بالإنجليزية: حقل إنجليزي للتصنيف، أو ترجمة معروفة، أو الرابط.
 *
 * @param string $name الاسم الأصلي.
 * @param mixed  $term التصنيف.
 * @return string
 */
function afn_en_term_name( $name, $term = null ) {
	if ( ! afn_is_en() || is_admin() ) {
		return $name;
	}
	if ( $term && isset( $term->term_id ) ) {
		$en = trim( (string) get_term_meta( $term->term_id, '_afn_name_en', true ) );
		if ( '' !== $en ) {
			return $en;
		}
	}
	$known = array(
		'أخبار'              => 'News',
		'سياسة'              => 'Politics',
		'اقتصاد'             => 'Economy',
		'رياضة'              => 'Sports',
		'ثقافة'              => 'Culture',
		'فن'                 => 'Arts',
		'تقنية'              => 'Technology',
		'صحة'                => 'Health',
		'تعليم'              => 'Education',
		'منح دراسية'         => 'Scholarships',
		'سياحة'              => 'Tourism',
		'وظائف'              => 'Jobs',
		'حوارات'             => 'Interviews',
		'كاريكاتير'          => 'Caricature',
		'وثائق بريطانية'     => 'British Documents',
		'الجامعات العالمية'  => 'World Universities',
		'برامج'              => 'Programs',
		'إشاعات'             => 'Rumours',
		'طب بديل'            => 'Alternative Medicine',
		'ووردبريس'           => 'WordPress',
		'إنفوغرافيك'         => 'Infographics',
		'المنح الدراسية'     => 'Scholarships',
		'علوم وذكاء اصطناعي' => 'Science and AI',
		'رأي'                => 'Opinion',
		'مقالات وتحليلات'    => 'Articles and Analysis',
		'كرة وعالمية ومحلية' => 'Football',
		'صحة وتغذية وسفر'    => 'Health, Food and Travel',
		'منوعات'             => 'Variety',
		'فيديو'              => 'Video',
		'تكنولوجيا'          => 'Technology',
		'ثقافة وفن'          => 'Culture and Arts',
		'أدب وسينما ومسرح'   => 'Literature, Cinema and Theatre',
		'أسواق ومال وأعمال'  => 'Markets and Business',
		'عربي ودولي'         => 'Arab and World',
		'قضايا وحقوق'        => 'Issues and Rights',
		'معلومات تهمك'       => 'Useful Information',
		'الطب البديل'        => 'Alternative Medicine',
		'الشائعات'           => 'Rumours',
		'الكتب'              => 'Books',
		'دروس'               => 'Lessons',
		'مجتمع'              => 'Society',
		'طاقة'               => 'Energy',
		'الخليج'             => 'Gulf',
		'العالم'             => 'World',
		'غير مصنف'           => 'Uncategorized',
	);
	if ( isset( $known[ $name ] ) ) {
		return $known[ $name ];
	}
	if ( $term && ! empty( $term->slug ) && ! preg_match( '/[\x{0600}-\x{06FF}]/u', urldecode( $term->slug ) ) ) {
		return ucwords( str_replace( '-', ' ', $term->slug ) );
	}
	return $name;
}
add_filter( 'single_cat_title', 'afn_en_term_name', 10, 2 );
add_filter( 'get_term', 'afn_en_term_object' );

/**
 * تطبيق الاسم الإنجليزي على كائن التصنيف نفسه (الناف بار والشارات).
 *
 * @param mixed $term التصنيف.
 * @return mixed
 */
function afn_en_term_object( $term ) {
	if ( $term && isset( $term->name ) && afn_is_en() && ! is_admin() ) {
		$term       = clone $term; // لا نعدّل كائن الكاش الأصلي.
		$term->name = afn_en_term_name( $term->name, $term );
		if ( ! empty( $term->description ) && preg_match( '/[\x{0600}-\x{06FF}]/u', $term->description ) ) {
			$en_desc           = trim( (string) get_term_meta( $term->term_id, '_afn_description_en', true ) );
			$term->description = $en_desc;
		}
	}
	return $term;
}

/**
 * اسم الكاتب بالإنجليزية إن كان عربيًا: اسم المستخدم اللاتيني.
 *
 * @param string $name الاسم الأصلي.
 * @return string
 */
function afn_en_author_name( $name, $user_id = 0 ) {
	if ( ! afn_is_en() || is_admin() || ! preg_match( '/[\x{0600}-\x{06FF}]/u', $name ) ) {
		return $name;
	}
	$id = $user_id ? (int) $user_id : get_the_author_meta( 'ID' );
	$en = $id ? trim( (string) get_user_meta( $id, '_afn_name_en', true ) ) : '';
	if ( '' !== $en ) {
		return $en;
	}
	$user  = $id ? get_userdata( $id ) : null;
	$login = $user ? $user->user_login : '';
	return $login ? ucwords( str_replace( array( '-', '_', '.' ), ' ', $login ) ) : $name;
}
add_filter( 'the_author', 'afn_en_author_name' );
add_filter( 'get_the_author_display_name', 'afn_en_author_name' );

/**
 * اسم الموقع ووصفه بالإنجليزية إن كانا عربيًا.
 *
 * @param string $value القيمة.
 * @param string $show الحقل.
 * @return string
 */
function afn_en_bloginfo( $value, $show ) {
	if ( ! afn_is_en() || is_admin() ) {
		return $value;
	}
	if ( 'name' === $show ) {
		$en = trim( (string) afn_opt( 'site_name_en', '' ) );
		return '' !== $en ? $en : ( preg_match( '/[\x{0600}-\x{06FF}]/u', $value ) ? ucwords( str_replace( array( '-', '_' ), ' ', (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ) ) ) : $value );
	}
	if ( 'description' === $show && preg_match( '/[\x{0600}-\x{06FF}]/u', $value ) ) {
		$en = trim( (string) afn_opt( 'site_desc_en', '' ) );
		return '' !== $en ? $en : '';
	}
	return $value;
}
add_filter( 'bloginfo', 'afn_en_bloginfo', 10, 2 );

/**
 * صندوق النسخة الإنجليزية في محرر المقال.
 */
function afn_en_meta_box() {
	add_meta_box( 'afn-english', 'English version / النسخة الإنجليزية', 'afn_en_meta_box_html', 'post', 'normal' );
}
add_action( 'add_meta_boxes', 'afn_en_meta_box' );

/**
 * حقول النسخة الإنجليزية.
 *
 * @param WP_Post $post المقال.
 */
function afn_en_meta_box_html( $post ) {
	wp_nonce_field( 'afn_en_save', 'afn_en_nonce' );
	echo '<p>When filled, this article appears in English when the visitor chooses English. Articles without an English title are hidden in English mode.</p>';
	echo '<p><label for="afn_title_en"><strong>English title</strong></label><br>';
	echo '<input type="text" id="afn_title_en" name="afn_title_en" dir="ltr" style="width:100%" value="' . esc_attr( afn_en_field( $post->ID, 'title' ) ) . '"></p>';
	echo '<p><label for="afn_excerpt_en"><strong>English excerpt</strong></label><br>';
	echo '<textarea id="afn_excerpt_en" name="afn_excerpt_en" dir="ltr" rows="3" style="width:100%">' . esc_textarea( afn_en_field( $post->ID, 'excerpt' ) ) . '</textarea></p>';
	echo '<p><label for="afn_content_en"><strong>English content</strong></label><br>';
	echo '<textarea id="afn_content_en" name="afn_content_en" dir="ltr" rows="10" style="width:100%">' . esc_textarea( afn_en_field( $post->ID, 'content' ) ) . '</textarea></p>';
}

/**
 * حفظ النسخة الإنجليزية.
 *
 * @param int $post_id رقم المقال.
 */
function afn_en_save( $post_id ) {
	if ( ! isset( $_POST['afn_en_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['afn_en_nonce'] ) ), 'afn_en_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$fields = array(
		'title'   => 'sanitize_text_field',
		'excerpt' => 'sanitize_textarea_field',
		'content' => 'wp_kses_post',
	);
	foreach ( $fields as $key => $sanitize ) {
		$value = isset( $_POST[ 'afn_' . $key . '_en' ] ) ? call_user_func( $sanitize, wp_unslash( $_POST[ 'afn_' . $key . '_en' ] ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( '' !== trim( (string) $value ) ) {
			update_post_meta( $post_id, '_afn_' . $key . '_en', $value );
		} else {
			delete_post_meta( $post_id, '_afn_' . $key . '_en' );
		}
	}
}
add_action( 'save_post_post', 'afn_en_save' );

/**
 * عناوين القوائم بالإنجليزية دون عربي.
 *
 * @param string $title العنوان.
 * @param mixed  $item عنصر القائمة.
 * @return string
 */
function afn_en_menu_title( $title, $item = null ) {
	if ( ! afn_is_en() || is_admin() || ! preg_match( '/[\x{0600}-\x{06FF}]/u', $title ) ) {
		return $title;
	}
	if ( $item && ! empty( $item->object_id ) && 'post_type' === $item->type ) {
		$en = afn_en_field( (int) $item->object_id, 'title' );
		if ( '' !== $en ) {
			return $en;
		}
	}
	if ( $item && ! empty( $item->object_id ) && 'taxonomy' === $item->type ) {
		$term = get_term( (int) $item->object_id );
		if ( $term && ! is_wp_error( $term ) ) {
			return afn_en_term_name( $title, $term );
		}
	}
	return afn_en_term_name( $title, null );
}
add_filter( 'nav_menu_item_title', 'afn_en_menu_title', 10, 2 );
