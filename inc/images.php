<?php
/**
 * Images. Pictures that this site serves from its own uploads folder go out as WebP, usually a third of the
 * weight. Nothing is sent to an outside service, and no original is changed or removed.
 *
 * When a page is built, every <img> that points to a JPEG or PNG in uploads is looked at. If a WebP copy sits
 * beside the file (photo.jpg.webp), the page uses it. If not, the file goes on a list, a background task makes
 * the copy within a minute, and the page cache is cleared so the next visitor gets it. A copy is kept only when
 * it is lighter than the original. Pictures that an image CDN serves are left to it.
 *
 * /wp-json/yoctowp/v1/images shows the count. Switch off with define( 'YWP_NO_IMAGES', true ) in wp-config.php.
 */
defined( 'ABSPATH' ) || exit;

/** Widest WebP copy, in pixels. Wider originals get a copy of this width. */
defined( 'YWP_IMG_MAX' ) || define( 'YWP_IMG_MAX', 2560 );

function ywp_img_on() {
	return ! ( defined( 'YWP_NO_IMAGES' ) && YWP_NO_IMAGES );
}

/** What is waiting, what was skipped and what was saved. One row, read only when a page has work to report. */
function ywp_img_state() {
	wp_cache_delete( 'ywp_img', 'options' );
	$st = get_option( 'ywp_img' );
	return wp_parse_args( is_array( $st ) ? $st : array(), array( 'queue' => array(), 'skip' => array(), 'n' => 0, 'in' => 0, 'out' => 0, 'off' => 0 ) );
}

/* ---------- The page: use the WebP copy where there is one ---------- */

add_action( 'template_redirect', function () {
	if ( ! ywp_img_on() || is_feed() || is_embed() || is_robots() || is_customize_preview() ) {
		return;
	}
	ob_start( 'ywp_img_page' );
}, 99 );

function ywp_img_page( $html ) {
	if ( strlen( $html ) < 200 || false === stripos( $html, '<img' ) ) {
		return $html;
	}
	$up = wp_get_upload_dir();
	$at = wp_parse_url( untrailingslashit( $up['baseurl'] ) );
	if ( ! empty( $up['error'] ) || empty( $at['host'] ) || empty( $at['path'] ) ) {
		return $html;
	}
	$dir  = untrailingslashit( $up['basedir'] );
	$host = preg_quote( $at['host'] . ( isset( $at['port'] ) ? ':' . $at['port'] : '' ), '~' );
	// An address in uploads that ends in .jpg, .jpeg or .png: no query string, so never a CDN or a resizing address.
	$find = '~(?<=["\'\s,])(?:(?:https?:)?//' . $host . ')?' . preg_quote( $at['path'], '~' ) . '/([^"\'\s,?#<>]+\.(?:jpe?g|png))(?=["\'\s,])~i';
	$miss = array();
	$seen = array();
	$out  = preg_replace_callback( '~<(?:img|source)\b[^>]+>~i', function ( $tag ) use ( $find, $dir, $at, &$miss, &$seen ) {
		if ( false === stripos( $tag[0], $at['path'] . '/' ) ) {
			return $tag[0];
		}
		$new = preg_replace_callback( $find, function ( $m ) use ( $dir, &$miss, &$seen ) {
			$rel = rawurldecode( $m[1] );
			if ( ! isset( $seen[ $rel ] ) ) {
				$seen[ $rel ] = false;
				if ( false === strpos( $rel, '..' ) ) {
					$made = @filemtime( $dir . '/' . $rel . '.webp' );
					$from = $made ? @filemtime( $dir . '/' . $rel ) : 0;
					if ( $made && $from && $made >= $from ) {
						$seen[ $rel ] = true;
					} elseif ( $made || is_file( $dir . '/' . $rel ) ) {
						$miss[ $rel ] = (int) ( $made ? $from : @filemtime( $dir . '/' . $rel ) );
					}
				}
			}
			return $seen[ $rel ] ? $m[0] . '.webp' : $m[0];
		}, $tag[0] );
		return null === $new ? $tag[0] : $new;
	}, $html );
	if ( $miss ) {
		ywp_img_note( $miss );
	}
	return null === $out ? $html : $out;
}

/** Put the files of this page that have no copy yet on the list, unless they were tried already. */
function ywp_img_note( $miss ) {
	global $wpdb;
	if ( empty( $wpdb ) || ! did_action( 'wp_loaded' ) ) {
		return;
	}
	$st = ywp_img_state();
	if ( $st['off'] && $st['off'] > time() - WEEK_IN_SECONDS ) {
		return;
	}
	$add = array();
	foreach ( $miss as $rel => $mtime ) {
		if ( ! in_array( $rel, $st['queue'], true ) && ( ! isset( $st['skip'][ $rel ] ) || (int) $st['skip'][ $rel ] !== (int) $mtime ) ) {
			$add[] = $rel;
		}
	}
	if ( $add ) {
		$st['queue'] = array_slice( array_merge( $st['queue'], $add ), 0, 3000 );
		$st['off']   = 0;
		update_option( 'ywp_img', $st, false );
	}
	if ( $st['queue'] && ! wp_next_scheduled( 'ywp_img_run' ) ) {
		wp_schedule_single_event( time() + 5, 'ywp_img_run' );
	}
}

/* ---------- In the background: make the copies ---------- */

add_action( 'ywp_img_run', function () {
	$st = ywp_img_state();
	if ( ! ywp_img_on() || ! $st['queue'] || get_transient( 'ywp_img_busy' ) ) {
		return;
	}
	if ( ! wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
		// This server cannot write WebP. Stop asking for a week.
		$st['off']   = time();
		$st['queue'] = array();
		update_option( 'ywp_img', $st, false );
		return;
	}
	set_transient( 'ywp_img_busy', 1, 3 * MINUTE_IN_SECONDS );
	$up    = wp_get_upload_dir();
	$start = microtime( true );
	$made  = 0;
	while ( microtime( true ) - $start < 20 ) {
		$st = ywp_img_state();
		if ( ! $st['queue'] ) {
			break;
		}
		$rel  = (string) array_shift( $st['queue'] );
		$file = untrailingslashit( $up['basedir'] ) . '/' . $rel;
		// Written down as skipped before the attempt, so a picture that exhausts the memory is not tried again and
		// again. Skipped files are looked at again only when they change.
		$st['skip'][ $rel ] = (int) @filemtime( $file );
		update_option( 'ywp_img', $st, false );
		$got = ywp_img_make( $file, $up['basedir'] );
		if ( is_array( $got ) ) {
			$st = ywp_img_state();
			++$made;
			++$st['n'];
			$st['in']  += $got[0];
			$st['out'] += $got[1];
			unset( $st['skip'][ $rel ] );
			update_option( 'ywp_img', $st, false );
		}
	}
	$st = ywp_img_state();
	if ( count( $st['skip'] ) > 4000 ) {
		$st['skip'] = array_slice( $st['skip'], -3000, null, true );
		update_option( 'ywp_img', $st, false );
	}
	delete_transient( 'ywp_img_busy' );
	if ( $st['queue'] ) {
		wp_schedule_single_event( time() + 20, 'ywp_img_run' );
	}
	// Cached pages still point to the originals. Clear them when the list is empty, or every ten minutes of a long list.
	if ( $made && ( ! $st['queue'] || ! get_transient( 'ywp_img_purged' ) ) ) {
		set_transient( 'ywp_img_purged', 1, 10 * MINUTE_IN_SECONDS );
		ywp_img_purge();
	}
} );

/**
 * Make photo.jpg.webp beside photo.jpg. Gives the two weights in bytes, or false when no copy was kept.
 */
function ywp_img_make( $file, $base ) {
	$real = realpath( $file );
	$base = realpath( $base );
	if ( ! $real || ! $base || 0 !== strpos( $real, trailingslashit( $base ) ) || ! preg_match( '/\.(?:jpe?g|png)$/i', $real ) || ! is_file( $real ) || ! wp_is_writable( dirname( $real ) ) ) {
		return false;
	}
	$size = wp_getimagesize( $real );
	// Above 25 megapixels the server may not have the memory to open it.
	if ( ! $size || ! in_array( $size[2], array( IMAGETYPE_JPEG, IMAGETYPE_PNG ), true ) || $size[0] * $size[1] > 25000000 ) {
		return false;
	}
	$editor = wp_get_image_editor( $real );
	if ( is_wp_error( $editor ) ) {
		return false;
	}
	$wide = $size[0] > YWP_IMG_MAX;
	if ( $wide && is_wp_error( $editor->resize( YWP_IMG_MAX, null ) ) ) {
		return false;
	}
	if ( ! $wide && IMAGETYPE_PNG === $size[2] ) {
		// A PNG with a palette or in grey cannot be written as WebP by every server. Redrawn in full colour, it can.
		$head = (string) file_get_contents( $real, false, null, 24, 2 );
		if ( 2 === strlen( $head ) && ! in_array( ord( $head[1] ), array( 2, 6 ), true ) && is_wp_error( $editor->crop( 0, 0, $size[0], $size[1] ) ) ) {
			return false;
		}
	}
	$editor->set_quality( (int) apply_filters( 'ywp_img_quality', IMAGETYPE_PNG === $size[2] ? 86 : 80, $real ) );
	$tmp   = $real . '.tmp.webp';
	$saved = $editor->save( $tmp, 'image/webp' );
	$path  = is_wp_error( $saved ) || empty( $saved['path'] ) ? '' : $saved['path'];
	$in    = (int) filesize( $real );
	$out   = $path && is_file( $path ) ? (int) filesize( $path ) : 0;
	// Keep it only when it is at least a tenth lighter.
	if ( $out < 1 || $out > 0.9 * $in || ! @rename( $path, $real . '.webp' ) ) {
		foreach ( array_unique( array_filter( array( $path, $tmp ) ) ) as $f ) {
			if ( is_file( $f ) ) {
				@unlink( $f );
			}
		}
		return false;
	}
	return array( $in, $out );
}

function ywp_img_purge() {
	do_action( 'litespeed_purge_all' );
	foreach ( array( 'wpfc_clear_all_cache' => array( true ), 'rocket_clean_domain' => array(), 'w3tc_flush_all' => array(), 'wp_cache_clear_cache' => array(), 'sg_cachepress_purge_cache' => array() ) as $f => $args ) {
		if ( function_exists( $f ) ) {
			call_user_func_array( $f, $args );
		}
	}
}

/** When WordPress deletes a picture, its copy goes too. */
add_filter( 'wp_delete_file', function ( $file ) {
	if ( is_string( $file ) && preg_match( '/\.(?:jpe?g|png)$/i', $file ) && is_file( $file . '.webp' ) ) {
		@unlink( $file . '.webp' );
	}
	return $file;
} );

/* ---------- A smaller size of a picture the theme prints itself ---------- */

/**
 * The settings of a site name some pictures by their address (the certification strip). When the address is the
 * full-size upload, give the address of the size that fits instead: a 4,000 pixel logo shown 38 pixels high is
 * a third of a megabyte for nothing.
 */
function ywp_img_fit( $url, $size = 'medium' ) {
	if ( ! ywp_img_on() || ! preg_match( '/\.(?:jpe?g|png|webp)$/i', $url ) || preg_match( '/-\d+x\d+\.[a-z]+$/i', $url ) ) {
		return $url;
	}
	$all = get_transient( 'ywp_img_fit' );
	$all = is_array( $all ) ? $all : array();
	$key = md5( $url . '|' . $size );
	if ( ! isset( $all[ $key ] ) ) {
		$id          = attachment_url_to_postid( $url );
		$id          = $id ? $id : attachment_url_to_postid( preg_replace( '/(\.[a-z]+)$/i', '-scaled$1', $url ) );
		$src         = $id ? wp_get_attachment_image_src( $id, $size ) : false;
		$all[ $key ] = $src && ! empty( $src[3] ) ? $src[0] : $url;
		set_transient( 'ywp_img_fit', array_slice( $all, -60, null, true ), DAY_IN_SECONDS );
	}
	return $all[ $key ];
}

/* ---------- The count ---------- */

add_action( 'rest_api_init', function () {
	register_rest_route( 'yoctowp/v1', '/images', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function () {
			$st  = ywp_img_state();
			$out = new WP_REST_Response( array(
				'on'       => ywp_img_on() && ! $st['off'],
				'webp'     => (int) $st['n'],
				'saved_kb' => (int) round( ( $st['in'] - $st['out'] ) / 1024 ),
				'lighter'  => $st['in'] ? round( 100 * ( 1 - $st['out'] / $st['in'] ) ) . '%' : null,
				'waiting'  => count( $st['queue'] ),
				'skipped'  => count( $st['skip'] ),
			) );
			$out->header( 'Cache-Control', 'no-store' );
			$out->header( 'X-LiteSpeed-Cache-Control', 'no-cache' );
			return $out;
		},
	) );
} );
