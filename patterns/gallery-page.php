<?php
/**
 * Title: Gallery Page
 * Slug: kja/gallery-page
 * Categories: kja
 * Description: Campus life photo gallery. Click any image to replace it; add more via the + button inside the gallery.
 */
$img = function ( $f ) { return esc_url( get_template_directory_uri() . '/assets/img/photos/' . $f ); };

$photos = array(
	array( 'KJA-Pupils-Uganda-Cultural-Dance-Girls.jpg', 'Pupils performing a Ugandan cultural dance' ),
	array( 'KJA-Sports-Race.jpg', 'Sports day sack race' ),
	array( 'KJA-Sports-Swimming-Girls.jpg', 'Swimming lessons at KJA' ),
	array( 'KJA-2023-Boys-Football-Huddle.jpg', 'The boys\' football team in a huddle' ),
	array( 'KJA-Clubs-Chess.jpg', 'Chess club' ),
	array( 'KJA-Clubs-Robotics.jpg', 'Robotics club' ),
	array( 'KJA-Clubs-Scouts-Guides.jpg', 'Scouts and guides' ),
	array( 'KJA-Club-Knitting-Girls.jpg', 'Knitting club' ),
	array( 'KJA-Nursery-Arts-Painting.jpg', 'Nursery pupils painting in art class' ),
	array( 'KJA-Najjanankumbi-Nativity-Dance.jpg', 'The nativity play at Najjanankumbi' ),
	array( 'KJA-Farm-Field-Trip.jpg', 'Pupils on a farm field trip' ),
	array( 'KJA-Public-Speaking.jpg', 'Public speaking practice' ),
);
?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Gallery</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Campus life at Kampala Junior Academy — academics, performing arts, sports and leadership.</p>
<!-- /wp:paragraph -->

<!-- wp:gallery {"columns":3,"linkTo":"none"} -->
<figure class="wp-block-gallery has-nested-images columns-3 is-cropped">
<?php foreach ( $photos as $p ) : ?>
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $img( $p[0] ); ?>" alt="<?php echo esc_attr( $p[1] ); ?>"/></figure>
<!-- /wp:image -->
<?php endforeach; ?>
</figure>
<!-- /wp:gallery -->
