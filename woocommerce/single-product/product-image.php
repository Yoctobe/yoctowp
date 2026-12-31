<?php
/**
 * Pictures of a product: a strip that slides with a finger, small pictures to jump, and a large view.
 *
 * @package Yoctowp
 * @version 10.5.0
 */
defined( 'ABSPATH' ) || exit;

global $product;
$ywp_ids = array_values( array_unique( array_filter( array_merge( array( (int) $product->get_image_id() ), array_map( 'intval', $product->get_gallery_image_ids() ) ) ) ) );
$ywp_alt = $product->get_name();
?>
<div class="woocommerce-product-gallery images ys-gal" data-columns="4">
	<?php woocommerce_show_product_sale_flash(); ?>
	<div class="woocommerce-product-gallery__wrapper ys-strip" tabindex="0" role="group" aria-label="<?php esc_attr_e( 'Product pictures', 'yoctowp' ); ?>">
		<?php
		if ( ! $ywp_ids ) {
			echo '<div class="woocommerce-product-gallery__image--placeholder">' . wc_placeholder_img( 'woocommerce_single' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		foreach ( $ywp_ids as $ywp_i => $ywp_id ) {
			$ywp_full = wp_get_attachment_image_src( $ywp_id, 'full' );
			if ( ! $ywp_full ) {
				continue;
			}
			$ywp_own = trim( (string) get_post_meta( $ywp_id, '_wp_attachment_image_alt', true ) );
			$ywp_a   = array(
				'class'                   => $ywp_i ? '' : 'wp-post-image',
				'alt'                     => $ywp_own ? $ywp_own : ( $ywp_i ? sprintf( '%1$s, %2$d', $ywp_alt, $ywp_i + 1 ) : $ywp_alt ),
				'sizes'                   => '(max-width:900px) 94vw, 460px',
				'decoding'                => 'async',
				'data-src'                => $ywp_full[0],
				'data-large_image'        => $ywp_full[0],
				'data-large_image_width'  => $ywp_full[1],
				'data-large_image_height' => $ywp_full[2],
				'loading'                 => $ywp_i ? 'lazy' : 'eager',
			);
			if ( ! $ywp_i ) {
				$ywp_a['fetchpriority'] = 'high';
			}
			echo '<div class="woocommerce-product-gallery__image" data-thumb="' . esc_url( (string) wp_get_attachment_image_url( $ywp_id, 'woocommerce_gallery_thumbnail' ) ) . '"><a href="' . esc_url( $ywp_full[0] ) . '">' . wp_get_attachment_image( $ywp_id, 'woocommerce_single', false, $ywp_a ) . '</a></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		?>
	</div>
	<?php if ( count( $ywp_ids ) > 1 ) : ?>
		<div class="ys-thumbs">
			<?php foreach ( $ywp_ids as $ywp_i => $ywp_id ) : ?>
				<button type="button" aria-label="<?php echo esc_attr( sprintf( __( 'Picture %d', 'yoctowp' ), $ywp_i + 1 ) ); ?>"<?php echo $ywp_i ? '' : ' aria-current="true"'; ?>><?php echo wp_get_attachment_image( $ywp_id, 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '72px' ) ); ?></button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
