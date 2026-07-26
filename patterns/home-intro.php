<?php
/**
 * Title: Home — Intro (heading, welcome card, photos)
 * Slug: kja/home-intro
 * Categories: kja
 * Description: Homepage opener — school name + tagline, a welcome card with bullet points and two photos.
 */
$img = function ( $f ) { return esc_url( get_template_directory_uri() . '/assets/img/photos/' . $f ); };
?>
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group">

<!-- wp:columns {"verticalAlignment":"bottom"} -->
<div class="wp-block-columns are-vertically-aligned-bottom">
<!-- wp:column {"verticalAlignment":"bottom","width":"66%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:66%">
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Kampala Junior Academy</h1>
<!-- /wp:heading -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom">
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><strong>Educating Leaders Since 1993</strong></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:columns {"verticalAlignment":"top"} -->
<div class="wp-block-columns are-vertically-aligned-top">
<!-- wp:column {"width":"32%"} -->
<div class="wp-block-column" style="flex-basis:32%">
<!-- wp:group {"className":"is-style-kja-card"} -->
<div class="wp-block-group is-style-kja-card">
<!-- wp:paragraph -->
<p>Kampala Junior Academy (KJA) is a leading private school in Uganda, offering:</p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul class="wp-block-list"><li>Daycare</li><li>Nursery education</li><li>Primary education</li></ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $img( 'KJA-Girl-Studying.jpg' ); ?>" alt="Pupils learning at Kampala Junior Academy"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $img( 'KJA-Student-Studying.jpg' ); ?>" alt="A classroom at Kampala Junior Academy"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->
