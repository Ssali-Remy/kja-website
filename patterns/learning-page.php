<?php
/**
 * Title: Learning Page (Academics / Arts / Sports / Leadership)
 * Slug: kja/learning-page
 * Categories: kja
 * Description: Generic learning-area page — intro with photo, highlights and detail sections. Reused for Academics, Arts & Culture, Sports, and Leadership & Service.
 */
$img = function ( $f ) { return esc_url( get_template_directory_uri() . '/assets/img/photos/' . $f ); };
?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Academics at KJA</h1>
<!-- /wp:heading -->

<!-- wp:columns {"verticalAlignment":"top"} -->
<div class="wp-block-columns are-vertically-aligned-top">
<!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%">
<!-- wp:paragraph -->
<p>Replace this placeholder with the final copy. Keep it to two or three short paragraphs describing this learning area, who it is for, and what makes KJA's approach special.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Aim for roughly this length so the layout stays balanced when the real copy is dropped in — around forty to sixty words per paragraph works well next to the photo.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $img( 'KJA-Mathematics-P7-Girl-Boy.jpg' ); ?>" alt="Pupils learning"/></figure>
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
<h3 class="wp-block-heading">Highlight One</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>One sentence about this highlight.</p>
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
<h3 class="wp-block-heading">Highlight Two</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>One sentence about this highlight.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:heading -->
<h2 class="wp-block-heading">What Your Child Will Experience</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><li>Replace with programme detail one.</li><li>Replace with programme detail two.</li><li>Replace with programme detail three.</li><li>Replace with programme detail four.</li></ul>
<!-- /wp:list -->
