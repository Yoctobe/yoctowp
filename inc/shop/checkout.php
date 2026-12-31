<?php
/**
 * The checkout: what is being bought with its picture, the ways to pay with their marks, one button that says the
 * amount, and three short reassurances. All through WooCommerce's hooks: no template is copied.
 */
defined( 'ABSPATH' ) || exit;

/** The gateways that take cards and wallets. */
function ywp_card_gateway( $id ) {
	return in_array( $id, apply_filters( 'ywp_card_gateways', array( 'eh_stripe_checkout' ) ), true );
}

/** Card and wallet marks: the files WooCommerce ships, so nothing is redrawn and nothing loads from elsewhere. */
add_filter( 'woocommerce_gateway_icon', function ( $icon, $id ) {
	if ( ! ywp_card_gateway( $id ) ) {
		return $icon;
	}
	$out = '';
	foreach ( array( 'visa' => 'Visa', 'mastercard' => 'Mastercard', 'amex' => 'American Express', 'applepay' => 'Apple Pay', 'googlepay' => 'Google Pay' ) as $file => $name ) {
		$out .= '<img src="' . esc_url( WC()->plugin_url() . '/assets/images/payment-methods/' . $file . '.svg' ) . '" alt="' . esc_attr( $name ) . '" width="38" height="24">';
	}
	return '<span class="ys-marks">' . $out . '</span>';
}, 50, 2 );

/** The button says what will be paid. WooCommerce redraws it when the total changes. */
add_filter( 'woocommerce_available_payment_gateways', function ( $list ) {
	if ( is_admin() && ! wp_doing_ajax() || ! WC()->cart ) {
		return $list;
	}
	$total = html_entity_decode( wp_strip_all_tags( wc_price( WC()->cart->get_total( 'edit' ) ) ), ENT_QUOTES, 'UTF-8' );
	foreach ( $list as $id => $g ) {
		if ( ywp_card_gateway( $id ) && is_checkout() && ! is_wc_endpoint_url( 'order-pay' ) ) {
			$g->order_button_text = sprintf( /* translators: %s: amount */ __( 'Pay %s', 'yoctowp' ), $total );
		}
	}
	return $list;
}, 9999 );

add_action( 'woocommerce_review_order_after_submit', function () {
	$say = array(
		'lock' => 'Card details are typed on Stripe\'s page. MintGear never sees them.',
		'van'  => 'Free UK delivery by Royal Mail, usually 3 to 5 working days.',
		'back' => '30 days to return it.',
	);
	echo '<p class="ys-agree">By paying you accept our <a href="' . esc_url( get_permalink( wc_terms_and_conditions_page_id() ) ) . '" target="_blank">terms</a> and <a href="' . esc_url( get_privacy_policy_url() ) . '" target="_blank">privacy policy</a>.</p><ul class="ys-sure">';
	foreach ( $say as $icon => $text ) {
		echo '<li>' . ywp_icon( $icon ) . '<span>' . esc_html( $text ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput -- the theme's own drawing.
	}
	echo '</ul>';
} );

/* One sentence under the button in place of the tick box and the long privacy text. */
add_filter( 'woocommerce_checkout_show_terms', '__return_false' );

/** A picture of each thing in the summary. */
add_filter( 'woocommerce_cart_item_name', function ( $name, $item ) {
	if ( ! is_checkout() || empty( $item['data'] ) ) {
		return $name;
	}
	return '<span class="ys-thing">' . $item['data']->get_image( 'woocommerce_gallery_thumbnail' ) . '<span>' . $name . ' <strong class="product-quantity">&times;&nbsp;' . (int) $item['quantity'] . '</strong></span></span>';
}, 20, 2 );
add_filter( 'woocommerce_checkout_cart_item_quantity', '__return_empty_string', 20 );

/* The email first, where the confirmation goes; no county, which a UK parcel does not need. */
add_filter( 'woocommerce_checkout_fields', function ( $f ) {
	if ( isset( $f['billing']['billing_email'] ) ) {
		$f['billing']['billing_email']['priority'] = 4;
		$f['billing']['billing_email']['label']    = __( 'Email, for your confirmation', 'yoctowp' );
	}
	return $f;
}, 9999 );
add_filter( 'woocommerce_default_address_fields', function ( $f ) {
	unset( $f['state'] );
	return $f;
}, 9999 );
add_filter( 'gettext', function ( $text, $original, $domain ) {
	return 'woocommerce' === $domain && 'Billing &amp; Shipping' === $original ? 'Delivery details' : $text;
}, 10, 3 );

add_action( 'template_redirect', function () {
	if ( ywp_shop_paying() && function_exists( 'wc_get_notices' ) ) {
		$notes = wc_get_notices();
		unset( $notes['success'] );
		wc_set_notices( $notes );
	}
} );

/* "Added to your basket" has no use once the buyer is paying. */
add_filter( 'wc_add_to_cart_message_html', function ( $html ) {
	return is_checkout() || ! empty( $_REQUEST['ywp_buy'] ) ? '' : $html; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only hides a message.
} );

add_action( 'wp_head', function () {
	if ( ! ywp_shop_paying() ) {
		return;
	}
	echo '<style id="ywp-pay">
.woocommerce-checkout-review-order-table .ys-thing{display:inline-flex;gap:12px;align-items:center;vertical-align:middle}
.woocommerce-checkout-review-order-table .ys-thing img{flex:none;width:56px;height:56px;object-fit:contain;border-radius:10px;background:var(--ys-tile,#f3f6f6)}
.woocommerce-checkout-review-order-table .product-quantity{font-weight:500;white-space:nowrap}
.yw-shop .wc_payment_method label{display:flex;flex-direction:column;align-items:flex-start;gap:10px;width:100%}
.ys-marks{display:flex;flex-wrap:wrap;gap:6px}
.yw-shop .wc_payment_method label .ys-marks img{width:38px;height:24px;margin:0;border-radius:4px;background:#fff;box-shadow:0 0 0 1px var(--yw-rule)}
.yw-shop #place_order{gap:10px;min-height:58px;font-size:18px}
.yw-shop #place_order::before{content:"";width:19px;height:19px;background:currentColor;-webkit-mask:var(--ys-lock) center/contain no-repeat;mask:var(--ys-lock) center/contain no-repeat}
#payment{--ys-lock:url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'black\' stroke-width=\'2.2\'%3E%3Crect x=\'5\' y=\'10.500\' width=\'14\' height=\'10\' rx=\'2\'/%3E%3Cpath d=\'M8.300 10.500V7.700a3.700 3.700 0 0 1 7.400 0v2.800\'/%3E%3C/svg%3E")}
.ys-agree{margin:10px 0 0;font-size:13.5px;text-align:center}.ys-agree a{color:var(--ys-ink);text-decoration:underline;text-underline-offset:3px}
.ys-sure{display:grid;gap:10px;margin:18px 0 0!important;padding:16px 0 0!important;border-top:1px solid var(--yw-rule);list-style:none}
.ys-sure li{display:flex;gap:10px;align-items:flex-start;margin:0!important;font-size:14px;line-height:1.45}
.ys-sure svg{flex:none;width:19px;height:19px;color:var(--ys-ink);fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
</style>' . "\n";
}, 30 );
