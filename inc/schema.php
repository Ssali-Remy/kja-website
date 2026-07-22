<?php
/**
 * schema.org structured data: EducationalOrganization (site-wide, printed
 * on the front page), plus NewsArticle on posts and Event on events.
 *
 * @package KJA
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', 'kja_schema_jsonld', 20 );
function kja_schema_jsonld() {
	$schema = null;

	if ( is_front_page() ) {
		$same_as = array();
		foreach ( kja_social_networks() as $key => $label ) {
			$url = kja_opt( 'social_' . $key );
			if ( $url ) {
				$same_as[] = esc_url_raw( $url );
			}
		}
		$schema = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'EducationalOrganization',
			'name'        => get_bloginfo( 'name' ),
			'url'         => home_url( '/' ),
			'logo'        => KJA_URI . '/assets/img/kja-logo.png',
			'slogan'      => kja_opt( 'footer_tagline', 'For Future Leaders' ),
			'foundingDate'=> '1993',
			'address'     => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => 'Plot 6A, Yusuf Lule Road',
				'addressLocality' => 'Kampala',
				'addressCountry'  => 'UG',
			),
			'department'  => array(
				array( '@type' => 'School', 'name' => 'Kampala Junior Academy — Kitante', 'address' => array( '@type' => 'PostalAddress', 'streetAddress' => 'Plot 6A, Yusuf Lule Road', 'addressLocality' => 'Kampala', 'addressCountry' => 'UG' ), 'telephone' => '+256392700370' ),
				array( '@type' => 'School', 'name' => 'Kampala Junior Academy — Najjanankumbi', 'address' => array( '@type' => 'PostalAddress', 'streetAddress' => 'Kaggwa Road, Najjanankumbi', 'addressLocality' => 'Kampala', 'addressCountry' => 'UG' ), 'telephone' => '+256414699282' ),
				array( '@type' => 'School', 'name' => 'Kampala Junior Academy — Bunga', 'address' => array( '@type' => 'PostalAddress', 'streetAddress' => 'Nadduli Road, Bunga', 'addressLocality' => 'Kampala', 'addressCountry' => 'UG' ) ),
				array( '@type' => 'School', 'name' => 'Kampala Junior Academy — Makindye', 'address' => array( '@type' => 'PostalAddress', 'streetAddress' => 'Plot 42 and 43, Salaama Road', 'addressLocality' => 'Kampala', 'addressCountry' => 'UG' ), 'telephone' => '+256782456126' ),
			),
		);
		if ( $same_as ) {
			$schema['sameAs'] = $same_as;
		}
	} elseif ( is_singular( 'post' ) ) {
		$schema = array(
			'@context'      => 'https://schema.org',
			'@type'         => 'NewsArticle',
			'headline'      => get_the_title(),
			'datePublished' => get_the_date( 'c' ),
			'dateModified'  => get_the_modified_date( 'c' ),
			'author'        => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ) ),
			'publisher'     => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ), 'logo' => array( '@type' => 'ImageObject', 'url' => KJA_URI . '/assets/img/kja-logo.png' ) ),
			'mainEntityOfPage' => get_permalink(),
		);
		if ( has_post_thumbnail() ) {
			$schema['image'] = get_the_post_thumbnail_url( null, 'large' );
		}
	} elseif ( is_singular( 'kja_event' ) ) {
		$date = get_post_meta( get_the_ID(), '_kja_event_date', true );
		if ( $date ) {
			$schema = array(
				'@context'  => 'https://schema.org',
				'@type'     => 'Event',
				'name'      => get_the_title(),
				'startDate' => $date,
				'location'  => array(
					'@type'   => 'Place',
					'name'    => get_post_meta( get_the_ID(), '_kja_event_location', true ) ?: get_bloginfo( 'name' ),
					'address' => 'Kampala, Uganda',
				),
				'organizer' => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ), 'url' => home_url( '/' ) ),
			);
			$end = get_post_meta( get_the_ID(), '_kja_event_end', true );
			if ( $end ) {
				$schema['endDate'] = $end;
			}
		}
	}

	if ( $schema ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}
