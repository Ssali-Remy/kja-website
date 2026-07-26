<?php
/**
 * Title: Text Card + Two Photos
 * Slug: kja/feature-images
 * Categories: kja
 * Description: A white card with a short list next to two photos ("A school where children grow through…").
 */
$img = function ( $f ) { return esc_url( get_template_directory_uri() . '/assets/img/photos/' . $f ); };
?>
<!-- wp:columns {"verticalAlignment":"top"} -->
<div class="wp-block-columns are-vertically-aligned-top">
<!-- wp:column {"width":"32%"} -->
<div class="wp-block-column" style="flex-basis:32%">
<!-- wp:group {"className":"is-style-kja-card"} -->
<div class="wp-block-group is-style-kja-card">
<!-- wp:paragraph -->
<p>A school where children grow through:</p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul class="wp-block-list"><li>Academics</li><li>Performing Arts</li><li>Sports</li><li>Leadership</li></ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $img( 'KJA-Pupils-Uganda-Cultural-Dance.jpg' ); ?>" alt="Pupils performing on stage"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $img( 'KJA-Sports-Race.jpg' ); ?>" alt="Pupils playing sports"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
