<?php
/**
 * Languages: the theme's own strings in English and French, the Polylang switcher, and the menus of each
 * language. Everything falls back to plain WordPress when Polylang is not active.
 */
defined( 'ABSPATH' ) || exit;

/** Language code being shown, such as "en" or "fr". */
function ywp_lang() {
	$l = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : '';
	return $l ? $l : substr( (string) determine_locale(), 0, 2 );
}

/** Home page of the language being shown. */
function ywp_home() {
	return function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
}

/** A string of the theme, in the language being shown. */
function ywp_t( $s ) {
	static $fr = array(
		'Skip to content'       => 'Aller au contenu',
		'Main menu'             => 'Menu principal',
		'Menu'                  => 'Menu',
		'Close'                 => 'Fermer',
		'Light or dark mode'    => 'Mode clair ou sombre',
		'Language'              => 'Langue',
		'Home'                  => 'Accueil',
		'Articles'              => 'Articles',
		'By %s'                 => 'Par %s',
		'Updated %s'            => 'Mis à jour le %s',
		'%d min read'           => '%d min de lecture',
		'Previous'              => 'Précédent',
		'Next'                  => 'Suivant',
		'Featured'              => 'À la une',
		'Keep reading'          => 'À lire aussi',
		'Read the article'      => "Lire l'article",
		'Search'                => 'Rechercher',
		'Search the site'       => 'Rechercher sur le site',
		'Search results for %s' => 'Résultats pour %s',
		'Nothing found'         => 'Aucun résultat',
		'Try other words, or go back to the home page.' => "Essayez d'autres mots, ou revenez à l'accueil.",
		'Page not found'        => 'Page introuvable',
		'This page does not exist, or it has moved.' => "Cette page n'existe pas, ou elle a été déplacée.",
		'Back to the home page' => "Retour à l'accueil",
		'Back to top'           => 'Haut de page',
		'Comments'              => 'Commentaires',
		'Leave a comment'       => 'Laisser un commentaire',
		'Solutions'             => 'Solutions',
		'Resources'             => 'Ressources',
		'Legal'                 => 'Mentions légales',
		'Follow us'             => 'Nous suivre',
		'Page %d'               => 'Page %d',
	);
	$out = 'fr' === ywp_lang() && isset( $fr[ $s ] ) ? $fr[ $s ] : $s;
	return apply_filters( 'ywp_text', $out, $s );
}

/** The other languages of this page, as "English | Français". Empty on a one-language site. */
function ywp_switcher() {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return '';
	}
	$all = pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0 ) );
	if ( ! is_array( $all ) || count( $all ) < 2 ) {
		return '';
	}
	$out = array();
	foreach ( $all as $l ) {
		$tag   = str_replace( '_', '-', $l['locale'] );
		$out[] = '<a href="' . esc_url( $l['url'] ) . '" hreflang="' . esc_attr( $tag ) . '" lang="' . esc_attr( $tag ) . '"' . ( $l['current_lang'] ? ' aria-current="true"' : '' ) . '>' . esc_html( $l['name'] ) . '</a>';
	}
	return '<span class="yw-lang" role="group" aria-label="' . esc_attr( ywp_t( 'Language' ) ) . '">' . implode( '<span aria-hidden="true">|</span>', $out ) . '</span>';
}

/**
 * Polylang keeps menus per theme and per language, so a new theme starts without any. Once, bring over the
 * menus of the theme used before this one: same place names first, then places that mean the same.
 */
add_action( 'wp_loaded', function () {
	$me = get_stylesheet();
	if ( 0 !== strpos( $me, 'yoctowp' ) || get_option( 'ywp_menus_' . $me ) ) {
		return;
	}
	$map = array(
		'main-menu' => '/^(main-menu|primary|main|header|menu-1|navigation)/',
		'footer-1'  => '/^(footer-1|footer|footer-menu)$/',
	);
	// Plain WordPress: the places of the theme that was last in use.
	$mine = (array) get_option( 'theme_mods_' . $me, array() );
	$have = isset( $mine['nav_menu_locations'] ) ? (array) $mine['nav_menu_locations'] : array();
	$prev = '';
	$last = -1;
	foreach ( wp_get_themes() as $slug => $theme ) {
		$mods = get_option( 'theme_mods_' . $slug );
		if ( $slug === $me || empty( $mods['nav_menu_locations'] ) ) {
			continue;
		}
		$time = isset( $mods['sidebars_widgets']['time'] ) ? (int) $mods['sidebars_widgets']['time'] : 0;
		if ( $time > $last || get_option( 'template' ) === $slug ) {
			$last = get_option( 'template' ) === $slug ? PHP_INT_MAX : $time;
			$prev = $slug;
		}
	}
	$old = $prev ? (array) get_option( 'theme_mods_' . $prev )['nav_menu_locations'] : array();
	foreach ( $map as $loc => $like ) {
		foreach ( $old as $name => $id ) {
			if ( empty( $have[ $loc ] ) && $id && preg_match( $like, $name ) && wp_get_nav_menu_object( $id ) ) {
				$have[ $loc ] = (int) $id;
			}
		}
	}
	// Polylang: the same, for each language.
	if ( function_exists( 'PLL' ) && PLL() && $prev ) {
		$saved = (array) get_option( 'polylang' );
		$menus = isset( $saved['nav_menus'] ) && is_array( $saved['nav_menus'] ) ? $saved['nav_menus'] : array();
		$own   = isset( $menus[ $me ] ) ? (array) $menus[ $me ] : array();
		foreach ( $map as $loc => $like ) {
			foreach ( isset( $menus[ $prev ] ) ? (array) $menus[ $prev ] : array() as $name => $langs ) {
				if ( preg_match( $like, $name ) && is_array( $langs ) ) {
					foreach ( array_filter( $langs ) as $lang => $id ) {
						if ( empty( $own[ $loc ][ $lang ] ) && wp_get_nav_menu_object( $id ) ) {
							$own[ $loc ][ $lang ] = (int) $id;
						}
					}
				}
			}
		}
		if ( $own ) {
			$menus[ $me ] = $own;
			if ( is_object( PLL()->options ) && method_exists( PLL()->options, 'save' ) ) {
				PLL()->options['nav_menus'] = $menus;
				PLL()->options->save();
			} else {
				$saved['nav_menus'] = $menus;
				update_option( 'polylang', $saved );
			}
			$def = function_exists( 'pll_default_language' ) ? pll_default_language() : '';
			foreach ( $own as $loc => $langs ) {
				if ( empty( $have[ $loc ] ) ) {
					$have[ $loc ] = isset( $langs[ $def ] ) ? $langs[ $def ] : reset( $langs );
				}
			}
		}
	}
	update_option( 'ywp_menus_' . $me, $prev ? $prev : '-' );
	if ( $have ) {
		$mine['nav_menu_locations'] = $have;
		update_option( 'theme_mods_' . $me, $mine );
	}
} );

/** The menu of a place for the language being shown, even before Polylang has been told about this theme. */
function ywp_menu_id( $loc ) {
	// A menu named in the settings of the site comes first: another theme may have left its own choice for this place.
	$site = ywp_site();
	$own  = 'main-menu' !== $loc || empty( $site['menu'] ) ? false : wp_get_nav_menu_object( $site['menu'] );
	if ( $own ) {
		return (int) $own->term_id;
	}
	$locs = get_nav_menu_locations();
	if ( ! empty( $locs[ $loc ] ) && wp_get_nav_menu_object( $locs[ $loc ] ) ) {
		return (int) $locs[ $loc ];
	}
	if ( 'main-menu' !== $loc ) {
		return 0;
	}
	$lang = ywp_lang();
	$best = 0;
	foreach ( wp_get_nav_menus() as $m ) {
		if ( ! $m->count || false === stripos( $m->slug, 'main' ) ) {
			continue;
		}
		if ( preg_match( '/(^|-)' . preg_quote( $lang, '/' ) . '($|-)/i', $m->slug ) ) {
			return (int) $m->term_id;
		}
		$best = $best ? $best : (int) $m->term_id;
	}
	return $best;
}
