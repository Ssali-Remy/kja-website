<?php
/**
 * Primary navigation: walker that adds icons + accessible submenu toggles,
 * and a hard-coded fallback so the site is navigable before a menu is built.
 *
 * Icons are chosen by menu-item title (or add a CSS class `kja-ico-{name}`
 * to a menu item in Appearance → Menus to force one).
 *
 * @package KJA
 */

defined( 'ABSPATH' ) || exit;

/** Inline SVG icon set (stroke inherits currentColor). */
function kja_nav_icon( $name ) {
	$icons = array(
		'home'     => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5.5 9.5V21h13V9.5"/>',
		'about'    => '<circle cx="12" cy="12" r="9"/><path d="M12 8h.01M12 11v5"/>',
		'campus'   => '<path d="M4 21V5a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v16"/><path d="M15 9h4a1 1 0 0 1 1 1v11"/><path d="M2 21h20"/><path d="M7 7h2M7 10.5h2M7 14h2M11 7h1M11 10.5h1M11 14h1"/>',
		'learning' => '<rect x="5" y="4" width="6" height="16" rx="1"/><path d="M8 4v16"/><path d="M15.5 4.5 18 4l1.5 14.5-3 .5z"/>',
		'media'    => '<path d="M3 11v3a1 1 0 0 0 1 1h2l3 4V6L6 10H4a1 1 0 0 0-1 1z"/><path d="m10 9 9-4v14l-9-4"/>',
		'alumni'   => '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M4 9h16"/><circle cx="12" cy="14.5" r="2.5"/>',
		'contact'  => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
		'portal'   => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="10" r="3"/><path d="M6.5 18.5a6.5 6.5 0 0 1 11 0"/>',
	);
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return '<svg class="kja-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';
}

/** Map a menu item to an icon name. */
function kja_nav_icon_for_item( $item ) {
	foreach ( (array) $item->classes as $class ) {
		if ( 0 === strpos( $class, 'kja-ico-' ) ) {
			return substr( $class, 8 );
		}
	}
	$title = strtolower( trim( wp_strip_all_tags( $item->title ) ) );
	$map   = array(
		'home'     => 'home',
		'about'    => 'about',
		'campus'   => 'campus',
		'campuses' => 'campus',
		'learning' => 'learning',
		'media'    => 'media',
		'alumni'   => 'alumni',
		'contact'  => 'contact',
		'portal'   => 'portal',
	);
	return isset( $map[ $title ] ) ? $map[ $title ] : '';
}

/**
 * Walker: top-level items get icons; items with children get a real
 * <button> toggle (aria-expanded) so keyboard/screen-reader users can
 * open submenus.
 */
class KJA_Nav_Walker extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="kja-nav__sub">';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$has_children = in_array( 'menu-item-has-children', (array) $item->classes, true );
		$is_current   = in_array( 'current-menu-item', (array) $item->classes, true ) || in_array( 'current-menu-ancestor', (array) $item->classes, true );

		$classes   = array( 'kja-nav__item' );
		$classes[] = $depth ? 'kja-nav__item--sub' : 'kja-nav__item--top';
		if ( $has_children ) {
			$classes[] = 'kja-nav__item--parent';
		}
		if ( $is_current ) {
			$classes[] = 'is-current';
		}

		$output .= '<li class="' . esc_attr( implode( ' ', $classes ) ) . '">';

		$icon   = ( 0 === $depth ) ? kja_nav_icon( kja_nav_icon_for_item( $item ) ) : '';
		$target = $item->target ? ' target="' . esc_attr( $item->target ) . '" rel="noopener"' : '';
		$aria   = in_array( 'current-menu-item', (array) $item->classes, true ) ? ' aria-current="page"' : '';

		$output .= '<a class="kja-nav__link" href="' . esc_url( $item->url ) . '"' . $target . $aria . '>'
			. $icon
			. '<span class="kja-nav__label">' . esc_html( $item->title ) . '</span>'
			. '</a>';

		if ( $has_children && 0 === $depth ) {
			$output .= '<button type="button" class="kja-nav__toggle" aria-expanded="false">'
				. '<span class="screen-reader-text">' . esc_html( sprintf( __( 'Open %s submenu', 'kja' ), wp_strip_all_tags( $item->title ) ) ) . '</span>'
				. '<svg class="kja-nav__chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>'
				. '</button>';
		}
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}

/**
 * Fallback when no menu is assigned yet: renders the intended site
 * structure with plain links (pages may 404 until created).
 */
function kja_nav_fallback() {
	$portal = esc_url( kja_opt( 'portal_url', 'https://portal.kja.ug' ) );
	$items  = array(
		array( 'Home', home_url( '/' ), 'home', array() ),
		array( 'About', '/about-us/', 'about', array(
			array( 'About Us', '/about-us/' ),
			array( 'From the Director', '/from-the-director/' ),
			array( 'Fees & Payment', '/fees/' ),
		) ),
		array( 'Campus', '/campus/kitante/', 'campus', array(
			array( 'Kitante', '/campus/kitante/' ),
			array( 'Najjanankumbi', '/campus/najjanankumbi/' ),
			array( 'Bunga', '/campus/bunga/' ),
			array( 'Makindye', '/campus/makindye/' ),
		) ),
		array( 'Learning', '/learning/academics/', 'learning', array(
			array( 'Academics', '/learning/academics/' ),
			array( 'Arts & Culture', '/learning/arts-culture/' ),
			array( 'Sports', '/learning/sports/' ),
			array( 'Leadership & Service', '/learning/leadership-service/' ),
		) ),
		array( 'Media', '/blog/', 'media', array(
			array( 'Blog', '/blog/' ),
			array( 'Gallery', '/gallery/' ),
			array( 'Calendar', '/calendar/' ),
		) ),
		array( 'Alumni', '/alumni/share-your-experience/', 'alumni', array(
			array( 'Blog', '/blog/' ),
			array( 'Share Your Experience', '/alumni/share-your-experience/' ),
		) ),
		array( 'Contact', '/contact/', 'contact', array() ),
		array( 'Portal', $portal, 'portal', array() ),
	);

	echo '<ul class="kja-nav__list">';
	foreach ( $items as $it ) {
		list( $label, $url, $icon, $subs ) = $it;
		$is_portal = ( 'portal' === $icon );
		$has_subs  = ! empty( $subs );
		echo '<li class="kja-nav__item kja-nav__item--top' . ( $has_subs ? ' kja-nav__item--parent' : '' ) . '">';
		printf(
			'<a class="kja-nav__link" href="%s"%s>%s<span class="kja-nav__label">%s</span></a>',
			esc_url( $url ),
			$is_portal ? ' target="_blank" rel="noopener"' : '',
			kja_nav_icon( $icon ), // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
			esc_html( $label )
		);
		if ( $has_subs ) {
			echo '<button type="button" class="kja-nav__toggle" aria-expanded="false"><span class="screen-reader-text">' . esc_html( sprintf( __( 'Open %s submenu', 'kja' ), $label ) ) . '</span><svg class="kja-nav__chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg></button>';
			echo '<ul class="kja-nav__sub">';
			foreach ( $subs as $sub ) {
				printf( '<li class="kja-nav__item kja-nav__item--sub"><a class="kja-nav__link" href="%s"><span class="kja-nav__label">%s</span></a></li>', esc_url( $sub[1] ), esc_html( $sub[0] ) );
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}
