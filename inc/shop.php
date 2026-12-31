<?php
/**
 * The shop. Loaded only where WooCommerce is active, and used only on sites whose settings have a `shop` part.
 * WooCommerce keeps doing the selling: products, basket, checkout, emails and structured data are its own. This file
 * gives them the theme's look, replaces the scripts and styles that every shop page would load, and completes the
 * product data for search engines.
 */
defined( 'ABSPATH' ) || exit;

/** The shop settings of this site, or an empty list. */
function ywp_shop() {
	$site = ywp_site();
	return isset( $site['shop'] ) ? (array) $site['shop'] : array();
}

/** True on the checkout itself, not on the page that thanks for an order. */
function ywp_shop_paying() {
	return is_checkout() && ! is_wc_endpoint_url( 'order-received' );
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 400, 'single_image_width' => 800 ) );
}, 20 );

add_filter( 'body_class', function ( $c ) {
	if ( ywp_shop() ) {
		$c[] = 'yw-shop';
		if ( ywp_shop_paying() ) {
			$c[] = 'yw-paying';
		}
	}
	return $c;
} );

/* ---------- Files: one inlined stylesheet, and WooCommerce's scripts only where they are needed ---------- */
add_filter( 'woocommerce_enqueue_styles', function ( $s ) {
	return ywp_shop() ? array() : $s;
} );

add_action( 'wp_head', function () {
	if ( ! ywp_shop() ) {
		return;
	}
	$file = get_template_directory() . '/assets/shop.css';
	$look = get_template_directory() . '/assets/shop-look.css';
	$key  = 'ywp_shop_css_' . (int) filemtime( $file ) . '_' . (int) filemtime( $look );
	$css  = get_transient( $key );
	if ( false === $css ) {
		$css = preg_replace( array( '#/\*.*?\*/#s', '/\s*([{};,>])\s*/', '/\s+/' ), array( '', '$1', ' ' ), file_get_contents( $file ) . file_get_contents( $look ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		set_transient( $key, $css, WEEK_IN_SECONDS );
	}
	$s = ywp_shop();
	echo '<style id="ywp-shop">' . ( empty( $s['hi'] ) ? '' : ':root{--ys-hi:' . $s['hi'] . ';--ys-hi-ink:' . $s['hi_ink'] . '}' ) . trim( $css ) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- the theme's own file.
}, 5 );

/* Until a visitor accepts cookies the TikTok and Google scripts are held back, but their plugins still call them. These
   empty stand-ins answer those calls; the real scripts replace them after consent. */
add_action( 'wp_head', function () {
	if ( ywp_shop() ) {
		echo '<script>window._googlesitekit=window._googlesitekit||{};if(!window.ttq){window.ttq=[];ttq.instance=function(){return ttq};ttq.track=ttq.identify=ttq.page=function(){}}</script>' . "\n";
	}
}, 0 );

/** Scripts and styles this page can do without. */
function ywp_shop_diet() {
	if ( is_admin() || ! ywp_shop() || is_customize_preview() ) {
		return;
	}
	$own = is_cart() || is_checkout() || is_account_page();
	foreach ( array( 'wc-blocks-style', 'wc-blocks-vendors-style', 'brands-styles', 'select2', 'woocommerce-inline', 'wpmenucart-icons', 'wpmenucart', 'wpmenucart-font' ) as $h ) {
		wp_dequeue_style( $h );
	}
	foreach ( array( 'selectWoo', 'select2', 'wc-cart-fragments', 'wc-single-product', 'wc-flexslider', 'flexslider', 'zoom', 'wc-zoom', 'photoswipe-ui-default', 'wc-photoswipe-ui-default', 'wpmenucart', 'wpmenucart-ajax-assist' ) as $h ) {
		wp_dequeue_script( $h );
	}
	if ( ! $own ) {
		foreach ( array( 'wc-add-to-cart', 'woocommerce', 'wc-jquery-blockui', 'jquery-blockui', 'wc-js-cookie', 'js-cookie' ) as $h ) {
			wp_dequeue_script( $h );
		}
	}
	if ( ! $own ) {
		// Advertising plugins read the email field with these; there is none outside the account and the checkout.
		foreach ( array( 'tt4b_ajax_script', 'tt4b_libphonenumber', 'tt4b_uuidv4' ) as $h ) {
			wp_dequeue_script( $h );
		}
	}
	wp_dequeue_script( 'thickbox' );
	wp_dequeue_style( 'thickbox' );
	if ( ! is_admin_bar_showing() ) {
		wp_dequeue_style( 'dashicons' );
	}
	// Pages that only list things have no form to protect or to follow.
	if ( is_front_page() || is_home() || is_archive() || is_search() ) {
		foreach ( array( 'wpascript', 'mc4wp-forms-api', 'googlesitekit-events-provider-mailchimp' ) as $h ) {
			wp_dequeue_script( $h );
		}
		wp_dequeue_style( 'wpa-css' );
	}
	// A script that counts sales brings WooCommerce's own scripts back as its requirements. They are not needed for that.
	if ( ! $own ) {
		$drop = array( 'woocommerce', 'wc-add-to-cart', 'wc-jquery-blockui', 'jquery-blockui', 'wc-js-cookie', 'js-cookie', 'wc-cart-fragments' );
		$reg  = wp_scripts()->registered;
		foreach ( wp_scripts()->queue as $h ) {
			if ( isset( $reg[ $h ] ) && 'wc-add-to-cart-variation' !== $h ) {
				$reg[ $h ]->deps = array_values( array_diff( $reg[ $h ]->deps, $drop ) );
			}
		}
		// jQuery is only used by what comes at the end of the page, so it waits there too.
		if ( isset( $reg['jquery'], $reg['jquery-core'] ) && ! is_admin_bar_showing() ) {
			$reg['jquery']->deps = array( 'jquery-core' );
			wp_script_add_data( 'jquery', 'group', 1 );
			wp_script_add_data( 'jquery-core', 'group', 1 );
		}
	}
	// Payment plugins add their scripts to every page; they belong to the pages where people pay.
	if ( ! is_cart() && ! is_checkout() && ! is_wc_endpoint_url( 'add-payment-method' ) ) {
		foreach ( array( wp_scripts(), wp_styles() ) as $deps ) {
			foreach ( (array) $deps->queue as $h ) {
				$src = isset( $deps->registered[ $h ] ) ? (string) $deps->registered[ $h ]->src : '';
				if ( preg_match( '#/plugins/(?:payment-gateway-stripe|woocommerce-gateway|woocommerce-payments|stripe-tax)|js\.stripe\.com#', $src ) ) {
					$deps instanceof WP_Styles ? wp_dequeue_style( $h ) : wp_dequeue_script( $h );
				}
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'ywp_shop_diet', 10000 );
add_action( 'wp_footer', 'ywp_shop_diet', 2 );
add_action( 'wp_footer', 'ywp_shop_diet', 19 );

/* Pictures wait for the visitor by themselves (loading="lazy"); a second, scripted way of waiting only delays them. */
add_filter( 'wp_smush_should_skip_lazy_load', function ( $skip ) {
	return $skip || (bool) ywp_shop();
} );

/* The header has its own basket, so a second one added to the menu by a plugin is left out. */
add_filter( 'wp_nav_menu_items', function ( $html ) {
	return ywp_shop() ? preg_replace( '#<li[^>]*wpmenucart.*?</li>#s', '', $html ) : $html;
}, 999 );

/* ---------- Pages written with WooCommerce's block basket and checkout use the classic ones ---------- */
add_filter( 'the_content', function ( $html ) {
	if ( ! ywp_shop() || ! is_main_query() || ! in_the_loop() ) {
		return $html;
	}
	$raw = ywp_raw();
	if ( is_cart() && has_block( 'woocommerce/cart', $raw ) ) {
		return '[woocommerce_cart]';
	}
	if ( is_checkout() && has_block( 'woocommerce/checkout', $raw ) ) {
		return '[woocommerce_checkout]';
	}
	return $html;
}, 1 );

/* ---------- Lists of products ---------- */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

add_action( 'woocommerce_before_main_content', function () {
	echo '<main id="main" class="yw-mn ys-main"><div class="yw-in">';
	if ( ! is_product() ) {
		ywp_crumbs();
	}
}, 10 );
add_action( 'woocommerce_after_main_content', function () {
	echo '</div></main>';
}, 10 );

add_filter( 'loop_shop_per_page', function ( $n ) {
	return ywp_shop() ? 24 : $n;
}, 20 );
add_filter( 'loop_shop_columns', function ( $n ) {
	return ywp_shop() ? 4 : $n;
}, 20 );

/** The shop's categories, as chosen in the main menu. */
function ywp_shop_chips() {
	$id = ywp_menu_id( 'main-menu' );
	if ( ! $id ) {
		return;
	}
	$out = '';
	$now = is_product_category() ? get_queried_object_id() : 0;
	foreach ( (array) wp_get_nav_menu_items( $id ) as $i ) {
		$cat = 'product_cat' === $i->object;
		if ( ! $cat && (int) wc_get_page_id( 'shop' ) !== (int) $i->object_id && ! preg_match( '#/(?:product-category/|shop/?$)#', $i->url ) ) {
			continue;
		}
		$on   = $cat ? $now === (int) $i->object_id : ( untrailingslashit( $i->url ) === untrailingslashit( home_url( $GLOBALS['wp']->request ) ) );
		$out .= '<li><a href="' . esc_url( $i->url ) . '"' . ( $on ? ' aria-current="page"' : '' ) . '>' . esc_html( $i->title ) . '</a></li>';
	}
	if ( $out ) {
		echo '<nav class="ys-chips" aria-label="' . esc_attr__( 'Product categories', 'woocommerce' ) . '"><ul>' . $out . '</ul></nav>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
add_action( 'woocommerce_shop_loop_header', 'ywp_shop_chips', 20 );

/** A product sits under its category in the trail. */
add_filter( 'ywp_trail', function ( $t ) {
	if ( is_shop() ) {
		return array( $t[0], array( woocommerce_page_title( false ), '' ) );
	}
	if ( is_product() ) {
		$t    = array( $t[0] );
		$cats = get_the_terms( get_queried_object_id(), 'product_cat' );
		if ( $cats && ! is_wp_error( $cats ) ) {
			usort( $cats, function ( $a, $b ) {
				return count( get_ancestors( $b->term_id, 'product_cat' ) ) - count( get_ancestors( $a->term_id, 'product_cat' ) );
			} );
			$t[] = array( ywp_shop_cat_name( $cats[0] ), get_term_link( $cats[0] ) );
		}
		$t[] = array( get_the_title( get_queried_object_id() ), '' );
	}
	return $t;
} );
add_filter( 'ywp_trail_term', function ( $t, $term ) {
	if ( $term instanceof WP_Term && 'product_cat' === $term->taxonomy ) {
		$t[] = array( get_the_title( wc_get_page_id( 'shop' ) ), wc_get_page_permalink( 'shop' ) );
	}
	return $t;
}, 10, 2 );

/** The short name of a category: the one used in the main menu, else its own up to the first separator. */
function ywp_shop_cat_name( $term ) {
	static $names = null;
	if ( null === $names ) {
		$names = array();
		$id    = ywp_menu_id( 'main-menu' );
		foreach ( $id ? (array) wp_get_nav_menu_items( $id ) : array() as $i ) {
			if ( 'product_cat' === $i->object ) {
				$names[ (int) $i->object_id ] = $i->title;
			} else {
				$names[ untrailingslashit( (string) wp_parse_url( $i->url, PHP_URL_PATH ) ) ] = $i->title;
			}
		}
	}
	$path = untrailingslashit( (string) wp_parse_url( (string) get_term_link( $term ), PHP_URL_PATH ) );
	if ( isset( $names[ $term->term_id ] ) ) {
		return $names[ $term->term_id ];
	}
	return isset( $names[ $path ] ) ? $names[ $path ] : trim( explode( '|', html_entity_decode( $term->name ) )[0] );
}

/* A long category name ("4K HDMI cables | High speed | Gaming") is shown up to its first bar; search engines keep the whole. */
add_filter( 'woocommerce_page_title', function ( $t ) {
	return ywp_shop() && is_product_taxonomy() ? trim( explode( '|', $t )[0] ) : $t;
}, 20 );

/* The money saved, as a percentage, on the picture. */
add_filter( 'woocommerce_sale_flash', function ( $html, $post, $product ) {
	if ( ! ywp_shop() ) {
		return $html;
	}
	$was = (float) ( $product->is_type( 'variable' ) ? $product->get_variation_regular_price( 'min' ) : $product->get_regular_price() );
	$now = (float) ( $product->is_type( 'variable' ) ? $product->get_variation_sale_price( 'min' ) : $product->get_sale_price() );
	if ( $was <= 0 || $now <= 0 || $now >= $was ) {
		return '';
	}
	return '<span class="ys-off">-' . (int) round( 100 * ( 1 - $now / $was ) ) . '%</span>';
}, 10, 3 );

/* ---------- One product ---------- */

/** Promises beside the product: delivery, returns, payment. */
function ywp_shop_promise() {
	$shop = ywp_shop();
	if ( empty( $shop['promise'] ) ) {
		return;
	}
	echo '<ul class="ys-promise">';
	foreach ( $shop['promise'] as $p ) {
		echo '<li>' . ywp_icon( $p[0] ) . '<div><strong>' . esc_html( $p[1] ) . '</strong><span>' . esc_html( $p[2] ) . ( $p[3] ? ' <a href="' . esc_url( ywp_url( $p[3][1] ) ) . '">' . esc_html( $p[3][0] ) . '</a>' : '' ) . '</span></div></li>'; // phpcs:ignore WordPress.Security.EscapeOutput -- ywp_icon() is fixed markup.
	}
	echo '</ul>';
}

/* "Buy now": the same form, straight to the checkout. */
add_action( 'woocommerce_after_add_to_cart_button', function () {
	if ( ywp_shop() ) {
		echo '<button type="submit" name="ywp_buy" value="1" class="ys-now">' . esc_html__( 'Buy now', 'yoctowp' ) . '</button>';
	}
}, 5 );
add_action( 'woocommerce_after_add_to_cart_button', function () {
	global $product;
	// A second submit button must still say which product the form is about.
	if ( ywp_shop() && $product instanceof WC_Product && $product->is_type( 'simple' ) ) {
		echo '<input type="hidden" name="add-to-cart" value="' . (int) $product->get_id() . '">';
	}
}, 6 );
add_filter( 'woocommerce_add_to_cart_redirect', function ( $url ) {
	return ! empty( $_REQUEST['ywp_buy'] ) ? wc_get_checkout_url() : $url; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only chooses the next page.
}, 99 );
add_filter( 'wc_add_to_cart_message_html', function ( $html ) {
	return ! empty( $_REQUEST['ywp_buy'] ) ? '' : $html; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}, 99 );

add_filter( 'woocommerce_output_related_products_args', function ( $a ) {
	return ywp_shop() ? array_merge( $a, array( 'posts_per_page' => 4, 'columns' => 4 ) ) : $a;
}, 20 );

/* No portraits beside reviews: they come from another site and most buyers have none. */
remove_action( 'woocommerce_review_before', 'woocommerce_review_display_gravatar', 10 );

/* The rating is chosen with real radio buttons: no script, works with a keyboard. */
add_filter( 'woocommerce_product_review_comment_form_args', function ( $f ) {
	if ( ! ywp_shop() || ! wc_review_ratings_enabled() ) {
		return $f;
	}
	$words = array( 5 => __( 'Perfect', 'woocommerce' ), 4 => __( 'Good', 'woocommerce' ), 3 => __( 'Average', 'woocommerce' ), 2 => __( 'Not that bad', 'woocommerce' ), 1 => __( 'Very poor', 'woocommerce' ) );
	$stars = '';
	foreach ( $words as $n => $w ) {
		$stars .= '<input type="radio" name="rating" id="ys-r' . $n . '" value="' . $n . '"' . ( wc_review_ratings_required() ? ' required' : '' ) . '><label for="ys-r' . $n . '" title="' . esc_attr( $w ) . '"><span class="yw-sr">' . esc_html( $n . ' / 5, ' . $w ) . '</span></label>';
	}
	$f['comment_field'] = '<fieldset class="ys-stars"><legend>' . esc_html__( 'Your rating', 'woocommerce' ) . '</legend><div>' . $stars . '</div></fieldset>' . preg_replace( '#<div class="comment-form-rating">.*?</div>#s', '', $f['comment_field'] );
	return $f;
}, 20 );

/* ---------- Basket and checkout ---------- */
add_filter( 'the_title', function ( $title, $id = 0 ) {
	return ywp_shop() && in_the_loop() && is_wc_endpoint_url( 'order-received' ) && (int) wc_get_page_id( 'checkout' ) === (int) $id ? __( 'Thank you for your order', 'yoctowp' ) : $title;
}, 20, 2 );

add_filter( 'woocommerce_checkout_fields', function ( $f ) {
	if ( ! ywp_shop() ) {
		return $f;
	}
	// Lets the browser fill the form in one touch.
	$auto = array( 'billing_first_name' => 'given-name', 'billing_last_name' => 'family-name', 'billing_address_1' => 'address-line1', 'billing_address_2' => 'address-line2', 'billing_city' => 'address-level2', 'billing_state' => 'address-level1', 'billing_postcode' => 'postal-code', 'billing_country' => 'country', 'billing_email' => 'email', 'billing_phone' => 'tel' );
	foreach ( $auto as $k => $v ) {
		if ( isset( $f['billing'][ $k ] ) ) {
			$f['billing'][ $k ]['autocomplete'] = $v;
		}
	}
	return $f;
}, 9999 );

/* ---------- Search engines ---------- */

/* A list of products without a text of its own still gets a description. */
add_filter( 'ywp_description', function ( $t ) {
	if ( $t || ! ywp_shop() || ! ( is_shop() || is_product_taxonomy() ) ) {
		return $t;
	}
	$names = array_map( 'get_the_title', wp_list_pluck( array_slice( (array) $GLOBALS['wp_query']->posts, 0, 3 ), 'ID' ) );
	return get_bloginfo( 'name' ) . ', ' . woocommerce_page_title( false ) . ': ' . implode( '; ', array_map( 'html_entity_decode', $names ) ) . '.';
} );

/** What the site settings say about this page for search engines: 0 the title, 1 the description. */
function ywp_shop_about( $n ) {
	$shop = ywp_shop();
	$path = trailingslashit( '/' . ltrim( isset( $GLOBALS['wp']->request ) ? (string) $GLOBALS['wp']->request : '', '/' ) );
	return is_paged() || is_404() || empty( $shop['about'][ $path ][ $n ] ) ? '' : $shop['about'][ $path ][ $n ];
}
add_filter( 'ywp_description', function ( $t ) {
	return $t ? $t : ywp_shop_about( 1 );
}, 5 );
foreach ( array( 'wpseo_metadesc', 'wpseo_opengraph_desc' ) as $ywp_hook ) {
	add_filter( $ywp_hook, function ( $t ) {
		return ! $t && ywp_shop() ? (string) apply_filters( 'ywp_description', '' ) : $t;
	}, 20 );
}
/* A title that somebody wrote stays; the automatic ones ("Accessories Archives - Name") give way. */
foreach ( array( 'wpseo_title', 'wpseo_opengraph_title' ) as $ywp_hook ) {
	add_filter( $ywp_hook, function ( $t ) {
		return ywp_shop_about( 0 ) && ( is_shop() || is_home() || false !== strpos( (string) $t, 'Archives' ) ) ? ywp_shop_about( 0 ) : $t;
	}, 20 );
}
unset( $ywp_hook );

/** Delivery and returns on every offer, so that the product can be shown with both in Google. */
add_filter( 'woocommerce_structured_data_product', function ( $data ) {
	$shop = ywp_shop();
	if ( ! $shop || empty( $data['offers'] ) || ! is_array( $data['offers'] ) ) {
		return $data;
	}
	$more = array();
	if ( ! empty( $shop['delivery'] ) ) {
		list( $min, $max, $land, $cur ) = $shop['delivery'];
		$more['shippingDetails'] = array(
			'@type'               => 'OfferShippingDetails',
			'shippingRate'        => array( '@type' => 'MonetaryAmount', 'value' => 0, 'currency' => $cur ),
			'shippingDestination' => array( '@type' => 'DefinedRegion', 'addressCountry' => $land ),
			'deliveryTime'        => array(
				'@type'       => 'ShippingDeliveryTime',
				'transitTime' => array( '@type' => 'QuantitativeValue', 'minValue' => (int) $min, 'maxValue' => (int) $max, 'unitCode' => 'DAY' ),
			),
		);
	}
	if ( ! empty( $shop['returns'] ) ) {
		$more['hasMerchantReturnPolicy'] = array(
			'@type'                => 'MerchantReturnPolicy',
			'applicableCountry'    => empty( $land ) ? 'GB' : $land,
			'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
			'merchantReturnDays'   => (int) $shop['returns'][0],
			'merchantReturnLink'   => ywp_url( $shop['returns'][1] ),
			'returnMethod'         => 'https://schema.org/ReturnByMail',
			'returnFees'           => 'https://schema.org/ReturnFeesCustomerResponsibility',
		);
	}
	foreach ( $data['offers'] as $i => $o ) {
		$data['offers'][ $i ] = array_merge( $o, $more );
	}
	return $data;
}, 20 );

/* ---------- The one script: basket without leaving the page, colours, quick view, search ---------- */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! ywp_shop() ) {
		return;
	}
	$file = get_template_directory() . '/assets/shop.js';
	wp_enqueue_script( 'ywp-shop', get_template_directory_uri() . '/assets/shop.js', array(), YWP_VER . '.' . (int) filemtime( $file ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	$v = (int) get_option( 'ywp_shop_v', 1 );
	wp_add_inline_script( 'ywp-shop', 'var ywpShop=' . wp_json_encode( array(
		'add'   => WC_AJAX::get_endpoint( 'add_to_cart' ),
		'cart'  => wc_get_cart_url(),
		'pay'   => wc_get_checkout_url(),
		'api'   => rest_url( 'wc/store/v1/cart' ),
		'find'  => add_query_arg( 'v', $v, rest_url( 'yoctowp/v1/shop-find' ) ),
		'quick' => rest_url( 'yoctowp/v1/shop-quick/' ),
		'v'     => $v,
		'hues'  => ywp_shop_hues(),
		't'     => array(
			__( 'Added to basket', 'yoctowp' ), __( 'View basket', 'yoctowp' ), __( 'Checkout', 'yoctowp' ), __( 'Close', 'yoctowp' ),
			__( 'Add to basket', 'yoctowp' ), __( 'Choose an option first', 'yoctowp' ), __( 'Popular now', 'yoctowp' ), __( 'Categories', 'yoctowp' ),
			__( 'Guides', 'yoctowp' ), __( 'Products', 'yoctowp' ), __( 'See all results', 'yoctowp' ), __( 'Nothing found for', 'yoctowp' ), __( 'Out of stock', 'yoctowp' ), __( 'Quick view', 'yoctowp' ),
		),
	) ) . ';', 'before' );
}, 20 );
