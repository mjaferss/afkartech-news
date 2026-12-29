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
			'Inter'   => 'Inter',
			'Cairo'   => 'Cairo',
			'Tajawal' => 'Tajawal',
		),
		'Inter'
	);
	afn_add_select(
		$wp_customize,
		'font_heading_ar',
		'afn_general',
		__( 'خط العناوين العربي / Arabic heading font', 'afkartech-news' ),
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
		'font_heading_en',
		'afn_general',
		__( 'خط العناوين الإنجليزي / English heading font', 'afkartech-news' ),
		array(
			'Inter'   => 'Inter',
			'Cairo'   => 'Cairo',
			'Tajawal' => 'Tajawal',
			'Almarai' => 'Almarai',
		),
		'Inter'
	);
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

	// البطاقات والأنيميشن والمشاهدات والتدرج.
	$wp_customize->add_section(
		'afn_cards',
		array(
			'title'       => __( 'البطاقات والأنيميشن والمشاهدات والتدرج', 'afkartech-news' ),
			'description' => __( 'طريقة أنيميشن البطاقات عند المرور، أعداد المشاهدات، وتدرج الفوتر والبطاقات بلون الثيم.', 'afkartech-news' ),
			'panel'       => 'afn_panel',
		)
	);
	afn_add_select(
		$wp_customize,
		'card_animation',
		'afn_cards',
		__( 'طريقة أنيميشن البطاقات عند المرور', 'afkartech-news' ),
		array(
			'curve' => __( 'الكيرف يكمل حول البطاقة مع ظل', 'afkartech-news' ),
			'lift'  => __( 'رفع البطاقة وظل عميق', 'afkartech-news' ),
			'zoom'  => __( 'تكبير الصورة داخل البطاقة', 'afkartech-news' ),
			'shine' => __( 'لمعة ضوئية تمر على البطاقة', 'afkartech-news' ),
			'off'   => __( 'إيقاف الأنيميشن (الوضع الحالي الثابت)', 'afkartech-news' ),
		),
		'curve'
	);
	afn_add_select(
		$wp_customize,
		'views_show',
		'afn_cards',
		__( 'إظهار أعداد المشاهدات', 'afkartech-news' ),
		array(
			'1' => __( 'ظاهرة', 'afkartech-news' ),
			'0' => __( 'مخفية', 'afkartech-news' ),
		),
		'1'
	);
	afn_add_select(
		$wp_customize,
		'views_decorative',
		'afn_cards',
		__( 'أرقام مشاهدات تجميلية تبدأ من رقم تحدده', 'afkartech-news' ),
		array(
			'0' => __( 'معطلة (الأرقام الحقيقية فقط)', 'afkartech-news' ),
			'1' => __( 'مفعلة', 'afkartech-news' ),
		),
		'0'
	);
	afn_add_number( $wp_customize, 'views_decorative_base', 'afn_cards', __( 'تبدأ المشاهدات التجميلية من', 'afkartech-news' ), 1200, 0, 10000000 );
	afn_add_number( $wp_customize, 'views_decorative_spread', 'afn_cards', __( 'مدى الزيادة العشوائية فوق الرقم لكل مقال', 'afkartech-news' ), 800, 0, 100000 );
	afn_add_select(
		$wp_customize,
		'gradient_style',
		'afn_cards',
		__( 'تدرج الفوتر والبطاقات بلون الثيم', 'afkartech-news' ),
		array(
			'diagonal' => __( 'تدرج مائل', 'afkartech-news' ),
			'vertical' => __( 'تدرج عمودي', 'afkartech-news' ),
			'radial'   => __( 'تدرج دائري مضيء', 'afkartech-news' ),
			'none'     => __( 'بلا تدرج (لون ثابت)', 'afkartech-news' ),
		),
		'diagonal'
	);
	afn_add_range( $wp_customize, 'gradient_strength', 'afn_cards', __( 'قوة التدرج', 'afkartech-news' ), 70, 0, 100 );
	afn_add_select(
		$wp_customize,
		'author_avatar_shape',
		'afn_cards',
		__( 'شكل صورة الكتّاب', 'afkartech-news' ),
		array(
			'circle'  => __( 'دائرية', 'afkartech-news' ),
			'square'  => __( 'مربعة', 'afkartech-news' ),
			'rounded' => __( 'مربعة مدورة الزوايا', 'afkartech-news' ),
		),
		'circle'
	);
	afn_add_select(
		$wp_customize,
		'author_avatar_frame',
		'afn_cards',
		__( 'إطار صورة الكتّاب', 'afkartech-news' ),
		array(
			'1' => __( 'ظاهر', 'afkartech-news' ),
			'0' => __( 'بدون إطار', 'afkartech-news' ),
		),
		'1'
	);
	afn_add_color( $wp_customize, 'author_avatar_frame_color', 'afn_cards', __( 'لون إطار صورة الكتّاب (اتركه فارغًا للون القسم)', 'afkartech-news' ), '' );
	afn_add_range( $wp_customize, 'author_avatar_frame_width', 'afn_cards', __( 'سمك إطار صورة الكتّاب (بكسل)', 'afkartech-news' ), 3, 0, 10 );
	afn_add_range( $wp_customize, 'author_avatar_radius', 'afn_cards', __( 'تدوير زوايا صورة الكتّاب (بكسل، للشكل المدور)', 'afkartech-news' ), 18, 0, 60 );

	// الترويسة.
	$wp_customize->add_section(
		'afn_header',
		array(
			'title' => __( 'الترويسة والعدد', 'afkartech-news' ),
			'panel' => 'afn_panel',
		)
	);
	afn_add_text( $wp_customize, 'issue_text_ar', 'afn_header', __( 'نص صندوق العدد (عربي، فارغ = مخفي)', 'afkartech-news' ), '' );
	afn_add_text( $wp_customize, 'issue_text_en', 'afn_header', __( 'نص صندوق العدد (إنجليزي، فارغ = مخفي)', 'afkartech-news' ), '' );
	afn_add_url( $wp_customize, 'issue_link', 'afn_header', __( 'رابط العدد', 'afkartech-news' ), '' );
	afn_add_text( $wp_customize, 'weather_text', 'afn_header', __( 'نص الطقس في الشريط العلوي (عربي)', 'afkartech-news' ), '' );
	afn_add_text( $wp_customize, 'weather_text_en', 'afn_header', __( 'نص الطقس في الشريط العلوي (إنجليزي)', 'afkartech-news' ), '' );
	afn_add_text( $wp_customize, 'site_name_en', 'afn_header', __( 'اسم الموقع بالإنجليزية', 'afkartech-news' ), '' );
	afn_add_text( $wp_customize, 'site_desc_en', 'afn_header', __( 'وصف الموقع بالإنجليزية', 'afkartech-news' ), '' );
	afn_add_text( $wp_customize, 'subscribe_text_ar', 'afn_header', __( 'نص الاشتراكات (عربي)', 'afkartech-news' ), 'كن جزءًا من قراءتنا المعمقة، اشترك ليصلك العدد والنشرة الأسبوعية.' );
	afn_add_text( $wp_customize, 'subscribe_text_en', 'afn_header', __( 'نص الاشتراكات (إنجليزي)', 'afkartech-news' ), 'Be part of our in-depth reading. Subscribe for the issue and weekly newsletter.' );
	afn_add_url( $wp_customize, 'subscribe_action', 'afn_header', __( 'رابط إرسال نموذج الاشتراك', 'afkartech-news' ), '' );

	// السوشل ميديا: الفوتر ظاهر افتراضيًا والشريط الجانبي مخفي افتراضيًا.
	$wp_customize->add_section(
		'afn_social',
		array(
			'title'       => __( 'السوشل ميديا: الروابط والمكان', 'afkartech-news' ),
			'description' => __( 'اترك الحقل فارغًا لاستخدام رابط المنصة المحفوظ أصلًا في إعدادات موقعك أو ثيمك السابق إن وُجد، أو ضع رابط حسابك هنا لتظهر أيقونته في الفوتر. الافتراضي: الفوتر ظاهر والشريط الجانبي مخفي.', 'afkartech-news' ),
			'panel'       => 'afn_panel',
		)
	);
	afn_add_select(
		$wp_customize,
		'social_show_footer',
		'afn_social',
		__( 'الأيقونات في الفوتر', 'afkartech-news' ),
		array(
			'1' => __( 'ظاهرة', 'afkartech-news' ),
			'0' => __( 'مخفية', 'afkartech-news' ),
		),
		'1'
	);
	afn_add_select(
		$wp_customize,
		'social_show_side',
		'afn_social',
		__( 'الأيقونات في شريط جانبي بجانب الشاشة', 'afkartech-news' ),
		array(
			'0' => __( 'مخفية', 'afkartech-news' ),
			'1' => __( 'ظاهرة', 'afkartech-news' ),
		),
		'0'
	);
	afn_add_select(
		$wp_customize,
		'social_show_topbar',
		'afn_social',
		__( 'الأيقونات في الشريط العلوي', 'afkartech-news' ),
		array(
			'0' => __( 'مخفية', 'afkartech-news' ),
			'1' => __( 'ظاهرة', 'afkartech-news' ),
		),
		'0'
	);
	$afn_social_examples = array(
		'facebook'  => 'https://www.facebook.com/yourpage',
		'x'         => 'https://x.com/youraccount',
		'instagram' => 'https://www.instagram.com/youraccount',
		'youtube'   => 'https://www.youtube.com/@yourchannel',
		'tiktok'    => 'https://www.tiktok.com/@youraccount',
		'whatsapp'  => 'https://whatsapp.com/channel/...',
		'telegram'  => 'https://t.me/yourchannel',
		'linkedin'  => 'https://www.linkedin.com/company/yourcompany',
		'snapchat'  => 'https://www.snapchat.com/add/youraccount',
		'pinterest' => 'https://www.pinterest.com/youraccount',
		'rss'       => home_url( '/feed/' ),
		'email'     => 'mailto:info@example.com',
	);
	foreach ( afn_social_platforms() as $afn_key => $afn_platform ) {
		afn_add_url( $wp_customize, 'social_' . $afn_key, 'afn_social', $afn_platform['ar'] . ' / ' . $afn_platform['en'], isset( $afn_social_examples[ $afn_key ] ) ? $afn_social_examples[ $afn_key ] : '' );
	}
	afn_add_select(
		$wp_customize,
		'social_rss_auto',
		'afn_social',
		__( 'استخدام رابط خلاصة الموقع تلقائيًا إن كان حقل RSS فارغًا', 'afkartech-news' ),
		array(
			'0' => __( 'لا', 'afkartech-news' ),
			'1' => __( 'نعم', 'afkartech-news' ),
		),
		'1'
	);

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
 * @param mixed                $fallback الافتراضي.
 */
function afn_add_select( $c, $key, $section, $label, $choices, $fallback ) {
	$allowed = array_map( 'strval', array_keys( $choices ) );
	$c->add_setting(
		'afn_' . $key,
		array(
			'default'           => $fallback,
			'capability'        => 'edit_theme_options',
			'sanitize_callback' => function ( $value ) use ( $allowed, $fallback ) {
				$value = is_numeric( $value ) ? (string) (int) $value : sanitize_text_field( (string) $value );
				return in_array( $value, $allowed, true ) ? $value : $fallback;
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
 * @param string               $fallback الافتراضي.
 */
function afn_add_color( $c, $key, $section, $label, $fallback ) {
	$c->add_setting(
		'afn_' . $key,
		array(
			'default'           => $fallback,
			'capability'        => 'edit_theme_options',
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
 * @param string               $fallback الافتراضي.
 */
function afn_add_text( $c, $key, $section, $label, $fallback ) {
	$c->add_setting(
		'afn_' . $key,
		array(
			'default'           => $fallback,
			'capability'        => 'edit_theme_options',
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
 * @param int                  $fallback الافتراضي.
 * @param int                  $min الأدنى.
 * @param int                  $max الأعلى.
 */
function afn_add_range( $c, $key, $section, $label, $fallback, $min, $max ) {
	$c->add_setting(
		'afn_' . $key,
		array(
			'default'           => $fallback,
			'capability'        => 'edit_theme_options',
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
function afn_add_url( $c, $key, $section, $label, $placeholder = '' ) {
	$c->add_setting(
		'afn_' . $key,
		array(
			'default'           => '',
			'capability'        => 'edit_theme_options',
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
			'label'       => $label,
			// translators: %s: example social profile URL.
			'description' => $placeholder ? sprintf( __( 'مثال: %s — اتركه فارغًا للرابط المحفوظ في إعدادات الموقع إن وُجد.', 'afkartech-news' ), $placeholder ) : '',
			'section'     => $section,
			'type'        => 'url',
			'input_attrs' => array( 'placeholder' => $placeholder ),
		)
	);
}

/**
 * إضافة حقل رقم محصور.
 *
 * @param WP_Customize_Manager $c المخصص.
 * @param string               $key المفتاح.
 * @param string               $section القسم.
 * @param string               $label العنوان.
 * @param int                  $fallback الافتراضي.
 * @param int                  $min الأدنى.
 * @param int                  $max الأعلى.
 */
function afn_add_number( $c, $key, $section, $label, $fallback, $min, $max ) {
	$c->add_setting(
		'afn_' . $key,
		array(
			'default'           => $fallback,
			'capability'        => 'edit_theme_options',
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
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => $min,
				'max'  => $max,
				'step' => 1,
			),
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
			'capability'        => 'edit_theme_options',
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
