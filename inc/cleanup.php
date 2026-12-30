<?php
/**
 * A site that moved here from another theme can name that theme in its settings (`drop`). Once this theme is the
 * active one, the old theme's files are removed, once, in the background. Never the active theme or its parent.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	$site = ywp_site();
	if ( empty( $site['drop'] ) || defined( 'YWP_PREVIEW' ) || YWP_VER === get_option( 'ywp_dropped' ) ) {
		return;
	}
	update_option( 'ywp_dropped', YWP_VER, false );
	if ( ! wp_next_scheduled( 'ywp_drop_old' ) ) {
		wp_schedule_single_event( time() + 20, 'ywp_drop_old' );
	}
} );

add_action( 'ywp_drop_old', function () {
	$site = ywp_site();
	if ( empty( $site['drop'] ) ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/theme.php';
	if ( 'direct' !== get_filesystem_method() || ! WP_Filesystem() ) {
		return;
	}
	foreach ( (array) $site['drop'] as $slug ) {
		$slug  = sanitize_key( $slug );
		$theme = wp_get_theme( $slug );
		if ( ! $slug || ! $theme->exists() || get_stylesheet() === $slug || get_template() === $slug ) {
			continue;
		}
		delete_theme( $slug );
	}
} );
