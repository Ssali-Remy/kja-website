<?php
/**
 * Render helpers used by header.php / footer.php / templates.
 *
 * @package KJA
 */

defined( 'ABSPATH' ) || exit;

/** Site logo: custom logo if set, else the bundled KJA logo. */
function kja_logo_img( $class = '' ) {
	$custom = get_custom_logo();
	if ( $custom ) {
		echo $custom; // phpcs:ignore WordPress.Security.EscapeOutput -- core output.
		return;
	}
	printf(
		'<img class="%s" src="%s" alt="%s" width="72" height="72" loading="eager" decoding="async">',
		esc_attr( $class ),
		esc_url( KJA_URI . '/assets/img/kja-logo.png' ),
		esc_attr( get_bloginfo( 'name' ) . ' logo' )
	);
}

/** Announcement bar (top of every page). */
function kja_announcement_bar() {
	if ( ! kja_opt( 'announce_show', 1 ) ) {
		return;
	}
	$text  = kja_opt( 'announce_text', __( '2026 Kampala Junior Academy admissions are open. Enroll your child now!', 'kja' ) );
	$label = kja_opt( 'announce_btn_label', __( 'Apply to KJA Today', 'kja' ) );
	$url   = kja_opt( 'announce_btn_url', '/apply/' );
	if ( ! $text ) {
		return;
	}
	?>
	<div class="kja-announce" role="region" aria-label="<?php esc_attr_e( 'Announcement', 'kja' ); ?>">
		<p class="kja-announce__text"><?php echo esc_html( $text ); ?></p>
		<?php if ( $label && $url ) : ?>
			<a class="kja-btn kja-btn--yellow kja-btn--sm kja-announce__btn" href="<?php echo esc_url( $url ); ?>">
				<?php echo esc_html( $label ); ?>
				<span class="kja-btn__arrow" aria-hidden="true">&rarr;</span>
			</a>
		<?php endif; ?>
	</div>
	<?php
}

/** Breadcrumbs (pill style, per mockups). Skipped on the front page. */
function kja_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	$crumbs   = array();
	$crumbs[] = array( __( 'Home', 'kja' ), home_url( '/' ) );

	if ( is_singular( 'post' ) ) {
		$blog = get_option( 'page_for_posts' );
		if ( $blog ) {
			$crumbs[] = array( get_the_title( $blog ), get_permalink( $blog ) );
		}
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_singular( 'kja_event' ) ) {
		$crumbs[] = array( __( 'Calendar', 'kja' ), get_post_type_archive_link( 'kja_event' ) );
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_page() ) {
		$ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
		foreach ( $ancestors as $a ) {
			$crumbs[] = array( get_the_title( $a ), get_permalink( $a ) );
		}
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_home() ) {
		$crumbs[] = array( __( 'Blog', 'kja' ), '' );
	} elseif ( is_post_type_archive( 'kja_event' ) ) {
		$crumbs[] = array( __( 'Calendar', 'kja' ), '' );
	} elseif ( is_archive() ) {
		$crumbs[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
	} elseif ( is_search() ) {
		$crumbs[] = array( __( 'Search', 'kja' ), '' );
	} elseif ( is_404() ) {
		$crumbs[] = array( __( 'Page not found', 'kja' ), '' );
	}

	if ( count( $crumbs ) < 2 ) {
		return;
	}
	echo '<nav class="kja-crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'kja' ) . '"><ol class="kja-crumbs__list">';
	$last = count( $crumbs ) - 1;
	foreach ( $crumbs as $i => $c ) {
		echo '<li class="kja-crumbs__item">';
		if ( $c[1] && $i !== $last ) {
			echo '<a class="kja-crumbs__pill" href="' . esc_url( $c[1] ) . '">' . esc_html( $c[0] ) . '</a>';
		} else {
			echo '<span class="kja-crumbs__pill" aria-current="page">' . esc_html( $c[0] ) . '</span>';
		}
		echo '</li>';
	}
	echo '</ol></nav>';
}

/** Yellow "Enrol Your Child at KJA" band above the footer. */
function kja_enrol_cta_band() {
	if ( is_singular() && get_post_meta( get_the_ID(), '_kja_hide_cta', true ) ) {
		return;
	}
	$heading = kja_opt( 'cta_heading', __( 'Enrol Your Child at KJA', 'kja' ) );
	$text    = kja_opt( 'cta_text', __( 'Kampala Junior Academy educates the future leaders of tomorrow.', 'kja' ) );
	$label   = kja_opt( 'cta_btn_label', __( 'Apply to KJA Today', 'kja' ) );
	$url     = kja_opt( 'apply_url', '/apply/' );
	?>
	<section class="kja-cta-band" aria-label="<?php esc_attr_e( 'Enrolment call to action', 'kja' ); ?>">
		<div class="kja-cta-band__inner">
			<div class="kja-cta-band__copy">
				<h2 class="kja-cta-band__heading"><?php echo esc_html( $heading ); ?></h2>
				<p class="kja-cta-band__text"><?php echo esc_html( $text ); ?></p>
				<a class="kja-btn kja-btn--black" href="<?php echo esc_url( $url ); ?>">
					<svg class="kja-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
					<?php echo esc_html( $label ); ?>
				</a>
			</div>
			<div class="kja-cta-band__media">
				<img src="<?php echo esc_url( KJA_URI . '/assets/img/photos/KJA-Pupils-Sports-Day.jpg' ); ?>" alt="" width="1023" height="768" loading="lazy" decoding="async">
				<img src="<?php echo esc_url( KJA_URI . '/assets/img/photos/KJA-School-Cultural-Dance.jpg' ); ?>" alt="" width="1024" height="768" loading="lazy" decoding="async">
			</div>
		</div>
	</section>
	<?php
}

/** Footer social icon row. */
function kja_social_icons() {
	$paths = array(
		'facebook'  => '<path d="M14 8h2.5V4.5H14a4 4 0 0 0-4 4V11H7.5v3.5H10V20h3.5v-5.5H16l.5-3.5h-3V8.5A.5.5 0 0 1 14 8Z"/>',
		'x'         => '<path d="m4 4 7.1 9.3L4.4 20h2.3l5.5-5.4L16.5 20H20l-7.4-9.7L18.9 4h-2.3l-4.9 4.9L8 4H4Z"/>',
		'youtube'   => '<path d="M21 8.2a2.4 2.4 0 0 0-1.7-1.7C17.8 6 12 6 12 6s-5.8 0-7.3.5A2.4 2.4 0 0 0 3 8.2 25 25 0 0 0 2.6 12 25 25 0 0 0 3 15.8a2.4 2.4 0 0 0 1.7 1.7c1.5.5 7.3.5 7.3.5s5.8 0 7.3-.5a2.4 2.4 0 0 0 1.7-1.7A25 25 0 0 0 21.4 12 25 25 0 0 0 21 8.2ZM10.2 14.6V9.4l4.8 2.6-4.8 2.6Z"/>',
		'linkedin'  => '<path d="M6.5 8.5v11H3v-11h3.5ZM4.8 3.5a2 2 0 1 1 0 4 2 2 0 0 1 0-4ZM20.5 13.4v6.1H17v-5.6c0-1.4-.5-2.3-1.8-2.3a1.9 1.9 0 0 0-1.8 1.3 2.4 2.4 0 0 0-.1.8v5.8H9.8v-11h3.5v1.5a3.5 3.5 0 0 1 3.2-1.8c2.3 0 4 1.5 4 4.7Z"/>',
		'instagram' => '<path d="M12 4c2.6 0 2.9 0 4 .1a5.5 5.5 0 0 1 1.8.3 3.2 3.2 0 0 1 1.8 1.8 5.5 5.5 0 0 1 .3 1.8c.1 1 .1 1.3.1 4s0 2.9-.1 4a5.5 5.5 0 0 1-.3 1.8 3.2 3.2 0 0 1-1.8 1.8 5.5 5.5 0 0 1-1.8.3c-1 .1-1.4.1-4 .1s-3 0-4-.1a5.5 5.5 0 0 1-1.8-.3 3.2 3.2 0 0 1-1.8-1.8 5.5 5.5 0 0 1-.3-1.8c-.1-1-.1-1.3-.1-4s0-2.9.1-4a5.5 5.5 0 0 1 .3-1.8 3.2 3.2 0 0 1 1.8-1.8 5.5 5.5 0 0 1 1.8-.3c1-.1 1.4-.1 4-.1Zm0 1.8c-2.6 0-2.9 0-4 .1a3.6 3.6 0 0 0-1.2.2 1.4 1.4 0 0 0-.8.8 3.6 3.6 0 0 0-.2 1.2c-.1 1-.1 1.3-.1 3.9s0 2.9.1 3.9a3.6 3.6 0 0 0 .2 1.2 1.4 1.4 0 0 0 .8.8 3.6 3.6 0 0 0 1.2.2c1 .1 1.3.1 4 .1s2.9 0 3.9-.1a3.6 3.6 0 0 0 1.2-.2 1.4 1.4 0 0 0 .8-.8 3.6 3.6 0 0 0 .2-1.2c.1-1 .1-1.3.1-3.9s0-2.9-.1-3.9a3.6 3.6 0 0 0-.2-1.2 1.4 1.4 0 0 0-.8-.8 3.6 3.6 0 0 0-1.2-.2c-1-.1-1.3-.1-3.9-.1Zm0 2.9a4.1 4.1 0 1 1 0 8.2 4.1 4.1 0 0 1 0-8.2Zm0 1.8a2.3 2.3 0 1 0 0 4.6 2.3 2.3 0 0 0 0-4.6Zm4.3-2.9a1 1 0 1 1 0 1.9 1 1 0 0 1 0-1.9Z"/>',
		'tiktok'    => '<path d="M16.6 4c.3 1.7 1.4 3 3.4 3.2v2.9a6.3 6.3 0 0 1-3.4-1v4.5A5.3 5.3 0 1 1 11.3 8h.4v2.9a2.4 2.4 0 1 0 1.9 2.3V4h3Z"/>',
	);
	echo '<ul class="kja-social" aria-label="' . esc_attr__( 'KJA on social media', 'kja' ) . '">';
	foreach ( kja_social_networks() as $key => $label ) {
		$url = kja_opt( 'social_' . $key );
		if ( ! $url ) {
			continue;
		}
		printf(
			'<li><a class="kja-social__link" href="%s" target="_blank" rel="noopener"><span class="screen-reader-text">%s</span><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">%s</svg></a></li>',
			esc_url( $url ),
			esc_html( sprintf( __( 'KJA on %s (opens in a new tab)', 'kja' ), $label ) ),
			$paths[ $key ] // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
		);
	}
	echo '</ul>';
}

/** One post card (used in blog archive + patterns can link to /blog/). */
function kja_post_card() {
	?>
	<article class="kja-card kja-post-card">
		<a class="kja-post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'kja-card', array( 'loading' => 'lazy' ) ); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( KJA_URI . '/assets/img/placeholder-4x3.svg' ); ?>" alt="" width="800" height="600" loading="lazy" decoding="async">
			<?php endif; ?>
		</a>
		<div class="kja-post-card__body">
			<p class="kja-post-card__meta"><?php echo esc_html( get_the_date() ); ?></p>
			<h2 class="kja-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<p class="kja-post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
			<a class="kja-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'kja' ); ?><span class="screen-reader-text"><?php echo ': ' . esc_html( get_the_title() ); ?></span> &rarr;</a>
		</div>
	</article>
	<?php
}
