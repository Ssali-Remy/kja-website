<?php
/**
 * Title: Leadership Team (staff bios)
 * Slug: kja/leadership-team
 * Categories: kja
 * Description: "Our Leadership Team" — photo, name and role for each staff member. Duplicate a column to add someone.
 */
$img = function ( $f ) { return esc_url( get_template_directory_uri() . '/assets/img/photos/' . $f ); };

$people = array(
	array( 'Andrew Mulumba', 'Managing Director', 'KJA-Managing-Director.jpg' ),
	array( 'Twaha Musiime', 'School Principal', 'KJA-Twaha-Musiime.jpg' ),
	array( 'Mubarak Masandha', 'Deputy HeadTeacher / Academics', 'KJA-Mubarak-Masandah.jpg' ),
	array( 'Faridah Nanyonga', 'Head Nursery', 'KJA-Faridah-Nanyonga.jpg' ),
);
?>
<!-- wp:heading -->
<h2 class="wp-block-heading">Our Leadership Team</h2>
<!-- /wp:heading -->

<?php foreach ( array_chunk( $people, 2 ) as $row ) : ?>
<!-- wp:columns -->
<div class="wp-block-columns">
<?php foreach ( $row as $person ) : list( $name, $role, $photo ) = $person; ?>
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $img( $photo ); ?>" alt="<?php echo esc_attr( $name . ', ' . $role ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $name ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html( $role ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->
<?php endforeach; ?>
