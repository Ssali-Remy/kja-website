<?php
/**
 * Google Tag Manager. Container ID lives in Customizer → KJA Site Settings
 * → Analytics (default: GTM-WKTD4RTW, supplied by the school).
 *
 * @package KJA
 */

defined( 'ABSPATH' ) || exit;

/** Valid GTM ID or empty string. */
function kja_gtm_id() {
	$id = strtoupper( trim( (string) kja_opt( 'gtm_id', 'GTM-WKTD4RTW' ) ) );
	return preg_match( '/^GTM-[A-Z0-9]{4,}$/', $id ) ? $id : '';
}

// Head snippet — as high as practical (priority 1).
add_action( 'wp_head', 'kja_gtm_head', 1 );
function kja_gtm_head() {
	$id = kja_gtm_id();
	if ( ! $id ) {
		return;
	}
	?>
	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','<?php echo esc_js( $id ); ?>');</script>
	<!-- End Google Tag Manager -->
	<?php
}

// Noscript snippet — immediately after <body>.
add_action( 'wp_body_open', 'kja_gtm_body', 1 );
function kja_gtm_body() {
	$id = kja_gtm_id();
	if ( ! $id ) {
		return;
	}
	?>
	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo esc_attr( $id ); ?>"
	height="0" width="0" style="display:none;visibility:hidden" title="Google Tag Manager"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->
	<?php
}
