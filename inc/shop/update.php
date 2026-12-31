<?php
/**
 * Updates of the shop edition, from the branch `shop`. A copy of inc/update.php, which this edition does not load.
 * Updates from GitHub. The site reads the version number of the published theme once an hour. When it is
 * newer, WordPress's own updater downloads and installs it. Nothing has to be uploaded to the site.
 */
defined( 'ABSPATH' ) || exit;

defined( 'YWP_REPO' ) || define( 'YWP_REPO', 'yoctobe/yoctowp' );

/** The version published on GitHub, or '' when it cannot be read. */
function ywp_latest( $fresh = false ) {
	$v = $fresh ? false : get_transient( 'ywp_latest' );
	if ( false === $v ) {
		$url = apply_filters( 'ywp_update_version_url', 'https://raw.githubusercontent.com/' . YWP_REPO . '/main/style.css' );
		$r   = wp_remote_get( $url, array( 'timeout' => 10, 'limit_response_size' => 4096 ) );
		$v   = 200 === wp_remote_retrieve_response_code( $r ) ? ywp_shop_version( wp_remote_retrieve_body( $r ) ) : '';
		set_transient( 'ywp_latest', $v, $v ? 30 * MINUTE_IN_SECONDS : 10 * MINUTE_IN_SECONDS );
	}
	return $v;
}

/** Tell WordPress about the published version. Only for the copy of the theme that is in use. */
add_filter( 'update_themes_github.com', function ( $update, $data, $slug ) {
	if ( get_template() !== $slug || false === strpos( $data['UpdateURI'], YWP_REPO ) ) {
		return $update;
	}
	$v = ywp_latest();
	return $v && version_compare( $v, ywp_installed(), '>' ) ? array(
		'theme'        => $slug,
		'version'      => $v,
		'url'          => 'https://github.com/' . YWP_REPO,
		'package'      => apply_filters( 'ywp_update_package_url', 'https://github.com/' . YWP_REPO . '/archive/refs/heads/main.zip', $v ),
		'requires'     => '6.1',
		'requires_php' => '7.4',
	) : $update;
}, 10, 3 );

add_filter( 'auto_update_theme', function ( $on, $item ) {
	return isset( $item->theme, $item->id ) && get_template() === $item->theme && false !== strpos( (string) $item->id, YWP_REPO ) ? true : $on;
}, 10, 2 );

/** GitHub names the folder after the branch. Keep the folder name this site already uses. */
add_filter( 'upgrader_source_selection', function ( $source, $remote, $upgrader, $extra = array() ) {
	global $wp_filesystem;
	if ( is_wp_error( $source ) || empty( $extra['theme'] ) || get_template() !== $extra['theme'] ) {
		return $source;
	}
	if ( ! $wp_filesystem->exists( trailingslashit( $source ) . 'inc/shop/edition.php' ) ) {
		return new WP_Error( 'ywp_package', 'The package is not this theme.' );
	}
	// GitHub may serve the previous copy for a few minutes after a release. Wait for the new one.
	$css = $wp_filesystem->get_contents( trailingslashit( $source ) . 'style.css' );
	if ( ! preg_match( '/^Theme Name:\s*Yoctowp\s*$/m', (string) $css ) || ! preg_match( '#^Update URI:\s*https://github\.com/' . preg_quote( YWP_REPO, '#' ) . '/?\s*$#mi', (string) $css ) ) {
		return new WP_Error( 'ywp_package', 'The package is not this theme.' );
	}
	if ( $upgrader->skin instanceof Automatic_Upgrader_Skin && version_compare( ywp_shop_version( $css ), ywp_installed(), '<=' ) ) {
		return new WP_Error( 'ywp_stale', 'The new version cannot be downloaded yet.' );
	}
	$want = trailingslashit( $remote ) . $extra['theme'];
	if ( untrailingslashit( $source ) === $want ) {
		return $source;
	}
	return $wp_filesystem->move( untrailingslashit( $source ), $want, true ) ? trailingslashit( $want ) : new WP_Error( 'ywp_rename', 'Could not rename the package folder.' );
}, 10, 4 );

add_action( 'init', function () {
	if ( ! defined( 'YWP_PREVIEW' ) && ! wp_next_scheduled( 'ywp_update_check' ) ) {
		wp_schedule_event( time() + wp_rand( 60, 900 ), 'hourly', 'ywp_update_check' );
	}
} );
add_action( 'switch_theme', function () {
	wp_clear_scheduled_hook( 'ywp_update_check' );
} );

function ywp_update_run() {
	if ( ! wp_is_file_mod_allowed( 'automatic_updater' ) || ( defined( 'YWP_NO_UPDATE' ) && YWP_NO_UPDATE ) ) {
		update_option( 'ywp_update_log', array( 'at' => time(), 'result' => 'switched_off' ), false );
		return;
	}
	$v = ywp_latest( true );
	if ( ! $v || version_compare( $v, ywp_installed(), '<=' ) ) {
		update_option( 'ywp_update_log', array( 'at' => time(), 'result' => $v ? 'current' : 'unreachable' ), false );
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/admin.php';
	require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
	delete_site_transient( 'update_themes' );
	wp_update_themes();
	$all = get_site_transient( 'update_themes' );
	$me  = get_template();
	if ( empty( $all->response[ $me ] ) ) {
		update_option( 'ywp_update_log', array( 'at' => time(), 'result' => 'not_offered' ), false );
		return;
	}
	if ( ! WP_Upgrader::create_lock( 'ywp_update', 10 * MINUTE_IN_SECONDS ) ) {
		return;
	}
	$done = ( new WP_Automatic_Updater() )->update( 'theme', (object) $all->response[ $me ] );
	if ( ! $done && ! ( defined( 'DISALLOW_FILE_MODS' ) && DISALLOW_FILE_MODS ) ) {
		// Some hosts switch background updates off for everything. This theme's own update still goes through.
		require_once ABSPATH . 'wp-admin/includes/file.php';
		if ( 'direct' === get_filesystem_method() ) {
			$done = ( new Theme_Upgrader( new Automatic_Upgrader_Skin() ) )->upgrade( $me );
		}
	}
	WP_Upgrader::release_lock( 'ywp_update' );
	$result = is_wp_error( $done ) ? $done->get_error_code() : ( $done ? 'updated' : 'failed' );
	update_option( 'ywp_update_log', array( 'at' => time(), 'result' => $result, 'version' => $v ), false );
}
add_action( 'ywp_update_check', 'ywp_update_run' );
add_action( 'ywp_update_now', 'ywp_update_run' );

/**
 * /wp-json/yoctowp/v1/update asks the site to look now instead of within the hour. It takes no input and
 * can only start the check above, at most once a minute.
 */
add_action( 'rest_api_init', function () {
	register_rest_route( 'yoctowp/v1', '/update', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function () {
			$asked = ! get_transient( 'ywp_update_asked' );
			if ( $asked ) {
				set_transient( 'ywp_update_asked', 1, MINUTE_IN_SECONDS );
				wp_schedule_single_event( time(), 'ywp_update_now', array( time() ) );
				spawn_cron();
			}
			$log = (array) get_option( 'ywp_update_log', array() );
			$out = new WP_REST_Response( array( 'installed' => ywp_installed(), 'checking' => $asked, 'last' => isset( $log['result'] ) ? $log['result'] : null, 'last_at' => isset( $log['at'] ) ? gmdate( 'c', $log['at'] ) : null ) );
			$out->header( 'Cache-Control', 'no-store' );
			$out->header( 'X-LiteSpeed-Cache-Control', 'no-cache' );
			return $out;
		},
	) );
} );

/** After an update, pages kept by a page cache still hold the old theme. Clear them once. */
add_action( 'wp_loaded', function () {
	if ( defined( 'YWP_PREVIEW' ) || ywp_installed() === get_option( 'ywp_ver' ) || wp_installing() ) {
		return;
	}
	update_option( 'ywp_ver', ywp_installed(), true );
	do_action( 'litespeed_purge_all' );
	foreach ( array( 'wpfc_clear_all_cache' => array( true ), 'rocket_clean_domain' => array(), 'w3tc_flush_all' => array(), 'wp_cache_clear_cache' => array(), 'sg_cachepress_purge_cache' => array() ) as $f => $args ) {
		if ( function_exists( $f ) ) {
			call_user_func_array( $f, $args );
		}
	}
} );
