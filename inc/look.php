<?php
/**
 * A second look for the theme, kept apart from the main stylesheet. A site shows it when its settings say so or when
 * it is chosen in Appearance > Customise. ?look=next and ?look=std show either one for a single visit (never
 * cached, never indexed).
 */
defined( 'ABSPATH' ) || exit;

/** The look being shown: '' for the standard one, 'next' for the new one. */
function ywp_look() {
	static $look = null;
	if ( null === $look ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a display switch, nothing is saved.
		$asked = isset( $_GET['look'] ) ? sanitize_key( wp_unslash( $_GET['look'] ) ) : '';
		if ( 'next' === $asked || 'std' === $asked ) {
			$look = 'next' === $asked ? 'next' : '';
		} else {
			// The choice made in Appearance > Customise, else the look this site is set up with.
			$mod  = sanitize_key( (string) get_theme_mod( 'ywp_look', '' ) );
			$site = ywp_site();
			$look = '' !== $mod ? ( 'next' === $mod ? 'next' : '' ) : ( isset( $site['look'] ) && 'next' === $site['look'] ? 'next' : '' );
		}
	}
	return $look;
}

/** True when this request asked for a look by its address. */
function ywp_look_asked() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	return isset( $_GET['look'] );
}

add_action( 'send_headers', function () {
	if ( ! ywp_look_asked() ) {
		return;
	}
	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow', true );
	do_action( 'litespeed_control_set_nocache', 'yoctowp look preview' );
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
} );

add_filter( 'body_class', function ( $c ) {
	if ( 'next' === ywp_look() ) {
		$c[] = 'yw-next';
	}
	return $c;
} );

add_action( 'wp_head', function () {
	if ( 'next' !== ywp_look() ) {
		return;
	}
	$css = (string) file_get_contents( get_template_directory() . '/assets/next.css' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$css = preg_replace( array( '#/\*.*?\*/#s', '/\s*([{};:,>])\s*/', '/\s+/' ), array( '', '$1', ' ' ), $css );
	echo '<style id="ywp-next">' . $css . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
	if ( ywp_look_asked() ) {
		echo '<meta name="robots" content="noindex,nofollow">' . "\n";
	}
}, 9 );

/* A preview keeps its look from page to page. */
add_action( 'wp_footer', function () {
	if ( ! ywp_look_asked() || 'next' !== ywp_look() ) {
		return;
	}
	echo "<script>document.addEventListener('click',function(e){var a=e.target.closest&&e.target.closest('a[href]');if(!a||a.target==='_blank')return;try{var u=new URL(a.href);if(u.origin===location.origin&&!u.searchParams.has('look')&&!/\\/wp-(admin|login)/.test(u.pathname)){u.searchParams.set('look','next');a.href=u.href}}catch(x){}},true)</script>\n";
}, 99 );

add_action( 'customize_register', function ( $c ) {
	$c->add_setting( 'ywp_look', array( 'default' => '', 'sanitize_callback' => 'sanitize_key' ) );
	$c->add_control( 'ywp_look', array( 'label' => 'Look', 'section' => 'ywp', 'type' => 'select', 'choices' => array( '' => 'As set for this site', 'std' => 'Standard', 'next' => 'Next' ) ) );
}, 20 );
