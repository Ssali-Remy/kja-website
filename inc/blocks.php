<?php
/**
 * Block pattern category + block styles.
 * Pattern files in /patterns are auto-registered by WordPress (6.0+).
 *
 * @package KJA
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'kja_register_pattern_category' );
function kja_register_pattern_category() {
	register_block_pattern_category( 'kja', array(
		'label' => __( 'KJA Sections', 'kja' ),
	) );
}

add_action( 'init', 'kja_register_block_styles' );
function kja_register_block_styles() {
	// Yellow highlight card (stats, campus culture, vision/mission).
	register_block_style( 'core/group', array(
		'name'  => 'kja-yellow-card',
		'label' => __( 'KJA Yellow Card', 'kja' ),
	) );
	// Black card with yellow heading (heritage timeline, curriculum stages).
	register_block_style( 'core/group', array(
		'name'  => 'kja-black-card',
		'label' => __( 'KJA Black Card', 'kja' ),
	) );
	// Plain white card with border/shadow.
	register_block_style( 'core/group', array(
		'name'  => 'kja-card',
		'label' => __( 'KJA White Card', 'kja' ),
	) );
	// Fees table styling (black header row, yellow header text).
	register_block_style( 'core/table', array(
		'name'  => 'kja-fees',
		'label' => __( 'KJA Fees Table', 'kja' ),
	) );
	// Accordion look for the details block (FAQ).
	register_block_style( 'core/details', array(
		'name'  => 'kja-faq',
		'label' => __( 'KJA FAQ Item', 'kja' ),
	) );
	// Buttons.
	register_block_style( 'core/button', array(
		'name'  => 'kja-black',
		'label' => __( 'KJA Black', 'kja' ),
	) );
	register_block_style( 'core/button', array(
		'name'  => 'kja-yellow',
		'label' => __( 'KJA Yellow', 'kja' ),
	) );
}
