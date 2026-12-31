<?php
/**
 * Hardening that costs nothing: safe response headers, no version numbers, private user names, one message
 * for every failed login, no code editor in the dashboard, and no pingbacks. One switch in the Customiser.
 */
defined( 'ABSPATH' ) || exit;

if ( ! get_theme_mod( 'ywp_harden', 1 ) ) {
	return;
}

if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

add_action( 'send_headers', function () {
	if ( headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(' . ( class_exists( 'WooCommerce' ) ? 'self' : '' ) . '), usb=(), browsing-topics=()' );
	// Only this site and its sister sites may show these pages inside a frame.
	$frames = (array) apply_filters( 'ywp_frame_ancestors', array( 'https://yoctobe.com', 'https://*.yoctobe.com', 'https://promedhis.com', 'https://prolablis.com', 'https://blackflow.co.uk' ) );
	header( "Content-Security-Policy: frame-ancestors 'self' " . implode( ' ', array_map( 'esc_url_raw', array_filter( $frames, function ( $f ) {
		return false === strpos( $f, '*' );
	} ) ) ) . ' ' . implode( ' ', array_filter( $frames, function ( $f ) {
		return (bool) preg_match( '#^https://\*\.[a-z0-9.-]+$#', $f );
	} ) ), false );
	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=31536000' );
	}
	header_remove( 'X-Powered-By' );
} );

/* No version numbers for scanners to match against known holes. */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'template_redirect', 'wp_shortlink_header', 11 );

/* User names stay private. */
add_filter( 'rest_pre_dispatch', function ( $out, $server, $req ) {
	if ( null === $out && preg_match( '#^/wp/v2/users(?:/|$)#i', $req->get_route() ) && ! is_user_logged_in() ) {
		return new WP_Error( 'rest_user_cannot_view', 'Sorry, you are not allowed to list users.', array( 'status' => 401 ) );
	}
	return $out;
}, 10, 3 );
add_action( 'parse_request', function ( $wp ) {
	if ( ! is_admin() && ! is_user_logged_in() && ! empty( $wp->query_vars['author'] ) && is_numeric( $wp->query_vars['author'] ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );
add_filter( 'wp_sitemaps_add_provider', function ( $p, $name ) {
	return 'users' === $name ? false : $p;
}, 10, 2 );
add_filter( 'oembed_response_data', function ( $d ) {
	unset( $d['author_url'], $d['author_name'] );
	return $d;
} );

/* One message for every failed login. */
add_filter( 'wp_login_errors', function ( $e ) {
	if ( ! is_wp_error( $e ) ) {
		return $e;
	}
	$hit = false;
	foreach ( array( 'invalid_username', 'invalid_email', 'incorrect_password' ) as $code ) {
		if ( $e->get_error_message( $code ) ) {
			$e->remove( $code );
			$hit = true;
		}
	}
	if ( $hit ) {
		$e->add( 'ywp_login', '<strong>Error:</strong> The user name or the password is not correct.' );
	}
	return $e;
}, 50 );

/* Five wrong passwords from one address in fifteen minutes, then a fifteen-minute pause for that address. */
function ywp_login_key() {
	// Behind Cloudflare every visitor arrives from Cloudflare's address, so its header tells them apart.
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : '';
	$cf = isset( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ? (string) $_SERVER['HTTP_CF_CONNECTING_IP'] : '';
	return 'ywp_try_' . md5( $ip . '|' . $cf );
}
add_filter( 'authenticate', function ( $user, $name ) {
	if ( '' === (string) $name ) {
		return $user;
	}
	return (int) get_transient( ywp_login_key() ) >= 5 ? new WP_Error( 'ywp_wait', '<strong>Error:</strong> Too many attempts. Try again in fifteen minutes.' ) : $user;
}, 99, 2 );
add_action( 'wp_login_failed', function () {
	$key = ywp_login_key();
	set_transient( $key, (int) get_transient( $key ) + 1, 15 * MINUTE_IN_SECONDS );
} );
add_action( 'wp_login', function () {
	delete_transient( ywp_login_key() );
} );
add_filter( 'shake_error_codes', function ( $codes ) {
	$codes[] = 'ywp_wait';
	return $codes;
} );

/* XML-RPC: no pingbacks (used to flood other sites) and no password guessing in batches. Jetpack keeps working. */
add_filter( 'xmlrpc_methods', function ( $m ) {
	unset( $m['pingback.ping'], $m['pingback.extensions.getPingbacks'], $m['system.multicall'] );
	return $m;
} );
add_filter( 'wp_headers', function ( $h ) {
	unset( $h['X-Pingback'] );
	return $h;
} );
add_filter( 'pings_open', '__return_false', 20 );
