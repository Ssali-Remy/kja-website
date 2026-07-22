<?php
/**
 * Single news/blog post.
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
			<p class="kja-single__meta"><?php echo esc_html( get_the_date() ); ?></p>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="kja-single__thumb">
				<?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
			</figure>
		<?php endif; ?>
		<div class="kja-entry">
			<?php the_content(); ?>
		</div>
	</article>

	<?php
	$related = new WP_Query( array(
		'posts_per_page'      => 3,
		'post__not_in'        => array( get_the_ID() ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
	if ( $related->have_posts() ) :
		?>
		<aside class="kja-related" aria-label="<?php esc_attr_e( 'More from the KJA blog', 'kja' ); ?>">
			<h2 class="kja-section-title"><?php esc_html_e( 'Read the latest from the KJA Blog', 'kja' ); ?></h2>
			<div class="kja-post-grid kja-post-grid--3">
				<?php
				while ( $related->have_posts() ) :
					$related->the_post();
					kja_post_card();
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</aside>
	<?php endif; ?>
<?php endwhile; ?>

<?php
get_footer();
