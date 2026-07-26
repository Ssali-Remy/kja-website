<?php
/**
 * Title: Alumni — Share Your Experience Page
 * Slug: kja/alumni-form-page
 * Categories: kja
 * Description: Full "Share Your KJA Experience" page — alumni story form beside two photos.
 */
$img = function ( $f ) { return esc_url( get_template_directory_uri() . '/assets/img/photos/' . $f ); };
?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Share Your KJA Experience</h1>
<!-- /wp:heading -->

<!-- wp:columns {"verticalAlignment":"top"} -->
<div class="wp-block-columns are-vertically-aligned-top">
<!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%">
<!-- wp:shortcode -->
[kja_form type="alumni"]
<!-- /wp:shortcode -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $img( 'KJA-Alumni.jpg' ); ?>" alt="KJA alumni gathering"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $img( 'KJA-Najjanankumbi-P7-Girls.jpg' ); ?>" alt="KJA graduates"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
