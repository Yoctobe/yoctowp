<?php
/**
 * Yoctowp — a light business theme. One inlined stylesheet, one small inline script, no libraries.
 */
defined( 'ABSPATH' ) || exit;

define( 'YWP_VER', '0.8.0' );

require get_template_directory() . '/inc/lang.php';
require get_template_directory() . '/inc/presets.php';
require get_template_directory() . '/inc/compat.php';
require get_template_directory() . '/inc/security.php';
require get_template_directory() . '/inc/seo.php';
require get_template_directory() . '/inc/update.php';
require get_template_directory() . '/inc/cleanup.php';
require get_template_directory() . '/inc/look.php';
if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/shop.php';
	require get_template_directory() . '/inc/shop-more.php';
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array( 'height' => 108, 'width' => 400, 'flex-width' => true, 'flex-height' => true ) );
	register_nav_menus( array(
		'main-menu' => 'Main menu',
		'footer-1'  => 'Footer, first list',
		'footer-2'  => 'Footer, second list',
		'footer-3'  => 'Footer, third list',
	) );
	$GLOBALS['content_width'] = 860;
} );

/* ---------- Head: colour mode first, then the one stylesheet ---------- */

/**
 * Light, unless the visitor chose dark. Printed before any stylesheet or plugin so a refresh never paints one
 * mode and then the other. The attributes keep Cloudflare and cache plugins from postponing it.
 */
add_action( 'wp_head', function () {
	echo "<script data-cfasync=\"false\" data-no-optimize=\"1\" data-no-defer=\"1\" data-no-minify=\"1\">var ywpMode=function(t){var h=document.documentElement,m=document.querySelector('meta[name=color-scheme]');if(t=='dark')h.dataset.theme=t;else delete h.dataset.theme;if(m)m.content=t=='dark'?t:'light'};try{ywpMode(localStorage.getItem('ywp-theme'))}catch(e){}</script>\n";
}, 0 );

add_action( 'wp_head', function () {
	$uri = get_template_directory_uri();
	$key = 'ywp_css_' . YWP_VER . '_' . (int) filemtime( get_template_directory() . '/style.css' );
	$css = get_transient( $key );
	if ( false === $css ) {
		$css = (string) file_get_contents( get_template_directory() . '/style.css' );
		$css = preg_replace( '#/\*.*?\*/#s', '', $css );
		$css = trim( preg_replace( '/\s*\n\s*/', '', $css ) );
		set_transient( $key, $css, WEEK_IN_SECONDS );
	}
	$css = str_replace( 'url(assets/', 'url(' . $uri . '/assets/', $css );
	echo '<link rel="preload" href="' . esc_url( $uri . '/assets/fonts/public-sans.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<style id="ywp-css">' . $css . ywp_preset_css() . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- the theme's own file.
}, 4 );

/* ---------- Less in every page ---------- */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_oembed_add_host_js' );
remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
add_filter( 'emoji_svg_url', '__return_false' );

/** True where the page is written in blocks and so needs their styles. */
function ywp_has_blocks() {
	return is_singular() && false !== strpos( ywp_raw(), '<!-- wp:' );
}
add_action( 'wp', function () {
	if ( ! ywp_has_blocks() ) {
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
		remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_classic_theme_styles' );
	}
} );
add_action( 'wp_enqueue_scripts', function () {
	if ( ! ywp_has_blocks() ) {
		foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles', 'core-block-supports' ) as $h ) {
			wp_dequeue_style( $h );
		}
	}
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}, 100 );

/* ---------- Pieces of the page ---------- */

/** A small line icon. */
function ywp_icon( $name ) {
	$d = array(
		'mail'  => '<path d="M3 6.5A1.5 1.5 0 0 1 4.5 5h15A1.5 1.5 0 0 1 21 6.5v11a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5z"/><path d="m3.5 7 8.5 6 8.5-6"/>',
		'sun'   => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M4.9 19.1l1.8-1.8M17.3 6.7l1.8-1.8"/>',
		'moon'  => '<path d="M21.2 12.6A8.6 8.6 0 1 1 11.4 2.8a7.2 7.2 0 0 0 9.8 9.8z"/>',
		'menu'  => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
		'up'    => '<path d="M12 19V5M6 11l6-6 6 6"/>',
		'find'  => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>',
		'eye'   => '<path d="M2.5 12S6 5.500 12 5.500 21.500 12 21.500 12 18 18.500 12 18.500 2.500 12 2.500 12z"/><circle cx="12" cy="12" r="3"/>',
		'left'  => '<path d="m14.5 6-6 6 6 6"/>',
		'right' => '<path d="m9.5 6 6 6-6 6"/>',
		'phone' => '<path d="M6.6 3.5h2.7l1.6 4.2-2 1.6a12 12 0 0 0 5.8 5.8l1.6-2 4.2 1.6v2.7a2.1 2.1 0 0 1-2.3 2.1A16.4 16.4 0 0 1 4.5 5.8a2.1 2.1 0 0 1 2.1-2.3z"/>',
		'bag'   => '<path d="M5.5 8h13l1 12.5h-15z"/><path d="M8.7 10.5V7a3.3 3.3 0 0 1 6.6 0v3.5"/>',
		'user'  => '<circle cx="12" cy="8" r="3.8"/><path d="M4.5 20.5c.9-3.8 3.8-5.8 7.5-5.8s6.6 2 7.5 5.8"/>',
		'home'  => '<path d="M4 11.2 12 4.5l8 6.7V20h-5.5v-5.5h-5V20H4z"/>',
		'grid'  => '<rect x="4" y="4" width="6.5" height="6.5" rx="1.2"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.2"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.2"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.2"/>',
		'lock'  => '<rect x="5" y="10.5" width="14" height="10" rx="2"/><path d="M8.3 10.5V7.700a3.7 3.7 0 0 1 7.4 0v2.8"/>',
		'van'   => '<path d="M2.5 6.5h11.500v10H2.500zM14 10h4l3.5 3.5v3H14z"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17.5" cy="17.5" r="1.8"/>',
		'back'  => '<path d="M8 5 4 9l4 4"/><path d="M4 9h10.500a5 5 0 0 1 0 10H9"/>',
	);
	return isset( $d[ $name ] ) ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $d[ $name ] . '</svg>' : '';
}

/** The logo: the site's own file, else the logo set in the Customiser, else the site name. */
function ywp_logo() {
	$site = ywp_site();
	$name = get_bloginfo( 'name' );
	if ( $site['logo'] ) {
		$wh = isset( $site['logo_wh'] ) ? ' width="' . (int) $site['logo_wh'][0] . '" height="' . (int) $site['logo_wh'][1] . '"' : '';
		return '<img' . ( $site['mono'] ? ' class="yw-mono"' : '' ) . ' src="' . esc_url( ywp_url( $site['logo'] ) ) . '" alt="' . esc_attr( $name ) . '"' . $wh . ' decoding="async" fetchpriority="high">';
	}
	$id = (int) get_theme_mod( 'custom_logo' );
	if ( $id ) {
		return wp_get_attachment_image( $id, 'full', false, array( 'alt' => $name, 'loading' => 'eager', 'decoding' => 'async' ) );
	}
	return esc_html( $name );
}

/** The main menu, with the language switch and the contact button when no plugin has put them there. */
function ywp_nav() {
	$site  = ywp_site();
	$id    = ywp_menu_id( 'main-menu' );
	$items = $id ? (string) wp_nav_menu( array(
		'menu'           => $id,
		'theme_location' => 'main-menu',
		'container'      => false,
		'items_wrap'     => '%3$s',
		'depth'          => 3,
		'echo'           => false,
		'fallback_cb'    => false,
	) ) : '';
	if ( false === strpos( $items, 'lang-switch' ) ) {
		$sw = ywp_switcher();
		if ( $sw ) {
			$items .= '<li class="yw-lang-li">' . $sw . '</li>';
		}
	}
	if ( false === strpos( $items, 'header-contact' ) && ! empty( $site['cta'] ) ) {
		$items .= '<li class="ywp-header-contact"><a href="' . esc_url( ywp_url( $site['cta'][1] ) ) . '">' . esc_html( $site['cta'][0] ) . '</a></li>';
	}
	return '<ul class="yw-menu" id="yw-menu">' . $items . '</ul>';
}

/* The header has its own language switch, so Polylang's item inside the menu would be a second one. */
add_filter( 'wp_nav_menu_objects', function ( $items, $args ) {
	if ( ! isset( $args->theme_location ) || 'main-menu' !== $args->theme_location || ! function_exists( 'pll_the_languages' ) ) {
		return $items;
	}
	return array_filter( $items, function ( $i ) {
		return '#pll_switcher' !== $i->url && ! array_intersect( array( 'lang-item', 'pll-parent-menu-item' ), (array) $i->classes );
	} );
}, 20, 2 );

/** A short text about a post, without running its content through every plugin. */
function ywp_excerpt( $p, $words = 24 ) {
	$t = has_excerpt( $p ) ? $p->post_excerpt : preg_replace( '#<(style|script)\b.*?</\1>#is', '', (string) $p->post_content );
	return wp_trim_words( strip_shortcodes( $t ), $words, '…' );
}

function ywp_read_time( $p ) {
	$n = str_word_count( wp_strip_all_tags( preg_replace( '#<(style|script)\b.*?</\1>#is', '', (string) $p->post_content ) ) );
	return max( 1, (int) round( $n / 220 ) );
}

/** One article as a card. */
function ywp_card( $p, $mode = 'full' ) {
	$link = get_permalink( $p );
	$cats = get_the_category( $p->ID );
	$img  = has_post_thumbnail( $p ) ? get_the_post_thumbnail( $p, 'medium_large', array(
		'loading'  => 'lazy',
		'decoding' => 'async',
		'alt'      => '',
		'sizes'    => '(max-width:600px) 92vw, (max-width:900px) 46vw, 400px',
	) ) : '';
	$out  = '<article class="yw-card">';
	if ( $img ) {
		$out .= '<a class="yw-card-img" href="' . esc_url( $link ) . '" tabindex="-1" aria-hidden="true">' . $img . '</a>';
	}
	$out .= '<div class="yw-card-b">';
	if ( $cats ) {
		$out .= '<p class="yw-card-k">' . esc_html( $cats[0]->name ) . '</p>';
	}
	$out .= '<h3 class="yw-card-t"><a href="' . esc_url( $link ) . '">' . esc_html( get_the_title( $p ) ) . '</a></h3>';
	if ( 'full' === $mode ) {
		$out .= '<p class="yw-card-x">' . esc_html( ywp_excerpt( $p ) ) . '</p>';
	}
	$out .= '<p class="yw-card-m"><time datetime="' . esc_attr( get_the_date( 'c', $p ) ) . '">' . esc_html( get_the_date( '', $p ) ) . '</time> · ' . esc_html( sprintf( ywp_t( '%d min read' ), ywp_read_time( $p ) ) ) . '</p>';
	return $out . '</div></article>';
}

/** Page numbers for a list. */
function ywp_pager( $total, $now ) {
	$links = paginate_links( array(
		'total'     => (int) $total,
		'current'   => max( 1, (int) $now ),
		'mid_size'  => 1,
		'prev_text' => '‹<span class="yw-sr"> ' . esc_html( ywp_t( 'Previous' ) ) . '</span>',
		'next_text' => '<span class="yw-sr">' . esc_html( ywp_t( 'Next' ) ) . ' </span>›',
		'type'      => 'plain',
	) );
	return $links ? '<nav class="yw-pager" aria-label="' . esc_attr( ywp_t( 'Articles' ) ) . '">' . $links . '</nav>' : '';
}

/** Articles of the same category, newest first. */
function ywp_related( $p, $n = 3 ) {
	$cats = wp_get_post_categories( $p->ID );
	if ( ! $cats ) {
		return array();
	}
	$key = 'ywp_rel_' . $p->ID;
	$ids = get_transient( $key );
	if ( false === $ids ) {
		$ids = get_posts( array(
			'category__in'        => $cats,
			'post__not_in'        => array( $p->ID ),
			'posts_per_page'      => $n,
			'fields'              => 'ids',
			'has_password'        => false,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		) );
		set_transient( $key, $ids, 12 * HOUR_IN_SECONDS );
	}
	return array_filter( array_map( 'get_post', (array) $ids ) );
}

/* ---------- The one script: sticky header, menu on phones, colour mode, back to top ---------- */
add_action( 'wp_footer', function () {
	echo "<script>(function(d){var h=d.querySelector('.yw-hd'),n=d.getElementById('yw-nav'),s=d.querySelector('.yw-shade'),b=d.querySelector('.yw-burger'),t=d.querySelector('.yw-totop'),m=d.querySelector('.yw-mode');if(!h||!n||!b)return;function st(){h.classList.toggle('yw-stuck',scrollY>8);t&&t.classList.toggle('yw-on',scrollY>700)}addEventListener('scroll',st,{passive:true});st();function nav(o){n.classList.toggle('yw-open',o);s.classList.toggle('yw-open',o);b.setAttribute('aria-expanded',o);d.documentElement.style.overflow=o?'hidden':'';(o?n.querySelector('button'):b).focus()}b.onclick=function(){nav(!n.classList.contains('yw-open'))};s.onclick=function(){nav(false)};n.querySelector('.yw-nav-x').onclick=function(){nav(false)};addEventListener('keydown',function(e){if(e.key=='Escape'&&n.classList.contains('yw-open'))nav(false)});if(m)m.onclick=function(){var k=d.documentElement.dataset.theme=='dark'?'light':'dark';ywpMode(k);try{localStorage.setItem('ywp-theme',k)}catch(e){}};if(t)t.onclick=function(){scrollTo({top:0,behavior:'smooth'})};d.querySelectorAll('.yw-scroller').forEach(function(x){var u=x.querySelector('ul');x.querySelectorAll('button').forEach(function(q,i){q.onclick=function(){u.scrollBy({left:(i?1:-1)*u.clientWidth*.8,behavior:'smooth'})}})})})(document)</script>\n";
}, 30 );
