<?php
/**
 * Title: Gallery Page
 * Slug: kja/gallery-page
 * Categories: kja
 * Description: Campus life photo gallery. Click any image to replace it; add more via the + button inside the gallery.
 */
$ph = esc_url( get_template_directory_uri() . '/assets/img/placeholder-4x3.svg' );
?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Gallery</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Campus life at Kampala Junior Academy — academics, performing arts, sports and leadership.</p>
<!-- /wp:paragraph -->

<!-- wp:gallery {"columns":3,"linkTo":"none"} -->
<figure class="wp-block-gallery has-nested-images columns-3 is-cropped">
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $ph; ?>" alt="Placeholder — replace with a campus photo"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $ph; ?>" alt="Placeholder — replace with a campus photo"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $ph; ?>" alt="Placeholder — replace with a campus photo"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $ph; ?>" alt="Placeholder — replace with a campus photo"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $ph; ?>" alt="Placeholder — replace with a campus photo"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $ph; ?>" alt="Placeholder — replace with a campus photo"/></figure>
<!-- /wp:image -->
</figure>
<!-- /wp:gallery -->
