<?php
/**
 * Customer emails. WooCommerce's own templates, restyled and reworded through its hooks: no template is copied,
 * so WooCommerce updates keep working.
 */
defined( 'ABSPATH' ) || exit;

/** Colours and contacts of the shop. */
function ywp_mail_shop() {
	$site = ywp_site();
	$shop = ywp_shop();
	return array(
		'ink'   => empty( $site['accent'] ) ? '#314443' : $site['accent'],
		'hi'    => empty( $shop['hi'] ) ? '#fecb08' : $shop['hi'],
		'phone' => isset( $shop['phone'] ) ? $shop['phone'] : array(),
	);
}

/** True for the emails a customer reads. */
function ywp_mail_for_customer( $email ) {
	return $email instanceof WC_Email && 0 === strpos( (string) $email->id, 'customer_' );
}

add_filter( 'woocommerce_email_styles', function ( $css ) {
	$c = ywp_mail_shop();
	return $css . "
body, #outer_wrapper { background-color: #eef2f1; }
#wrapper { padding: 24px 12px; }
#template_header_image { background-color: {$c['ink']}; border-radius: 12px 12px 0 0; padding: 22px 32px; text-align: left; }
#template_header_image p { margin: 0; }
#template_header_image img { margin: 0; }
#template_container { background-color: #ffffff; border: 1px solid #dfe6e5; border-top: 0; border-radius: 0 0 12px 12px; }
#header_wrapper { padding: 28px 32px 0; }
#body_content_inner_cell { padding: 16px 32px 32px; }
.email-order-detail-heading { font-size: 17px; }
#template_footer #credit { padding: 20px 12px; text-align: center; }
#template_footer #credit p { margin: 0 0 6px; line-height: 1.6; }
.ys-mail-box { background-color: #f1f6f5; border-radius: 10px; margin: 0 0 24px; }
#body_content table td.ys-mail-cell { padding: 16px 18px; }
.ys-mail-box p { margin: 0 0 12px; }
.ys-mail-box p.ys-mail-last { margin: 0; }
.ys-mail-button { display: inline-block; background-color: {$c['hi']}; color: #1f2b2a; font-weight: bold; text-decoration: none; padding: 12px 22px; border-radius: 999px; }
.ys-mail-review { margin: 0 0 24px; }
@media screen and (max-width: 600px) {
	#template_header_image { padding: 18px 20px; }
	#header_wrapper { padding: 22px 20px 0 !important; }
	#body_content_inner_cell { padding: 14px 20px 24px !important; }
}
";
}, 50 );

/** WooCommerce's sentences, in the shop's words. Only while a customer's email is being written. */
function ywp_mail_words( $text, $original, $domain ) {
	if ( 'woocommerce' !== $domain ) {
		return $text;
	}
	static $words = null;
	if ( null === $words ) {
		$back  = 'We have refunded your order. The money goes back to the card or wallet you paid with, usually within 5 to 10 working days.';
		$part  = 'We have refunded part of your order. The money goes back to the card or wallet you paid with, usually within 5 to 10 working days.';
		$words = array(
			'Just to let you know &mdash; we’ve received your order, and it is now being processed.' => 'Your payment has arrived and we are getting your parcel ready.',
			'We have finished processing your order.'                    => 'We have posted your order.',
			'Here’s a reminder of what you’ve ordered:'                  => '',
			'Your order from %s has been refunded.'                      => $back,
			'Your order on %s has been refunded. There are more details below for your reference:' => $back,
			'Your order from %s has been partially refunded.'            => $part,
			'Your order on %s has been partially refunded. There are more details below for your reference:' => $part,
			'Unfortunately, we couldn\'t complete your order due to an issue with your payment method.' => 'Your payment did not go through, so the order is not placed yet.',
			'If you\'d like to continue with your purchase, please return to %s and try a different method of payment.' => 'You can try again, with the same card or another one.',
			'Your order details are as follows:'                         => '',
			'The following note has been added to your order:'           => 'A message from us about your order:',
			'As a reminder, here are your order details:'                => '',
			'We’ve received your order and it’s currently on hold until we can confirm your payment has been processed.' => '',
			'Thanks for your order. It’s on-hold until we confirm that payment has been received.' => '',
			'We’re getting in touch to let you know that your order #%1$s has been cancelled.' => 'Your order #%1$s has been cancelled.',
			'We’re sorry to let you know that your order #%1$s has been cancelled.' => 'Your order #%1$s has been cancelled.',
		);
	}
	return isset( $words[ $original ] ) ? $words[ $original ] : $text;
}
add_action( 'woocommerce_email_header', function ( $heading, $email = null ) {
	$GLOBALS['ywp_mail'] = $email;
	if ( ywp_mail_for_customer( $email ) ) {
		add_filter( 'gettext', 'ywp_mail_words', 10, 3 );
	}
}, 1, 2 );
add_action( 'woocommerce_email_footer', function () {
	remove_filter( 'gettext', 'ywp_mail_words', 10 );
}, 1 );
add_action( 'woocommerce_email_footer', function () {
	$GLOBALS['ywp_mail'] = null;
}, 99 );

/** What happens next, and one button. */
add_action( 'woocommerce_email_before_order_table', function ( $order, $to_admin, $plain, $email = null ) {
	if ( $to_admin || ! ywp_mail_for_customer( $email ) ) {
		return;
	}
	$track = home_url( '/track-you-order/' );
	$num   = $order->get_order_number();
	$lines = array();
	$label = 'Check your order';
	$link  = $track;
	$after = 'Use order number ' . $num . ' and this email address.';
	switch ( $email->id ) {
		case 'customer_processing_order':
			$lines = array( 'We email you again when we post it.', 'Delivery is free by Royal Mail, usually 3 to 5 working days.' );
			break;
		case 'customer_completed_order':
			$lines = array( 'It is coming by Royal Mail standard delivery, usually within 3 to 5 working days. This service has no tracking number.', 'If it is late, or anything is wrong when it arrives, reply to this email.' );
			break;
		case 'customer_on_hold_order':
			$lines = array( 'We are waiting for your payment to be confirmed. We post nothing until then, and you do not need to order again.' );
			break;
		case 'customer_failed_order':
			$lines = array( 'What you chose is listed below.' );
			$label = 'Try the payment again';
			$link  = $order->get_checkout_payment_url();
			$after = '';
			break;
		default:
			return;
	}
	if ( $plain ) {
		echo "\n" . esc_html( implode( ' ', $lines ) ) . "\n" . esc_html( $label ) . ': ' . esc_url_raw( $link ) . "\n\n";
		return;
	}
	echo '<table class="ys-mail-box" width="100%" cellpadding="0" cellspacing="0" role="presentation"><tr><td class="ys-mail-cell">';
	foreach ( $lines as $l ) {
		echo '<p>' . esc_html( $l ) . '</p>';
	}
	echo '<p' . ( $after ? '' : ' class="ys-mail-last"' ) . '><a class="ys-mail-button" href="' . esc_url( $link ) . '">' . esc_html( $label ) . '</a></p>';
	echo $after ? '<p class="ys-mail-last">' . esc_html( $after ) . '</p>' : '';
	echo '</td></tr></table>';
}, 5, 4 );

/** After the parcel has gone: where to leave a review. */
add_action( 'woocommerce_email_after_order_table', function ( $order, $to_admin, $plain, $email = null ) {
	if ( $to_admin || ! $email instanceof WC_Email || 'customer_completed_order' !== $email->id ) {
		return;
	}
	$links = array();
	foreach ( $order->get_items() as $item ) {
		$p = $item->get_product();
		if ( $p && $p->is_visible() && comments_open( $p->get_parent_id() ? $p->get_parent_id() : $p->get_id() ) ) {
			$url                   = $p->get_permalink() . '#reviews';
			$links[ $p->get_id() ] = $plain ? $p->get_name() . ': ' . $url : '<a href="' . esc_url( $url ) . '">' . esc_html( $p->get_name() ) . '</a>';
		}
	}
	if ( ! $links ) {
		return;
	}
	$say = 'Once you have tried it, a review helps other buyers:';
	if ( $plain ) {
		echo "\n" . esc_html( $say ) . "\n" . esc_html( implode( "\n", $links ) ) . "\n";
		return;
	}
	echo '<p class="ys-mail-review">' . esc_html( $say ) . '<br>' . wp_kses_post( implode( '<br>', $links ) ) . '</p>';
}, 20, 4 );

/** How to reach us, under every customer email, above the company line kept in WooCommerce's settings. */
add_filter( 'woocommerce_email_footer_text', function ( $text, $email = null ) {
	// WooCommerce does not always hand the email over here; the header noted which one is being written.
	$email = $email ? $email : ( isset( $GLOBALS['ywp_mail'] ) ? $GLOBALS['ywp_mail'] : null );
	if ( ! ywp_mail_for_customer( $email ) ) {
		return $text;
	}
	$c    = ywp_mail_shop();
	$call = empty( $c['phone'][1] ) ? '' : ' or call ' . $c['phone'][1];
	$help = 'Questions? Reply to this email' . esc_html( $call ) . ".\n"
		. '<a href="' . esc_url( home_url( '/track-you-order/' ) ) . '">Track your order</a> · <a href="' . esc_url( home_url( '/returns/' ) ) . '">Returns</a> · <a href="' . esc_url( home_url( '/faqs/' ) ) . '">Delivery questions</a>';
	return $help . "\n\n" . $text;
}, 20, 2 );
