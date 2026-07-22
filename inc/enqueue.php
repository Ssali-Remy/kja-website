<?php
/**
 * Assets: one CSS file, one small deferred JS file, self-hosted fonts.
 * Plus performance trims (no emoji script, no jQuery on the front end).
 *
 * @package KJA
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', 'kja_enqueue' );
function kja_enqueue() {
	wp_enqueue_style( 'kja-main', KJA_URI . '/assets/css/main.css', array(), KJA_VERSION );

	wp_enqueue_script( 'kja-main', KJA_URI . '/assets/js/main.js', array(), KJA_VERSION, array(
		'in_footer' => true,
		'strategy'  => 'defer',
	) );

	// reCAPTCHA v3 — only on pages that render a form, only if keys are set.
	if ( kja_recaptcha_site_key() && is_singular() && kja_page_has_form() ) {
		wp_enqueue_script(
			'kja-recaptcha',
			'https://www.google.com/recaptcha/api.js?render=' . rawurlencode( kja_recaptcha_site_key() ),
			array(),
			null,
			array( 'in_footer' => true, 'strategy' => 'defer' )
		);
	}
}

/** Does the current singular content contain one of our form shortcodes? */
function kja_page_has_form() {
	$post = get_post();
	if ( ! $post ) {
		return false;
	}
	return has_shortcode( $post->post_content, 'kja_form' ) || has_shortcode( $post->post_content, 'kja_newsletter' );
}

// Preload the heading font (body text uses the system stack — zero cost).
add_action( 'wp_head', 'kja_preload_fonts', 2 );
function kja_preload_fonts() {
	foreach ( array( '600', '700' ) as $w ) {
		printf(
			'<link rel="preload" href="%s/assets/fonts/poppins-%s.woff2" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( KJA_URI ),
			esc_attr( $w )
		);
	}
}

// ---- Performance trims -------------------------------------------------

// Emoji detection script is dead weight.
add_action( 'init', 'kja_disable_emojis' );
function kja_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}

// The theme's JS has no jQuery dependency; stop WP loading it for guests.
add_action( 'wp_default_scripts', 'kja_no_jquery_for_visitors' );
function kja_no_jquery_for_visitors( $scripts ) {
	if ( is_admin() || is_user_logged_in() ) {
		return;
	}
	if ( isset( $scripts->registered['jquery'] ) ) {
		$scripts->registered['jquery']->deps = array_diff( $scripts->registered['jquery']->deps, array( 'jquery-migrate' ) );
	}
}

// Trim generator tag + shortlink noise.
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
