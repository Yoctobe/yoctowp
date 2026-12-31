<?php
/**
 * One product, on its own page.
 *
 * @package Yoctowp
 * @version 3.6.0
 */
defined( 'ABSPATH' ) || exit;

global $product;
ywp_crumbs();
do_action( 'woocommerce_before_single_product' );
if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}
$ywp_n = $product->get_review_count();
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'ys-one', $product ); ?>>
	<div class="ys-see"><?php wc_get_template( 'single-product/product-image.php' ); ?></div>
	<div class="summary entry-summary ys-buy">
		<h1 class="product_title"><?php the_title(); ?></h1>
		<?php if ( $ywp_n && wc_review_ratings_enabled() ) : ?>
			<p class="ys-rate"><?php echo wc_get_rating_html( $product->get_average_rating(), $ywp_n ); // phpcs:ignore WordPress.Security.EscapeOutput ?><a href="#reviews"><?php echo esc_html( sprintf( _n( '%s review', '%s reviews', $ywp_n, 'yoctowp' ), number_format_i18n( $ywp_n ) ) ); ?></a></p>
		<?php endif; ?>
		<?php
		woocommerce_template_single_price();
		woocommerce_template_single_excerpt();
		woocommerce_template_single_add_to_cart();
		?>
	</div>
	<aside class="ys-side"><?php ywp_shop_promise(); ?></aside>
	<section class="ys-text">
		<h2><?php esc_html_e( 'Description', 'woocommerce' ); ?></h2>
		<div class="yw-prose"><?php the_content(); ?></div>
		<?php
		if ( $product->has_attributes() || $product->has_dimensions() || $product->has_weight() ) {
			ob_start();
			do_action( 'woocommerce_product_additional_information', $product );
			$ywp_spec = trim( (string) ob_get_clean() );
			if ( $ywp_spec ) {
				echo '<h2>' . esc_html__( 'Details', 'yoctowp' ) . '</h2>' . $ywp_spec; // phpcs:ignore WordPress.Security.EscapeOutput -- WooCommerce's own table.
			}
		}
		?>
	</section>
	<section class="ys-say"><?php comments_template(); ?></section>
</div>
<?php
woocommerce_upsell_display( 4, 4 );
woocommerce_output_related_products();
if ( function_exists( 'WC' ) && isset( WC()->structured_data ) ) {
	WC()->structured_data->generate_product_data( $product );
}
do_action( 'woocommerce_after_single_product' );
