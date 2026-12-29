<?php
/**
 * الوظائف: رابط تقديم وتاريخ إغلاق ورابط مصدر للتتبع.
 * عند مرور تاريخ الإغلاق أو غياب رابط التقديم أو تعليم الوظيفة
 * مغلقة يختفي زر التقديم وتظهر رسالة «الوظيفة مغلقة — حظ أوفر»
 * القابلة للتعديل عربيًا وإنجليزيًا من المخصّص، مع بادج «مغلقة»
 * على البطاقة. وفحص دوري مجدول (WP-Cron) يزور رابط المصدر فيعلّم
 * الوظيفة مغلقة تلقائيًا إن اختفت صفحتها أو نصّت على الإغلاق،
 * دون حذف المقال أو أي بيانات أبدًا.
 *
 * @package AfkarTech_News
 */

defined( 'ABSPATH' ) || exit;

/**
 * رموز أقسام الوظائف: صندوق الوظيفة وبادج الإغلاق لا يظهران إلا
 * لمقالات هذه الأقسام وأقسامها الفرعية. قابلة للتمديد بفلتر.
 */
function afn_job_category_slugs() {
	$slugs = apply_filters( 'afn_job_category_slugs', array( 'jobs' ) );
	return is_array( $slugs ) ? array_values( array_filter( array_map( 'sanitize_key', $slugs ) ) ) : array( 'jobs' );
}

/** هل المقال في قسم الوظائف أو قسم فرعي منه؟ */
function afn_is_job_post( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$slugs   = afn_job_category_slugs();
	foreach ( (array) get_the_category( $post_id ) as $cat ) {
		if ( isset( $cat->slug ) && in_array( $cat->slug, $slugs, true ) ) {
			return true;
		}
		if ( ! empty( $cat->parent ) && function_exists( 'get_ancestors' ) ) {
			foreach ( get_ancestors( $cat->term_id, 'category' ) as $ancestor_id ) {
				$ancestor = get_term( $ancestor_id, 'category' );
				if ( $ancestor && isset( $ancestor->slug ) && in_array( $ancestor->slug, $slugs, true ) ) {
					return true;
				}
			}
		}
	}
	return false;
}

/** قيمة حقل وظيفة نصية آمنة من حقول job_* وحدها. */
function afn_job_value( $post_id, $key ) {
	$value = get_post_meta( $post_id, 'job_' . $key, true );
	return is_scalar( $value ) ? (string) $value : '';
}

/** تاريخ إغلاق الوظيفة (Y-m-d) أو فارغ إن لم يُعلن؛ لا نخترع تاريخًا. */
function afn_job_deadline_value( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$value   = afn_job_value( $post_id, 'deadline' );
	return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : '';
}

/**
 * حالة الوظيفة: 'open' رابط تقديم موجود والموعد لم يمر،
 * 'closed' مرّ تاريخ الإغلاق أو غاب الرابط أو عُلّمت مغلقة
 * يدويًا أو بفحص المصدر، فيختفي زر التقديم.
 */
function afn_job_state( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( '1' === afn_job_value( $post_id, 'closed' ) ) {
		return 'closed';
	}
	$deadline = afn_job_deadline_value( $post_id );
	if ( $deadline && $deadline < gmdate( 'Y-m-d' ) ) {
		return 'closed';
	}
	if ( ! afn_job_value( $post_id, 'apply_url' ) ) {
		return 'closed';
	}
	return 'open';
}

/**
 * رسالة «الوظيفة مغلقة — حظ أوفر» بنصّيها العربي والإنجليزي
 * القابلين للتحرير من المخصّص (قسم Jobs)، والفارغ يرجع للافتراضي.
 */
function afn_job_closed_message() {
	if ( 'ar' === afn_lang() ) {
		$custom = afn_opt( 'job_closed_message_ar', '' );
		return is_string( $custom ) && '' !== trim( $custom )
			? trim( $custom )
			: 'الوظيفة مغلقة — حظ أوفر';
	}
	$custom = afn_opt( 'job_closed_message_en', '' );
	return is_string( $custom ) && '' !== trim( $custom )
		? trim( $custom )
		: 'This job is closed — better luck next time.';
}

/** بادج «مغلقة» على بطاقة الوظيفة المغلقة وحدها. */
function afn_job_closed_badge( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( ! afn_is_job_post( $post_id ) || 'closed' !== afn_job_state( $post_id ) ) {
		return '';
	}
	$text = 'ar' === afn_lang() ? 'مغلقة' : 'Closed';
	return '<span class="afn-job-badge-closed">' . esc_html( $text ) . '</span>';
}

/** هل تتبع مصدر الوظائف مفعّل؟ مفعّل افتراضيًا ويوقفه المدير من المخصّص. */
function afn_job_tracking_enabled() {
	return '0' !== (string) afn_opt( 'job_tracking', '1' );
}

/** ساعات بين فحصي مصدر للوظيفة الواحدة: 6 أو 12 أو 24، والافتراضي 12. */
function afn_job_check_hours() {
	$hours = absint( afn_opt( 'job_check_hours', 12 ) );
	return in_array( $hours, array( 6, 12, 24 ), true ) ? $hours : 12;
}

// صندوق حقول الوظيفة في محرر المقال.
add_action(
	'add_meta_boxes',
	static function () {
		add_meta_box(
			'afn_job_box',
			__( 'الوظيفة: رابط التقديم وتاريخ الإغلاق وتتبع المصدر', 'afkartech-news' ),
			static function ( $post ) {
				wp_nonce_field( 'afn_job_save', 'afn_job_nonce' );
				$fields = array(
					'apply_url'  => __( 'رابط التقديم للوظيفة', 'afkartech-news' ),
					'source_url' => __( 'رابط مصدر الوظيفة (يُتتبع تلقائيًا ولا يظهر للزوار أبدًا)', 'afkartech-news' ),
				);
				foreach ( $fields as $key => $label ) {
					printf(
						'<p><label>%s<br><input type="url" class="widefat" name="afn_job_%s" value="%s" placeholder="https://"></label></p>',
						esc_html( $label ),
						esc_attr( $key ),
						esc_attr( afn_job_value( $post->ID, $key ) )
					);
				}
				printf(
					'<p><label>%s<br><input type="date" name="afn_job_deadline" value="%s"></label></p>',
					esc_html__( 'تاريخ إغلاق الوظيفة', 'afkartech-news' ),
					esc_attr( afn_job_deadline_value( $post->ID ) )
				);
				printf(
					'<p><label><input type="checkbox" name="afn_job_closed" value="1"%s> %s</label></p>',
					checked( '1', afn_job_value( $post->ID, 'closed' ), false ),
					esc_html__( 'تعليم هذه الوظيفة مغلقة (يخفي زر التقديم)', 'afkartech-news' )
				);
				$checked = absint( afn_job_value( $post->ID, 'last_checked' ) );
				$reason  = afn_job_value( $post->ID, 'closed_reason' );
				if ( $checked || $reason ) {
					printf(
						'<p class="description">%s</p>',
						esc_html(
							sprintf(
								/* translators: 1: last source-check date/time or a dash, 2: closed reason code or a dash. */
								__( 'آخر فحص للمصدر: %1$s · سبب الإغلاق: %2$s', 'afkartech-news' ),
								$checked ? date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $checked ) : '—',
								$reason ? $reason : '—'
							)
						)
					);
				}
				echo '<p class="description">' . esc_html__( 'لمقالات قسم الوظائف. عند مرور تاريخ الإغلاق أو غياب رابط التقديم أو اختفاء صفحة المصدر أو نصّها على الإغلاق، يختفي زر التقديم وتظهر رسالة الإغلاق من المخصّص (قسم الوظائف) بدلًا منه. لا يُحذف المقال أبدًا.', 'afkartech-news' ) . '</p>';
			},
			'post',
			'side'
		);
	}
);

add_action(
	'save_post_post',
	static function ( $post_id ) {
		if ( ! isset( $_POST['afn_job_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['afn_job_nonce'] ) ), 'afn_job_save' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$old_source = afn_job_value( $post_id, 'source_url' );
		foreach ( array( 'apply_url', 'source_url' ) as $key ) {
			$raw = isset( $_POST[ 'afn_job_' . $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'afn_job_' . $key ] ) ) : '';
			$url = esc_url_raw( $raw, array( 'http', 'https' ) );
			if ( $url ) {
				update_post_meta( $post_id, 'job_' . $key, $url );
			} else {
				delete_post_meta( $post_id, 'job_' . $key );
			}
		}
		$deadline = isset( $_POST['afn_job_deadline'] ) ? sanitize_text_field( wp_unslash( $_POST['afn_job_deadline'] ) ) : '';
		if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $deadline ) ) {
			update_post_meta( $post_id, 'job_deadline', $deadline );
		} else {
			delete_post_meta( $post_id, 'job_deadline' );
		}
		// تغيير رابط المصدر يصفّر عدّاد الاختفاء ويرفع إغلاقًا سببه المصدر القديم.
		if ( afn_job_value( $post_id, 'source_url' ) !== $old_source ) {
			delete_post_meta( $post_id, 'job_missing_count' );
			delete_post_meta( $post_id, 'job_last_checked' );
			if ( in_array( afn_job_value( $post_id, 'closed_reason' ), array( 'source_missing', 'source_closed_text' ), true ) ) {
				delete_post_meta( $post_id, 'job_closed' );
				delete_post_meta( $post_id, 'job_closed_reason' );
			}
		}
		$manual = isset( $_POST['afn_job_closed'] );
		if ( $manual ) {
			update_post_meta( $post_id, 'job_closed', '1' );
			if ( ! afn_job_value( $post_id, 'closed_reason' ) ) {
				update_post_meta( $post_id, 'job_closed_reason', 'manual' );
			}
		} elseif ( 'manual' === afn_job_value( $post_id, 'closed_reason' ) ) {
			// فكّ التعليم اليدوي يعيد فتح الوظيفة؛ إغلاق المصدر يبقى حتى يغيّر المدير رابطه.
			delete_post_meta( $post_id, 'job_closed' );
			delete_post_meta( $post_id, 'job_closed_reason' );
		}
	}
);

// قسم الوظائف في المخصّص: رسالتا الإغلاق ومفتاح التتبع وفترته.
add_action(
	'customize_register',
	static function ( $wp_customize ) {
		$wp_customize->add_section(
			'afn_jobs',
			array(
				'title'       => __( 'الوظائف', 'afkartech-news' ),
				'panel'       => 'afn_panel',
				'description' => __( 'لمقالات قسم الوظائف: اضبط رابط التقديم وتاريخ الإغلاق ورابط المصدر في محرر المقال (صندوق الوظيفة). عند مرور تاريخ الإغلاق أو غياب رابط التقديم أو اختفاء صفحة المصدر المتتبعة أو نصّها على الإغلاق، يختفي زر التقديم وتظهر الرسالة أدناه بدلًا منه وبادج «مغلقة» على البطاقة. لا تُحذف المقالات أبدًا. اترك الرسالة فارغة لاستخدام الافتراضية.', 'afkartech-news' ),
			)
		);
		afn_add_text( $wp_customize, 'job_closed_message_ar', 'afn_jobs', __( 'رسالة إغلاق الوظيفة (بالعربية، فارغة = الافتراضية)', 'afkartech-news' ), '' );
		afn_add_text( $wp_customize, 'job_closed_message_en', 'afn_jobs', __( 'رسالة إغلاق الوظيفة (بالإنجليزية، فارغة = الافتراضية)', 'afkartech-news' ), '' );
		afn_add_select(
			$wp_customize,
			'job_tracking',
			'afn_jobs',
			__( 'تتبع روابط مصدر الوظائف تلقائيًا (فحص مجدول يعلّم الوظيفة مغلقة إن اختفت صفحتها مرتين متتاليتين أو نصّت على الإغلاق، دون حذف شيء)', 'afkartech-news' ),
			array(
				'1' => __( 'مفعّل', 'afkartech-news' ),
				'0' => __( 'معطّل', 'afkartech-news' ),
			),
			'1'
		);
		afn_add_select(
			$wp_customize,
			'job_check_hours',
			'afn_jobs',
			__( 'فحص مصدر كل وظيفة كل', 'afkartech-news' ),
			array(
				'6'  => __( '6 ساعات', 'afkartech-news' ),
				'12' => __( '12 ساعة', 'afkartech-news' ),
				'24' => __( '24 ساعة', 'afkartech-news' ),
			),
			'12'
		);
	},
	20
);

/**
 * هل عنوان IP عام فعلًا؟ نرفض الخاص والمحجوز وCGNAT والرابط المحلي
 * والمتعدد البث في IPv4 وIPv6 معًا، لا نكتفي بمرشحات PHP وحدها.
 */
function afn_job_ip_is_public( $ip ) {
	if ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) ) {
		$long   = ip2long( $ip );
		$ranges = array(
			array( '0.0.0.0', 8 ),
			array( '10.0.0.0', 8 ),
			array( '100.64.0.0', 10 ),
			array( '127.0.0.0', 8 ),
			array( '169.254.0.0', 16 ),
			array( '172.16.0.0', 12 ),
			array( '192.0.0.0', 24 ),
			array( '192.0.2.0', 24 ),
			array( '192.88.99.0', 24 ),
			array( '192.168.0.0', 16 ),
			array( '198.51.100.0', 24 ),
			array( '198.18.0.0', 15 ),
			array( '203.0.113.0', 24 ),
			array( '224.0.0.0', 4 ),
			array( '240.0.0.0', 4 ),
		);
		foreach ( $ranges as $range ) {
			$mask = -1 << ( 32 - $range[1] );
			if ( ( $long & $mask ) === ( ip2long( $range[0] ) & $mask ) ) {
				return false;
			}
		}
		return true;
	}
	if ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) ) {
		$bin = inet_pton( $ip );
		if ( false === $bin ) {
			return false;
		}
		// ::1 و:: وfc00::/7 وfe80::/10 وff00::/8 و2001:db8::/32 و::ffff:0:0/96.
		if ( str_repeat( "\0", 15 ) . "\1" === $bin || str_repeat( "\0", 16 ) === $bin ) {
			return false;
		}
		$first = ord( $bin[0] );
		if ( 0xfc === ( $first & 0xfe ) || 0xff === $first ) {
			return false;
		}
		if ( 0xfe === $first && 0x80 === ( ord( $bin[1] ) & 0xc0 ) ) {
			return false;
		}
		if ( "\x20\x01\x0d\xb8" === substr( $bin, 0, 4 ) ) {
			return false;
		}
		if ( str_repeat( "\0", 10 ) . "\xff\xff" === substr( $bin, 0, 12 ) ) {
			return afn_job_ip_is_public( inet_ntop( substr( $bin, 12 ) ) );
		}
		return true;
	}
	return false;
}

/**
 * حارس SSRF لرابط المصدر قبل أي جلب من الخادم: http/https فقط،
 * بلا بيانات دخول في الرابط، منفذ 80/443 فقط، مضيف ليس محليًا،
 * وكل عناوين DNS المحلولة عامة. يعيد الفحص عند كل تحويلة.
 * ملحوظة: يبقى احتمال نظري لإعادة ربط DNS بين الفحص والجلب،
 * ويخففه wp_safe_remote_get الذي يتحقق بدوره من الرابط.
 */
function afn_job_url_is_safe( $url ) {
	if ( ! is_string( $url ) || '' === trim( $url ) ) {
		return false;
	}
	$parts = wp_parse_url( trim( $url ) );
	if ( ! is_array( $parts ) || empty( $parts['scheme'] ) || empty( $parts['host'] ) ) {
		return false;
	}
	if ( ! in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true ) ) {
		return false;
	}
	if ( isset( $parts['user'] ) || isset( $parts['pass'] ) ) {
		return false;
	}
	if ( isset( $parts['port'] ) && ! in_array( (int) $parts['port'], array( 80, 443 ), true ) ) {
		return false;
	}
	$host = strtolower( trim( $parts['host'], "[] \t\n\r\0\x0B." ) );
	if ( 'localhost' === $host || preg_match( '/\.(local|internal|lan|home|intranet|corp)$/', $host ) ) {
		return false;
	}
	if ( filter_var( $host, FILTER_VALIDATE_IP ) ) {
		return afn_job_ip_is_public( $host );
	}
	$ips = array();
	if ( function_exists( 'dns_get_record' ) ) {
		$records = dns_get_record( $host, DNS_A + DNS_AAAA ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- فشل DNS يعني تخطي الفحص لا خطأ.
		foreach ( (array) $records as $record ) {
			if ( ! empty( $record['ip'] ) ) {
				$ips[] = $record['ip'];
			}
			if ( ! empty( $record['ipv6'] ) ) {
				$ips[] = $record['ipv6'];
			}
		}
	}
	if ( ! $ips ) {
		$v4  = gethostbynamel( $host );
		$ips = is_array( $v4 ) ? $v4 : array();
	}
	if ( ! $ips ) {
		return false; // مضيف لا يُحلَّل: نتخطى الفحص ولا نعلّم الوظيفة مغلقة.
	}
	foreach ( $ips as $ip ) {
		if ( ! afn_job_ip_is_public( $ip ) ) {
			return false;
		}
	}
	return true;
}

/** عبارات إغلاق صريحة في صفحة المصدر، عربية وإنجليزية، قابلة للتمديد. */
function afn_job_closed_phrases() {
	$phrases = array(
		'this job is no longer available',
		'this position is no longer available',
		'job is no longer available',
		'no longer accepting applications',
		'applications are closed',
		'application is closed',
		'job closed',
		'position filled',
		'position has been filled',
		'vacancy closed',
		'this job has expired',
		'job posting has expired',
		'الوظيفة مغلقة',
		'أغلق باب التقديم',
		'انتهى التقديم',
		'انتهت فترة التقديم',
		'لم تعد هذه الوظيفة متاحة',
		'الوظيفة غير متاحة',
		'تم شغل الوظيفة',
		'اكتمل العدد المطلوب',
	);
	$phrases = apply_filters( 'afn_job_closed_phrases', $phrases );
	return is_array( $phrases ) ? $phrases : array();
}

/** هل نص صفحة المصدر ينص صراحة على إغلاق الوظيفة؟ */
function afn_job_body_says_closed( $body ) {
	if ( ! is_string( $body ) || '' === $body ) {
		return false;
	}
	$text = preg_replace( '#<(script|style|noscript)\b[^>]*>.*?</\1>#is', ' ', $body );
	$text = wp_strip_all_tags( (string) $text );
	$text = html_entity_decode( $text, ENT_QUOTES, 'UTF-8' );
	$text = mb_strtolower( preg_replace( '/\s+/u', ' ', $text ) );
	foreach ( afn_job_closed_phrases() as $phrase ) {
		if ( is_string( $phrase ) && '' !== $phrase && false !== mb_strpos( $text, mb_strtolower( $phrase ) ) ) {
			return true;
		}
	}
	return false;
}

/**
 * تصنيف رد صفحة المصدر: 'alive' موجودة، 'missing' اختفت
 * (404/410 أو تحويلة للصفحة الرئيسية)، 'closed_text' نصّت على
 * الإغلاق، 'unknown' أي شيء آخر (403/429/5xx...) لا يُغلق أبدًا.
 */
function afn_job_classify_response( $status, $body, $final_url, $original_url ) {
	$status = (int) $status;
	if ( in_array( $status, array( 404, 410 ), true ) ) {
		return 'missing';
	}
	if ( $status < 200 || $status >= 300 ) {
		return 'unknown';
	}
	if ( afn_job_body_says_closed( $body ) ) {
		return 'closed_text';
	}
	$final_path    = (string) wp_parse_url( (string) $final_url, PHP_URL_PATH );
	$original_path = (string) wp_parse_url( (string) $original_url, PHP_URL_PATH );
	if ( $final_url !== $original_url && in_array( $final_path, array( '', '/' ), true ) && ! in_array( $original_path, array( '', '/' ), true ) ) {
		return 'missing'; // صفحة الوظيفة حوّلت للرئيسية: اختفت.
	}
	return 'alive';
}

/**
 * جلب صفحة المصدر بأمان: حارس SSRF قبل كل طلب وكل تحويلة،
 * مهلة 8 ثوانٍ، حد حجم الرد 256KB، 3 تحويلات كحد أقصى.
 *
 * @return array{status:int,body:string,final_url:string}|array{error:string}
 */
function afn_job_fetch_source( $url ) {
	$current = $url;
	for ( $hop = 0; $hop <= 3; $hop++ ) {
		if ( ! afn_job_url_is_safe( $current ) ) {
			return array( 'error' => 'unsafe_url' );
		}
		$response = wp_safe_remote_get(
			$current,
			array(
				'timeout'             => 8,
				'redirection'         => 0,
				'limit_response_size' => 262144,
				'headers'             => array(
					'Accept'     => 'text/html,application/xhtml+xml',
					'User-Agent' => 'AfkarTech-JobChecker/1.0 (+https://afkaralawlama.com)',
				),
			)
		);
		if ( is_wp_error( $response ) ) {
			return array( 'error' => 'request_failed' );
		}
		$status = (int) wp_remote_retrieve_response_code( $response );
		if ( in_array( $status, array( 301, 302, 303, 307, 308 ), true ) ) {
			$location = wp_remote_retrieve_header( $response, 'location' );
			if ( ! is_string( $location ) || '' === $location ) {
				return array( 'error' => 'bad_redirect' );
			}
			$current = class_exists( 'WP_Http' ) ? WP_Http::make_absolute_url( $location, $current ) : $location;
			continue;
		}
		return array(
			'status'    => $status,
			'body'      => (string) wp_remote_retrieve_body( $response ),
			'final_url' => $current,
		);
	}
	return array( 'error' => 'too_many_redirects' );
}

/**
 * فحص مصدر وظيفة واحدة وتحديث حالتها. الاختفاء يحتاج تأكيدين
 * متتاليين قبل الإغلاق حتى لا تُغلق وظيفة لعطل عابر، ونص الإغلاق
 * الصريح يُغلق فورًا. لا حذف ولا إلغاء نشر ولا إعادة فتح تلقائية.
 *
 * @return string alive|missing|closed_text|unknown|skipped
 */
function afn_job_check_post( $post_id ) {
	$source = afn_job_value( $post_id, 'source_url' );
	if ( ! $source || '1' === afn_job_value( $post_id, 'closed' ) ) {
		return 'skipped';
	}
	$result = afn_job_fetch_source( $source );
	update_post_meta( $post_id, 'job_last_checked', time() );
	if ( isset( $result['error'] ) ) {
		return 'unknown'; // عطل شبكة أو رابط غير آمن: لا إغلاق أبدًا.
	}
	$state = afn_job_classify_response( $result['status'], $result['body'], $result['final_url'], $source );
	if ( 'closed_text' === $state ) {
		update_post_meta( $post_id, 'job_closed', '1' );
		update_post_meta( $post_id, 'job_closed_reason', 'source_closed_text' );
		delete_post_meta( $post_id, 'job_missing_count' );
	} elseif ( 'missing' === $state ) {
		$count = absint( afn_job_value( $post_id, 'missing_count' ) ) + 1;
		update_post_meta( $post_id, 'job_missing_count', $count );
		if ( $count >= 2 ) {
			update_post_meta( $post_id, 'job_closed', '1' );
			update_post_meta( $post_id, 'job_closed_reason', 'source_missing' );
		}
	} elseif ( 'alive' === $state ) {
		delete_post_meta( $post_id, 'job_missing_count' );
	}
	return $state;
}

/** دفعة الفحص المجدول: الأقدم فحصًا أولًا، 10 وظائف كحد أقصى في التشغيلة. */
function afn_job_run_source_checks() {
	if ( ! afn_job_tracking_enabled() ) {
		return;
	}
	if ( get_transient( 'afn_job_check_lock' ) ) {
		return;
	}
	set_transient( 'afn_job_check_lock', 1, 10 * MINUTE_IN_SECONDS );
	$ids      = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 200, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- دفعة تتبع دورية بلا عرض.
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery -- تقييد بقسم الوظائف مقصود.
				array(
					'taxonomy' => 'category',
					'field'    => 'slug',
					'terms'    => afn_job_category_slugs(),
				),
			),
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery -- وظائف لها رابط مصدر فقط.
				array(
					'key'     => 'job_source_url',
					'value'   => '',
					'compare' => '!=',
				),
			),
		)
	);
	$now      = time();
	$interval = afn_job_check_hours() * HOUR_IN_SECONDS;
	$due      = array();
	foreach ( (array) $ids as $id ) {
		if ( '1' === afn_job_value( $id, 'closed' ) ) {
			continue;
		}
		$last = absint( afn_job_value( $id, 'last_checked' ) );
		// اختفاء أول بانتظار التأكيد يُعاد فحصه بعد ساعة لا بعد الفترة كاملة.
		$wait = absint( afn_job_value( $id, 'missing_count' ) ) > 0 ? HOUR_IN_SECONDS : $interval;
		if ( $last + $wait <= $now ) {
			$due[ $id ] = $last;
		}
	}
	asort( $due );
	$batch = absint( apply_filters( 'afn_job_check_batch', 10 ) );
	foreach ( array_slice( array_keys( $due ), 0, max( 1, min( 50, $batch ) ) ) as $id ) {
		afn_job_check_post( $id );
	}
	delete_transient( 'afn_job_check_lock' );
}
add_action( 'afn_job_source_check', 'afn_job_run_source_checks' );

// جدولة الفحص كل ساعة (الفترة الفعلية لكل وظيفة من المخصّص).
add_action(
	'init',
	static function () {
		if ( afn_job_tracking_enabled() ) {
			if ( ! wp_next_scheduled( 'afn_job_source_check' ) ) {
				wp_schedule_event( time() + HOUR_IN_SECONDS, 'hourly', 'afn_job_source_check' );
			}
		} elseif ( wp_next_scheduled( 'afn_job_source_check' ) ) {
			wp_clear_scheduled_hook( 'afn_job_source_check' );
		}
	}
);

/** صندوق الوظيفة في المقال: تاريخ الإغلاق وزر التقديم أو رسالة الإغلاق بدلًا منه. */
function afn_job_box( $post_id = 0 ) {
	$post_id  = $post_id ? $post_id : get_the_ID();
	$deadline = afn_job_deadline_value( $post_id );
	$apply    = afn_job_value( $post_id, 'apply_url' );
	$closed   = 'closed' === afn_job_state( $post_id );
	echo '<section class="afn-job-box" aria-label="' . esc_attr( 'ar' === afn_lang() ? 'التقديم للوظيفة' : 'Job application' ) . '">';
	if ( $deadline ) {
		echo '<p class="afn-job-deadline">' . esc_html( 'ar' === afn_lang() ? 'تاريخ إغلاق الوظيفة' : 'Job closing date' ) . ': ';
		echo '<time datetime="' . esc_attr( $deadline ) . '">' . esc_html( date_i18n( get_option( 'date_format' ), strtotime( $deadline ) ) ) . '</time> ';
		echo wp_kses_post( afn_job_closed_badge( $post_id ) ) . '</p>';
	}
	if ( $closed ) {
		echo '<p class="afn-job-closed-message" role="status">' . esc_html( afn_job_closed_message() ) . '</p>';
	} elseif ( $apply ) {
		echo '<a class="afn-btn afn-job-apply" href="' . esc_url( $apply ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( 'ar' === afn_lang() ? 'قدّم لهذه الوظيفة' : 'Apply for this job' ) . '</a>';
	}
	echo '</section>';
}
