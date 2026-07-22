<?php
/**
 * Built-in forms — no plugin required.
 *
 * Shortcodes:
 *   [kja_form type="inquiry"]  Admissions inquiry (Apply page)
 *   [kja_form type="contact"]  General contact (Contact page)
 *   [kja_form type="alumni"]   "Share Your KJA Experience" (Alumni)
 *   [kja_newsletter]           Email capture (footer uses it automatically)
 *
 * Every submission is:
 *   1. spam-checked (honeypot + nonce + optional reCAPTCHA v3),
 *   2. stored under "Form Submissions" in wp-admin,
 *   3. emailed to the recipient configured in Customizer → Forms & Email.
 *
 * @package KJA
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions per form. Types: text, email, tel, textarea, select.
 * "max" adds a live character counter (see main.js).
 */
function kja_form_config( $type ) {
	$forms = array(
		'inquiry' => array(
			'title'     => __( 'Admissions Inquiry', 'kja' ),
			'recipient' => kja_opt( 'email_admissions', get_option( 'admin_email' ) ),
			'submit'    => __( 'Send Your Inquiry', 'kja' ),
			'success'   => __( 'Thank you! Your inquiry has been received — our admissions team will contact you shortly.', 'kja' ),
			'fields'    => array(
				'name'    => array( 'label' => __( 'Parent / Guardian Name', 'kja' ), 'type' => 'text', 'required' => true ),
				'phone'   => array( 'label' => __( 'Phone Number', 'kja' ), 'type' => 'tel', 'required' => true ),
				'email'   => array( 'label' => __( 'Email', 'kja' ), 'type' => 'email', 'required' => true ),
				'grade'   => array(
					'label'    => __( "Child's Age / Class Applying For", 'kja' ),
					'type'     => 'select',
					'required' => true,
					'options'  => array(
						__( 'Daycare (under 3 years)', 'kja' ),
						__( 'Play Group (3 years)', 'kja' ),
						__( 'Reception Class (3–4 years)', 'kja' ),
						__( 'Intermediate Class (4–5 years)', 'kja' ),
						__( 'Pre-Primary Class (5–6 years)', 'kja' ),
						__( 'Primary One – Primary Six (P1–P6)', 'kja' ),
						__( 'Primary Seven (P7)', 'kja' ),
					),
				),
				'campus'  => array(
					'label'    => __( 'Preferred Campus', 'kja' ),
					'type'     => 'select',
					'required' => true,
					'options'  => array( 'Kitante', 'Najjanankumbi', 'Bunga', 'Makindye', __( 'Not sure yet', 'kja' ) ),
				),
				'message' => array( 'label' => __( 'Your Message', 'kja' ), 'type' => 'textarea', 'required' => false, 'max' => 500 ),
			),
		),
		'contact' => array(
			'title'     => __( 'Contact Us', 'kja' ),
			'recipient' => kja_opt( 'email_general', get_option( 'admin_email' ) ),
			'submit'    => __( 'Send Your Message', 'kja' ),
			'success'   => __( 'Thank you! Your message has been sent — we will get back to you soon.', 'kja' ),
			'fields'    => array(
				'name'    => array( 'label' => __( 'Name', 'kja' ), 'type' => 'text', 'required' => true ),
				'phone'   => array( 'label' => __( 'Phone Number', 'kja' ), 'type' => 'tel', 'required' => false ),
				'email'   => array( 'label' => __( 'Email', 'kja' ), 'type' => 'email', 'required' => true ),
				'message' => array( 'label' => __( 'Your Message', 'kja' ), 'type' => 'textarea', 'required' => true, 'max' => 500 ),
			),
		),
		'alumni'  => array(
			'title'     => __( 'Share Your KJA Experience', 'kja' ),
			'recipient' => kja_opt( 'email_alumni', get_option( 'admin_email' ) ),
			'submit'    => __( 'Share Your Experience', 'kja' ),
			'success'   => __( 'Thank you for sharing your KJA story! Our team may reach out before we feature it.', 'kja' ),
			'fields'    => array(
				'name'      => array( 'label' => __( 'Name', 'kja' ), 'type' => 'text', 'required' => true ),
				'phone'     => array( 'label' => __( 'Phone Number', 'kja' ), 'type' => 'tel', 'required' => false ),
				'email'     => array( 'label' => __( 'Email', 'kja' ), 'type' => 'email', 'required' => true ),
				'class_of'  => array( 'label' => __( 'Class of', 'kja' ), 'type' => 'text', 'required' => true ),
				'duration'  => array( 'label' => __( 'How long did you study at Kampala Junior Academy?', 'kja' ), 'type' => 'textarea', 'required' => false, 'max' => 500 ),
				'memories'  => array( 'label' => __( 'What are your most memorable moments at Kampala Junior Academy?', 'kja' ), 'type' => 'textarea', 'required' => false, 'max' => 1000 ),
				'clubs'     => array( 'label' => __( 'Which interests and passions did you pursue through the clubs at Kampala Junior Academy, and do you still pursue them today?', 'kja' ), 'type' => 'textarea', 'required' => false, 'max' => 1000 ),
				'leaving'   => array( 'label' => __( 'Describe your experience leaving Kampala Junior Academy. How did you feel about starting your new journey?', 'kja' ), 'type' => 'textarea', 'required' => false, 'max' => 1000 ),
				'today'     => array( 'label' => __( 'Where are you today? Have you graduated, started a new job, visited a new place, got married, expanded your family, etc.? Tell us about it here!', 'kja' ), 'type' => 'textarea', 'required' => false, 'max' => 1000 ),
				'advice'    => array( 'label' => __( 'What advice would you give future Kampala Junior Academy students?', 'kja' ), 'type' => 'textarea', 'required' => false, 'max' => 1000 ),
			),
		),
	);
	return isset( $forms[ $type ] ) ? $forms[ $type ] : null;
}

// ---- Rendering -------------------------------------------------------------

add_shortcode( 'kja_form', 'kja_form_shortcode' );
function kja_form_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'type' => 'contact' ), $atts, 'kja_form' );
	$cfg  = kja_form_config( $atts['type'] );
	if ( ! $cfg ) {
		return '';
	}
	$type   = $atts['type'];
	$status = kja_form_status_message( $type );

	ob_start();
	?>
	<div class="kja-card kja-form-card" id="kja-form-<?php echo esc_attr( $type ); ?>">
		<?php echo $status; // phpcs:ignore WordPress.Security.EscapeOutput -- built escaped below. ?>
		<form class="kja-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-kja-form>
			<input type="hidden" name="action" value="kja_submit">
			<input type="hidden" name="kja_form_type" value="<?php echo esc_attr( $type ); ?>">
			<input type="hidden" name="kja_redirect" value="<?php echo esc_url( get_permalink() ); ?>">
			<input type="hidden" name="kja_recaptcha_token" value="">
			<?php wp_nonce_field( 'kja_submit_' . $type, 'kja_nonce' ); ?>
			<p class="kja-form__hp" aria-hidden="true">
				<label for="kja_website_<?php echo esc_attr( $type ); ?>">Website</label>
				<input type="text" id="kja_website_<?php echo esc_attr( $type ); ?>" name="kja_website" tabindex="-1" autocomplete="off">
			</p>

			<?php foreach ( $cfg['fields'] as $key => $f ) : ?>
				<?php
				$id       = 'kja_' . $type . '_' . $key;
				$required = ! empty( $f['required'] );
				$req_attr = $required ? ' required aria-required="true"' : '';
				?>
				<div class="kja-form__field">
					<label class="kja-form__label" for="<?php echo esc_attr( $id ); ?>">
						<?php echo esc_html( $f['label'] ); ?><?php if ( $required ) : ?> <span class="kja-form__req" aria-hidden="true">*</span><?php endif; ?>
					</label>
					<?php if ( 'textarea' === $f['type'] ) : ?>
						<textarea class="kja-form__input" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>" rows="5"<?php echo $req_attr; ?><?php echo ! empty( $f['max'] ) ? ' maxlength="' . (int) $f['max'] . '" data-counter' : ''; ?>></textarea>
						<?php if ( ! empty( $f['max'] ) ) : ?><p class="kja-form__count" data-counter-for="<?php echo esc_attr( $id ); ?>" aria-hidden="true">0/<?php echo (int) $f['max']; ?></p><?php endif; ?>
					<?php elseif ( 'select' === $f['type'] ) : ?>
						<select class="kja-form__input" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>"<?php echo $req_attr; ?>>
							<option value=""><?php esc_html_e( '— Select —', 'kja' ); ?></option>
							<?php foreach ( $f['options'] as $opt ) : ?>
								<option value="<?php echo esc_attr( $opt ); ?>"><?php echo esc_html( $opt ); ?></option>
							<?php endforeach; ?>
						</select>
					<?php else : ?>
						<input class="kja-form__input" type="<?php echo esc_attr( $f['type'] ); ?>" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>"<?php echo $req_attr; ?><?php echo 'tel' === $f['type'] ? ' autocomplete="tel" inputmode="tel"' : ''; ?><?php echo 'email' === $f['type'] ? ' autocomplete="email"' : ''; ?><?php echo 'name' === $key ? ' autocomplete="name"' : ''; ?>>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>

			<button type="submit" class="kja-btn kja-btn--black kja-form__submit">
				<?php echo esc_html( $cfg['submit'] ); ?>
				<svg class="kja-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m22 2-11 11"/><path d="M22 2 15 22l-4-9-9-4Z"/></svg>
			</button>
			<?php if ( kja_recaptcha_site_key() ) : ?>
				<p class="kja-form__recaptcha-note"><?php esc_html_e( 'Protected by reCAPTCHA — the Google Privacy Policy and Terms of Service apply.', 'kja' ); ?></p>
			<?php endif; ?>
		</form>
	</div>
	<?php
	return ob_get_clean();
}

add_shortcode( 'kja_newsletter', 'kja_newsletter_shortcode' );
function kja_newsletter_shortcode() {
	$status = kja_form_status_message( 'newsletter' );
	ob_start();
	?>
	<div id="kja-form-newsletter">
		<?php echo $status; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<form class="kja-newsletter" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-kja-form>
			<input type="hidden" name="action" value="kja_submit">
			<input type="hidden" name="kja_form_type" value="newsletter">
			<input type="hidden" name="kja_redirect" value="<?php echo esc_url( kja_current_url() ); ?>">
			<input type="hidden" name="kja_recaptcha_token" value="">
			<?php wp_nonce_field( 'kja_submit_newsletter', 'kja_nonce' ); ?>
			<p class="kja-form__hp" aria-hidden="true">
				<label for="kja_website_news">Website</label>
				<input type="text" id="kja_website_news" name="kja_website" tabindex="-1" autocomplete="off">
			</p>
			<label class="kja-newsletter__label" for="kja_newsletter_email"><?php esc_html_e( 'Your Email', 'kja' ); ?></label>
			<input class="kja-form__input" type="email" id="kja_newsletter_email" name="email" required aria-required="true" autocomplete="email">
			<button type="submit" class="kja-btn kja-btn--yellow kja-newsletter__submit">
				<svg class="kja-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 7 10 6 10-6"/></svg>
				<?php esc_html_e( 'Subscribe Now', 'kja' ); ?>
			</button>
		</form>
	</div>
	<?php
	return ob_get_clean();
}

/** Current URL (for redirect back to the exact page). */
function kja_current_url() {
	global $wp;
	return home_url( add_query_arg( array(), $wp->request ) );
}

/** Success/error notice after redirect. */
function kja_form_status_message( $type ) {
	if ( ! isset( $_GET['kja_status'], $_GET['kja_form'] ) || $type !== $_GET['kja_form'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		return '';
	}
	$status = sanitize_key( wp_unslash( $_GET['kja_status'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( 'success' === $status ) {
		$cfg = kja_form_config( $type );
		$msg = $cfg ? $cfg['success'] : __( 'Thank you — you are subscribed!', 'kja' );
		return '<div class="kja-notice kja-notice--success" role="status" tabindex="-1">' . esc_html( $msg ) . '</div>';
	}
	$reasons = array(
		'spam'    => __( 'Your submission could not be verified. Please try again.', 'kja' ),
		'invalid' => __( 'Please fill in all required fields with valid information and try again.', 'kja' ),
	);
	$msg = isset( $reasons[ $status ] ) ? $reasons[ $status ] : __( 'Something went wrong. Please try again.', 'kja' );
	return '<div class="kja-notice kja-notice--error" role="alert" tabindex="-1">' . esc_html( $msg ) . '</div>';
}

// ---- Handling ----------------------------------------------------------------

add_action( 'admin_post_nopriv_kja_submit', 'kja_handle_submit' );
add_action( 'admin_post_kja_submit', 'kja_handle_submit' );
function kja_handle_submit() {
	$type     = isset( $_POST['kja_form_type'] ) ? sanitize_key( wp_unslash( $_POST['kja_form_type'] ) ) : '';
	$redirect = isset( $_POST['kja_redirect'] ) ? esc_url_raw( wp_unslash( $_POST['kja_redirect'] ) ) : home_url( '/' );
	// Only redirect within this site.
	if ( wp_parse_url( $redirect, PHP_URL_HOST ) !== wp_parse_url( home_url(), PHP_URL_HOST ) ) {
		$redirect = home_url( '/' );
	}

	$back = function ( $status ) use ( $redirect, $type ) {
		$anchor = 'kja-form-' . $type;
		wp_safe_redirect( add_query_arg( array( 'kja_status' => $status, 'kja_form' => $type ), $redirect ) . '#' . $anchor );
		exit;
	};

	$is_newsletter = ( 'newsletter' === $type );
	$cfg           = $is_newsletter ? null : kja_form_config( $type );
	if ( ! $is_newsletter && ! $cfg ) {
		$back( 'error' );
	}

	// Nonce + honeypot.
	if ( ! isset( $_POST['kja_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['kja_nonce'] ), 'kja_submit_' . $type ) ) {
		$back( 'spam' );
	}
	if ( ! empty( $_POST['kja_website'] ) ) {
		$back( 'spam' );
	}

	// reCAPTCHA v3 (only when keys are configured).
	if ( kja_recaptcha_secret() && ! kja_verify_recaptcha() ) {
		$back( 'spam' );
	}

	// Collect + validate.
	if ( $is_newsletter ) {
		$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		if ( ! is_email( $email ) ) {
			$back( 'invalid' );
		}
		$data      = array( __( 'Email', 'kja' ) => $email );
		$title     = sprintf( __( 'Newsletter signup — %s', 'kja' ), $email );
		$recipient = ''; // Stored only; no notification noise for signups.
		$phone     = '';
	} else {
		$data  = array();
		$email = '';
		$phone = '';
		foreach ( $cfg['fields'] as $key => $f ) {
			$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
			$val = ( 'textarea' === $f['type'] ) ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
			if ( 'email' === $f['type'] ) {
				$val = sanitize_email( $val );
				if ( $val && ! is_email( $val ) ) {
					$back( 'invalid' );
				}
				$email = $val ?: $email;
			}
			if ( 'tel' === $f['type'] && ! $phone ) {
				$phone = $val;
			}
			if ( ! empty( $f['required'] ) && '' === trim( $val ) ) {
				$back( 'invalid' );
			}
			if ( ! empty( $f['max'] ) ) {
				$val = mb_substr( $val, 0, (int) $f['max'] );
			}
			$data[ $f['label'] ] = $val;
		}
		$name      = isset( $data[ $cfg['fields']['name']['label'] ] ) ? $data[ $cfg['fields']['name']['label'] ] : __( 'Unknown', 'kja' );
		$title     = sprintf( '%s — %s', $cfg['title'], $name );
		$recipient = $cfg['recipient'];
	}

	// Store in wp-admin.
	$post_id = wp_insert_post( array(
		'post_type'   => 'kja_submission',
		'post_status' => 'private',
		'post_title'  => $title,
	) );
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_kja_form_type', $type );
		update_post_meta( $post_id, '_kja_fields', $data );
		if ( $email ) {
			update_post_meta( $post_id, '_kja_email', $email );
		}
		if ( $phone ) {
			update_post_meta( $post_id, '_kja_phone', $phone );
		}
	}

	// Email notification.
	if ( $recipient && is_email( $recipient ) ) {
		$lines = array();
		foreach ( $data as $label => $value ) {
			$lines[] = $label . ":\n" . $value . "\n";
		}
		$lines[] = sprintf( __( 'View in dashboard: %s', 'kja' ), admin_url( 'edit.php?post_type=kja_submission' ) );
		$headers = $email ? array( 'Reply-To: ' . $email ) : array();
		wp_mail(
			$recipient,
			sprintf( '[%s] %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $title ),
			implode( "\n", $lines ),
			$headers
		);
	}

	$back( 'success' );
}

/** Server-side reCAPTCHA v3 verification. */
function kja_verify_recaptcha() {
	$token = isset( $_POST['kja_recaptcha_token'] ) ? sanitize_text_field( wp_unslash( $_POST['kja_recaptcha_token'] ) ) : '';
	if ( ! $token ) {
		return false;
	}
	$response = wp_remote_post( 'https://www.google.com/recaptcha/api/siteverify', array(
		'timeout' => 8,
		'body'    => array(
			'secret'   => kja_recaptcha_secret(),
			'response' => $token,
			'remoteip' => isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '',
		),
	) );
	if ( is_wp_error( $response ) ) {
		return true; // Don't lose legitimate inquiries because Google was unreachable.
	}
	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	return ! empty( $body['success'] ) && ( ! isset( $body['score'] ) || $body['score'] >= 0.4 );
}
