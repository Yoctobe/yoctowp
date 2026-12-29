<?php
/**
 * What each site shows around its pages: colours, logo, the contact line in the header, the band above the
 * footer and the footer itself. A site that is not listed gets the neutral defaults, and every value can be
 * changed with the `ywp_site` filter or in Appearance > Customise.
 */
defined( 'ABSPATH' ) || exit;

/** The settings of this site, for the language being shown. */
function ywp_site() {
	static $site = null;
	if ( null !== $site ) {
		return $site;
	}
	// A staging copy can say which site it stands for: define( 'YWP_HOST', 'promedhis.com' );
	$host = strtolower( defined( 'YWP_HOST' ) ? (string) YWP_HOST : (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	$fr   = 'fr' === ywp_lang();
	$site = array(
		'name'    => get_bloginfo( 'name' ),
		'accent'  => '#475569',
		'logo'    => '',
		'mono'    => true,
		'over'    => false,
		'legacy'  => false,
		'canvas'  => '#f5f5f5',
		'mail'    => array(),
		'cta'     => array(),
		'ask'     => array(),
		'footer'  => array(),
	);
	$yoctobe = array(
		'logo'    => '',
		'address' => '49 Jamaica Street, Liverpool, L1 0AH, United Kingdom',
		'social'  => array(
			'facebook' => 'https://fb.com/yoctobe',
			'x'        => 'https://x.com/yoctobe',
			'youtube'  => 'https://youtube.com/yoctobe',
			'linkedin' => 'https://linkedin.com/company/yoctobe',
		),
		'legal'   => '<b>YOCTOBE</b> Software as a Medical Device (SaMD) and Artificial Intelligence as a Medical Device (AIaMD) Development © 2015-' . gmdate( 'Y' ) . ' | Registered in England &amp; Wales. Company No: 16256967 | Made with ❤️ in Liverpool',
		'legal_url' => 'https://yoctobe.com/',
		'right'   => array( '49 Jamaica Street, Liverpool, England, L1 0AH', 'Commercial: +44 745 68 663 75', 'Technical: +44 773 73 403 49' ),
	);

	if ( false !== strpos( $host, 'promedhis.' ) ) {
		$m    = $fr ? '/fr/modules/' : '/modules-en/';
		$site = array_merge( $site, array(
			'accent' => '#42836a',
			'logo'   => '/wp-content/uploads/2026/12/promed-his-logo-color.svg',
			'logo_wh' => array( 200, 53 ),
			'over'   => true,
			'legacy' => true,
			'mail'   => array( 'contact@promedhis.com', $fr ? 'Disponibles 24h/24 et 7j/7' : 'We are online 24h/7' ),
			'cta'    => $fr ? array( 'Contact', '/fr/contact/' ) : array( 'Contact us', '/contact-us/' ),
			'ask'    => $fr
				? array( 'Des réponses à toutes vos questions', 'Notre équipe répond à toutes vos questions sur Promed HIS.', 'Nous contacter', '/fr/contact/' )
				: array( 'Get Answers to All Your Questions You Might Have', 'We will answer any questions you may have about our online sales.', 'Contact us', '/contact-us/' ),
			'footer' => array(
				'logo'     => '/wp-content/uploads/2024/07/Yoctobe-Logo-white-2.svg',
				'contacts' => array(
					array( $fr ? 'E-mail' : 'Email', 'contact@promedhis.com', 'mailto:contact@promedhis.com' ),
					array( 'Commercial', 'commercial@yoctobe.com', 'mailto:commercial@yoctobe.com' ),
					array( $fr ? 'Support technique' : 'Technical support', '+44 7737340349', 'https://wa.me/447737340349' ),
					array( 'Commercial', '+44 7456866375', 'https://wa.me/447456866375' ),
				),
				'cols'     => array(
					array( 'Solutions', $m, $fr ? array(
						array( 'Logiciel dossier patient (DPI)', $m . 'dossier-patient-informatise/' ),
						array( "Système d'information laboratoire", $m . 'logiciel-de-gestion-de-laboratoire/' ),
						array( 'Logiciel pharmacie', $m . 'pharmacie/' ),
						array( 'Imagerie RIS/PACS', $m . 'imagerie-medicale-ris-pacs/' ),
						array( 'Gestion des rendez-vous', $m . 'gestion-des-rendez-vous/' ),
						array( 'Télésanté', $m . 'telesante/' ),
						array( 'IA clinique RAUTOR', $m . 'rautor-ia-clinique/' ),
						array( 'ERP et gestion des stocks', $m . 'stock-erp/' ),
					) : array(
						array( 'Electronic Patient Record Software', $m . 'electronic-patient-record-software/' ),
						array( 'Laboratory Information System', $m . 'laboratory-information-system/' ),
						array( 'Pharmacy Management Software', $m . 'pharmacy/' ),
						array( 'Medical Imaging RIS/PACS', $m . 'ris-pacs-medical-imaging/' ),
						array( 'Appointment Management', $m . 'appointment-management/' ),
						array( 'Telehealth', $m . 'telehealth/' ),
						array( 'Clinical AI Healthcare', $m . 'rautor-clinical-ai/' ),
						array( 'Integrated ERP and Inventory Management', $m . 'stock-erp/' ),
					) ),
					array( 'Resources', '', array(
						array( $fr ? 'Conformité, sécurité et confidentialité' : 'Compliance, Security and Data Privacy', '/privacy-policy/' ),
						array( $fr ? 'Reprise après sinistre' : 'Disaster Recovery Services', $fr ? '/fr/a-propos/' : '/about/' ),
						array( 'Documentation', $fr ? '/fr/docs/' : '/docs/' ),
						array( $fr ? 'À propos' : 'About us', $fr ? '/fr/a-propos/' : '/about/' ),
						array( $fr ? 'Articles' : 'Blog', $fr ? '/fr/articles-fr/' : '/articles/' ),
					) ),
					array( 'Legal', '', array(
						array( $fr ? "Conditions générales d'utilisation" : 'Terms of Service', $fr ? '/fr/conditions-generales-dutilisation/' : '/terms-of-service/' ),
						array( $fr ? 'Politique de confidentialité' : 'Privacy Policy', '/privacy-policy/' ),
						array( $fr ? 'Politique de cookies' : 'Cookie Policy', '/cookie-policy/' ),
						array( $fr ? 'Politique de remboursement' : 'Refund Policy', $fr ? '/fr/politique-de-remboursement/' : '/refund-policy/' ),
					) ),
				),
			) + $yoctobe,
		) );
	} elseif ( false !== strpos( $host, 'prolablis.' ) ) {
		$site['accent'] = '#42836a';
		$site['legacy'] = true;
		$site['footer'] = $yoctobe;
	} elseif ( false !== strpos( $host, 'yoctobe.' ) ) {
		$site['legacy'] = true;
		$site['footer'] = $yoctobe;
	}

	$accent = sanitize_hex_color( (string) get_theme_mod( 'ywp_accent', '' ) );
	if ( $accent ) {
		$site['accent'] = $accent;
	}
	$site = (array) apply_filters( 'ywp_site', $site, $host, ywp_lang() );
	return $site;
}

/** A site address written as a path becomes a full address of this site. */
function ywp_url( $path ) {
	return preg_match( '#^(?:[a-z][a-z0-9+.-]*:|//|\#)#i', (string) $path ) ? $path : home_url( $path );
}

/** Colours of this site, printed after the stylesheet. */
function ywp_preset_css() {
	$s   = ywp_site();
	$css = '';
	if ( $s['accent'] && '#42836a' !== strtolower( $s['accent'] ) ) {
		$css .= ':root{--yw-ac:' . $s['accent'] . '}';
	}
	if ( $s['canvas'] && '#f5f5f5' !== strtolower( $s['canvas'] ) && sanitize_hex_color( $s['canvas'] ) ) {
		$css .= 'html:not([data-theme=dark]){--yw-cv:' . $s['canvas'] . '}';
	}
	return $css;
}

add_action( 'customize_register', function ( $c ) {
	$c->add_section( 'ywp', array( 'title' => 'Yoctowp', 'priority' => 30 ) );
	$c->add_setting( 'ywp_accent', array( 'default' => '', 'sanitize_callback' => 'sanitize_hex_color' ) );
	$c->add_control( new WP_Customize_Color_Control( $c, 'ywp_accent', array( 'label' => 'Accent colour', 'description' => 'Leave empty to use the colour of this site.', 'section' => 'ywp' ) ) );
	foreach ( array(
		'ywp_modes'  => 'Show the light and dark switch',
		'ywp_ask'    => 'Show the contact band above the footer',
		'ywp_diet'   => 'Leave out the files of shop, slider and page-builder plugins on pages that do not use them',
		'ywp_harden' => 'Security headers and hardening',
	) as $key => $label ) {
		$c->add_setting( $key, array( 'default' => 1, 'sanitize_callback' => 'absint' ) );
		$c->add_control( $key, array( 'type' => 'checkbox', 'label' => $label, 'section' => 'ywp' ) );
	}
} );
