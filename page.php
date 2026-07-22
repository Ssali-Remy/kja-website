<?php
/**
 * Default page template. All page layouts are built from KJA block
 * patterns inside the editor, so this template stays minimal.
 *
 * @package KJA
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
	<?php kja_breadcrumbs(); ?>
	<article <?php post_class( 'kja-page' ); ?>>
		<div class="kja-entry">
			<?php the_content(); ?>
		</div>
	</article>
<?php endwhile; ?>

<?php
get_footer();
