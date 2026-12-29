<?php
/**
 * السوشل ميديا: سجل واحد للمنصات والأيقونات والعرض والمشاركة.
 *
 * @package AfkarTech_News
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * منصات السوشل المدعومة: الاسم بالعربية والإنجليزية ولون العلامة ومسار الأيقونة.
 *
 * @return array
 */
function afn_social_platforms() {
	return array(
		'facebook'  => array(
			'ar'    => 'فيسبوك',
			'en'    => 'Facebook',
			'color' => '#1877f2',
			'path'  => 'M13.5 21v-7h2.4l.4-3h-2.8V9.1c0-.9.3-1.5 1.6-1.5h1.3V4.9c-.3 0-1.1-.1-2-.1-2 0-3.4 1.2-3.4 3.5V11H8.5v3H11v7h2.5Z',
		),
		'x'         => array(
			'ar'    => 'إكس',
			'en'    => 'X',
			'color' => '#000000',
			'path'  => 'M17.8 4h2.7l-6 6.8L21.5 20h-5.5l-4.3-5.6L6.7 20H4l6.4-7.3L3.7 4h5.7l3.9 5.1L17.8 4Zm-1 14.4h1.5L8.6 5.5H7L16.8 18.4Z',
		),
		'instagram' => array(
			'ar'    => 'إنستغرام',
			'en'    => 'Instagram',
			'color' => '#e1306c',
			'path'  => 'M12 8.8A3.2 3.2 0 1 0 12 15.2 3.2 3.2 0 0 0 12 8.8Zm0-2.1a5.3 5.3 0 1 1 0 10.6 5.3 5.3 0 0 1 0-10.6Zm6.9-.3a1.2 1.2 0 1 1-2.4 0 1.2 1.2 0 0 1 2.4 0ZM12 4.2c2.5 0 2.8 0 3.8.1 2.6.1 3.8 1.3 3.9 3.9 0 1 .1 1.3.1 3.8s0 2.8-.1 3.8c-.1 2.6-1.3 3.8-3.9 3.9-1 .1-1.3.1-3.8.1s-2.8 0-3.8-.1c-2.6-.1-3.8-1.3-3.9-3.9-.1-1-.1-1.3-.1-3.8s0-2.8.1-3.8c.1-2.6 1.3-3.8 3.9-3.9 1-.1 1.3-.1 3.8-.1ZM12 2.5c-2.6 0-2.9 0-3.9.1-3.4.2-5.4 2.1-5.5 5.5-.1 1-.1 1.3-.1 3.9s0 2.9.1 3.9c.2 3.4 2.1 5.4 5.5 5.5 1 .1 1.3.1 3.9.1s2.9 0 3.9-.1c3.4-.2 5.4-2.1 5.5-5.5.1-1 .1-1.3.1-3.9s0-2.9-.1-3.9c-.2-3.4-2.1-5.4-5.5-5.5-1-.1-1.3-.1-3.9-.1Z',
		),
		'youtube'   => array(
			'ar'    => 'يوتيوب',
			'en'    => 'YouTube',
			'color' => '#ff0000',
			'path'  => 'M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.3 5 12 5 12 5s-6.3 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8c1.5.4 7.8.4 7.8.4s6.3 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8ZM10 15.2V8.8L15.5 12 10 15.2Z',
		),
		'tiktok'    => array(
			'ar'    => 'تيك توك',
			'en'    => 'TikTok',
			'color' => '#000000',
			'path'  => 'M16.6 3c.4 2.2 1.8 3.6 4 3.9v3c-1.5 0-2.9-.5-4-1.3v6.6c0 3.4-2.4 5.8-5.7 5.8A5.6 5.6 0 0 1 5.2 15c0-3.2 2.6-5.7 6-5.5v3.1c-1.6-.3-3 .8-3 2.4 0 1.4 1.1 2.5 2.6 2.5 1.6 0 2.7-1.2 2.7-3V3h3.1Z',
		),
		'whatsapp'  => array(
			'ar'    => 'واتساب',
			'en'    => 'WhatsApp',
			'color' => '#25d366',
			'path'  => 'M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm5.5 14.1c-.2.6-1.3 1.2-1.9 1.2-.5.1-1 .2-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.1-.3.3-.1.6.2.3.8 1.4 1.8 2.2 1.2 1.1 2.3 1.5 2.6 1.6.3.1.5.1.7-.1l1-1.2c.2-.3.4-.2.7-.1l2.1 1c.3.2.5.3.6.4 0 .1 0 .7-.2 1.2Z',
		),
		'telegram'  => array(
			'ar'    => 'تيليغرام',
			'en'    => 'Telegram',
			'color' => '#229ed9',
			'path'  => 'M21.9 4.6 19 19.3c-.2 1-.8 1.2-1.6.8l-4.5-3.3-2.2 2.1c-.2.2-.4.4-.9.4l.3-4.6 8.4-7.6c.4-.3-.1-.5-.6-.2L7.6 13.4 3.1 12c-1-.3-1-1 .2-1.4l17.6-6.8c.8-.3 1.5.2 1 1Z',
		),
		'linkedin'  => array(
			'ar'    => 'لينكدإن',
			'en'    => 'LinkedIn',
			'color' => '#0a66c2',
			'path'  => 'M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9h4v12H3V9Zm7 0h3.8v1.7h.1c.5-1 1.8-2 3.7-2 4 0 4.7 2.6 4.7 6V21h-4v-5.5c0-1.3 0-3-1.9-3s-2.1 1.4-2.1 2.9V21h-4V9Z',
		),
		'snapchat'  => array(
			'ar'    => 'سناب شات',
			'en'    => 'Snapchat',
			'color' => '#b8a600',
			'path'  => 'M12 2c3 0 5 2.2 5 5.2 0 1 .1 1.9.3 2.6.6.2 1.4.1 2-.2.5-.2 1.1.4.8 1-.4.8-1.3 1.3-2 1.7.3.7 1 1.2 1.9 1.5.6.2.6 1 .1 1.3-.8.5-1.8.6-2.7.8-.2.6-.6 1-1.2 1.1-.8.2-1.4-.3-2.2-.3s-1.4.5-2.2.3c-.6-.1-1-.5-1.2-1.1-.9-.2-1.9-.3-2.7-.8-.5-.3-.5-1.1.1-1.3.9-.3 1.6-.8 1.9-1.5-.7-.4-1.6-.9-2-1.7-.3-.6.3-1.2.8-1 .6.3 1.4.4 2 .2.2-.7.3-1.6.3-2.6C7 4.2 9 2 12 2Z',
		),
		'pinterest' => array(
			'ar'    => 'بينترست',
			'en'    => 'Pinterest',
			'color' => '#e60023',
			'path'  => 'M12 2a10 10 0 0 0-3.6 19.3c-.1-.8-.2-2 0-2.9l1.2-5s-.3-.6-.3-1.5c0-1.4.8-2.4 1.8-2.4.9 0 1.3.6 1.3 1.4 0 .9-.6 2.2-.9 3.4-.2 1 .5 1.9 1.6 1.9 1.9 0 3.3-2 3.3-4.8 0-2.5-1.8-4.3-4.4-4.3a4.6 4.6 0 0 0-4.7 4.6c0 .9.3 1.9.8 2.4.1.1.1.2.1.3l-.3 1.1c0 .2-.2.2-.4.1-1.2-.6-2-2.3-2-3.8C5.5 6.6 8.4 4 12.4 4c3.3 0 5.8 2.3 5.8 5.4 0 3.3-2 5.9-5 5.9-1 0-1.9-.5-2.2-1.1l-.6 2.3c-.2.8-.8 1.9-1.2 2.5A10 10 0 1 0 12 2Z',
		),
		'rss'       => array(
			'ar'    => 'الخلاصة',
			'en'    => 'RSS Feed',
			'color' => '#f26522',
			'path'  => 'M4 4.4v2.9c6.6 0 12 5.4 12 12h2.9c0-8.2-6.7-14.9-14.9-14.9ZM4 10.1v2.9c3.5 0 6.3 2.8 6.3 6.3h2.9c0-5.1-4.1-9.2-9.2-9.2ZM6.2 15.6a2.2 2.2 0 1 0 0 4.4 2.2 2.2 0 0 0 0-4.4Z',
		),
		'email'     => array(
			'ar'    => 'البريد',
			'en'    => 'Email',
			'color' => '#5b6472',
			'path'  => 'M2 5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5Zm10 7.4L4.2 6h15.6L12 12.4Z',
		),
	);
}


/**
 * روابط سوشل محفوظة أصلًا في إعدادات الموقع أو ثيم سابق أو إضافة SEO.
 * لا توجد روابط موقع بعينه داخل الثيم؛ نبحث فقط في إعدادات هذا الموقع.
 *
 * @return array مفتاح المنصة => الرابط.
 */
function afn_social_site_defaults() {
	static $defaults = null;
	if ( null !== $defaults ) {
		return $defaults;
	}
	$cached = get_transient( 'afn_social_defaults' );
	if ( is_array( $cached ) ) {
		$defaults = $cached;
		return $defaults;
	}
	$defaults = array();
	$domains  = array(
		'facebook'  => array( 'facebook.com', 'fb.com' ),
		'x'         => array( 'x.com', 'twitter.com' ),
		'instagram' => array( 'instagram.com' ),
		'youtube'   => array( 'youtube.com', 'youtu.be' ),
		'tiktok'    => array( 'tiktok.com' ),
		'whatsapp'  => array( 'whatsapp.com', 'wa.me' ),
		'telegram'  => array( 't.me', 'telegram.me', 'telegram.org' ),
		'linkedin'  => array( 'linkedin.com' ),
		'snapchat'  => array( 'snapchat.com' ),
		'pinterest' => array( 'pinterest.com', 'pin.it' ),
	);
	$sources  = array();
	foreach ( array( 'aioseo_options', 'rank_math_options_general', 'wpseo_social', 'social_links', 'social_profiles' ) as $option ) {
		$value = get_option( $option );
		if ( $value ) {
			$sources[] = $value;
		}
	}
	global $wpdb;
	if ( isset( $wpdb ) && $wpdb ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- قراءة إعدادات ثيمات سابقة لاستيراد روابطها فقط.
		$names = $wpdb->get_col( $wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( 'theme_mods_' ) . '%' ) );
		foreach ( (array) $names as $name ) {
			if ( 'theme_mods_' . get_stylesheet() !== $name ) {
				$sources[] = get_option( $name );
			}
		}
	}
	$strings = array();
	$collect = function ( $value ) use ( &$collect, &$strings ) {
		if ( is_array( $value ) || is_object( $value ) ) {
			foreach ( (array) $value as $item ) {
				$collect( $item );
			}
		} elseif ( is_string( $value ) && false !== strpos( $value, 'http' ) ) {
			$strings[] = $value;
		}
	};
	foreach ( $sources as $source ) {
		$collect( $source );
	}
	foreach ( $strings as $candidate ) {
		if ( preg_match_all( '#https?://[^\s"\'<>]+#i', str_replace( '\\/', '/', html_entity_decode( $candidate ) ), $matches ) ) {
			foreach ( $matches[0] as $url ) {
				$url  = esc_url_raw( rtrim( $url, '.,);' ), array( 'http', 'https' ) );
				$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
				$path = strtolower( (string) wp_parse_url( $url, PHP_URL_PATH ) );
				if ( ! $url || false !== strpos( $path, 'sharer' ) || false !== strpos( $path, 'intent' ) ) {
					continue;
				}
				foreach ( $domains as $key => $hosts ) {
					if ( isset( $defaults[ $key ] ) ) {
						continue;
					}
					foreach ( $hosts as $domain ) {
						if ( $host === $domain || substr( $host, -strlen( '.' . $domain ) ) === '.' . $domain ) {
							$defaults[ $key ] = $url;
							break;
						}
					}
				}
			}
		}
	}
	// لا نعرض بريد مدير الموقع تلقائيًا؛ أيقونة البريد برابط يدخله المدير فقط.
	set_transient( 'afn_social_defaults', $defaults, 12 * HOUR_IN_SECONDS );
	return $defaults;
}

/**
 * روابط السوشل المدخلة فقط، بعد التحقق من صحتها.
 *
 * @return array مفتاح المنصة => الرابط.
 */
function afn_social_links() {
	$links = array();
	foreach ( afn_social_platforms() as $key => $platform ) {
		$url = trim( (string) afn_opt( 'social_' . $key, '' ) );
		if ( preg_match( '#^https?://(www\.)?example\.(com|org|net)(/|$)#i', $url ) ) {
			$url = ''; // رابط مثال قديم لا يُعرض.
		}
		if ( '' === $url ) {
			$defaults = afn_social_site_defaults();
			$url      = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
		}
		if ( 'rss' === $key && '' === $url && '1' === (string) afn_opt( 'social_rss_auto', '1' ) ) {
			$url = get_feed_link();
		}
		if ( 'email' === $key && $url && false === strpos( $url, 'mailto:' ) && is_email( $url ) ) {
			$url = 'mailto:' . $url;
		}
		$url = esc_url_raw( $url, array( 'http', 'https', 'mailto' ) );
		if ( $url ) {
			$links[ $key ] = $url;
		}
	}
	return $links;
}

/**
 * عرض أيقونات السوشل في مكان محدد.
 *
 * @param string $place footer|side|topbar|article.
 */
function afn_social_icons( $place = 'footer' ) {
	$links = afn_social_links();
	if ( ! $links ) {
		return;
	}
	$platforms = afn_social_platforms();
	$lang      = afn_lang();
	$labels    = afn_is_pro() && '1' === (string) afn_opt( 'social_labels', '0' );
	$new_tab   = ! afn_is_pro() || '1' === (string) afn_opt( 'social_new_tab', '1' );
	echo '<nav class="afn-social afn-social-' . esc_attr( $place ) . '" aria-label="' . esc_attr( 'ar' === $lang ? 'تابعنا على السوشل ميديا' : 'Follow us on social media' ) . '">';
	foreach ( $links as $key => $url ) {
		$name = $platforms[ $key ][ $lang ];
		echo '<a class="afn-social-link afn-social-' . esc_attr( $key ) . '" href="' . esc_url( $url ) . '" style="--afn-brand:' . esc_attr( $platforms[ $key ]['color'] ) . '" aria-label="' . esc_attr( $name ) . '" title="' . esc_attr( $name ) . '"'
			. ( $new_tab && 0 !== strpos( $url, 'mailto:' ) ? ' target="_blank" rel="noopener noreferrer"' : '' ) . '>'
			. '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="' . esc_attr( $platforms[ $key ]['path'] ) . '"/></svg>'
			. ( $labels ? '<span>' . esc_html( $name ) . '</span>' : '' )
			. '</a>';
	}
	echo '</nav>';
}

/**
 * الشريط الجانبي للسوشل — مخفي افتراضيًا ولا يظهر إلا باختيار المدير.
 */
function afn_social_rail() {
	if ( '1' !== (string) afn_opt( 'social_show_side', '0' ) ) {
		return;
	}
	afn_social_icons( 'side' );
}
add_action( 'wp_footer', 'afn_social_rail', 5 );

/**
 * أزرار مشاركة المقال (ميزة مدفوعة تُستدعى من قالب المقال).
 */
function afn_share_buttons() {
	$url       = rawurlencode( get_permalink() );
	$title     = rawurlencode( get_the_title() );
	$lang      = afn_lang();
	$items     = array(
		'facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . $url,
		'x'        => 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title,
		'whatsapp' => 'https://wa.me/?text=' . $title . '%20' . $url,
		'telegram' => 'https://t.me/share/url?url=' . $url . '&text=' . $title,
		'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url,
		'email'    => 'mailto:?subject=' . $title . '&body=' . $url,
	);
	$platforms = afn_social_platforms();
	echo '<nav class="afn-social afn-share" aria-label="' . esc_attr( 'ar' === $lang ? 'شارك المقال' : 'Share this article' ) . '">';
	echo '<span class="afn-share-label">' . esc_html( 'ar' === $lang ? 'شارك:' : 'Share:' ) . '</span>';
	foreach ( $items as $key => $href ) {
		$name = $platforms[ $key ][ $lang ];
		echo '<a class="afn-social-link" href="' . esc_url( $href ) . '" style="--afn-brand:' . esc_attr( $platforms[ $key ]['color'] ) . '" aria-label="' . esc_attr( $name ) . '" target="_blank" rel="noopener noreferrer">'
			. '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="' . esc_attr( $platforms[ $key ]['path'] ) . '"/></svg></a>';
	}
	echo '</nav>';
}

/**
 * إبطال كاش روابط السوشل المستوردة عند حفظ المخصص أو تبديل الثيم.
 */
function afn_social_defaults_flush() {
	delete_transient( 'afn_social_defaults' );
}
add_action( 'customize_save_after', 'afn_social_defaults_flush' );
add_action( 'switch_theme', 'afn_social_defaults_flush' );
