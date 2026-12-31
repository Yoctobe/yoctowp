<?php
/**
 * Spam and login protection for the shop, in place of separate plugins.
 *
 * Cloudflare Turnstile on the contact form, login, registration, lost password
 * and product reviews, and a hidden trap field on the same forms. Payment is
 * never checked, so no sale can be blocked. Keys are entered in
 * Settings > Spam protection; without them the trap field still works.
 * The lock after repeated wrong passwords is already in inc/security.php.
 *
 * @package yoctowp
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Keys ---------- */

function ywp_guard_keys() {
	$k = array( trim( (string) get_option( 'ywp_ts_site', '' ) ), trim( (string) get_option( 'ywp_ts_secret', '' ) ) );
	return ( $k[0] && $k[1] ) ? $k : null;
}

add_action( 'admin_menu', function () {
	add_options_page( 'Spam protection', 'Spam protection', 'manage_options', 'ywp-guard', 'ywp_guard_page' );
} );

add_action( 'admin_init', function () {
	register_setting( 'ywp_guard', 'ywp_ts_site', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	// An empty box keeps the saved secret, which is never printed back.
	register_setting( 'ywp_guard', 'ywp_ts_secret', array( 'sanitize_callback' => function ( $v ) {
		$v = sanitize_text_field( (string) $v );
		return '' !== $v ? $v : get_option( 'ywp_ts_secret', '' );
	} ) );
} );

function ywp_guard_page() {
	$saved = (bool) get_option( 'ywp_ts_secret', '' );
	?>
	<div class="wrap">
		<h1>Spam protection</h1>
		<p><?php echo ywp_guard_keys() ? '<strong>Cloudflare Turnstile is on.</strong>' : 'Cloudflare Turnstile is off until both keys are saved. The hidden trap field and the login lock are already working.'; ?></p>
		<p>Create a widget in the <a href="https://dash.cloudflare.com/?to=/:account/turnstile" target="_blank" rel="noopener">Cloudflare dashboard, under Turnstile</a>, for the domain <code><?php echo esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) ); ?></code>, then paste its two keys here.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'ywp_guard' ); ?>
			<table class="form-table" role="presentation">
				<tr><th scope="row"><label for="ywp_ts_site">Site key</label></th>
					<td><input type="text" class="regular-text" id="ywp_ts_site" name="ywp_ts_site" value="<?php echo esc_attr( get_option( 'ywp_ts_site', '' ) ); ?>" autocomplete="off"></td></tr>
				<tr><th scope="row"><label for="ywp_ts_secret">Secret key</label></th>
					<td><input type="password" class="regular-text" id="ywp_ts_secret" name="ywp_ts_secret" value="" autocomplete="new-password" placeholder="<?php echo $saved ? 'Saved. Leave empty to keep it.' : ''; ?>"></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/* ---------- The fields on each form ---------- */

function ywp_guard_fields() {
	$out  = '<span style="position:absolute;left:-9999px" aria-hidden="true"><input type="text" name="ywp_url" value="" tabindex="-1" autocomplete="off"></span>';
	$keys = ywp_guard_keys();
	if ( $keys ) {
		wp_enqueue_script( 'cf-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', array(), null, array( 'in_footer' => true, 'strategy' => 'defer' ) ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		$out .= '<div class="cf-turnstile" data-sitekey="' . esc_attr( $keys[0] ) . '" data-theme="auto" data-size="flexible" data-appearance="interaction-only"></div>';
	}
	return $out;
}

function ywp_guard_print() {
	echo ywp_guard_fields(); // phpcs:ignore WordPress.Security.EscapeOutput
}

/** True when the request looks human. Lets people through if Cloudflare cannot be asked or the secret is wrong. */
function ywp_guard_ok() {
	// phpcs:disable WordPress.Security.NonceVerification
	if ( ! empty( $_POST['ywp_url'] ) ) {
		return false;
	}
	$keys = ywp_guard_keys();
	if ( ! $keys ) {
		return true;
	}
	static $seen = null;
	if ( null !== $seen ) {
		return $seen;
	}
	$token = isset( $_POST['cf-turnstile-response'] ) ? sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ) ) : '';
	// phpcs:enable
	if ( '' === $token ) {
		return $seen = false;
	}
	$r = wp_remote_post( 'https://challenges.cloudflare.com/turnstile/v0/siteverify', array(
		'timeout' => 8,
		'body'    => array( 'secret' => $keys[1], 'response' => $token ),
	) );
	$d = is_wp_error( $r ) ? null : json_decode( wp_remote_retrieve_body( $r ), true );
	if ( ! is_array( $d ) || array_intersect( (array) ( $d['error-codes'] ?? array() ), array( 'missing-input-secret', 'invalid-input-secret', 'internal-error' ) ) ) {
		return $seen = true;
	}
	return $seen = ! empty( $d['success'] );
}

function ywp_guard_message() {
	return __( 'We could not confirm that you are not a robot. Please reload the page and try again.', 'yoctowp' );
}

/* ---------- Contact form ---------- */

add_filter( 'wpcf7_form_elements', function ( $html ) {
	return $html . ywp_guard_fields();
} );
add_filter( 'wpcf7_spam', function ( $spam ) {
	return $spam || ! ywp_guard_ok();
}, 9 );
// A token works once: ask for a new one after each attempt.
add_action( 'wp_footer', function () {
	if ( wp_script_is( 'cf-turnstile' ) ) {
		echo '<script>document.addEventListener("wpcf7submit",function(e){var w=e.target.querySelector(".cf-turnstile");if(w&&window.turnstile){turnstile.reset(w)}});</script>';
	}
}, 99 );

/* ---------- Account forms ---------- */

foreach ( array( 'woocommerce_login_form', 'woocommerce_register_form', 'woocommerce_lostpassword_form' ) as $ywp_hook ) {
	add_action( $ywp_hook, 'ywp_guard_print' );
}
function ywp_guard_errors( $errors ) {
	if ( ! ywp_guard_ok() ) {
		$errors->add( 'ywp_guard', ywp_guard_message() );
	}
	return $errors;
}
add_filter( 'woocommerce_process_login_errors', 'ywp_guard_errors' );
add_filter( 'woocommerce_process_registration_errors', 'ywp_guard_errors' );
add_action( 'lostpassword_post', function ( $errors ) {
	if ( isset( $_POST['wc_reset_password'] ) && ! ywp_guard_ok() ) { // phpcs:ignore WordPress.Security.NonceVerification
		$errors->add( 'ywp_guard', ywp_guard_message() );
	}
} );

/* ---------- Product reviews and comments, from visitors ---------- */

add_filter( 'comment_form_submit_field', function ( $field ) {
	return is_user_logged_in() ? $field : ywp_guard_fields() . $field;
} );
add_filter( 'preprocess_comment', function ( $c ) {
	if ( ! is_user_logged_in() && in_array( $c['comment_type'] ?? '', array( '', 'comment', 'review' ), true ) && ! ywp_guard_ok() ) {
		wp_die( esc_html( ywp_guard_message() ), '', array( 'response' => 403, 'back_link' => true ) );
	}
	return $c;
}, 1 );
