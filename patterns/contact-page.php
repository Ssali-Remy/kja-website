<?php
/**
 * Title: Contact Page (form + campus cards)
 * Slug: kja/contact-page
 * Categories: kja
 * Description: Full Contact page — contact form beside a photo, then a contact card for each campus.
 */
$img = function ( $f ) { return esc_url( get_template_directory_uri() . '/assets/img/photos/' . $f ); };

$campuses = array(
	array( 'Kitante Campus', 'Plot 6A, Yusuf Lule Road, Kampala', '+256 39 2700370' ),
	array( 'Najjanankumbi Campus', 'Kaggwa Road, Najjanankumbi, Kampala', '+256 414 699 282' ),
	array( 'Bunga Campus', 'Nadduli Rd, Bunga, Kampala', '[+256 xxx xxx xxx]' ),
	array( 'Makindye Campus', 'Plot 42 and 43, Salaama Rd, Kampala', '+256 782 456126' ),
);
?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Contact Us</h1>
<!-- /wp:heading -->

<!-- wp:columns {"verticalAlignment":"top"} -->
<div class="wp-block-columns are-vertically-aligned-top">
<!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%">
<!-- wp:shortcode -->
[kja_form type="contact"]
<!-- /wp:shortcode -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $img( 'KJA-Najjanankumbi-Presentation-Girl-Boy.jpg' ); ?>" alt="Pupils presenting at Kampala Junior Academy"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<?php foreach ( $campuses as $campus ) : list( $name, $address, $phone ) = $campus; ?>
<!-- wp:group {"className":"is-style-kja-card"} -->
<div class="wp-block-group is-style-kja-card">
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html( $name ); ?></h2>
<!-- /wp:heading -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Address</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html( $address ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Phone Number</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html( $phone ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
<?php endforeach; ?>
