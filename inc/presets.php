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
		'badges'  => array(),
		'drop'    => array(),
		'look'    => '',
		'footer'  => array(),
		'shop'    => array(),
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
			'drop'   => array( 'woodmart' ),
			'look'   => 'next',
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
		$f    = '/fonctionnalites/';
		$site = array_merge( $site, array(
			'accent'  => '#42836a',
			'logo'    => '/wp-content/uploads/2026/12/prolab-lis-logo-color.svg',
			'logo_wh' => array( 220, 52 ),
			'col'     => 887,
			'post_font'   => 15.4,
			'head_weight' => 600,
			'over'    => true,
			'legacy'  => true,
			'drop'    => array( 'woodmart' ),
			'look'    => 'next',
			'mail'    => array( 'contact@prolablis.com', $fr ? 'Disponibles 24h/24 et 7j/7' : 'We are online 24h/7' ),
			'cta'     => array( 'Contact', '/contact-us/' ),
			'ask'     => $fr
				? array( 'Parlons de votre laboratoire', 'Demandez une démonstration ou contactez-nous pour un devis, une intégration automate ou un déploiement multi-sites.', 'Nous contacter', '/contact-us/', array( array( 'Démo Desktop', '/demonstration/#demo-desktop' ), array( 'Démo Cloud', '/demonstration/#demo-cloud' ) ), 'Prolab LIS' )
				: array( 'Let us talk about your laboratory', 'Ask for a demonstration, or contact us for a quote, an analyser integration or a multi-site roll-out.', 'Contact us', '/contact-us/', array( array( 'Desktop demo', '/demonstration/#demo-desktop' ), array( 'Cloud demo', '/demonstration/#demo-cloud' ) ), 'Prolab LIS' ),
			'footer'  => array(
				'logo'     => '/wp-content/uploads/2024/07/Yoctobe-Logo-white-2.svg',
				'tagline'  => $fr ? 'Prolab LIS, produit édité par Yoctobe Ltd' : 'Prolab LIS, a product of Yoctobe Ltd',
				'contacts' => array(
					array( $fr ? 'E-mail' : 'Email', 'contact@prolablis.com', 'mailto:contact@prolablis.com' ),
					array( 'Commercial', 'commercial@yoctobe.com', 'mailto:commercial@yoctobe.com' ),
					array( $fr ? 'Support technique' : 'Technical support', '+44 7737340349', 'https://wa.me/447737340349' ),
					array( 'Commercial', '+44 7456866375', 'https://wa.me/447456866375' ),
				),
				'cols'     => array(
					array( $fr ? 'Fonctionnalités' : 'Features', $f, array(
						array( $fr ? "Vue d'ensemble du SIL" : 'LIS overview', $f ),
						array( $fr ? 'Dossier patient' : 'Patient record', $f . 'patients-laboratoire/' ),
						array( $fr ? 'Prélèvements et tubes' : 'Samples and tubes', $f . 'prelevements-echantillons/' ),
						array( $fr ? 'Interfaçage automates' : 'Analyser interfacing', $f . 'interfacage-automates/' ),
						array( $fr ? 'Validation biologique' : 'Result validation', $f . 'validation-resultats/' ),
						array( $fr ? 'Gestion des stocks' : 'Stock management', $f . 'gestion-stocks-laboratoire/' ),
						array( $fr ? 'Portail patient et médecin' : 'Patient and doctor portal', $f . 'portail-patient-medecin/' ),
						array( $fr ? 'Guide logiciel LIMS' : 'LIMS software guide', '/logiciel-gestion-laboratoire-analyses/' ),
					) ),
					array( $fr ? 'Ressources' : 'Resources', '', array(
						array( $fr ? 'Démo Prolab LIS' : 'Prolab LIS demo', '/demonstration/' ),
						array( 'Articles', '/articles/' ),
						array( $fr ? 'À propos de Yoctobe' : 'About Yoctobe', '/a-propos/' ),
						array( 'Contact', '/contact-us/' ),
						array( $fr ? 'Conformité et audit' : 'Compliance and audit', $f . 'conformite-audit-laboratoire/' ),
						array( $fr ? 'Sécurité des données' : 'Data security', $f . 'securite-acces-laboratoire/' ),
					) ),
					array( $fr ? 'Mentions légales' : 'Legal', '', array(
						array( $fr ? 'Conditions générales' : 'Terms of Service', '/terms-of-service/' ),
						array( $fr ? 'Politique de confidentialité' : 'Privacy Policy', '/privacy-policy/' ),
						array( $fr ? 'Politique des cookies' : 'Cookie Policy', 'https://yoctobe.com/cookie-policy/' ),
						array( $fr ? 'Politique de remboursement' : 'Refund Policy', '/politique-de-remboursement/' ),
					) ),
				),
			) + $yoctobe,
		) );
	} elseif ( false !== strpos( $host, 'yoctobe.' ) ) {
		$u    = '/wp-content/uploads/';
		$site = array_merge( $site, array(
			'logo'    => $u . '2026/12/yoctobe-wordmark-black-v2.svg',
			'logo_wh' => array( 160, 20 ),
			'over'    => true,
			'legacy'  => true,
			'drop'    => array( 'woodmart' ),
			'look'    => 'next',
			'mail'    => array( 'contact@yoctobe.com', $fr ? 'Disponibles 24h/24 et 7j/7' : 'We are online 24/7' ),
			'cta'     => $fr ? array( 'Contact', '/fr/contactez-nous/' ) : array( 'Contact us', '/contact-us/' ),
			'ask'     => $fr
				? array( 'Parlons de votre projet', 'Logiciels de santé sur mesure, développement SaMD et intégration de données : demandez à être rappelé ou découvrez nos solutions.', 'Nous contacter', '/fr/contactez-nous/', array( array( 'Solutions', '/fr/solutions-fr/' ) ), 'Yoctobe' )
				: array( "Let's Talk About Your Project", 'Custom healthcare software, SaMD development and data integration — request a callback or explore our solutions.', 'Contact us', '/contact-us/', array( array( 'Solutions', '/solutions/' ) ), 'Yoctobe' ),
			'badges'  => array(
				array( $u . '2025/03/UKCA.png', 'UKCA', '' ),
				array( $u . '2025/03/ISO-27001-1.png', 'ISO 27001', '' ),
				array( $u . '2025/03/IEC-62304.png', 'IEC 62304', '' ),
				array( $u . '2025/03/GDPR-1.png', 'GDPR', '' ),
				array( $u . '2025/08/aws_logo-removebg-preview-150x150.png', 'AWS Partner', '/automation/why-nhs-trusts-choose-yoctobe-for-samd-development/' ),
				array( $u . '2025/03/logo-dtac-ready-150x150.webp', 'DTAC Ready', '' ),
				array( $u . '2025/03/ISOpng-150x150.png', 'ISO', '' ),
				array( $u . '2025/03/System_Design__1_-removebg-preview-150x150.png', 'NHS Digital Standards', '' ),
			),
			'footer'  => array(
				'logo'     => $u . '2026/12/yoctobe-wordmark-white-v2.svg',
				'contacts' => array(
					array( $fr ? 'Téléphone' : 'Phone', $fr ? '+44 151 453 9994' : '0151 453 9994', 'tel:+441514539994' ),
					array( $fr ? 'E-mail' : 'Email', 'contact@yoctobe.com', 'mailto:contact@yoctobe.com' ),
					array( 'Commercial', 'commercial@yoctobe.com', 'mailto:commercial@yoctobe.com' ),
					array( $fr ? 'Support technique' : 'Technical support', '+44 7737340349', 'https://wa.me/447737340349' ),
					array( 'Commercial', '+44 7456866375', 'https://wa.me/447456866375' ),
				),
				'cols'     => array(
					array( 'Solutions', $fr ? '/fr/solutions-fr/' : '/solutions/', array(
						array( 'Custom Software Development Services', 'https://blackflow.co.uk/' ),
						array( 'Healthcare Data Integration', '/solutions/healthcare-data-integration/' ),
						array( 'Custom Healthcare Software Development', '/compliant-custom-healthcare-software-development/' ),
						array( 'Medical ERP Software', '/solutions/medical-erp/' ),
						array( 'SaMD Risk-Based Classification Tool', '/samd-risk-based-classification-tool/' ),
					) ),
					array( 'Resources', '', array(
						array( 'Compliance, Security and Data Privacy', '/compliance-security-and-data-privacy/' ),
						array( 'Disaster Recovery Services', '/disaster-recovery-services/' ),
						array( 'Documentation', $fr ? '/fr/documentation-fr/' : '/docs/' ),
						array( $fr ? 'À propos' : 'About us', $fr ? '/fr/a-propos/' : '/about-us/' ),
						array( 'Blog', '/articles/' ),
					) ),
					array( 'Legal', '', array(
						array( 'Terms of Service', '/terms-of-service/' ),
						array( 'Privacy Policy', '/privacy-policy/' ),
						array( 'Cookie Policy', '/cookie-policy/' ),
						array( 'Refund Policy', '/refund-policy/' ),
					) ),
				),
			) + $yoctobe,
		) );
	} elseif ( false !== strpos( $host, 'mintgear.' ) ) {
		$cat  = '/product-category/';
		$hdmi = $cat . 'electronics/gaming/4k-8k-hdmi-cables-ultra-high-speed-2-1-gaming-apple-tv/';
		$site = array_merge( $site, array(
			'accent'  => '#314443',
			'logo'    => '/wp-content/uploads/2025/08/Screenshot_2025-08-26_at_23.48.49-removebg-preview-400x60.png',
			'logo_wh' => array( 170, 26 ),
			'mono'    => false,
			'menu'    => 'menu-marketplace-2',
			'shop'    => array(
				'hi'       => '#fecb08',
				'hi_ink'   => '#1f2b2a',
				'phone'    => array( 'Call us', '0151 453 9994', 'tel:+441514539994' ),
				'contact'  => array( 'Contact us', '/contact-us/' ),
				'returns'  => array( 30, '/returns/' ),
				'delivery' => array( 3, 5, 'GB', 'GBP' ),
				'promise'  => array(
					array( 'van', 'Free UK delivery', 'Royal Mail, 3 to 5 working days. Posted from UK stock, no minimum spend.', '' ),
					array( 'back', '30-day returns', 'You pay the return postage, unless the item is faulty.', array( 'How returns work', '/returns/' ) ),
					array( 'lock', 'Secure payment', 'Card, Apple Pay or Google Pay, through Stripe.', '' ),
				),
				'pay'      => 'Visa, Mastercard, American Express, Apple Pay and Google Pay, through Stripe',
				// For search engines: the title and the description of pages that have none of their own.
				'about'    => array(
					'/shop/'                               => array( 'HDMI Cables, Phone Cases and Gadgets, UK Stock | MintGear', 'HDMI cables, phone cases, screen protectors, earbuds, smart watches and laptop sleeves in UK stock. Free UK delivery and 30-day returns.' ),
					$hdmi                                  => array( 'HDMI Cables and Extension Leads, 4K and 8K | MintGear', 'HDMI cables and extension leads from 1 m to 3 m for PS5, Xbox, Switch 2, Apple TV 4K and monitors. UK stock, free UK delivery, 30-day returns.' ),
					$cat . 'accessories/'                  => array( 'iPhone 16 Pro Cases, Screen Protectors, Earbuds | MintGear', 'Cases and tempered glass for iPhone 16 Pro and Pro Max, plus a car mount and earbuds. UK stock, free UK delivery, 30-day returns.' ),
					$cat . 'electronics/smart-watches/'    => array( 'Smart Watches in UK Stock, Free Delivery | MintGear', 'Smart watches in UK stock, with free UK delivery and 30-day returns. See the screen size, functions and price before you order.' ),
					$cat . 'electronics/computer/laptops/' => array( 'Laptop Sleeves up to 14 Inch, Free Delivery | MintGear', 'Laptop sleeves in UK stock for screens up to 14 inches, with free UK delivery and 30-day returns.' ),
					'/blog/'                               => array( 'HDMI, Console and Smart Watch Buying Guides | MintGear', 'Plain guides to HDMI cables, consoles, Apple TV 4K and smart watches: what each one needs, and what you can leave on the shelf.' ),
					'/about-us/'                           => array( '', 'MintGear is a small online electronics shop in Liverpool, a brand of Yoctobe Ltd. UK stock, one price with delivery included, 30-day returns.' ),
					'/contact-us/'                         => array( '', 'Ask MintGear about a product, an order or a return: call 0151 453 9994, write to contact@mintgear.co.uk or use the form.' ),
					'/faqs/'                               => array( '', 'How long delivery takes, what it costs, how to pay and how to send something back. Free UK delivery by Royal Mail, 30-day returns.' ),
					'/returns/'                            => array( '', 'You have 30 days to return an item to MintGear. How to ask for a return, who pays the postage, and when your money comes back.' ),
					'/track-you-order/'                    => array( '', 'Check the status of your MintGear order with your order number and the email address you used at checkout.' ),
				),
			),
			'footer'  => array(
				'about'  => 'Everyday electronics at a fair price, posted free from UK stock.',
				'mail'   => 'contact@mintgear.co.uk',
				'social' => array( 'youtube' => 'https://www.youtube.com/@mintgearuk', 'tiktok' => 'https://www.tiktok.com/@mintgearuk' ),
				'cols'   => array(
					array( 'Shop', '/shop/', array(
						array( 'HDMI cables', $hdmi ),
						array( 'Phone accessories', $cat . 'accessories/' ),
						array( 'Smart watches', $cat . 'electronics/smart-watches/' ),
						array( 'Laptop sleeves', $cat . 'electronics/computer/laptops/' ),
						array( 'All products', '/shop/' ),
					) ),
					array( 'Help', '', array(
						array( 'Track your order', '/track-you-order/' ),
						array( 'Delivery and payment questions', '/faqs/' ),
						array( 'Returns and refunds', '/returns/' ),
						array( 'Contact us', '/contact-us/' ),
					) ),
					array( 'MintGear', '', array(
						array( 'About us', '/about-us/' ),
						array( 'Guides', '/blog/' ),
						array( 'Terms of service', '/terms-of-service/' ),
						array( 'Privacy policy', '/privacy-policy/' ),
					) ),
				),
				'legal'  => '© ' . gmdate( 'Y' ) . ' MintGear, a brand of Yoctobe Ltd. Registered in England and Wales, company number 16256967. Registered office: 49 Jamaica Street, Liverpool, L1 0AH.',
			),
		) );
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
	if ( ! empty( $s['post_font'] ) ) {
		$css .= ':root{--yw-pfs:' . (float) $s['post_font'] . 'px}';
	}
	if ( ! empty( $s['head_weight'] ) ) {
		$css .= ':root{--yw-hw:' . (int) $s['head_weight'] . '}';
	}
	if ( ! empty( $s['col'] ) ) {
		$css .= ':root{--yw-colw:' . (int) $s['col'] . 'px}';
	}
	if ( isset( $s['logo_wh'] ) && 200 !== (int) $s['logo_wh'][0] ) {
		$css .= '@media (min-width:1101px){.yw-brand img{width:' . (int) $s['logo_wh'][0] . 'px}}';
	}
	if ( ! empty( $s['shop']['hi'] ) ) {
		$css .= ':root{--ys-hi:' . $s['shop']['hi'] . ';--ys-hi-ink:' . $s['shop']['hi_ink'] . '}';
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
