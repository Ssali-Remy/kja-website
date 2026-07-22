<?php
/**
 * Custom post types:
 *  - kja_event      → School Calendar (public, staff-editable).
 *  - kja_submission → Form submissions (admin-only storage, no front end).
 *
 * @package KJA
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'kja_register_post_types' );
function kja_register_post_types() {

	register_post_type( 'kja_event', array(
		'labels'       => array(
			'name'          => __( 'Events', 'kja' ),
			'singular_name' => __( 'Event', 'kja' ),
			'add_new_item'  => __( 'Add New Event', 'kja' ),
			'edit_item'     => __( 'Edit Event', 'kja' ),
			'menu_name'     => __( 'Calendar', 'kja' ),
		),
		'public'       => true,
		'has_archive'  => 'calendar',
		'rewrite'      => array( 'slug' => 'events', 'with_front' => false ),
		'menu_icon'    => 'dashicons-calendar-alt',
		'menu_position'=> 21,
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest' => true,
	) );

	register_post_type( 'kja_submission', array(
		'labels'          => array(
			'name'          => __( 'Form Submissions', 'kja' ),
			'singular_name' => __( 'Submission', 'kja' ),
			'edit_item'     => __( 'View Submission', 'kja' ),
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 22,
		'supports'        => array( 'title' ),
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
}

// Calendar archive: upcoming events first, ordered by event date.
add_action( 'pre_get_posts', 'kja_event_archive_order' );
function kja_event_archive_order( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'kja_event' ) ) {
		return;
	}
	$query->set( 'meta_key', '_kja_event_date' );
	$query->set( 'orderby', 'meta_value' );
	$query->set( 'order', 'ASC' );
	$query->set( 'posts_per_page', 24 );
	// Hide events older than yesterday. Dates are stored as Y-m-d, so plain
	// string comparison is chronological (and portable across DB engines).
	$query->set( 'meta_query', array(
		array(
			'key'     => '_kja_event_date',
			'value'   => gmdate( 'Y-m-d', time() - DAY_IN_SECONDS ),
			'compare' => '>=',
		),
	) );
}

// ---- Admin list columns ---------------------------------------------------

add_filter( 'manage_kja_event_posts_columns', 'kja_event_columns' );
function kja_event_columns( $cols ) {
	$cols['kja_date']     = __( 'Event date', 'kja' );
	$cols['kja_location'] = __( 'Location', 'kja' );
	return $cols;
}
add_action( 'manage_kja_event_posts_custom_column', 'kja_event_column_content', 10, 2 );
function kja_event_column_content( $col, $post_id ) {
	if ( 'kja_date' === $col ) {
		$d = get_post_meta( $post_id, '_kja_event_date', true );
		echo $d ? esc_html( date_i18n( get_option( 'date_format' ), strtotime( $d ) ) ) : '&mdash;';
	}
	if ( 'kja_location' === $col ) {
		echo esc_html( get_post_meta( $post_id, '_kja_event_location', true ) ?: '—' );
	}
}

add_filter( 'manage_kja_submission_posts_columns', 'kja_submission_columns' );
function kja_submission_columns( $cols ) {
	return array(
		'cb'        => $cols['cb'],
		'title'     => __( 'Submission', 'kja' ),
		'kja_type'  => __( 'Form', 'kja' ),
		'kja_email' => __( 'Email', 'kja' ),
		'kja_phone' => __( 'Phone', 'kja' ),
		'date'      => __( 'Received', 'kja' ),
	);
}
add_action( 'manage_kja_submission_posts_custom_column', 'kja_submission_column_content', 10, 2 );
function kja_submission_column_content( $col, $post_id ) {
	$map = array(
		'kja_type'  => '_kja_form_type',
		'kja_email' => '_kja_email',
		'kja_phone' => '_kja_phone',
	);
	if ( isset( $map[ $col ] ) ) {
		echo esc_html( get_post_meta( $post_id, $map[ $col ], true ) ?: '—' );
	}
}

// Read-only detail view for a submission.
add_action( 'add_meta_boxes_kja_submission', 'kja_submission_metabox' );
function kja_submission_metabox() {
	add_meta_box( 'kja-submission-data', __( 'Submitted Data', 'kja' ), 'kja_submission_metabox_render', 'kja_submission', 'normal', 'high' );
}
function kja_submission_metabox_render( $post ) {
	$data = get_post_meta( $post->ID, '_kja_fields', true );
	if ( ! is_array( $data ) || ! $data ) {
		echo '<p>' . esc_html__( 'No data.', 'kja' ) . '</p>';
		return;
	}
	echo '<table class="widefat striped"><tbody>';
	foreach ( $data as $label => $value ) {
		printf(
			'<tr><th style="width:220px;text-align:left;vertical-align:top">%s</th><td>%s</td></tr>',
			esc_html( $label ),
			nl2br( esc_html( $value ) )
		);
	}
	echo '</tbody></table>';
}
