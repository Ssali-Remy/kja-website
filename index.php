<?php
/**
 * Blog index / generic archive fallback: news post cards.
 *
 * @package KJA
 */

get_header();
?>

<?php kja_breadcrumbs(); ?>

<header class="kja-archive-header">
	<h1 class="kja-page-title">
		<?php
		if ( is_home() ) {
			$blog_page = get_option( 'page_for_posts' );
			echo $blog_page ? esc_html( get_the_title( $blog_page ) ) : esc_html__( 'News & Blog', 'kja' );
		} elseif ( is_search() ) {
			printf( esc_html__( 'Search results for “%s”', 'kja' ), esc_html( get_search_query() ) );
		} else {
			echo wp_kses_post( get_the_archive_title() );
		}
		?>
	</h1>
</header>

<?php if ( have_posts() ) : ?>
	<div class="kja-post-grid">
		<?php
		while ( have_posts() ) :
			the_post();
			kja_post_card();
		endwhile;
		?>
	</div>
	<nav class="kja-pagination" aria-label="<?php esc_attr_e( 'Posts pagination', 'kja' ); ?>">
		<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
	</nav>
<?php else : ?>
	<div class="kja-card kja-empty">
		<p><?php esc_html_e( 'Nothing here yet — check back soon!', 'kja' ); ?></p>
	</div>
<?php endif; ?>

<?php
get_footer();
