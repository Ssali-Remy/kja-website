<?php
/**
 * School calendar: upcoming events, soonest first (ordering handled in
 * inc/cpt.php via pre_get_posts).
 *
 * @package KJA
 */

get_header();
?>

<?php kja_breadcrumbs(); ?>

<header class="kja-archive-header">
	<h1 class="kja-page-title"><?php esc_html_e( 'School Calendar', 'kja' ); ?></h1>
	<p class="kja-archive-intro"><?php esc_html_e( 'Upcoming events, term dates and activities at Kampala Junior Academy.', 'kja' ); ?></p>
</header>

<?php if ( have_posts() ) : ?>
	<div class="kja-event-list">
		<?php
		while ( have_posts() ) :
			the_post();
			$date_text = kja_event_date_text();
			$location  = get_post_meta( get_the_ID(), '_kja_event_location', true );
			?>
			<article class="kja-card kja-event">
				<div class="kja-event__date-badge">
					<?php
					$d = get_post_meta( get_the_ID(), '_kja_event_date', true );
					if ( $d ) {
						echo '<span class="kja-event__day">' . esc_html( date_i18n( 'j', strtotime( $d ) ) ) . '</span>';
						echo '<span class="kja-event__month">' . esc_html( date_i18n( 'M', strtotime( $d ) ) ) . '</span>';
					}
					?>
				</div>
				<div class="kja-event__body">
					<h2 class="kja-event__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p class="kja-event__meta">
						<?php if ( $date_text ) : ?><span><?php echo esc_html( $date_text ); ?></span><?php endif; ?>
						<?php if ( $location ) : ?><span> · <?php echo esc_html( $location ); ?></span><?php endif; ?>
					</p>
					<?php if ( has_excerpt() ) : ?>
						<p class="kja-event__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
	<nav class="kja-pagination" aria-label="<?php esc_attr_e( 'Events pagination', 'kja' ); ?>">
		<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
	</nav>
<?php else : ?>
	<div class="kja-card kja-empty">
		<p><?php esc_html_e( 'No upcoming events at the moment — check back soon!', 'kja' ); ?></p>
	</div>
<?php endif; ?>

<?php
get_footer();
