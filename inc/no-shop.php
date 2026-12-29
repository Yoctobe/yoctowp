<?php
/**
 * The shop's questions, answered "no" on a site without WooCommerce. Loaded only when the plugin is not active,
 * for site code that still asks them on every page.
 */
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'is_woocommerce' ) ) {
	function is_woocommerce() {
		return false;
	}
}
if ( ! function_exists( 'is_shop' ) ) {
	function is_shop() {
		return false;
	}
}
if ( ! function_exists( 'is_product' ) ) {
	function is_product() {
		return false;
	}
}
if ( ! function_exists( 'is_product_category' ) ) {
	function is_product_category() {
		return false;
	}
}
if ( ! function_exists( 'is_product_tag' ) ) {
	function is_product_tag() {
		return false;
	}
}
if ( ! function_exists( 'is_product_taxonomy' ) ) {
	function is_product_taxonomy() {
		return false;
	}
}
if ( ! function_exists( 'is_cart' ) ) {
	function is_cart() {
		return false;
	}
}
if ( ! function_exists( 'is_checkout' ) ) {
	function is_checkout() {
		return false;
	}
}
if ( ! function_exists( 'is_account_page' ) ) {
	function is_account_page() {
		return false;
	}
}
if ( ! function_exists( 'is_wc_endpoint_url' ) ) {
	function is_wc_endpoint_url() {
		return false;
	}
}
if ( ! function_exists( 'is_view_order_page' ) ) {
	function is_view_order_page() {
		return false;
	}
}
if ( ! function_exists( 'is_order_received_page' ) ) {
	function is_order_received_page() {
		return false;
	}
}
if ( ! function_exists( 'is_checkout_pay_page' ) ) {
	function is_checkout_pay_page() {
		return false;
	}
}
if ( ! function_exists( 'is_add_payment_method_page' ) ) {
	function is_add_payment_method_page() {
		return false;
	}
}
if ( ! function_exists( 'is_lost_password_page' ) ) {
	function is_lost_password_page() {
		return false;
	}
}
if ( ! function_exists( 'is_store_notice_showing' ) ) {
	function is_store_notice_showing() {
		return false;
	}
}
if ( ! function_exists( 'is_filtered' ) ) {
	function is_filtered() {
		return false;
	}
}
