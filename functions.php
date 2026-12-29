<?php
/**
 * AfkarTech News — ثيم مجلة إخبارية من أفكار العولمة.
 *
 * @package AfkarTech_News
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AFN_VERSION', '1.1.1' );
define( 'AFN_DIR', get_template_directory() );
define( 'AFN_URI', get_template_directory_uri() );

require_once AFN_DIR . '/inc/helpers.php';
require_once AFN_DIR . '/inc/english-content.php';
require_once AFN_DIR . '/inc/social.php';
if ( file_exists( AFN_DIR . '/inc/pro.php' ) ) {
	require_once AFN_DIR . '/inc/pro.php'; // النسخة المدفوعة فقط.
}
require_once AFN_DIR . '/inc/customizer.php';
require_once AFN_DIR . '/inc/template-tags.php';

/**
 * إعدادات الثيم الأساسية.
 */
function afn_setup() {
	load_theme_textdomain( 'afkartech-news', AFN_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 90,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_image_size( 'afn-hero', 1200, 800, true );
	add_image_size( 'afn-card', 720, 480, true );
	add_image_size( 'afn-thumb', 300, 200, true );
	register_nav_menus(
		array(
			'primary' => __( 'القائمة الرئيسية', 'afkartech-news' ),
			'topbar'  => __( 'قائمة الشريط العلوي', 'afkartech-news' ),
			'footer'  => __( 'قائمة التذييل', 'afkartech-news' ),
		)
	);
}
add_action( 'after_setup_theme', 'afn_setup' );

/**
 * مناطق الودجت.
 */
function afn_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'الشريط الجانبي', 'afkartech-news' ),
			'id'            => 'sidebar-1',
			'before_widget' => '<section class="afn-widget">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="afn-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'afn_widgets' );

/**
 * الخطوط والأنماط والسكربتات.
 */
function afn_assets() {
	wp_enqueue_style( 'afn-fonts', AFN_URI . '/assets/fonts/fonts.css', array(), AFN_VERSION );
	wp_enqueue_style( 'afn-main', AFN_URI . '/assets/css/main.css', array( 'afn-fonts' ), AFN_VERSION );
	wp_add_inline_style( 'afn-main', afn_dynamic_css() );
	wp_enqueue_script( 'afn-main', AFN_URI . '/assets/js/main.js', array(), AFN_VERSION, true );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'afn_assets' );

/**
 * اتجاه الصفحة ولغتها حسب اختيار المدير في المخصص.
 *
 * @param string $output سمات وسم html.
 * @return string
 */
function afn_language_attributes( $output ) {
	$lang = afn_lang();
	$dir  = ( 'ar' === $lang ) ? 'rtl' : 'ltr';
	return 'lang="' . esc_attr( $lang ) . '" dir="' . esc_attr( $dir ) . '"';
}
add_filter( 'language_attributes', 'afn_language_attributes' );

/**
 * حفظ اختيار لغة الزائر.
 */
function afn_language_cookie() {
	if ( ! isset( $_GET['afn_lang'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- اختيار لغة عرض فقط.
		return;
	}
	$lang = sanitize_key( wp_unslash( $_GET['afn_lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( in_array( $lang, array( 'ar', 'en' ), true ) ) {
		setcookie(
			'afn_lang',
			$lang,
			array(
				'expires'  => time() + YEAR_IN_SECONDS,
				'path'     => COOKIEPATH ? COOKIEPATH : '/',
				'domain'   => COOKIE_DOMAIN,
				'secure'   => is_ssl(),
				'httponly' => true,
				'samesite' => 'Lax',
			)
		);
		$_COOKIE['afn_lang'] = $lang;
	}
}
add_action( 'init', 'afn_language_cookie' );

/**
 * عدّاد قراءات المقال لقسم الأكثر قراءة.
 */
function afn_count_views() {
	if ( ! is_singular( 'post' ) || is_admin() || is_preview() || is_feed() || wp_doing_ajax() ) {
		return;
	}
	if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
		return; // لا نحسب زيارات فريق التحرير.
	}
	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
	if ( '' === $ua || preg_match( '/bot|crawl|spider|slurp|preview/i', $ua ) ) {
		return;
	}
	$id = get_queried_object_id();
	if ( ! $id || isset( $_COOKIE[ 'afn_viewed_' . $id ] ) ) {
		return; // قراءة واحدة لكل زائر كل 6 ساعات.
	}
	setcookie( 'afn_viewed_' . $id, '1', array( 'expires' => time() + 6 * HOUR_IN_SECONDS, 'path' => COOKIEPATH ? COOKIEPATH : '/', 'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax' ) );
	$views = (int) get_post_meta( $id, '_afn_views', true );
	update_post_meta( $id, '_afn_views', $views + 1 );
}
add_action( 'wp', 'afn_count_views' );

/**
 * حقل رابط الفيديو في محرر المقال.
 */
function afn_video_meta_box() {
	add_meta_box( 'afn-video', __( 'فيديو المقال', 'afkartech-news' ), 'afn_video_meta_box_html', 'post', 'side' );
}
add_action( 'add_meta_boxes', 'afn_video_meta_box' );

/**
 * محتوى صندوق رابط الفيديو.
 *
 * @param WP_Post $post المقال.
 */
function afn_video_meta_box_html( $post ) {
	wp_nonce_field( 'afn_video_save', 'afn_video_nonce' );
	$url = get_post_meta( $post->ID, '_afn_video_url', true );
	echo '<p><label for="afn_video_url">' . esc_html__( 'رابط يوتيوب أو أي منصة فيديو — يُعرض داخل الموقع', 'afkartech-news' ) . '</label></p>';
	echo '<input type="url" id="afn_video_url" name="afn_video_url" value="' . esc_url( $url ) . '" style="width:100%" placeholder="https://www.youtube.com/watch?v=...">';
}

/**
 * حفظ رابط الفيديو.
 *
 * @param int $post_id رقم المقال.
 */
function afn_video_save( $post_id ) {
	if ( ! isset( $_POST['afn_video_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['afn_video_nonce'] ) ), 'afn_video_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$url = isset( $_POST['afn_video_url'] ) ? esc_url_raw( wp_unslash( $_POST['afn_video_url'] ) ) : '';
	if ( $url ) {
		update_post_meta( $post_id, '_afn_video_url', $url );
	} else {
		delete_post_meta( $post_id, '_afn_video_url' );
	}
}
add_action( 'save_post_post', 'afn_video_save' );

/**
 * طول المقتطف.
 *
 * @return int
 */
function afn_excerpt_length() {
	return afn_is_pro() ? max( 8, min( 45, (int) afn_opt( 'excerpt_words', 24 ) ) ) : 28;
}
add_filter( 'excerpt_length', 'afn_excerpt_length' );
