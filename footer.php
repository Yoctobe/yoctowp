<?php
/**
 * Bottom of every page: the contact band, the footer lists and the legal line.
 */
defined( 'ABSPATH' ) || exit;
$ywp_site = ywp_site();
$ywp_f    = (array) $ywp_site['footer'];
$ywp_icons = require get_template_directory() . '/inc/social-icons.php';

if ( ! empty( $ywp_site['ask'] ) && get_theme_mod( 'ywp_ask', 1 ) ) : ?>
<aside class="yw-ask">
	<div class="yw-in yw-ask-in">
		<div>
			<h2><?php echo esc_html( $ywp_site['ask'][0] ); ?></h2>
			<p><?php echo esc_html( $ywp_site['ask'][1] ); ?></p>
		</div>
		<a class="yw-cta" href="<?php echo esc_url( ywp_url( $ywp_site['ask'][3] ) ); ?>"><?php echo esc_html( $ywp_site['ask'][2] ); ?></a>
	</div>
</aside>
<?php endif; ?>
<footer class="yw-ft">
	<?php if ( ! empty( $ywp_f['cols'] ) || ! empty( $ywp_f['address'] ) ) : ?>
	<div class="yw-in yw-ft-in">
		<div>
			<?php if ( ! empty( $ywp_f['logo'] ) ) : ?>
				<img class="yw-ft-logo" src="<?php echo esc_url( ywp_url( $ywp_f['logo'] ) ); ?>" alt="Yoctobe" width="190" height="24" loading="lazy" decoding="async">
			<?php endif; ?>
			<?php if ( ! empty( $ywp_f['address'] ) ) : ?>
				<address><?php echo esc_html( $ywp_f['address'] ); ?></address>
			<?php endif; ?>
			<?php if ( ! empty( $ywp_f['contacts'] ) ) : ?>
				<ul>
					<?php foreach ( $ywp_f['contacts'] as $ywp_c ) : ?>
						<li><?php echo esc_html( $ywp_c[0] ); ?>: <a href="<?php echo esc_url( $ywp_c[2] ); ?>"><?php echo esc_html( $ywp_c[1] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( ! empty( $ywp_f['social'] ) ) : ?>
				<div class="yw-soc">
					<?php foreach ( $ywp_f['social'] as $ywp_k => $ywp_u ) : ?>
						<?php if ( isset( $ywp_icons[ $ywp_k ] ) ) : ?>
							<a href="<?php echo esc_url( $ywp_u ); ?>" rel="noopener me" target="_blank" aria-label="<?php echo esc_attr( $ywp_icons[ $ywp_k ][0] ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="<?php echo esc_attr( $ywp_icons[ $ywp_k ][1] ); ?>"/></svg></a>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
		$ywp_n = 0;
		foreach ( (array) ( isset( $ywp_f['cols'] ) ? $ywp_f['cols'] : array() ) as $ywp_col ) :
			++$ywp_n;
			$ywp_id = 'ft-h' . $ywp_n;
			?>
			<nav aria-labelledby="<?php echo esc_attr( $ywp_id ); ?>">
				<h2 id="<?php echo esc_attr( $ywp_id ); ?>"><?php if ( $ywp_col[1] ) : ?><a href="<?php echo esc_url( ywp_url( $ywp_col[1] ) ); ?>"><?php echo esc_html( ywp_t( $ywp_col[0] ) ); ?></a><?php else : ?><?php echo esc_html( ywp_t( $ywp_col[0] ) ); ?><?php endif; ?></h2>
				<?php
				if ( has_nav_menu( 'footer-' . $ywp_n ) ) {
					wp_nav_menu( array( 'theme_location' => 'footer-' . $ywp_n, 'container' => false, 'depth' => 1, 'fallback_cb' => false ) );
				} else {
					echo '<ul>';
					foreach ( $ywp_col[2] as $ywp_l ) {
						echo '<li><a href="' . esc_url( ywp_url( $ywp_l[1] ) ) . '">' . esc_html( $ywp_l[0] ) . '</a></li>';
					}
					echo '</ul>';
				}
				?>
			</nav>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
	<div class="yw-ft-low">
		<div class="yw-in">
			<?php if ( ! empty( $ywp_f['legal'] ) ) : ?>
				<p><?php echo wp_kses( $ywp_f['legal'], array( 'b' => array(), 'a' => array( 'href' => array() ) ) ); ?></p>
			<?php else : ?>
				<p>© <?php echo esc_html( gmdate( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $ywp_f['right'] ) ) : ?>
				<p><?php echo esc_html( implode( ' · ', $ywp_f['right'] ) ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</footer>
<button class="yw-ib yw-totop" type="button" aria-label="<?php echo esc_attr( ywp_t( 'Back to top' ) ); ?>"><?php echo ywp_icon( 'up' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
<?php wp_footer(); ?>
</body>
</html>
