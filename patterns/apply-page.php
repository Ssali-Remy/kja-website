<?php
/**
 * Title: Apply Page (process, form, FAQs)
 * Slug: kja/apply-page
 * Categories: kja
 * Description: Full Apply page — hero photo, the application process, the admissions inquiry form and FAQ accordion.
 */
$img = function ( $f ) { return esc_url( get_template_directory_uri() . '/assets/img/photos/' . $f ); };
?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Apply to Kampala Junior Academy</h1>
<!-- /wp:heading -->

<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $img( 'KJA-Pupils-Sports-Day.jpg' ); ?>" alt="Pupils at Kampala Junior Academy"/></figure>
<!-- /wp:image -->

<!-- wp:heading -->
<h2 class="wp-block-heading">The Application Process</h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true} -->
<ol class="wp-block-list"><li>Complete the application online or in person at one of our campuses.</li><li>Pay the appropriate application fee.</li><li>Visit one of the campuses, in person, with your child(ren).</li></ol>
<!-- /wp:list -->

<!-- wp:heading {"level":2,"anchor":"inquiry"} -->
<h2 class="wp-block-heading" id="inquiry">Start the KJA Application</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Fill in the inquiry form below and our admissions team will guide you through the next steps.</p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[kja_form type="inquiry"]
<!-- /wp:shortcode -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Frequently asked Questions</h2>
<!-- /wp:heading -->

<!-- wp:details {"className":"is-style-kja-faq"} -->
<details class="wp-block-details is-style-kja-faq"><summary>How much is the application fee?</summary><!-- wp:paragraph -->
<p>The one-time, non-refundable admission fee is UGX 50,000 at the Kitante and Najjanankumbi campuses, and UGX 30,000 at the Bunga and Makindye campuses.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-kja-faq"} -->
<details class="wp-block-details is-style-kja-faq"><summary>What happens at the campus visit?</summary><!-- wp:paragraph -->
<p>You and your child will tour the campus, meet our teachers, and your child may take part in a short, friendly readiness assessment.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-kja-faq"} -->
<details class="wp-block-details is-style-kja-faq"><summary>When is the best time to apply?</summary><!-- wp:paragraph -->
<p>Applications are open all year round, but places fill quickly before the start of each term — apply early to secure a place.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"is-style-kja-faq"} -->
<details class="wp-block-details is-style-kja-faq"><summary>When can I expect a decision?</summary><!-- wp:paragraph -->
<p>Most families receive a decision within one week of the campus visit.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
