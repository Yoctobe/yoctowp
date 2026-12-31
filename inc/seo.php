<?php
/**
 * Search engines. When an SEO plugin is active (Yoast, Rank Math, All in One SEO, SEOPress, The SEO
 * Framework) it owns the tags and this file adds nothing. Without one, the theme prints the essentials:
 * description, canonical for lists, social tags and structured data.
 */
defined( 'ABSPATH' ) || exit;

function ywp_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
}

/** One or two sentences about the page being shown. */
function ywp_description() {
	if ( is_singular() ) {
		$p = get_queried_object();
		$t = has_excerpt( $p ) ? $p->post_excerpt : preg_replace( '#<(style|script)\b.*?</\1>#is', '', (string) $p->post_content );
		$t = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( $t ) ) ) );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$t = trim( wp_strip_all_tags( term_description() ) );
	} else {
		$t = get_bloginfo( 'description' );
	}
	$t = (string) apply_filters( 'ywp_description', $t );
	return $t ? wp_html_excerpt( $t, 155, '…' ) : '';
}

add_action( 'wp_head', function () {
	$site = ywp_site();
	echo '<meta name="theme-color" content="' . esc_attr( $site['accent'] ) . '">' . "\n";
	if ( ywp_has_seo_plugin() ) {
		return;
	}
	$desc  = ywp_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : ( is_front_page() ? ywp_home() : home_url( add_query_arg( array(), $GLOBALS['wp']->request ? '/' . $GLOBALS['wp']->request . '/' : '/' ) ) );
	$img   = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : '';
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( ! is_singular() && ! is_search() && ! is_404() ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}
	if ( is_search() || is_404() ) {
		echo '<meta name="robots" content="noindex, follow">' . "\n";
	}
	$og = array(
		'og:site_name'   => get_bloginfo( 'name' ),
		'og:type'        => is_single() ? 'article' : 'website',
		'og:title'       => $title,
		'og:description' => $desc,
		'og:url'         => $url,
		'og:image'       => $img,
		'og:locale'      => get_locale(),
	);
	foreach ( array_filter( $og ) as $k => $v ) {
		echo '<meta property="' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="' . ( $img ? 'summary_large_image' : 'summary' ) . '">' . "\n";

	$graph = array( array(
		'@type' => 'WebSite',
		'@id'   => home_url( '/#website' ),
		'url'   => home_url( '/' ),
		'name'  => get_bloginfo( 'name' ),
		'inLanguage' => get_bloginfo( 'language' ),
	) );
	if ( is_singular( 'post' ) ) {
		$p       = get_queried_object();
		$graph[] = array_filter( array(
			'@type'            => 'Article',
			'headline'         => get_the_title( $p ),
			'datePublished'    => get_post_time( 'c', true, $p ),
			'dateModified'     => get_post_modified_time( 'c', true, $p ),
			'mainEntityOfPage' => get_permalink( $p ),
			'image'            => $img,
			'author'           => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ) ),
			'publisher'        => array( '@id' => home_url( '/#website' ) ),
			'inLanguage'       => get_bloginfo( 'language' ),
		) );
	}
	$trail = ywp_trail();
	if ( count( $trail ) > 1 ) {
		$list = array();
		foreach ( $trail as $i => $t ) {
			$list[] = array_filter( array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $t[0], 'item' => $t[1] ) );
		}
		$graph[] = array( '@type' => 'BreadcrumbList', 'itemListElement' => $list );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}, 6 );

/** Where the page sits: home, then the section, then the page itself, as [name, address] pairs. */
function ywp_trail() {
	$t = array( array( ywp_t( 'Home' ), ywp_home() ) );
	if ( is_single() ) {
		$cats = get_the_category();
		if ( $cats ) {
			$c = $cats[0];
			if ( class_exists( 'WPSEO_Primary_Term' ) ) {
				$primary = ( new WPSEO_Primary_Term( 'category', get_the_ID() ) )->get_primary_term();
				$term    = $primary ? get_term( $primary ) : null;
				$c       = $term instanceof WP_Term ? $term : $c;
			}
			$t[] = array( $c->name, get_category_link( $c ) );
		}
		$t[] = array( get_the_title(), '' );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_queried_object_id() ) ) as $id ) {
			$t[] = array( get_the_title( $id ), get_permalink( $id ) );
		}
		$t[] = array( get_the_title(), '' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$t   = apply_filters( 'ywp_trail_term', $t, get_queried_object() );
		$t[] = array( single_term_title( '', false ), '' );
	} elseif ( is_search() ) {
		$t[] = array( ywp_t( 'Search' ), '' );
	}
	return (array) apply_filters( 'ywp_trail', $t );
}

function ywp_crumbs() {
	$trail = ywp_trail();
	if ( count( $trail ) < 2 ) {
		return;
	}
	echo '<nav aria-label="Breadcrumb"><ol class="yw-crumbs">';
	foreach ( $trail as $t ) {
		echo $t[1] ? '<li><a href="' . esc_url( $t[1] ) . '">' . esc_html( $t[0] ) . '</a></li>' : '<li aria-current="page">' . esc_html( wp_html_excerpt( $t[0], 60, '…' ) ) . '</li>';
	}
	echo '</ol></nav>';
}

/**
 * A video shown on a page or post. Its "ywp_video" field holds one line per video:
 * YouTube id | title | upload date | duration (ISO 8601, e.g. PT47S) | one-sentence description.
 * The theme prints the matching VideoObject so search engines can show the video with the page.
 * This runs with or without an SEO plugin: none of them describes embedded videos by itself.
 */
add_action( 'init', function () {
	foreach ( array( 'page', 'post' ) as $type ) {
		register_post_meta( $type, 'ywp_video', array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_textarea_field',
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
		) );
	}
} );

add_action( 'wp_head', function () {
	if ( ! is_singular() ) {
		return;
	}
	$lines = preg_split( '/\R/', (string) get_post_meta( get_queried_object_id(), 'ywp_video', true ) );
	foreach ( array_filter( array_map( 'trim', $lines ) ) as $line ) {
		$f = array_pad( array_map( 'trim', explode( '|', $line, 5 ) ), 5, '' );
		if ( ! preg_match( '/^[\w-]{6,20}$/', $f[0] ) || '' === $f[1] || ! strtotime( $f[2] ) ) {
			continue;
		}
		$video = array_filter( array(
			'@context'     => 'https://schema.org',
			'@type'        => 'VideoObject',
			'name'         => $f[1],
			'description'  => '' !== $f[4] ? $f[4] : $f[1],
			'thumbnailUrl' => array( 'https://i.ytimg.com/vi/' . $f[0] . '/hqdefault.jpg' ),
			'uploadDate'   => $f[2],
			'duration'     => preg_match( '/^PT[\dHMS]+$/', $f[3] ) ? $f[3] : '',
			'embedUrl'     => 'https://www.youtube-nocookie.com/embed/' . $f[0],
			'publisher'    => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ), 'url' => home_url( '/' ) ),
		) );
		echo '<script type="application/ld+json">' . wp_json_encode( $video, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	}
}, 7 );
