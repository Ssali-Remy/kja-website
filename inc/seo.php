<?php
/**
 * SEO fallbacks. These deactivate themselves automatically when RankMath
 * or Yoast is active (either is recommended — see README).
 * XML sitemaps come from WordPress core (/wp-sitemap.xml).
 *
 * @package KJA
 */

defined( 'ABSPATH' ) || exit;

/** True when a dedicated SEO plugin is handling meta output. */
function kja_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' );
}

add_action( 'wp_head', 'kja_meta_description', 3 );
function kja_meta_description() {
	if ( kja_seo_plugin_active() ) {
		return;
	}
	$desc = '';
	if ( is_front_page() ) {
		$desc = get_bloginfo( 'description' );
	} elseif ( is_singular() ) {
		$post = get_post();
		$desc = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 30 );
	} elseif ( is_post_type_archive( 'kja_event' ) ) {
		$desc = __( 'Upcoming events and term dates at Kampala Junior Academy.', 'kja' );
	} elseif ( is_home() ) {
		$desc = __( 'News and stories from Kampala Junior Academy.', 'kja' );
	}
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( wp_trim_words( $desc, 32 ) ) . '">' . "\n";
	}

	// Minimal social cards.
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( wp_trim_words( $desc, 32 ) ) . '">' . "\n";
	}
	if ( is_singular() && has_post_thumbnail() ) {
		echo '<meta property="og:image" content="' . esc_url( get_the_post_thumbnail_url( null, 'large' ) ) . '">' . "\n";
	}
}
