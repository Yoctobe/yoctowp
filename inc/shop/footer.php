<?php
/**
 * Bottom of a shop page: lists of links, how to pay, the legal line, and the bar at the bottom of a phone.
 */
defined( 'ABSPATH' ) || exit;
$ywp_site = ywp_site();
$ywp_s    = ywp_shop();
$ywp_f    = (array) $ywp_site['footer'];
if ( ywp_shop_paying() ) : ?>
<footer class="ys-ft ys-ft--pay"><div class="yw-in"><p><?php echo esc_html( $ywp_f['legal'] ); ?></p></div></footer>
	<?php
	wp_footer();
	echo '</body></html>';
	return;
endif;
?>
<footer class="ys-ft">
	<div class="yw-in ys-ft-in">
		<div>
			<a class="yw-brand" href="<?php echo esc_url( ywp_home() ); ?>"><?php echo str_replace( 'fetchpriority="high"', 'loading="lazy"', ywp_logo() ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in ywp_logo(). ?></a>
			<p><?php echo esc_html( $ywp_f['about'] ); ?></p>
			<p>
				<?php if ( ! empty( $ywp_s['phone'] ) ) : ?>
					<a href="<?php echo esc_url( $ywp_s['phone'][2], array( 'tel' ) ); ?>"><?php echo esc_html( $ywp_s['phone'][1] ); ?></a><br>
				<?php endif; ?>
				<a href="mailto:<?php echo esc_attr( antispambot( $ywp_f['mail'] ) ); ?>"><?php echo esc_html( antispambot( $ywp_f['mail'] ) ); ?></a>
			</p>
			<?php if ( ! empty( $ywp_f['social'] ) ) : ?>
				<div class="yw-soc">
					<?php
					$ywp_icons = require get_template_directory() . '/inc/social-icons.php';
					foreach ( $ywp_f['social'] as $ywp_k => $ywp_u ) :
						if ( isset( $ywp_icons[ $ywp_k ] ) ) :
							?>
							<a href="<?php echo esc_url( $ywp_u ); ?>" rel="noopener me" target="_blank" aria-label="<?php echo esc_attr( $ywp_icons[ $ywp_k ][0] ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="<?php echo esc_attr( $ywp_icons[ $ywp_k ][1] ); ?>"/></svg></a>
							<?php
						endif;
					endforeach;
					?>
				</div>
			<?php endif; ?>
		</div>
		<?php foreach ( (array) $ywp_f['cols'] as $ywp_i => $ywp_col ) : ?>
			<nav aria-labelledby="ys-f<?php echo (int) $ywp_i; ?>">
				<h2 id="ys-f<?php echo (int) $ywp_i; ?>"><?php echo esc_html( $ywp_col[0] ); ?></h2>
				<ul>
					<?php foreach ( $ywp_col[2] as $ywp_l ) : ?>
						<li><a href="<?php echo esc_url( ywp_url( $ywp_l[1] ) ); ?>"><?php echo esc_html( $ywp_l[0] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endforeach; ?>
	</div>
	<div class="ys-ft-low">
		<div class="yw-in">
			<p><?php echo esc_html( $ywp_f['legal'] ); ?></p>
			<?php if ( ! empty( $ywp_s['pay'] ) ) : ?>
				<p class="ys-pay"><?php echo ywp_icon( 'lock' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $ywp_s['pay'] ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</footer>
<nav class="ys-dock" aria-label="<?php esc_attr_e( 'Shortcuts', 'yoctowp' ); ?>">
	<a href="<?php echo esc_url( ywp_home() ); ?>"><?php echo ywp_icon( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( ywp_t( 'Home' ) ); ?></a>
	<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php echo ywp_icon( 'grid' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Shop', 'yoctowp' ); ?></a>
	<a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php echo ywp_icon( 'bag' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Basket', 'yoctowp' ); ?><i class="ys-n" data-n="0"></i></a>
	<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php echo ywp_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Account', 'yoctowp' ); ?></a>
</nav>
<?php wp_footer(); ?>
</body>
</html>
