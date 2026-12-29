<?php
/**
 * دوال مساعدة: الإعدادات واللغة والأقسام والألوان.
 *
 * @package AfkarTech_News
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * تعريف أقسام الصفحة الرئيسية.
 *
 * @return array
 */
function afn_sections() {
	return array(
		'ticker'        => array(
			'ar'    => 'شريط الأخبار',
			'en'    => 'News Ticker',
			'order' => 1,
			'count' => 8,
		),
		'authors'       => array(
			'ar'    => 'أشهر 3 كتّاب',
			'en'    => 'Top 3 Authors',
			'order' => 2,
			'count' => 3,
		),
		'hero'          => array(
			'ar'    => 'الخبر الرئيسي',
			'en'    => 'Top Story',
			'order' => 3,
			'count' => 4,
		),
		'updated'       => array(
			'ar'    => 'أخبار محدّثة',
			'en'    => 'Updated News',
			'order' => 4,
			'count' => 4,
		),
		'caricature'    => array(
			'ar'    => 'كاريكاتير',
			'en'    => 'Caricature',
			'order' => 5,
			'count' => 3,
		),
		'documents'     => array(
			'ar'    => 'وثائق بريطانية',
			'en'    => 'British Documents',
			'order' => 6,
			'count' => 2,
		),
		'interviews'    => array(
			'ar'    => 'حوارات',
			'en'    => 'Interviews',
			'order' => 7,
			'count' => 3,
		),
		'video'         => array(
			'ar'    => 'فيديو',
			'en'    => 'Video',
			'order' => 12,
			'count' => 3,
		),
		'subscriptions' => array(
			'ar'    => 'اشتراكات',
			'en'    => 'Subscriptions',
			'order' => 9,
			'count' => 1,
		),
		'mostread'      => array(
			'ar'    => 'الأكثر قراءة',
			'en'    => 'Most Read',
			'order' => 10,
			'count' => 10,
		),
		'articles'      => array(
			'ar'    => 'مقالات',
			'en'    => 'Articles',
			'order' => 11,
			'count' => 10,
		),
	);
}

/**
 * قيمة إعداد من المخصص.
 *
 * @param string $key المفتاح.
 * @param mixed  $fallback الافتراضي.
 * @return mixed
 */
function afn_opt( $key, $fallback = '' ) {
	return get_theme_mod( 'afn_' . $key, $fallback );
}

/**
 * هل هذه النسخة المدفوعة؟
 *
 * @return bool
 */
function afn_is_pro() {
	return defined( 'AFN_PRO' ) && AFN_PRO;
}

/**
 * لغة الواجهة المختارة: عربي أو إنجليزي أو حسب الموقع.
 *
 * @return string ar|en
 */
function afn_lang() {
	// اختيار الزائر من رابط اللغة يسبق إعداد المدير.
	if ( isset( $_COOKIE['afn_lang'] ) ) {
		$cookie_lang = sanitize_key( wp_unslash( $_COOKIE['afn_lang'] ) );
		if ( in_array( $cookie_lang, array( 'ar', 'en' ), true ) ) {
			return $cookie_lang;
		}
	}
	$choice = afn_opt( 'language', 'auto' );
	if ( 'ar' === $choice || 'en' === $choice ) {
		return $choice;
	}
	return ( 0 === strpos( get_locale(), 'ar' ) ) ? 'ar' : 'en';
}

/**
 * نص واجهة باللغة المختارة.
 *
 * @param string $key المفتاح.
 * @return string
 */
function afn_t( $key ) {
	$strings = array(
		'home'            => array( 'الرئيسية', 'Home' ),
		'more'            => array( 'المزيد', 'More' ),
		'all_sections'    => array( 'جميع الأقسام', 'All sections' ),
		'breaking'        => array( 'عاجل', 'Breaking' ),
		'search_ph'       => array( 'ابحث عن مقال، خبر، كاتب...', 'Search articles, news, authors...' ),
		'search'          => array( 'بحث', 'Search' ),
		'top_authors'     => array( 'أشهر 3 كتّاب', 'Top 3 Authors' ),
		'latest_of'       => array( 'آخر مقالاتهم', 'Their latest articles' ),
		'all_authors'     => array( 'عرض جميع الكتّاب', 'View all authors' ),
		'read_article'    => array( 'اقرأ المقال', 'Read article' ),
		'updated'         => array( 'أخبار محدّثة', 'Updated News' ),
		'view_all'        => array( 'عرض الكل', 'View all' ),
		'caricature'      => array( 'كاريكاتير', 'Caricature' ),
		'all_caricature'  => array( 'جميع الرسوم', 'All caricatures' ),
		'readers_mail'    => array( 'بريد القراء', 'Readers Mail' ),
		'share_opinion'   => array( 'شاركنا رأيك', 'Share your opinion' ),
		'documents'       => array( 'وثائق بريطانية', 'British Documents' ),
		'read_documents'  => array( 'اقرأ الوثائق', 'Read the documents' ),
		'interviews'      => array( 'حوارات', 'Interviews' ),
		'all_interviews'  => array( 'جميع الحوارات', 'All interviews' ),
		'watch_interview' => array( 'شاهد الحوار', 'Watch the interview' ),
		'video'           => array( 'فيديو', 'Video' ),
		'subscriptions'   => array( 'اشتراكات', 'Subscriptions' ),
		'most_read'       => array( 'الأكثر قراءة', 'Most Read' ),
		'articles'        => array( 'مقالات', 'Articles' ),
		'written'         => array( 'مكتوبة', 'Written' ),
		'read_tab'        => array( 'مقروءة', 'Most read' ),
		'ago'             => array( 'قبل', 'ago' ),
		'views'           => array( 'مشاهدة', 'views' ),
		'email_ph'        => array( 'بريدك الإلكتروني', 'Your email address' ),
		'subscribe'       => array( 'اشترك', 'Subscribe' ),
		'dark'            => array( 'الوضع الليلي', 'Dark mode' ),
		'light'           => array( 'الوضع النهاري', 'Light mode' ),
		'no_posts'        => array( 'لا توجد مقالات بعد.', 'No articles yet.' ),
		'related'         => array( 'اقرأ أيضًا', 'Read also' ),
		'comments'        => array( 'التعليقات', 'Comments' ),
		'by'              => array( 'بقلم', 'By' ),
		'not_found'       => array( 'الصفحة غير موجودة', 'Page not found' ),
		'results_for'     => array( 'نتائج البحث عن', 'Search results for' ),
		'issue'           => array( 'العدد الجديد', 'New issue' ),
		'read_issue'      => array( 'اقرأ العدد الجديد الآن', 'Read the new issue now' ),
		'follow_us'       => array( 'تابعنا', 'Follow us' ),
		'skip_content'    => array( 'تخطَّ إلى المحتوى', 'Skip to content' ),
		'primary_nav'     => array( 'القائمة الرئيسية', 'Primary menu' ),
		'topbar_nav'      => array( 'قائمة الشريط العلوي', 'Top bar menu' ),
		'menu'            => array( 'القائمة', 'Menu' ),
	);
	if ( ! isset( $strings[ $key ] ) ) {
		return $key;
	}
	return ( 'ar' === afn_lang() ) ? $strings[ $key ][0] : $strings[ $key ][1];
}

/**
 * عنوان قسم باللغة المختارة مع احترام عنوان المدير.
 *
 * @param string $section مفتاح القسم.
 * @return string
 */
function afn_section_title( $section ) {
	$defs   = afn_sections();
	$lang   = afn_lang();
	$custom = afn_opt( $section . '_title_' . $lang, '' );
	if ( $custom ) {
		return $custom;
	}
	return isset( $defs[ $section ][ $lang ] ) ? $defs[ $section ][ $lang ] : $section;
}

/**
 * لون تمييز قسم أو اللون الأساسي.
 *
 * @param string $section مفتاح القسم.
 * @return string
 */
function afn_section_color( $section ) {
	$color = sanitize_hex_color( (string) afn_opt( $section . '_color', '' ) );
	if ( $color ) {
		return $color;
	}
	// بطاقات المقالات بلون مختلف عن البطاقة الرئيسية ما لم يختر المدير لونًا.
	$fallbacks = array(
		'articles'   => '#0f766e',
		'updated'    => '#b45309',
		'interviews' => '#6d28d9',
	);
	if ( isset( $fallbacks[ $section ] ) ) {
		return $fallbacks[ $section ];
	}
	$primary = sanitize_hex_color( (string) afn_opt( 'primary_color', '#c8102e' ) );
	return $primary ? $primary : '#c8102e';
}

/**
 * استعلام مقالات قسم.
 *
 * @param string $section مفتاح القسم.
 * @param array  $extra وسائط إضافية.
 * @return WP_Query
 */
function afn_section_query( $section, $extra = array() ) {
	$defs  = afn_sections();
	$count = (int) afn_opt( $section . '_count', isset( $defs[ $section ]['count'] ) ? $defs[ $section ]['count'] : 4 );
	$args  = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => max( 1, $count ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	$cat   = (int) afn_opt( $section . '_category', 0 );
	if ( $cat ) {
		$args['cat'] = $cat;
	}
	if ( function_exists( 'afn_is_en' ) && afn_is_en() ) {
		$args['meta_query'] = afn_en_meta_query(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	}
	return new WP_Query( array_merge( $args, $extra ) );
}

/**
 * رابط قسم (تصنيفه المختار أو الأرشيف).
 *
 * @param string $section مفتاح القسم.
 * @return string
 */
function afn_section_link( $section ) {
	$cat = (int) afn_opt( $section . '_category', 0 );
	if ( $cat ) {
		$link = get_category_link( $cat );
		if ( $link && ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	return home_url( '/' );
}

/**
 * وقت نسبي مقروء.
 *
 * @param int $post_id رقم المقال.
 * @return string
 */
function afn_time_ago( $post_id ) {
	$seconds = max( 0, current_time( 'timestamp' ) - get_post_time( 'U', false, $post_id ) ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested
	if ( $seconds > 48 * HOUR_IN_SECONDS ) {
		// بعد 48 ساعة نعرض تاريخ إنشاء المقال بدل الوقت النسبي.
		$ts = get_post_time( 'U', false, $post_id );
		if ( 'en' === afn_lang() ) {
			return gmdate( 'j F Y', $ts + (int) ( get_option( 'gmt_offset' ) * HOUR_IN_SECONDS ) );
		}
		$months = array( 'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر' );
		$local  = $ts + (int) ( get_option( 'gmt_offset' ) * HOUR_IN_SECONDS );
		return (int) gmdate( 'j', $local ) . ' ' . $months[ (int) gmdate( 'n', $local ) - 1 ] . ' ' . gmdate( 'Y', $local );
	}
	$units = array(
		array( YEAR_IN_SECONDS, 'سنة', 'year' ),
		array( MONTH_IN_SECONDS, 'شهر', 'month' ),
		array( WEEK_IN_SECONDS, 'أسبوع', 'week' ),
		array( DAY_IN_SECONDS, 'يوم', 'day' ),
		array( HOUR_IN_SECONDS, 'ساعة', 'hour' ),
		array( MINUTE_IN_SECONDS, 'دقيقة', 'minute' ),
	);
	foreach ( $units as $unit ) {
		if ( $seconds >= $unit[0] ) {
			$n = (int) floor( $seconds / $unit[0] );
			return ( 'ar' === afn_lang() )
				? 'قبل ' . number_format_i18n( $n ) . ' ' . $unit[1]
				: number_format_i18n( $n ) . ' ' . $unit[2] . ( $n > 1 ? 's' : '' ) . ' ago';
		}
	}
	return ( 'ar' === afn_lang() ) ? 'الآن' : 'just now';
}

/**
 * تاريخ اليوم بلغة الواجهة مهما كانت لغة الموقع.
 *
 * @return string
 */
function afn_today() {
	$ts = current_time( 'timestamp' ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested
	if ( 'en' === afn_lang() ) {
		return gmdate( 'l j F Y', $ts );
	}
	$days   = array( 'الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت' );
	$months = array( 'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر' );
	return $days[ (int) gmdate( 'w', $ts ) ] . ' ' . (int) gmdate( 'j', $ts ) . ' ' . $months[ (int) gmdate( 'n', $ts ) - 1 ] . ' ' . gmdate( 'Y', $ts );
}

/**
 * هل تظهر أعداد المشاهدات؟
 *
 * @return bool
 */
function afn_views_visible() {
	if ( '0' === (string) afn_opt( 'views_show', '1' ) ) {
		return false;
	}
	return ! afn_is_pro() || '1' === (string) afn_opt( 'meta_views', '1' );
}

/**
 * عدد المشاهدات المعروض: الحقيقي + قاعدة تجميلية اختيارية ثابتة لكل مقال.
 * الإزاحة العشوائية الظاهرية مشتقة من رقم المقال فلا تتغير بين الزيارات.
 *
 * @param int $post_id رقم المقال.
 * @return int
 */
function afn_display_views( $post_id ) {
	$views = (int) get_post_meta( $post_id, '_afn_views', true );
	if ( '1' === (string) afn_opt( 'views_decorative', '0' ) ) {
		$base   = max( 0, min( 10000000, (int) afn_opt( 'views_decorative_base', 1200 ) ) );
		$spread = max( 0, min( 100000, (int) afn_opt( 'views_decorative_spread', 800 ) ) );
		$offset = $spread ? (int) ( sprintf( '%u', crc32( 'afn-views-' . (int) $post_id ) ) % ( $spread + 1 ) ) : 0;
		$views += $base + $offset;
	}
	return $views;
}

/**
 * طريقة أنيميشن البطاقات المختارة.
 *
 * @return string curve|lift|zoom|shine|off
 */
function afn_card_animation() {
	$mode = (string) afn_opt( 'card_animation', 'curve' );
	return in_array( $mode, array( 'curve', 'lift', 'zoom', 'shine', 'off' ), true ) ? $mode : 'curve';
}

/**
 * CSS ديناميكي من إعدادات المخصص.
 *
 * @return string
 */
function afn_dynamic_css() {
	$primary       = sanitize_hex_color( (string) afn_opt( 'primary_color', '#c8102e' ) );
	$primary       = $primary ? $primary : '#c8102e';
	$radius        = max( 0, min( 40, (int) afn_opt( 'radius', 18 ) ) );
	$ar_font       = afn_opt( 'font_ar', 'Almarai' );
	$en_font       = afn_opt( 'font_en', 'Inter' );
	$anim          = afn_opt( 'animation', 'on' );
	$allowed       = array( 'IBM Plex Sans Arabic', 'Cairo', 'Tajawal', 'Almarai', 'Inter' );
	$ar_font       = in_array( $ar_font, $allowed, true ) ? $ar_font : 'Almarai';
	$en_font       = in_array( $en_font, $allowed, true ) ? $en_font : 'Inter';
	$h_ar          = afn_opt( 'font_heading_ar', 'Almarai' );
	$h_en          = afn_opt( 'font_heading_en', 'Inter' );
	$h_ar          = in_array( $h_ar, $allowed, true ) ? $h_ar : 'Almarai';
	$h_en          = in_array( $h_en, $allowed, true ) ? $h_en : 'Inter';
	$fsize         = max( 14, min( 20, (int) afn_opt( 'font_size', 16 ) ) );
	$grad_style    = (string) afn_opt( 'gradient_style', 'diagonal' );
	$grad_strength = max( 0, min( 100, (int) afn_opt( 'gradient_strength', 70 ) ) );
	$grad_dark     = max( 10, 100 - $grad_strength );
	if ( 'none' === $grad_style ) {
		$gradient = $primary;
	} elseif ( 'vertical' === $grad_style ) {
		$gradient = 'linear-gradient(180deg,' . $primary . ',color-mix(in srgb,' . $primary . ' ' . $grad_dark . '%,#101828))';
	} elseif ( 'radial' === $grad_style ) {
		$gradient = 'radial-gradient(120% 140% at 85% 0%,color-mix(in srgb,' . $primary . ' 72%,#ffffff),' . $primary . ' 45%,color-mix(in srgb,' . $primary . ' ' . $grad_dark . '%,#101828))';
	} else {
		$gradient = 'linear-gradient(150deg,' . $primary . ',color-mix(in srgb,' . $primary . ' ' . $grad_dark . '%,#101828))';
	}
	$avatar_shape  = (string) afn_opt( 'author_avatar_shape', 'circle' );
	$avatar_radius = 'circle' === $avatar_shape ? '50%' : ( 'square' === $avatar_shape ? '0px' : max( 0, min( 60, (int) afn_opt( 'author_avatar_radius', 18 ) ) ) . 'px' );
	$frame_width   = '1' === (string) afn_opt( 'author_avatar_frame', '1' ) ? max( 0, min( 10, (int) afn_opt( 'author_avatar_frame_width', 3 ) ) ) : 0;
	$frame_color   = sanitize_hex_color( (string) afn_opt( 'author_avatar_frame_color', '' ) );
	$css           = ':root{--afn-primary:' . $primary . ';--afn-gradient:' . $gradient . ';--afn-radius:' . $radius . 'px;'
		. '--afn-avatar-radius:' . $avatar_radius . ';--afn-avatar-frame-width:' . $frame_width . 'px;'
		. '--afn-avatar-frame-color:' . ( $frame_color ? $frame_color : 'var(--afn-accent,var(--afn-primary))' ) . ';'
		. '--afn-font-ar:"' . esc_attr( $ar_font ) . '",sans-serif;'
		. '--afn-font-en:"' . esc_attr( $en_font ) . '",sans-serif;'
		. '--afn-font-heading-ar:"' . esc_attr( $h_ar ) . '",sans-serif;'
		. '--afn-font-heading-en:"' . esc_attr( $h_en ) . '",sans-serif;'
		. '--afn-font-size:' . $fsize . 'px;}';
	if ( afn_is_pro() ) {
		$width = max( 1080, min( 1600, (int) afn_opt( 'layout_width', 1320 ) ) );
		$speed = max( 15, min( 90, (int) afn_opt( 'ticker_speed', 45 ) ) );
		$lh    = max( 14, min( 21, (int) afn_opt( 'line_height', 17 ) ) ) / 10;
		$ssize = max( 28, min( 56, (int) afn_opt( 'social_size', 38 ) ) );
		$css  .= ':root{--afn-width:' . $width . 'px;--afn-ticker-speed:' . $speed . 's;--afn-line-height:' . $lh . ';--afn-social-size:' . $ssize . 'px;}';
		if ( '1' === (string) afn_opt( 'sticky_header', '1' ) ) {
			$css .= '.afn-navbar{position:sticky;top:0;z-index:80}';
		}
		$style = (string) afn_opt( 'social_style', 'circle' );
		if ( 'rounded' === $style ) {
			$css .= '.afn-social-link{border-radius:12px}';
		} elseif ( 'square' === $style ) {
			$css .= '.afn-social-link{border-radius:4px}';
		} elseif ( 'plain' === $style ) {
			$css .= '.afn-social-link{background:transparent!important;box-shadow:none}';
		}
		$mode = (string) afn_opt( 'social_color_mode', 'brand' );
		if ( 'primary' === $mode ) {
			$css .= '.afn-social-link{--afn-brand:var(--afn-primary)}';
		} elseif ( 'mono' === $mode ) {
			$css .= '.afn-social-link{--afn-brand:#5b6472}';
		}
		if ( 'end' === (string) afn_opt( 'social_side_position', 'start' ) ) {
			$css .= '.afn-social-side{inset-inline-start:auto;inset-inline-end:14px}';
		}
		if ( '1' === (string) afn_opt( 'social_hide_mobile', '1' ) ) {
			$css .= '@media(max-width:768px){.afn-social-side{display:none}}';
		}
		if ( 'reverse' === (string) afn_opt( 'hero_layout', 'classic' ) ) {
			$css .= '.afn-hero{grid-template-columns:1fr 2fr}.afn-hero>article{order:2}';
		} elseif ( 'equal' === (string) afn_opt( 'hero_layout', 'classic' ) ) {
			$css .= '.afn-hero{grid-template-columns:1fr 1fr}';
		}
	}
	if ( 'off' === $anim || 'off' === afn_card_animation() ) {
		$css .= '.afn-reveal{opacity:1!important;transform:none!important;transition:none!important}';
	}
	return $css;
}

/**
 * عدد كلمات المقتطف في البطاقات (مصدر واحد بدل التكرار).
 *
 * @return int
 */
function afn_excerpt_words() {
	return afn_is_pro() ? max( 8, min( 45, (int) afn_opt( 'excerpt_words', 24 ) ) ) : 24;
}
