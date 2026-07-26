<?php
/**
 * Title: About — Founder, Vision & Mission
 * Slug: kja/about-founder
 * Categories: kja
 * Description: "About Us" section — founder story with photo, then Vision and Mission yellow cards.
 */
$img = function ( $f ) { return esc_url( get_template_directory_uri() . '/assets/img/photos/' . $f ); };
?>
<!-- wp:heading -->
<h2 class="wp-block-heading">About Us</h2>
<!-- /wp:heading -->

<!-- wp:columns {"verticalAlignment":"top"} -->
<div class="wp-block-columns are-vertically-aligned-top">
<!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Our Founder</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Mrs Mary Mulumba founded KJA. She is a dedicated teacher with 60+ years of experience in early childhood education.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Her dream is to give young learners a strong start based on:</p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul class="wp-block-list"><li>Quality facilities</li><li>Caring teaching staff</li><li>A holistic education</li></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $img( 'Kampala-Junior-Academy-Old-Campus.jpg' ); ?>" alt="The original Kampala Kindergarten campus, where KJA began"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"is-style-kja-yellow-card"} -->
<div class="wp-block-group is-style-kja-yellow-card">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Our Vision</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>To be an inclusive school that shapes children into future responsible leaders.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"is-style-kja-yellow-card"} -->
<div class="wp-block-group is-style-kja-yellow-card">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Our Mission</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>To encourage learners' natural inquisitiveness, creativity and motivation to learn.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
