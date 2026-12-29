<?php
/**
 * وسوم قوالب: البطاقات وعناوين الأقسام والفيديو.
 *
 * @package AfkarTech_News
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * شارة تصنيف المقال.
 *
 * @param int    $post_id رقم المقال.
 * @param string $color لون التمييز.
 */
function afn_category_badge( $post_id, $color = '' ) {
	$cats = get_the_category( $post_id );
	if ( ! $cats ) {
		return;
	}
	$cat = $cats[0];
	$style = $color ? ' style="background:' . esc_attr( $color ) . '"' : '';
	echo '<a class="afn-badge" href="' . esc_url( get_category_link( $cat->term_id ) ) . '"' . $style . '>' . esc_html( $cat->name ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * صورة المقال أو بديل متدرج.
 *
 * @param int    $post_id رقم المقال.
 * @param string $size الحجم.
 * @param string $class صنف إضافي.
 */
function afn_thumb( $post_id, $size = 'afn-card', $class = '' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		echo get_the_post_thumbnail( $post_id, $size, array( 'class' => 'afn-img ' . $class, 'loading' => 'eager' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		echo '<span class="afn-img afn-img-placeholder ' . esc_attr( $class ) . '" aria-hidden="true"></span>';
	}
}

/**
 * عنوان قسم مع رابط عرض الكل.
 *
 * @param string $section مفتاح القسم.
 * @param string $link_text نص الرابط.
 */
function afn_section_head( $section, $link_text = '' ) {
	$color = afn_section_color( $section );
	echo '<div class="afn-section-head" style="--afn-accent:' . esc_attr( $color ) . '">';
	echo '<h2 class="afn-section-title"><span class="afn-section-dot"></span>' . esc_html( afn_section_title( $section ) ) . '</h2>';
	if ( $link_text ) {
		echo '<a class="afn-section-more" href="' . esc_url( afn_section_link( $section ) ) . '">' . esc_html( $link_text ) . ' <span aria-hidden="true">&larr;</span></a>';
	}
	echo '</div>';
}

/**
 * بطاقة خبر بصورة وعنوان فوقها.
 *
 * @param string $section مفتاح القسم.
 * @param string $variant hero|medium|small|card.
 */
function afn_overlay_card( $section, $variant = 'card' ) {
	$id    = get_the_ID();
	$color = afn_section_color( $section );
	?>
	<article class="afn-card afn-card-<?php echo esc_attr( $variant ); ?> afn-reveal" style="--afn-accent:<?php echo esc_attr( $color ); ?>">
		<a class="afn-card-media" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
			<?php afn_thumb( $id, ( 'hero' === $variant ) ? 'afn-hero' : 'afn-card' ); ?>
			<span class="afn-card-shade"></span>
		</a>
		<div class="afn-card-body">
			<?php afn_category_badge( $id, $color ); ?>
			<h3 class="afn-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<?php if ( 'hero' === $variant || 'medium' === $variant ) : ?>
				<p class="afn-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), afn_is_pro() ? max( 8, min( 45, (int) afn_opt( 'excerpt_words', 24 ) ) ) : 24 ) ); ?></p>
			<?php endif; ?>
			<div class="afn-card-meta">
				<?php if ( ! afn_is_pro() || '1' === (string) afn_opt( 'meta_author', '1' ) ) : ?>
				<span><?php echo esc_html( get_the_author() ); ?></span>
				<span class="afn-meta-dot"></span>
				<?php endif; ?>
				<span><?php echo esc_html( afn_time_ago( $id ) ); ?></span>
				<?php if ( 'hero' === $variant && ( ! afn_is_pro() || '1' === (string) afn_opt( 'meta_views', '1' ) ) ) : ?>
					<span class="afn-meta-dot"></span>
					<span><?php echo esc_html( number_format_i18n( (int) get_post_meta( $id, '_afn_views', true ) ) ); ?> <?php echo esc_html( afn_t( 'views' ) ); ?></span>
				<?php endif; ?>
			</div>
		</div>
	</article>
	<?php
}

/**
 * بطاقة أفقية صغيرة: صورة بجانب عنوان.
 *
 * @param string $section مفتاح القسم.
 */
function afn_mini_card( $section ) {
	$id    = get_the_ID();
	$color = afn_section_color( $section );
	?>
	<article class="afn-mini afn-reveal" style="--afn-accent:<?php echo esc_attr( $color ); ?>">
		<a class="afn-mini-media" href="<?php the_permalink(); ?>"><?php afn_thumb( $id, 'afn-thumb' ); ?></a>
		<div class="afn-mini-body">
			<?php afn_category_badge( $id, $color ); ?>
			<h3 class="afn-mini-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<span class="afn-mini-time"><?php echo esc_html( afn_time_ago( $id ) ); ?></span>
		</div>
	</article>
	<?php
}

/**
 * بطاقة عادية: صورة أعلى ثم عنوان ومقتطف.
 *
 * @param string $section مفتاح القسم.
 */
function afn_plain_card( $section ) {
	$id    = get_the_ID();
	$color = afn_section_color( $section );
	?>
	<article class="afn-plain afn-reveal" style="--afn-accent:<?php echo esc_attr( $color ); ?>">
		<a class="afn-plain-media" href="<?php the_permalink(); ?>">
			<?php afn_thumb( $id, 'afn-card' ); ?>
			<?php
			$afn_cats = get_the_category( $id );
			if ( $afn_cats ) {
				echo '<span class="afn-badge" style="background:' . esc_attr( $color ) . '">' . esc_html( $afn_cats[0]->name ) . '</span>';
			}
			?>
		</a>
		<div class="afn-plain-body">
			<h3 class="afn-plain-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<p class="afn-plain-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
			<span class="afn-mini-time"><?php echo esc_html( afn_time_ago( $id ) ); ?></span>
		</div>
	</article>
	<?php
}

/**
 * مشغل فيديو المقال داخل الموقع.
 *
 * @param int $post_id رقم المقال.
 * @return bool هل وجد فيديو؟
 */
function afn_video_embed( $post_id ) {
	$url = esc_url_raw( (string) get_post_meta( $post_id, '_afn_video_url', true ), array( 'https' ) );
	if ( ! $url ) {
		return false;
	}
	$embed = '';
	if ( preg_match( '~(?:youtube\.com/(?:watch\?v=|shorts/|embed/)|youtu\.be/)([\w-]{6,})~', $url, $m ) ) {
		$embed = '<iframe src="https://www.youtube-nocookie.com/embed/' . esc_attr( $m[1] ) . '" title="video" loading="lazy" allow="accelerometer; autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>';
	} elseif ( preg_match( '~vimeo\.com/(\d+)~', $url, $m ) ) {
		$embed = '<iframe src="https://player.vimeo.com/video/' . esc_attr( $m[1] ) . '" title="video" loading="lazy" allow="autoplay; fullscreen" allowfullscreen></iframe>';
	} else {
		$embed = wp_oembed_get( $url, array( 'width' => 960 ) );
	}
	if ( ! $embed ) {
		$embed = '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $url ) . '</a>';
	}
	$embed = wp_kses(
		$embed,
		array(
			'iframe' => array( 'src' => true, 'title' => true, 'loading' => true, 'allow' => true, 'allowfullscreen' => true, 'width' => true, 'height' => true, 'frameborder' => true ),
			'a'      => array( 'href' => true, 'target' => true, 'rel' => true ),
		),
		array( 'https' )
	);
	echo '<div class="afn-video-embed">' . $embed . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- منقّى بـ wp_kses أعلاه.
	return true;
}

/**
 * صورة رمزية بالأحرف الأولى عند غياب صورة الكاتب.
 *
 * @param string $name الاسم.
 * @param string $class صنف.
 */
function afn_initials_avatar( $name, $class = '' ) {
	$parts = preg_split( '/\s+/u', trim( $name ) );
	$initials = '';
	foreach ( array_slice( $parts, 0, 2 ) as $part ) {
		$initials .= mb_substr( $part, 0, 1 );
	}
	echo '<span class="afn-initials ' . esc_attr( $class ) . '" aria-hidden="true">' . esc_html( $initials ) . '</span>';
}
