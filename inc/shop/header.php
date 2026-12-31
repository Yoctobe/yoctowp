<?php
/**
 * Top of a shop page: logo, product search, phone, basket, and the menu below. On the checkout only the logo and the
 * way back, so that nothing leads away from paying.
 */
defined( 'ABSPATH' ) || exit;
$ywp_s = ywp_shop();
$ywp_n = function_exists( 'WC' ) && WC()->cart && ( is_cart() || is_checkout() ) ? WC()->cart->get_cart_contents_count() : 0;
if ( ywp_shop_paying() ) : ?>
<header class="ys-hd ys-hd--pay">
	<div class="yw-in ys-top">
		<a class="yw-brand" href="<?php echo esc_url( ywp_home() ); ?>" rel="home"><?php echo ywp_logo(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in ywp_logo(). ?></a>
		<p class="ys-safe"><?php echo ywp_icon( 'lock' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Secure checkout', 'yoctowp' ); ?></p>
		<a class="ys-back" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Back to basket', 'yoctowp' ); ?></a>
	</div>
</header>
	<?php
	return;
endif;
?>
<header class="yw-hd ys-hd">
	<div class="yw-in ys-top">
		<button class="yw-ib yw-burger" type="button" aria-controls="yw-nav" aria-expanded="false" aria-label="<?php echo esc_attr( ywp_t( 'Menu' ) ); ?>"><?php echo ywp_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		<a class="yw-brand" href="<?php echo esc_url( ywp_home() ); ?>" rel="home"><?php echo ywp_logo(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in ywp_logo(). ?></a>
		<form class="ys-find" role="search" method="get" action="<?php echo esc_url( ywp_home() ); ?>">
			<label class="yw-sr" for="ys-q"><?php esc_html_e( 'Search for products', 'yoctowp' ); ?></label>
			<input id="ys-q" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search for products', 'yoctowp' ); ?>" required>
			<input type="hidden" name="post_type" value="product">
			<button type="submit" aria-label="<?php echo esc_attr( ywp_t( 'Search' ) ); ?>"><?php echo ywp_icon( 'find' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		</form>
		<?php if ( ! empty( $ywp_s['phone'] ) ) : ?>
			<a class="ys-call" href="<?php echo esc_url( $ywp_s['phone'][2], array( 'tel' ) ); ?>"><?php echo ywp_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><small><?php echo esc_html( $ywp_s['phone'][0] ); ?></small><b><?php echo esc_html( $ywp_s['phone'][1] ); ?></b></span></a>
		<?php endif; ?>
		<?php if ( ! empty( $ywp_s['contact'] ) ) : ?>
			<a class="ys-ask" href="<?php echo esc_url( ywp_url( $ywp_s['contact'][1] ) ); ?>"><?php echo esc_html( $ywp_s['contact'][0] ); ?></a>
		<?php endif; ?>
		<?php if ( get_theme_mod( 'ywp_modes', 1 ) ) : ?>
			<button class="yw-ib yw-mode" type="button" aria-label="<?php echo esc_attr( ywp_t( 'Light or dark mode' ) ); ?>"><span class="yw-sun"><?php echo ywp_icon( 'moon' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><span class="yw-moon"><?php echo ywp_icon( 'sun' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></button>
		<?php endif; ?>
		<a class="ys-bag" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php echo ywp_icon( 'bag' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="yw-sr"><?php esc_html_e( 'Basket', 'yoctowp' ); ?></span><i class="ys-n" data-n="<?php echo (int) $ywp_n; ?>"><?php echo $ywp_n ? (int) $ywp_n : ''; ?></i></a>
	</div>
	<div class="ys-bar">
		<div class="yw-in">
			<nav class="yw-nav" id="yw-nav" aria-label="<?php echo esc_attr( ywp_t( 'Main menu' ) ); ?>">
				<button class="yw-ib yw-nav-x" type="button" aria-label="<?php echo esc_attr( ywp_t( 'Close' ) ); ?>"><?php echo ywp_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
				<?php echo ywp_nav(); // phpcs:ignore WordPress.Security.EscapeOutput -- built by wp_nav_menu(). ?>
				<?php if ( ! empty( $ywp_s['phone'] ) ) : ?>
					<p class="ys-nav-call"><a href="<?php echo esc_url( $ywp_s['phone'][2], array( 'tel' ) ); ?>"><?php echo esc_html( $ywp_s['phone'][0] . ': ' . $ywp_s['phone'][1] ); ?></a></p>
				<?php endif; ?>
			</nav>
			<a class="ys-me" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php echo ywp_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'My account', 'yoctowp' ); ?></a>
		</div>
	</div>
</header>
<div class="yw-shade"></div>
