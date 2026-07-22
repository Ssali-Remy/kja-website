<?php
/**
 * 404 template.
 *
 * @package KJA
 */

get_header();
?>

<?php kja_breadcrumbs(); ?>

<div class="kja-card kja-404">
	<h1 class="kja-page-title"><?php esc_html_e( 'Page not found', 'kja' ); ?></h1>
	<p><?php esc_html_e( 'Sorry, we could not find that page. It may have moved.', 'kja' ); ?></p>
	<p>
		<a class="kja-btn kja-btn--black" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the homepage', 'kja' ); ?></a>
		<a class="kja-btn kja-btn--yellow" href="<?php echo esc_url( kja_opt( 'apply_url', '/apply/' ) ); ?>"><?php echo esc_html( kja_opt( 'cta_btn_label', __( 'Apply to KJA Today', 'kja' ) ) ); ?></a>
	</p>
	<?php get_search_form(); ?>
</div>

<?php
get_footer();
