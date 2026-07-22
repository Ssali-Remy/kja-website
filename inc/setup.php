<?php
/**
 * Theme setup: supports, menus, image sizes.
 *
 * @package KJA
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'kja_setup' );
function kja_setup() {
	load_theme_textdomain( 'kja' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 96,
		'width'       => 96,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus( array(
		'primary'      => __( 'Primary Menu (sidebar / mobile drawer)', 'kja' ),
		'footer-about' => __( 'Footer — About column', 'kja' ),
		'footer-media' => __( 'Footer — Media column', 'kja' ),
	) );

	// 4:3 card images used across the design.
	add_image_size( 'kja-card', 800, 600, true );
	add_image_size( 'kja-card-small', 480, 360, true );
}

// Sensible archive behaviour: posts act as "News / Blog".
add_action( 'init', 'kja_post_label_tweaks' );
function kja_post_label_tweaks() {
	$labels                = get_post_type_object( 'post' )->labels;
	$labels->name          = __( 'News & Blog', 'kja' );
	$labels->menu_name     = __( 'News & Blog', 'kja' );
	$labels->singular_name = __( 'Post', 'kja' );
}

// Allow SVG uploads for admins only (logo/placeholder swaps).
add_filter( 'upload_mimes', 'kja_allow_svg_for_admins' );
function kja_allow_svg_for_admins( $mimes ) {
	if ( current_user_can( 'manage_options' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	}
	return $mimes;
}
