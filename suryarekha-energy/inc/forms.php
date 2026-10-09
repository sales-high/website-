<?php
defined( 'ABSPATH' ) || exit;

/** [surya_enquiry_form] shortcode. */
add_shortcode( 'surya_enquiry_form', function ( $atts ) {
	$atts   = shortcode_atts( array( 'title' => '' ), $atts );
	$status = isset( $_GET['enquiry'] ) ? sanitize_key( wp_unslash( $_GET['enquiry'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	ob_start();
	?>
	<form class="form card" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="enquiry">
		<?php if ( $atts['title'] ) : ?><h2 class="h3"><?php echo esc_html( $atts['title'] ); ?></h2><?php endif; ?>
		<?php if ( 'sent' === $status ) : ?>
			<p class="notice notice--ok" role="status"><?php esc_html_e( 'Thank you. We have your request and will call you within one working day.', 'suryarekha' ); ?></p>
		<?php elseif ( 'error' === $status ) : ?>
			<p class="notice notice--err" role="alert"><?php esc_html_e( 'Please check your name and a valid phone number, then try again.', 'suryarekha' ); ?></p>
		<?php endif; ?>
		<input type="hidden" name="action" value="surya_enquiry">
		<?php wp_nonce_field( 'surya_enquiry', 'surya_nonce' ); ?>
		<div class="hp" aria-hidden="true"><label>Leave empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
		<div class="form__row">
			<label class="field"><span class="label"><?php esc_html_e( 'Name', 'suryarekha' ); ?> *</span><input type="text" name="name" required autocomplete="name"></label>
			<label class="field"><span class="label"><?php esc_html_e( 'Phone', 'suryarekha' ); ?> *</span><input type="tel" name="phone" required autocomplete="tel" inputmode="tel" pattern="[0-9+\-\s]{8,16}"></label>
		</div>
		<div class="form__row">
			<label class="field"><span class="label"><?php esc_html_e( 'Email', 'suryarekha' ); ?></span><input type="email" name="email" autocomplete="email"></label>
			<label class="field"><span class="label"><?php esc_html_e( 'City', 'suryarekha' ); ?></span><input type="text" name="city" autocomplete="address-level2"></label>
		</div>
		<div class="form__row">
			<label class="field"><span class="label"><?php esc_html_e( 'I am looking for', 'suryarekha' ); ?></span>
				<select name="interest">
					<option><?php esc_html_e( 'Home rooftop solar', 'suryarekha' ); ?></option>
					<option><?php esc_html_e( 'Business or commercial solar', 'suryarekha' ); ?></option>
					<option><?php esc_html_e( 'Industrial solar', 'suryarekha' ); ?></option>
					<option><?php esc_html_e( 'Maintenance of existing plant', 'suryarekha' ); ?></option>
					<option><?php esc_html_e( 'Something else', 'suryarekha' ); ?></option>
				</select>
			</label>
			<label class="field"><span class="label"><?php esc_html_e( 'Monthly electricity bill (₹)', 'suryarekha' ); ?></span><input type="number" name="bill" min="0" step="100" inputmode="numeric"></label>
		</div>
		<label class="field"><span class="label"><?php esc_html_e( 'Message', 'suryarekha' ); ?></span><textarea name="message" rows="4"></textarea></label>
		<button type="submit" class="btn btn--primary"><?php esc_html_e( 'Request a free site survey', 'suryarekha' ); ?> <?php echo surya_icon( 'arrow' ); // phpcs:ignore ?></button>
		<p class="form__note"><?php esc_html_e( 'We use your details only to respond to this request.', 'suryarekha' ); ?></p>
	</form>
	<?php
	return ob_get_clean();
} );

/** Handle submission (logged-in and logged-out). */
add_action( 'admin_post_nopriv_surya_enquiry', 'surya_handle_enquiry' );
add_action( 'admin_post_surya_enquiry', 'surya_handle_enquiry' );

function surya_handle_enquiry() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/contact/' );
	$back = remove_query_arg( 'enquiry', $back );

	if ( ! isset( $_POST['surya_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['surya_nonce'] ) ), 'surya_enquiry' ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'error', $back ) . '#enquiry' );
		exit;
	}
	// Honeypot: pretend success to bots.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $back ) . '#enquiry' );
		exit;
	}
	// Simple rate limit: one submission per IP per 30 seconds.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'surya_rl_' . md5( $ip );
	if ( get_transient( $key ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $back ) . '#enquiry' );
		exit;
	}

	$f = array();
	foreach ( array( 'name', 'phone', 'email', 'city', 'interest', 'bill' ) as $k ) {
		$f[ $k ] = isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : '';
	}
	$f['email']   = sanitize_email( $f['email'] );
	$f['message'] = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( '' === $f['name'] || ! preg_match( '/^[0-9+\-\s]{8,16}$/', $f['phone'] ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'error', $back ) . '#enquiry' );
		exit;
	}
	set_transient( $key, 1, 30 );

	$id = wp_insert_post( array(
		'post_type'    => 'surya_enquiry',
		'post_status'  => 'publish',
		/* translators: %s: person name */
		'post_title'   => sprintf( __( 'Enquiry from %s', 'suryarekha' ), $f['name'] ),
		'post_content' => $f['message'],
	) );
	if ( $id && ! is_wp_error( $id ) ) {
		foreach ( array( 'name', 'phone', 'email', 'city', 'interest', 'bill' ) as $k ) {
			update_post_meta( $id, 'surya_lead_' . $k, $f[ $k ] );
		}
	}

	$to      = get_theme_mod( 'surya_email', get_option( 'admin_email' ) );
	$to      = is_email( $to ) && 'hello@suryarekha.example' !== $to ? $to : get_option( 'admin_email' );
	$body    = "New website enquiry\n\n";
	foreach ( $f as $k => $v ) {
		$body .= ucfirst( $k ) . ': ' . $v . "\n";
	}
	$headers = array();
	if ( $f['email'] ) {
		$headers[] = 'Reply-To: ' . $f['name'] . ' <' . $f['email'] . '>';
	}
	wp_mail( $to, 'New solar enquiry: ' . $f['name'], $body, $headers );

	wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $back ) . '#enquiry' );
	exit;
}
