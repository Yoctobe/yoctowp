<?php
/**
 * Colours on the cards, the quick view and the index for the search box. No plugin and no jQuery: two small addresses
 * that answer with what the script asks for.
 */
defined( 'ABSPATH' ) || exit;

/** Colour names and how they look. A name that is not here is shown as a word. */
function ywp_shop_hues() {
	return apply_filters( 'ywp_shop_hues', array(
		'black' => '#1b1b1b', 'white' => '#ffffff', 'grey' => '#808a93', 'gray' => '#808a93', 'space grey' => '#5a5f66', 'graphite' => '#4b4e53', 'silver' => '#cfd4d8',
		'blue' => '#3f6fb5', 'light blue' => '#a8c4e6', 'dark blue' => '#24385f', 'navy' => '#22304f', 'red' => '#c0392b', 'green' => '#3c7a57', 'mint' => '#a9dcc3', 'pink' => '#e6a6b8',
		'purple' => '#7b5ea7', 'yellow' => '#f2c53d', 'orange' => '#e8833a', 'gold' => '#d9b36a', 'rose gold' => '#dba89c', 'beige' => '#dccfb8', 'brown' => '#7a5a42', 'titanium' => '#a39d94',
	) );
}

/** "Color" is how imported products spell it; this shop is British. */
add_filter( 'woocommerce_attribute_label', function ( $l ) {
	return ywp_shop() && 'en_GB' === get_locale() && in_array( $l, array( 'Color', 'color' ), true ) ? 'Colour' : $l;
}, 20 );

/** The choices of a product with a single option (colour, model), in the order of the product: value, name, variation. */
function ywp_shop_choices( $product ) {
	if ( ! $product->is_type( 'variable' ) ) {
		return array();
	}
	$atts = $product->get_variation_attributes();
	if ( 1 !== count( $atts ) ) {
		return array();
	}
	$tax  = key( $atts );
	$key  = 'attribute_' . sanitize_title( $tax );
	$list = array();
	foreach ( $product->get_children() as $id ) {
		$v = wc_get_product( $id );
		if ( ! $v || ! $v->variation_is_visible() ) {
			continue;
		}
		$a   = $v->get_variation_attributes();
		$val = isset( $a[ $key ] ) ? (string) $a[ $key ] : '';
		if ( '' === $val || isset( $list[ $val ] ) ) {
			continue;
		}
		$term = taxonomy_exists( $tax ) ? get_term_by( 'slug', $val, $tax ) : false;
		$list[ $val ] = array( 'key' => $key, 'value' => $val, 'name' => $term ? $term->name : $val, 'v' => $v );
	}
	$out = array();
	foreach ( array_merge( array_map( 'strval', (array) reset( $atts ) ), array_keys( $list ) ) as $val ) {
		if ( isset( $list[ $val ] ) ) {
			$out[ $val ] = $list[ $val ];
		}
	}
	return array_values( $out );
}

/** Dots (colours) or small words (models) under the price of a card. */
function ywp_shop_dots( $product ) {
	$list = ywp_shop() ? ywp_shop_choices( $product ) : array();
	if ( ! $list ) {
		return;
	}
	$hues = ywp_shop_hues();
	$html = '';
	foreach ( array_slice( $list, 0, 6 ) as $c ) {
		$v     = $c['v'];
		$hue   = isset( $hues[ strtolower( $c['name'] ) ] ) ? $hues[ strtolower( $c['name'] ) ] : '';
		$pic   = $v->get_image_id() ? wp_get_attachment_image_src( $v->get_image_id(), 'woocommerce_thumbnail' ) : false;
		$open  = $v->is_in_stock() && $v->is_purchasable();
		$html .= '<button type="button" class="' . ( $hue ? 'ys-dot' : 'ys-word' ) . '" aria-pressed="false" data-vid="' . (int) $v->get_id() . '"' . ( $pic ? ' data-pic="' . esc_url( $pic[0] ) . '"' : '' )
			. ( $hue ? ' style="--h:' . esc_attr( $hue ) . '" title="' . esc_attr( $c['name'] ) . '"' : '' ) . ( $open ? '' : ' disabled' ) . '>'
			. ( $hue ? '<span class="yw-sr">' . esc_html( $c['name'] ) . '</span>' : esc_html( $c['name'] ) ) . '</button>';
	}
	if ( count( $list ) > 6 ) {
		$html .= '<span class="ys-plus">+' . ( count( $list ) - 6 ) . '</span>';
	}
	echo '<div class="ys-dots" role="group" aria-label="' . esc_attr( wc_attribute_label( str_replace( 'attribute_', '', $list[0]['key'] ), $product ) ) . '">' . $html . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/* The two addresses below may be kept by caches: this number changes with every change of a product or a post. */
foreach ( array( 'woocommerce_update_product', 'woocommerce_new_product', 'woocommerce_product_set_stock', 'woocommerce_variation_set_stock', 'save_post_post', 'edited_product_cat', 'trashed_post' ) as $ywp_hook ) {
	add_action( $ywp_hook, function () {
		static $done = false;
		if ( ! $done ) {
			$done = true;
			update_option( 'ywp_shop_v', time(), true );
		}
	} );
}
unset( $ywp_hook );

add_action( 'rest_api_init', function () {
	if ( ! ywp_shop() ) {
		return;
	}
	register_rest_route( 'yoctowp/v1', '/shop-find', array( 'methods' => 'GET', 'permission_callback' => '__return_true', 'callback' => 'ywp_shop_find' ) );
	register_rest_route( 'yoctowp/v1', '/shop-quick/(?P<id>\d+)', array( 'methods' => 'GET', 'permission_callback' => '__return_true', 'callback' => 'ywp_shop_quick' ) );
} );

function ywp_shop_reply( $data ) {
	$r = new WP_REST_Response( $data );
	$r->header( 'Cache-Control', 'public, max-age=600' );
	return $r;
}

/** A price as plain text, "£4.99" or "£9.99 £4.99" with the old one apart. */
function ywp_shop_money( $n ) {
	return html_entity_decode( wp_strip_all_tags( wc_price( $n ) ), ENT_QUOTES, 'UTF-8' );
}

/** Everything the search box needs, in one small file: products by popularity, categories, guides. */
function ywp_shop_find() {
	$key  = 'ywp_find_' . (int) get_option( 'ywp_shop_v', 1 );
	$data = get_transient( $key );
	if ( is_array( $data ) ) {
		return ywp_shop_reply( $data );
	}
	$data = array( 'p' => array(), 'c' => array(), 'g' => array() );
	foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => 500, 'orderby' => 'popularity', 'order' => 'DESC', 'catalog_visibility' => 'search' ) ) as $p ) {
		$cats = get_the_terms( $p->get_id(), 'product_cat' );
		$cats = $cats && ! is_wp_error( $cats ) ? $cats : array();
		$more = array( $p->get_sku() );
		foreach ( $cats as $c ) {
			$more[] = $c->name;
		}
		foreach ( $p->get_attributes() as $a ) {
			$more[] = $p->get_attribute( $a->get_name() );
		}
		foreach ( (array) get_the_terms( $p->get_id(), 'product_tag' ) as $c ) {
			$more[] = $c instanceof WP_Term ? $c->name : '';
		}
		$pic = $p->get_image_id() ? wp_get_attachment_image_src( $p->get_image_id(), 'woocommerce_gallery_thumbnail' ) : false;
		$now = (float) wc_get_price_to_display( $p );
		$was = (float) ( $p->is_type( 'variable' ) ? $p->get_variation_regular_price( 'min', true ) : wc_get_price_to_display( $p, array( 'price' => $p->get_regular_price() ) ) );
		$data['p'][] = array_filter( array(
			'n' => html_entity_decode( $p->get_name(), ENT_QUOTES, 'UTF-8' ),
			'u' => get_permalink( $p->get_id() ),
			'i' => $pic ? $pic[0] : '',
			'p' => ywp_shop_money( $now ),
			'w' => $p->is_on_sale() && $was > $now ? ywp_shop_money( $was ) : '',
			'c' => $cats ? ywp_shop_cat_name( $cats[0] ) : '',
			'k' => strtolower( html_entity_decode( implode( ' ', array_unique( array_filter( $more ) ) ), ENT_QUOTES, 'UTF-8' ) ),
			'x' => $p->is_in_stock() ? 0 : 1,
		) );
	}
	$menu = ywp_menu_id( 'main-menu' );
	foreach ( $menu ? (array) wp_get_nav_menu_items( $menu ) : array() as $i ) {
		if ( 'product_cat' === $i->object || false !== strpos( $i->url, '/product-category/' ) ) {
			$data['c'][] = array( 'n' => $i->title, 'u' => $i->url );
		}
	}
	foreach ( get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 100 ) ) as $g ) {
		$data['g'][] = array( 'n' => html_entity_decode( get_the_title( $g ), ENT_QUOTES, 'UTF-8' ), 'u' => get_permalink( $g ) );
	}
	set_transient( $key, $data, DAY_IN_SECONDS );
	return ywp_shop_reply( $data );
}

/** The inside of the quick view. Written here rather than with the shop's hooks, so that no plugin adds to it. */
function ywp_shop_quick( $req ) {
	$product = wc_get_product( (int) $req['id'] );
	if ( ! $product || 'publish' !== $product->get_status() || ! $product->is_visible() ) {
		return new WP_Error( 'none', 'Not found', array( 'status' => 404 ) );
	}
	$GLOBALS['product'] = $product;
	$GLOBALS['post']    = get_post( $product->get_id() ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride -- the picture template reads it.
	setup_postdata( $GLOBALS['post'] );
	$url  = get_permalink( $product->get_id() );
	$open = $product->is_in_stock() && $product->is_purchasable();
	ob_start();
	?>
	<div class="ys-see"><?php wc_get_template( 'single-product/product-image.php' ); ?></div>
	<div class="ys-buy">
		<h2 class="product_title"><?php echo esc_html( $product->get_name() ); ?></h2>
		<p class="price"><?php echo $product->get_price_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		<?php if ( $product->get_short_description() ) : ?>
			<div class="woocommerce-product-details__short-description"><?php echo wp_kses_post( wpautop( $product->get_short_description() ) ); ?></div>
		<?php endif; ?>
		<?php if ( $open && $product->is_type( array( 'simple', 'variable' ) ) ) : ?>
			<form class="cart ys-qform<?php echo $product->is_type( 'variable' ) ? ' variations_form' : ''; ?>" action="<?php echo esc_url( $url ); ?>" method="post" data-product_id="<?php echo (int) $product->get_id(); ?>"
				<?php echo $product->is_type( 'variable' ) ? 'data-product_variations="' . wc_esc_json( wp_json_encode( $product->get_available_variations() ) ) . '"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
				<?php if ( $product->is_type( 'variable' ) ) : ?>
					<table class="variations" role="presentation"><tbody>
						<?php foreach ( $product->get_variation_attributes() as $name => $options ) : ?>
							<tr><th class="label"><label for="q-<?php echo esc_attr( sanitize_title( $name ) ); ?>"><?php echo esc_html( wc_attribute_label( $name, $product ) ); ?></label></th>
							<td class="value"><?php wc_dropdown_variation_attribute_options( array( 'options' => $options, 'attribute' => $name, 'product' => $product, 'id' => 'q-' . sanitize_title( $name ) ) ); ?></td></tr>
						<?php endforeach; ?>
					</tbody></table>
				<?php endif; ?>
				<div class="ys-row">
					<div class="quantity"><label class="yw-sr" for="q-qty"><?php esc_html_e( 'Quantity', 'woocommerce' ); ?></label><input id="q-qty" class="qty" type="number" name="quantity" value="1" min="1"<?php echo $product->get_max_purchase_quantity() > 0 ? ' max="' . (int) $product->get_max_purchase_quantity() . '"' : ''; ?> inputmode="numeric"></div>
					<input type="hidden" name="add-to-cart" value="<?php echo (int) $product->get_id(); ?>"><input type="hidden" name="product_id" value="<?php echo (int) $product->get_id(); ?>"><input type="hidden" name="variation_id" value="">
					<button type="submit" class="button single_add_to_cart_button"><?php esc_html_e( 'Add to basket', 'yoctowp' ); ?></button>
					<button type="submit" name="ywp_buy" value="1" class="ys-now"><?php esc_html_e( 'Buy now', 'yoctowp' ); ?></button>
				</div>
			</form>
		<?php elseif ( ! $open ) : ?>
			<p class="stock out-of-stock"><?php esc_html_e( 'Out of stock', 'woocommerce' ); ?></p>
		<?php endif; ?>
		<p class="ys-full"><a href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'See full details', 'yoctowp' ); ?></a></p>
	</div>
	<?php
	$html = ob_get_clean();
	wp_reset_postdata();
	return ywp_shop_reply( array( 'html' => preg_replace( '/>\s+</', '> <', $html ) ) );
}

/* ---------- Icons ---------- */
add_filter( 'ywp_icons', function ( $d ) {
	return $d + array(
		'eye'   => '<path d="M2.5 12S6 5.500 12 5.500 21.500 12 21.500 12 18 18.500 12 18.500 2.500 12 2.500 12z"/><circle cx="12" cy="12" r="3"/>',
		'phone' => '<path d="M6.6 3.5h2.7l1.6 4.2-2 1.6a12 12 0 0 0 5.8 5.8l1.6-2 4.2 1.6v2.7a2.1 2.1 0 0 1-2.3 2.1A16.4 16.4 0 0 1 4.5 5.8a2.1 2.1 0 0 1 2.1-2.3z"/>',
		'bag'   => '<path d="M5.5 8h13l1 12.5h-15z"/><path d="M8.7 10.5V7a3.3 3.3 0 0 1 6.6 0v3.5"/>',
		'user'  => '<circle cx="12" cy="8" r="3.8"/><path d="M4.5 20.5c.9-3.8 3.8-5.8 7.5-5.8s6.6 2 7.5 5.8"/>',
		'home'  => '<path d="M4 11.2 12 4.5l8 6.7V20h-5.5v-5.5h-5V20H4z"/>',
		'grid'  => '<rect x="4" y="4" width="6.5" height="6.5" rx="1.2"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.2"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.2"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.2"/>',
		'lock'  => '<rect x="5" y="10.5" width="14" height="10" rx="2"/><path d="M8.3 10.5V7.700a3.7 3.7 0 0 1 7.4 0v2.8"/>',
		'van'   => '<path d="M2.5 6.5h11.500v10H2.500zM14 10h4l3.5 3.5v3H14z"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17.5" cy="17.5" r="1.8"/>',
		'back'  => '<path d="M8 5 4 9l4 4"/><path d="M4 9h10.500a5 5 0 0 1 0 10H9"/>',
	);
} );
