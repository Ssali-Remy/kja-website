<?php
/**
 * Meta boxes: per-page options (hide the yellow CTA band) and event details.
 *
 * @package KJA
 */

defined( 'ABSPATH' ) || exit;

add_action( 'add_meta_boxes', 'kja_add_meta_boxes' );
function kja_add_meta_boxes() {
	add_meta_box( 'kja-page-options', __( 'KJA Page Options', 'kja' ), 'kja_page_options_render', array( 'page', 'post' ), 'side' );
	add_meta_box( 'kja-event-details', __( 'Event Details', 'kja' ), 'kja_event_details_render', 'kja_event', 'side', 'high' );
}

function kja_page_options_render( $post ) {
	wp_nonce_field( 'kja_meta', 'kja_meta_nonce' );
	$hidden = get_post_meta( $post->ID, '_kja_hide_cta', true );
	?>
	<label>
		<input type="checkbox" name="kja_hide_cta" value="1" <?php checked( $hidden, '1' ); ?>>
		<?php esc_html_e( 'Hide the yellow "Enrol Your Child" band on this page', 'kja' ); ?>
	</label>
	<?php
}

function kja_event_details_render( $post ) {
	wp_nonce_field( 'kja_meta', 'kja_meta_nonce' );
	$date     = get_post_meta( $post->ID, '_kja_event_date', true );
	$end      = get_post_meta( $post->ID, '_kja_event_end', true );
	$location = get_post_meta( $post->ID, '_kja_event_location', true );
	?>
	<p>
		<label for="kja_event_date"><strong><?php esc_html_e( 'Date', 'kja' ); ?></strong></label><br>
		<input type="date" id="kja_event_date" name="kja_event_date" value="<?php echo esc_attr( $date ); ?>" required>
	</p>
	<p>
		<label for="kja_event_end"><strong><?php esc_html_e( 'End date (optional)', 'kja' ); ?></strong></label><br>
		<input type="date" id="kja_event_end" name="kja_event_end" value="<?php echo esc_attr( $end ); ?>">
	</p>
	<p>
		<label for="kja_event_location"><strong><?php esc_html_e( 'Location', 'kja' ); ?></strong></label><br>
		<input type="text" id="kja_event_location" name="kja_event_location" value="<?php echo esc_attr( $location ); ?>" placeholder="<?php esc_attr_e( 'e.g. Kitante Campus', 'kja' ); ?>" style="width:100%">
	</p>
	<?php
}

add_action( 'save_post', 'kja_save_meta' );
function kja_save_meta( $post_id ) {
	if ( ! isset( $_POST['kja_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['kja_meta_nonce'] ), 'kja_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['kja_hide_cta'] ) ) {
		update_post_meta( $post_id, '_kja_hide_cta', '1' );
	} elseif ( in_array( get_post_type( $post_id ), array( 'page', 'post' ), true ) ) {
		delete_post_meta( $post_id, '_kja_hide_cta' );
	}

	foreach ( array( 'kja_event_date', 'kja_event_end', 'kja_event_location' ) as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			$value = sanitize_text_field( wp_unslash( $_POST[ $field ] ) );
			if ( $value ) {
				update_post_meta( $post_id, '_' . $field, $value );
			} else {
				delete_post_meta( $post_id, '_' . $field );
			}
		}
	}
}

/** Pretty event date range for templates. */
function kja_event_date_text( $post_id = 0 ) {
	$post_id = $post_id ?: get_the_ID();
	$date    = get_post_meta( $post_id, '_kja_event_date', true );
	if ( ! $date ) {
		return '';
	}
	$fmt = get_option( 'date_format' );
	$out = date_i18n( $fmt, strtotime( $date ) );
	$end = get_post_meta( $post_id, '_kja_event_end', true );
	if ( $end && $end !== $date ) {
		$out .= ' – ' . date_i18n( $fmt, strtotime( $end ) );
	}
	return $out;
}
