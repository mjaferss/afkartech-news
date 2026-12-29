<?php
/**
 * المخصص: تحكم كامل بالألوان والخطوط وكل قسم.
 *
 * @package AfkarTech_News
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * تسجيل إعدادات المخصص.
 *
 * @param WP_Customize_Manager $wp_customize مدير المخصص.
 */
function afn_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'afn_panel',
		array(
			'title'    => __( 'إعدادات المجلة الإخبارية', 'afkartech-news' ),
			'priority' => 30,
		)
	);

	// الإعدادات العامة.
	$wp_customize->add_section(
		'afn_general',
		array(
			'title' => __( 'عام: اللغة والألوان والخطوط', 'afkartech-news' ),
			'panel' => 'afn_panel',
		)
	);
	afn_add_select(
		$wp_customize,
		'language',
		'afn_general',
		__( 'لغة الواجهة', 'afkartech-news' ),
		array(
			'auto' => __( 'حسب لغة الموقع', 'afkartech-news' ),
			'ar'   => 'العربية',
			'en'   => 'English',
		),
		'auto'
	);
	afn_add_color( $wp_customize, 'primary_color', 'afn_general', __( 'اللون الأساسي للثيم', 'afkartech-news' ), '#c8102e' );
	afn_add_select(
		$wp_customize,
		'font_ar',
		'afn_general',
		__( 'خط النص العربي / Arabic body font', 'afkartech-news' ),
		array(
			'Almarai'              => 'Almarai',
			'IBM Plex Sans Arabic' => 'IBM Plex Sans Arabic',
			'Cairo'                => 'Cairo',
			'Tajawal'              => 'Tajawal',
		),
		'Almarai'
	);
	afn_add_select(
		$wp_customize,
		'font_en',
		'afn_general',
		__( 'خط النص الإنجليزي / English body font', 'afkartech-news' ),
		array(
			'Inter'  => 'Inter',
			'Cairo'  => 'Cairo',
			'Tajawal' => 'Tajawal',
		),
		'Inter'
	);
	afn_add_select( $wp_customize, 'font_heading_ar', 'afn_general', __( 'خط العناوين العربي / Arabic heading font', 'afkartech-news' ), array( 'Almarai' => 'Almarai', 'IBM Plex Sans Arabic' => 'IBM Plex Sans Arabic', 'Cairo' => 'Cairo', 'Tajawal' => 'Tajawal' ), 'Almarai' );
	afn_add_select( $wp_customize, 'font_heading_en', 'afn_general', __( 'خط العناوين الإنجليزي / English heading font', 'afkartech-news' ), array( 'Inter' => 'Inter', 'Cairo' => 'Cairo', 'Tajawal' => 'Tajawal', 'Almarai' => 'Almarai' ), 'Inter' );
	afn_add_range( $wp_customize, 'font_size', 'afn_general', __( 'حجم خط النص / Body font size (px)', 'afkartech-news' ), 16, 14, 20 );
	afn_add_range( $wp_customize, 'radius', 'afn_general', __( 'تدوير زوايا البطاقات (بكسل)', 'afkartech-news' ), 18, 0, 40 );
	afn_add_select(
		$wp_customize,
		'animation',
		'afn_general',
		__( 'أنيميشن ظهور البطاقات', 'afkartech-news' ),
		array(
			'on'  => __( 'مفعّل', 'afkartech-news' ),
			'off' => __( 'معطّل', 'afkartech-news' ),
		),
		'on'
	);
	afn_add_select(
		$wp_customize,
		'dark_default',
		'afn_general',
		__( 'الوضع الافتراضي', 'afkartech-news' ),
		array(
			'light' => __( 'نهاري', 'afkartech-news' ),
			'dark'  => __( 'ليلي', 'afkartech-news' ),
			'auto'  => __( 'حسب جهاز الزائر', 'afkartech-news' ),
		),
		'light'
	);

	// الترويسة.
	$wp_customize->add_section(
		'afn_header',
		array(
			'title' => __( 'الترويسة والعدد', 'afkartech-news' ),
			'panel' => 'afn_panel',
		)
	);
	afn_add_text( $wp_customize, 'issue_text_ar', 'afn_header', __( 'نص صندوق العدد (عربي)', 'afkartech-news' ), 'العدد 142 — مايو 2025' );
	afn_add_text( $wp_customize, 'issue_text_en', 'afn_header', __( 'نص صندوق العدد (إنجليزي)', 'afkartech-news' ), 'Issue 142 — May 2025' );
	afn_add_text( $wp_customize, 'issue_link', 'afn_header', __( 'رابط العدد', 'afkartech-news' ), '' );
	afn_add_text( $wp_customize, 'weather_text', 'afn_header', __( 'نص الطقس في الشريط العلوي', 'afkartech-news' ), '' );
	afn_add_text( $wp_customize, 'subscribe_text_ar', 'afn_header', __( 'نص الاشتراكات (عربي)', 'afkartech-news' ), 'كن جزءًا من قراءتنا المعمقة، اشترك ليصلك العدد والنشرة الأسبوعية.' );
	afn_add_text( $wp_customize, 'subscribe_text_en', 'afn_header', __( 'نص الاشتراكات (إنجليزي)', 'afkartech-news' ), 'Be part of our in-depth reading. Subscribe for the issue and weekly newsletter.' );
	afn_add_text( $wp_customize, 'subscribe_action', 'afn_header', __( 'رابط إرسال نموذج الاشتراك', 'afkartech-news' ), '' );

	// السوشل ميديا: الفوتر ظاهر افتراضيًا والشريط الجانبي مخفي افتراضيًا.
	$wp_customize->add_section(
		'afn_social',
		array(
			'title'       => __( 'السوشل ميديا: الروابط والمكان', 'afkartech-news' ),
			'description' => __( 'ضع رابط كل منصة، واختر أين تظهر الأيقونات. الافتراضي: الفوتر ظاهر والشريط الجانبي بجانب الشاشة مخفي.', 'afkartech-news' ),
			'panel'       => 'afn_panel',
		)
	);
	afn_add_select( $wp_customize, 'social_show_footer', 'afn_social', __( 'الأيقونات في الفوتر', 'afkartech-news' ), array( '1' => __( 'ظاهرة', 'afkartech-news' ), '0' => __( 'مخفية', 'afkartech-news' ) ), '1' );
	afn_add_select( $wp_customize, 'social_show_side', 'afn_social', __( 'الأيقونات في شريط جانبي بجانب الشاشة', 'afkartech-news' ), array( '0' => __( 'مخفية', 'afkartech-news' ), '1' => __( 'ظاهرة', 'afkartech-news' ) ), '0' );
	afn_add_select( $wp_customize, 'social_show_topbar', 'afn_social', __( 'الأيقونات في الشريط العلوي', 'afkartech-news' ), array( '0' => __( 'مخفية', 'afkartech-news' ), '1' => __( 'ظاهرة', 'afkartech-news' ) ), '0' );
	foreach ( afn_social_platforms() as $afn_key => $afn_platform ) {
		afn_add_url( $wp_customize, 'social_' . $afn_key, 'afn_social', $afn_platform['ar'] . ' / ' . $afn_platform['en'] );
	}
	afn_add_select( $wp_customize, 'social_rss_auto', 'afn_social', __( 'استخدام رابط خلاصة الموقع تلقائيًا إن كان حقل RSS فارغًا', 'afkartech-news' ), array( '0' => __( 'لا', 'afkartech-news' ), '1' => __( 'نعم', 'afkartech-news' ) ), '0' );

	// أقسام الصفحة الرئيسية.
	$cats = array( 0 => __( 'كل التصنيفات', 'afkartech-news' ) );
	foreach ( get_categories( array( 'hide_empty' => false ) ) as $cat ) {
		$cats[ $cat->term_id ] = $cat->name;
	}
	foreach ( afn_sections() as $key => $def ) {
		$section_id = 'afn_section_' . $key;
		$wp_customize->add_section(
			$section_id,
			array(
				'title' => $def['ar'] . ' / ' . $def['en'],
				'panel' => 'afn_panel',
			)
		);
		afn_add_select(
			$wp_customize,
			$key . '_show',
			$section_id,
			__( 'إظهار القسم', 'afkartech-news' ),
			array(
				'1' => __( 'ظاهر', 'afkartech-news' ),
				'0' => __( 'مخفي', 'afkartech-news' ),
			),
			'1'
		);
		afn_add_range( $wp_customize, $key . '_order', $section_id, __( 'ترتيب القسم', 'afkartech-news' ), $def['order'], 1, 30 );
		afn_add_text( $wp_customize, $key . '_title_ar', $section_id, __( 'العنوان بالعربية', 'afkartech-news' ), $def['ar'] );
		afn_add_text( $wp_customize, $key . '_title_en', $section_id, __( 'العنوان بالإنجليزية', 'afkartech-news' ), $def['en'] );
		afn_add_select( $wp_customize, $key . '_category', $section_id, __( 'تصنيف القسم', 'afkartech-news' ), $cats, 0 );
		afn_add_range( $wp_customize, $key . '_count', $section_id, __( 'عدد المقالات', 'afkartech-news' ), $def['count'], 1, 12 );
		afn_add_color( $wp_customize, $key . '_color', $section_id, __( 'لون تمييز القسم (اتركه فارغًا للأساسي)', 'afkartech-news' ), '' );
	}
}
add_action( 'customize_register', 'afn_customize_register' );

/**
 * إضافة حقل اختيار.
 *
 * @param WP_Customize_Manager $c المخصص.
 * @param string               $key المفتاح.
 * @param string               $section القسم.
 * @param string               $label العنوان.
 * @param array                $choices الخيارات.
 * @param mixed                $default الافتراضي.
 */
function afn_add_select( $c, $key, $section, $label, $choices, $default ) {
	$allowed = array_map( 'strval', array_keys( $choices ) );
	$c->add_setting(
		'afn_' . $key,
		array(
			'default'           => $default,
			'sanitize_callback' => function ( $value ) use ( $allowed, $default ) {
				$value = is_numeric( $value ) ? (string) (int) $value : sanitize_text_field( (string) $value );
				return in_array( $value, $allowed, true ) ? $value : $default;
			},
			'transport'         => 'refresh',
		)
	);
	$c->add_control(
		'afn_' . $key,
		array(
			'label'   => $label,
			'section' => $section,
			'type'    => 'select',
			'choices' => $choices,
		)
	);
}

/**
 * إضافة حقل لون.
 *
 * @param WP_Customize_Manager $c المخصص.
 * @param string               $key المفتاح.
 * @param string               $section القسم.
 * @param string               $label العنوان.
 * @param string               $default الافتراضي.
 */
function afn_add_color( $c, $key, $section, $label, $default ) {
	$c->add_setting(
		'afn_' . $key,
		array(
			'default'           => $default,
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);
	$c->add_control(
		new WP_Customize_Color_Control(
			$c,
			'afn_' . $key,
			array(
				'label'   => $label,
				'section' => $section,
			)
		)
	);
}

/**
 * إضافة حقل نص.
 *
 * @param WP_Customize_Manager $c المخصص.
 * @param string               $key المفتاح.
 * @param string               $section القسم.
 * @param string               $label العنوان.
 * @param string               $default الافتراضي.
 */
function afn_add_text( $c, $key, $section, $label, $default ) {
	$c->add_setting(
		'afn_' . $key,
		array(
			'default'           => $default,
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$c->add_control(
		'afn_' . $key,
		array(
			'label'   => $label,
			'section' => $section,
			'type'    => 'text',
		)
	);
}

/**
 * إضافة حقل مدى رقمي.
 *
 * @param WP_Customize_Manager $c المخصص.
 * @param string               $key المفتاح.
 * @param string               $section القسم.
 * @param string               $label العنوان.
 * @param int                  $default الافتراضي.
 * @param int                  $min الأدنى.
 * @param int                  $max الأعلى.
 */
function afn_add_range( $c, $key, $section, $label, $default, $min, $max ) {
	$c->add_setting(
		'afn_' . $key,
		array(
			'default'           => $default,
			'sanitize_callback' => function ( $value ) use ( $min, $max ) {
				return max( $min, min( $max, (int) $value ) );
			},
		)
	);
	$c->add_control(
		'afn_' . $key,
		array(
			'label'       => $label,
			'section'     => $section,
			'type'        => 'range',
			'input_attrs' => array(
				'min'  => $min,
				'max'  => $max,
				'step' => 1,
			),
		)
	);
}

/**
 * إضافة حقل رابط منقّى.
 *
 * @param WP_Customize_Manager $c المخصص.
 * @param string               $key المفتاح.
 * @param string               $section القسم.
 * @param string               $label العنوان.
 */
function afn_add_url( $c, $key, $section, $label ) {
	$c->add_setting(
		'afn_' . $key,
		array(
			'default'           => '',
			'sanitize_callback' => function ( $value ) {
				$value = trim( (string) $value );
				if ( is_email( $value ) ) {
					return $value;
				}
				return esc_url_raw( $value, array( 'http', 'https', 'mailto' ) );
			},
		)
	);
	$c->add_control(
		'afn_' . $key,
		array(
			'label'   => $label,
			'section' => $section,
			'type'    => 'url',
		)
	);
}

/**
 * إضافة حقل نص طويل منقّى (أكواد الإعلانات).
 *
 * @param WP_Customize_Manager $c المخصص.
 * @param string               $key المفتاح.
 * @param string               $section القسم.
 * @param string               $label العنوان.
 */
function afn_add_textarea( $c, $key, $section, $label ) {
	$c->add_setting(
		'afn_' . $key,
		array(
			'default'           => '',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$c->add_control(
		'afn_' . $key,
		array(
			'label'   => $label,
			'section' => $section,
			'type'    => 'textarea',
		)
	);
}
