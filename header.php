<?php
/**
 * Top of every page: skip link, logo, main menu, contact line, colour mode.
 */
defined( 'ABSPATH' ) || exit;
$ywp_site = ywp_site();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="yw-skip" href="#main"><?php echo esc_html( ywp_t( 'Skip to content' ) ); ?></a>
<?php
if ( ! empty( $ywp_site['shop'] ) && function_exists( 'ywp_shop' ) ) {
	get_template_part( 'inc/shop/header' );
	return;
}
?>
<header class="yw-hd<?php echo ywp_over() ? ' yw-hd--over' : ''; ?>">
	<div class="yw-hd-bar">
		<div class="yw-in yw-hd-in">
			<a class="yw-brand" href="<?php echo esc_url( ywp_home() ); ?>" rel="home"><?php echo ywp_logo(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in ywp_logo(). ?></a>
			<nav class="yw-nav" id="yw-nav" aria-label="<?php echo esc_attr( ywp_t( 'Main menu' ) ); ?>">
				<button class="yw-ib yw-nav-x" type="button" aria-label="<?php echo esc_attr( ywp_t( 'Close' ) ); ?>"><?php echo ywp_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
				<?php echo ywp_nav(); // phpcs:ignore WordPress.Security.EscapeOutput -- built by wp_nav_menu(). ?>
			</nav>
			<div class="yw-hd-tools">
				<?php if ( ! empty( $ywp_site['mail'] ) ) : ?>
					<div class="yw-mail">
						<?php echo ywp_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<div><b><a href="mailto:<?php echo esc_attr( antispambot( $ywp_site['mail'][0] ) ); ?>"><?php echo esc_html( antispambot( $ywp_site['mail'][0] ) ); ?></a></b><?php if ( ! empty( $ywp_site['mail'][1] ) ) : ?><small><?php echo esc_html( $ywp_site['mail'][1] ); ?></small><?php endif; ?></div>
					</div>
				<?php endif; ?>
				<?php if ( get_theme_mod( 'ywp_modes', 1 ) ) : ?>
					<button class="yw-ib yw-mode" type="button" aria-label="<?php echo esc_attr( ywp_t( 'Light or dark mode' ) ); ?>"><span class="yw-sun"><?php echo ywp_icon( 'moon' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><span class="yw-moon"><?php echo ywp_icon( 'sun' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></button>
				<?php endif; ?>
			</div>
			<button class="yw-ib yw-burger" type="button" aria-controls="yw-nav" aria-expanded="false" aria-label="<?php echo esc_attr( ywp_t( 'Menu' ) ); ?>"><?php echo ywp_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		</div>
	</div>
</header>
<div class="yw-shade"></div>
