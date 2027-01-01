<?php
/**
 * Pages that were built for another theme keep working and keep their look:
 *  - a page that brings its own design (its own style sheet in the content) is shown edge to edge, untouched;
 *  - the fonts such a page asks Google for are served from this site instead;
 *  - the "latest articles" short codes of the old theme are answered with this theme's own cards;
 *  - shop, slider and page-builder plugins no longer add their files to pages that do not use them.
 */
defined( 'ABSPATH' ) || exit;

/** Raw content of the page being shown, or '' outside single pages and posts. */
function ywp_raw() {
	$p = is_singular() ? get_queried_object() : null;
	return $p instanceof WP_Post ? (string) $p->post_content : '';
}

/**
 * 'canvas' for a page that carries its own design, 'prose' for plain text pages. Posts are always articles.
 * A page can force either with the custom field ywp_layout.
 */
function ywp_layout() {
	static $memo = array();
	$id = get_queried_object_id();
	if ( isset( $memo[ $id ] ) ) {
		return $memo[ $id ];
	}
	$out = 'prose';
	if ( is_page() ) {
		$set = (string) get_post_meta( $id, 'ywp_layout', true );
		$raw = ywp_raw();
		if ( in_array( $set, array( 'canvas', 'prose' ), true ) ) {
			$out = $set;
		} elseif ( preg_match( '/<style[\s>]/i', $raw ) || preg_match( '/class=["\'][^"\']*\b[a-z]{2,8}-wrap\b/i', $raw ) || 'builder' === get_post_meta( $id, '_elementor_edit_mode', true ) ) {
			$out = 'canvas';
		}
	}
	$memo[ $id ] = apply_filters( 'ywp_layout', $out, $id );
	return $memo[ $id ];
}

/** Articles written for the previous theme keep its starting values; new sites get the theme's own reading style. */
function ywp_content_class() {
	$site = ywp_site();
	return empty( $site['legacy'] ) ? 'yw-prose' : 'yw-base';
}

/** True when the header lies over the top of the page (home pages that start with a hero). */
function ywp_over() {
	$site = ywp_site();
	return ! empty( $site['over'] ) && is_front_page() && 'canvas' === ywp_layout();
}

add_filter( 'body_class', function ( $c ) {
	$c[] = 'ywp';
	if ( is_page() ) {
		$c[] = 'ywp-' . ywp_layout();
	}
	if ( ywp_over() ) {
		$c[] = 'ywp-over';
		// Pages written for the previous theme space their first block by this name.
		$c[] = 'wd-header-overlap';
	}
	return array_values( array_unique( $c ) );
}, 99 );

/* ---------- Fonts: the page's request to Google is answered by the copy in this theme ---------- */
add_filter( 'the_content', function ( $html ) {
	if ( false === strpos( $html, 'fonts.g' ) ) {
		return $html;
	}
	return preg_replace( array(
		'#<link\b[^>]*href=["\']https://fonts\.googleapis\.com/css2?\?family=Public\+Sans[^"\']*["\'][^>]*>\s*#i',
		'#<link\b[^>]*rel=["\']preconnect["\'][^>]*href=["\']https://fonts\.(?:googleapis|gstatic)\.com/?["\'][^>]*>\s*#i',
	), '', $html );
}, 1 );

/* ---------- A style sheet written inside a page stays exactly as written ---------- */
/* WordPress turns blank lines into paragraphs, also inside a style sheet, which breaks the rules after it. */
add_filter( 'the_content', function ( $html ) {
	if ( false === stripos( $html, '<style' ) ) {
		return $html;
	}
	return preg_replace_callback( '#<style\b[^>]*>.*?</style>#is', function ( $m ) {
		$GLOBALS['ywp_kept'][] = $m[0];
		return '<!--ywp-style-' . ( count( $GLOBALS['ywp_kept'] ) - 1 ) . '-->';
	}, $html );
}, 0 );
add_filter( 'the_content', function ( $html ) {
	if ( empty( $GLOBALS['ywp_kept'] ) || false === strpos( $html, '<!--ywp-style-' ) ) {
		return $html;
	}
	return preg_replace_callback( '#(?:<p>\s*)?<!--ywp-style-(\d+)-->(?:\s*</p>)?#', function ( $m ) {
		return isset( $GLOBALS['ywp_kept'][ (int) $m[1] ] ) ? $GLOBALS['ywp_kept'][ (int) $m[1] ] : '';
	}, $html );
}, 1000 );

/* ---------- "Latest articles" short codes of the old theme ---------- */
/* Pinned posts lead the list. Done in the ordering, so the number of cards and the page numbers stay right. */
add_filter( 'posts_orderby', function ( $orderby, $query ) {
	global $wpdb;
	$ids = $query->get( 'ywp_pinned_first' ) ? array_filter( array_map( 'absint', (array) get_option( 'sticky_posts' ) ) ) : array();
	if ( ! $ids ) {
		return $orderby;
	}
	return "CASE WHEN {$wpdb->posts}.ID IN (" . implode( ',', $ids ) . ") THEN 0 ELSE 1 END, " . $orderby;
}, 10, 2 );

function ywp_blog_shortcode( $atts ) {
	$a = shortcode_atts( array(
		'items'           => 4,
		'design'          => 'grid',
		'columns'         => 3,
		'hide_pagination' => 'yes',
		'category'        => '',
		'class'           => '',
	), (array) $atts );
	$scroll = 'carousel' === $a['design'];
	$paged  = $scroll || 'no' !== $a['hide_pagination'] ? 1 : max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
	$count  = max( 1, min( 24, (int) $a['items'] ) );
	$cols   = max( 1, min( 4, (int) $a['columns'] ) );
	// A carousel needs more cards than fit across, or its arrows have nowhere to go.
	if ( $scroll ) {
		$count = max( $count, $cols * 3 );
	}
	$args   = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $count,
		'paged'               => $paged,
		'ignore_sticky_posts' => true,
		'ywp_pinned_first'    => true,
		'has_password'        => false,
		'no_found_rows'       => 1 === $paged && 'no' !== $a['hide_pagination'],
	);
	if ( $a['category'] ) {
		$args['category_name'] = sanitize_text_field( $a['category'] );
	}
	$q = new WP_Query( $args );
	if ( ! $q->have_posts() ) {
		return '';
	}
	$out  = '<ul class="yw-cards' . ( $scroll ? ' yw-cards--scroll' : '' ) . '" style="--yw-cols:' . $cols . '">';
	while ( $q->have_posts() ) {
		$q->the_post();
		$out .= '<li>' . ywp_card( get_post(), $scroll ? 'compact' : 'full' ) . '</li>';
	}
	$out .= '</ul>';
	if ( $scroll ) {
		$out = '<div class="yw-scroller"><button class="yw-ib yw-prev" type="button" aria-label="' . esc_attr( ywp_t( 'Previous' ) ) . '">' . ywp_icon( 'left' ) . '</button>' . $out . '<button class="yw-ib yw-next" type="button" aria-label="' . esc_attr( ywp_t( 'Next' ) ) . '">' . ywp_icon( 'right' ) . '</button></div>';
	}
	wp_reset_postdata();
	if ( 'no' === $a['hide_pagination'] && $q->max_num_pages > 1 ) {
		$out .= ywp_pager( $q->max_num_pages, $paged );
	}
	return '<div class="ywp-blog">' . $out . '</div>';
}
add_action( 'init', function () {
	foreach ( array( 'promed_blog', 'prolab_blog', 'yoctobe_blog', 'woodmart_blog' ) as $tag ) {
		if ( ! function_exists( 'woodmart_shortcode_blog' ) ) {
			remove_shortcode( $tag );
			add_shortcode( $tag, 'ywp_blog_shortcode' );
		}
	}
}, 999 );

/* ---------- A site without a shop still answers the shop's questions ---------- */
/* Site code written while WooCommerce was active asks "is this the shop?" on every page. Without the plugin the
   answer is simply no. Only defined when WooCommerce is not there. */
if ( ! class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/no-shop.php';
}

/* ---------- Plugins stay off the pages that do not use them ---------- */
function ywp_diet_groups() {
	$raw = ywp_raw();
	$out = array();
	$woo = function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() );
	if ( ! $woo && ! preg_match( '/\[(?:products?|product_|add_to_cart|woocommerce_|shop_)|wp:woocommerce\//', $raw ) ) {
		$out[] = array( '#/(?:plugins|p)/woocommerce[^/]*/|/woocommerce-analytics/|wc-blocks|sourcebuster|order-attribution#', '/^(?:wc-|woocommerce|sourcebuster|googlesitekit-events-provider-woocommerce)/' );
	}
	if ( false === strpos( $raw, '[rev_slider' ) && false === strpos( $raw, 'wp:themepunch' ) ) {
		$out[] = array( '#/plugins/revslider/#', '/^(?:rs-|revmin|tp-tools)/' );
	}
	$built = is_singular() && 'builder' === get_post_meta( get_queried_object_id(), '_elementor_edit_mode', true );
	if ( ! $built ) {
		$out[] = array( '#/plugins/(?:elementor|elementor-pro|angie|woodmart-core)/|/uploads/elementor/#', '/^(?:elementor-|angie-)/' );
	}
	if ( false === strpos( $raw, '[contact-form-7' ) && false === strpos( $raw, 'wp:contact-form-7' ) ) {
		$out[] = array( '#/plugins/contact-form-7/#', '/^(?:contact-form-7|swv|wpcf7|googlesitekit-events-provider-contact-form-7)/' );
	}
	return (array) apply_filters( 'ywp_diet', $out );
}

function ywp_diet() {
	if ( is_admin() || ! get_theme_mod( 'ywp_diet', 1 ) || is_customize_preview() || isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	static $groups = null;
	if ( null === $groups ) {
		$groups = ywp_diet_groups();
	}
	$mine = get_template_directory_uri() . '/';
	foreach ( array( wp_styles(), wp_scripts() ) as $deps ) {
		foreach ( (array) $deps->queue as $handle ) {
			$src  = isset( $deps->registered[ $handle ] ) ? (string) $deps->registered[ $handle ]->src : '';
			$drop = false;
			foreach ( $groups as $g ) {
				if ( ( $src && preg_match( $g[0], $src ) ) || preg_match( $g[1], $handle ) ) {
					$drop = true;
					break;
				}
			}
			// A file another plugin expects inside the previous theme does not exist here.
			if ( ! $drop && $src && 0 === strpos( $src, $mine ) && ! file_exists( get_template_directory() . '/' . strtok( substr( $src, strlen( $mine ) ), '?' ) ) ) {
				$drop = true;
			}
			if ( $drop ) {
				$deps instanceof WP_Styles ? wp_dequeue_style( $handle ) : wp_dequeue_script( $handle );
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'ywp_diet', 9999 );
add_action( 'wp_print_styles', 'ywp_diet', 9999 );
add_action( 'wp_footer', 'ywp_diet', 1 );
add_action( 'wp_footer', 'ywp_diet', 19 );
add_action( 'wp_print_footer_scripts', 'ywp_diet', 1 );

/* WooCommerce adds a class and inline scripts to every page; not on pages without a shop. */
add_action( 'wp', function () {
	if ( ! get_theme_mod( 'ywp_diet', 1 ) || ! function_exists( 'is_woocommerce' ) || is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) {
		return;
	}
	remove_action( 'wp_head', 'wc_gallery_noscript' );
	remove_action( 'wp_footer', 'wc_no_js' );
	remove_action( 'wp_head', array( 'WC_Template_Loader', 'unsupported_theme_init' ) );
} );
add_action( 'after_setup_theme', function () {
	add_theme_support( 'woocommerce' );
} );
