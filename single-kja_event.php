<?php
/**
 * Single event.
 *
 * @package KJA
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
	<?php kja_breadcrumbs(); ?>
	<article <?php post_class( 'kja-single' ); ?>>
		<header class="kja-single__header">
			<h1 class="kja-page-title"><?php the_title(); ?></h1>
			<p class="kja-single__meta">
				<?php
				$date_text = kja_event_date_text();
				$location  = get_post_meta( get_the_ID(), '_kja_event_location', true );
				echo esc_html( $date_text );
				if ( $location ) {
					echo esc_html( ' · ' . $location );
				}
				?>
			</p>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="kja-single__thumb"><?php the_post_thumbnail( 'large' ); ?></figure>
		<?php endif; ?>
		<div class="kja-entry">
			<?php the_content(); ?>
		</div>
		<p><a class="kja-link" href="<?php echo esc_url( get_post_type_archive_link( 'kja_event' ) ); ?>">&larr; <?php esc_html_e( 'Back to the calendar', 'kja' ); ?></a></p>
	</article>
<?php endwhile; ?>

<?php
get_footer();
