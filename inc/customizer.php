<?php
/**
 * Customizer: everything staff/admins may need to change without code.
 * Appearance → Customize → "KJA Site Settings".
 *
 * @package KJA
 */

defined( 'ABSPATH' ) || exit;

/** Small helper: get a KJA setting with default. */
function kja_opt( $key, $default = '' ) {
	return get_theme_mod( 'kja_' . $key, $default );
}

function kja_recaptcha_site_key() {
	return trim( (string) kja_opt( 'recaptcha_site_key' ) );
}
function kja_recaptcha_secret() {
	return trim( (string) kja_opt( 'recaptcha_secret' ) );
}

add_action( 'customize_register', 'kja_customize_register' );
function kja_customize_register( $wp_customize ) {

	$panel = 'kja_settings';
	$wp_customize->add_panel( $panel, array(
		'title'    => __( 'KJA Site Settings', 'kja' ),
		'priority' => 10,
	) );

	$add = function ( $section, $id, $label, $default = '', $type = 'text', $extra = array() ) use ( $wp_customize ) {
		$wp_customize->add_setting( 'kja_' . $id, array(
			'default'           => $default,
			'sanitize_callback' => ( 'checkbox' === $type ) ? 'absint' : ( 'textarea' === $type ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
		) );
		$wp_customize->add_control( 'kja_' . $id, array_merge( array(
			'label'   => $label,
			'section' => $section,
			'type'    => $type,
		), $extra ) );
	};

	// --- Announcement bar -------------------------------------------------
	$wp_customize->add_section( 'kja_announce', array(
		'title' => __( 'Announcement Bar', 'kja' ),
		'panel' => $panel,
	) );
	$add( 'kja_announce', 'announce_show', __( 'Show announcement bar', 'kja' ), 1, 'checkbox' );
	$add( 'kja_announce', 'announce_text', __( 'Announcement text', 'kja' ), __( '2026 Kampala Junior Academy admissions are open. Enroll your child now!', 'kja' ) );
	$add( 'kja_announce', 'announce_btn_label', __( 'Button label', 'kja' ), __( 'Apply to KJA Today', 'kja' ) );
	$add( 'kja_announce', 'announce_btn_url', __( 'Button link (e.g. /apply/)', 'kja' ), '/apply/' );

	// --- Links ------------------------------------------------------------
	$wp_customize->add_section( 'kja_links', array(
		'title' => __( 'Key Links', 'kja' ),
		'panel' => $panel,
	) );
	$add( 'kja_links', 'portal_url', __( 'Parent Portal URL', 'kja' ), 'https://portal.kja.ug' );
	$add( 'kja_links', 'apply_url', __( 'Apply page link', 'kja' ), '/apply/' );
	$add( 'kja_links', 'application_form_url', __( '"Start the KJA Application" link (online application form)', 'kja' ), '/apply/#inquiry' );

	// --- Form recipients ----------------------------------------------------
	$wp_customize->add_section( 'kja_forms', array(
		'title'       => __( 'Forms & Email', 'kja' ),
		'description' => __( 'Where form notifications are sent. Entries are also stored under "Form Submissions" in the dashboard.', 'kja' ),
		'panel'       => $panel,
	) );
	$add( 'kja_forms', 'email_admissions', __( 'Admissions inquiries go to', 'kja' ), get_option( 'admin_email' ), 'email' );
	$add( 'kja_forms', 'email_general', __( 'General contact messages go to', 'kja' ), get_option( 'admin_email' ), 'email' );
	$add( 'kja_forms', 'email_alumni', __( 'Alumni stories go to', 'kja' ), get_option( 'admin_email' ), 'email' );
	$add( 'kja_forms', 'recaptcha_site_key', __( 'reCAPTCHA v3 site key (optional)', 'kja' ) );
	$add( 'kja_forms', 'recaptcha_secret', __( 'reCAPTCHA v3 secret key (optional)', 'kja' ) );

	// --- Analytics ----------------------------------------------------------
	$wp_customize->add_section( 'kja_analytics', array(
		'title' => __( 'Analytics', 'kja' ),
		'panel' => $panel,
	) );
	$add( 'kja_analytics', 'gtm_id', __( 'Google Tag Manager container ID', 'kja' ), 'GTM-WKTD4RTW' );

	// --- Enrol CTA band -----------------------------------------------------
	$wp_customize->add_section( 'kja_cta', array(
		'title'       => __( 'Enrol CTA Band', 'kja' ),
		'description' => __( 'The yellow band shown above the footer. Hide it per-page from the page editor ("KJA Page Options").', 'kja' ),
		'panel'       => $panel,
	) );
	$add( 'kja_cta', 'cta_heading', __( 'Heading', 'kja' ), __( 'Enrol Your Child at KJA', 'kja' ) );
	$add( 'kja_cta', 'cta_text', __( 'Text', 'kja' ), __( 'Kampala Junior Academy educates the future leaders of tomorrow.', 'kja' ) );
	$add( 'kja_cta', 'cta_btn_label', __( 'Button label', 'kja' ), __( 'Apply to KJA Today', 'kja' ) );

	// --- Footer -------------------------------------------------------------
	$wp_customize->add_section( 'kja_footer', array(
		'title' => __( 'Footer', 'kja' ),
		'panel' => $panel,
	) );
	$add( 'kja_footer', 'footer_tagline', __( 'Tagline under the logo', 'kja' ), __( 'For Future Leaders', 'kja' ) );
	$add( 'kja_footer', 'newsletter_blurb', __( 'Newsletter blurb', 'kja' ), __( 'Subscribe to our newsletter for updates.', 'kja' ) );
	$add( 'kja_footer', 'copyright', __( 'Copyright line ({year} is replaced automatically)', 'kja' ), __( '© Copyright {year} Kampala Junior Academy All Rights Reserved.', 'kja' ) );

	// --- Social links ---------------------------------------------------------
	$wp_customize->add_section( 'kja_social', array(
		'title'       => __( 'Social Links', 'kja' ),
		'description' => __( 'Leave a field empty to hide its icon.', 'kja' ),
		'panel'       => $panel,
	) );
	foreach ( kja_social_networks() as $key => $label ) {
		$add( 'kja_social', 'social_' . $key, $label, '', 'url' );
	}
}

/** Networks shown in the footer icon row (order matters). */
function kja_social_networks() {
	return array(
		'facebook'  => 'Facebook',
		'x'         => 'X (Twitter)',
		'youtube'   => 'YouTube',
		'linkedin'  => 'LinkedIn',
		'instagram' => 'Instagram',
		'tiktok'    => 'TikTok',
	);
}
