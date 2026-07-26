<?php
/**
 * Title: Campus Grid (4 campuses)
 * Slug: kja/campus-grid
 * Categories: kja
 * Description: "KJA Campuses" — photo, name, programmes and link for each of the four campuses.
 */
$img = function ( $f ) { return esc_url( get_template_directory_uri() . '/assets/img/photos/' . $f ); };

$campuses = array(
	array( 'Kitante', 'Nursery school · Primary school', '/campus/kitante/', 'KJA-Kitante-Assembly.jpg' ),
	array( 'Najjanankumbi', 'Nursery school · Primary school', '/campus/najjanankumbi/', 'KJA-Najjanankumbi-P7.jpg' ),
	array( 'Makindye', 'Daycare · Nursery school', '/campus/makindye/', 'KJA-Makindye-Nursery-Pupils.jpg' ),
	array( 'Bunga', 'Daycare · Nursery school', '/campus/bunga/', 'KJA-Bunga-Nursery-Students-Public-Speaking.jpg' ),
);
?>
<!-- wp:heading -->
<h2 class="wp-block-heading">KJA Campuses</h2>
<!-- /wp:heading -->

<?php foreach ( array_chunk( $campuses, 2 ) as $row ) : ?>
<!-- wp:columns -->
<div class="wp-block-columns">
<?php foreach ( $row as $campus ) : list( $name, $programmes, $url, $photo ) = $campus; ?>
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $img( $photo ); ?>" alt="<?php echo esc_attr( 'Pupils at the KJA ' . $name . ' campus' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $name ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html( $programmes ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a class="kja-link" href="<?php echo esc_url( $url ); ?>">Explore our <?php echo esc_html( $name ); ?> Campus</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->
<?php endforeach; ?>
