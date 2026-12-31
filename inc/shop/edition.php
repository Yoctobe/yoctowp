<?php
/**
 * The shop edition. The branch `shop` is Yoctowp plus a shop: everything of Yoctowp comes in by merging `main`, and
 * nothing of the shop goes back to `main`. Sites on this edition take their updates from the branch `shop`.
 *
 * The version line in style.css always stays the one of Yoctowp. The shop counts its own releases in the line
 * "Shop build" at the end of the same header, so a merge never has to choose between two version numbers.
 */
defined( 'ABSPATH' ) || exit;

define( 'YWP_BRANCH', 'shop' );

/** Version of this edition read from a style.css: Yoctowp's version, then the shop's build. 0.7.7 and 3 give 0.7.7.3. */
function ywp_shop_version( $css ) {
	if ( ! preg_match( '/^Version:\s*(\d+(?:\.\d+){1,2})\s*$/m', (string) $css, $v ) || ! preg_match( '/^Shop build:\s*(\d+)\s*$/m', (string) $css, $b ) ) {
		return '';
	}
	return $v[1] . str_repeat( '.0', 2 - substr_count( $v[1], '.' ) ) . '.' . $b[1];
}

/** The version of the edition in use. */
function ywp_installed() {
	static $v = null;
	if ( null === $v ) {
		$v = ywp_shop_version( (string) file_get_contents( get_template_directory() . '/style.css', false, null, 0, 4096 ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	return $v;
}

add_filter( 'ywp_update_version_url', function () {
	return 'https://raw.githubusercontent.com/' . YWP_REPO . '/' . YWP_BRANCH . '/style.css';
} );
add_filter( 'ywp_update_package_url', function () {
	return 'https://github.com/' . YWP_REPO . '/archive/refs/heads/' . YWP_BRANCH . '.zip';
} );

require __DIR__ . '/guard.php';

if ( class_exists( 'WooCommerce' ) ) {
	require __DIR__ . '/../shop.php';
	require __DIR__ . '/../shop-more.php';
	require __DIR__ . '/email.php';
	require __DIR__ . '/checkout.php';
}
