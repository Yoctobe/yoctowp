<?php
/**
 * One product in a list.
 *
 * @package Yoctowp
 * @version 9.4.0
 */
defined( 'ABSPATH' ) || exit;

global $product;
if ( ! $product instanceof WC_Product || ! $product->is_visible() ) {
	return;
}
// Under the page title in a list, one level lower inside a titled section.
$ywp_h    = ! wc_get_loop_prop( 'is_shortcode' ) && ! wc_get_loop_prop( 'name' ) && ( is_shop() || is_product_taxonomy() || is_search() ) ? 'h2' : 'h3';
$ywp_link = apply_filters( 'woocommerce_loop_product_link', get_the_permalink(), $product );
?>
<li <?php wc_product_class( 'ys-card', $product ); ?>>
	<div class="ys-top-pic">
	<a class="ys-pic" href="<?php echo esc_url( $ywp_link ); ?>" tabindex="-1" aria-hidden="true">
		<?php
		woocommerce_show_product_loop_sale_flash();
		echo $product->get_image( 'woocommerce_thumbnail', array( 'alt' => '', 'decoding' => 'async', 'sizes' => '(max-width:600px) 46vw, (max-width:1000px) 30vw, 280px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		?>
	</a>
	<button type="button" class="ys-eye" data-quick="<?php echo (int) $product->get_id(); ?>"><?php echo ywp_icon( 'eye' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Quick view', 'yoctowp' ); ?></span><span class="yw-sr">: <?php echo esc_html( get_the_title() ); ?></span></button>
	</div>
	<<?php echo $ywp_h; // phpcs:ignore WordPress.Security.EscapeOutput ?> class="ys-name"><a href="<?php echo esc_url( $ywp_link ); ?>"><?php echo esc_html( get_the_title() ); ?></a></<?php echo $ywp_h; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php
	woocommerce_template_loop_rating();
	woocommerce_template_loop_price();
	ywp_shop_dots( $product );
	woocommerce_template_loop_add_to_cart();
	?>
</li>
