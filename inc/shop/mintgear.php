<?php
/**
 * Settings of mintgear.co.uk: colours, logo, phone, promises, titles for search engines, footer.
 */
defined( 'ABSPATH' ) || exit;

$cat  = '/product-category/';
$hdmi = $cat . 'electronics/gaming/4k-8k-hdmi-cables-ultra-high-speed-2-1-gaming-apple-tv/';
return array(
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
);
