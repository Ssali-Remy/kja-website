<?php
/**
 * One-click starter content: Appearance → KJA Setup.
 *
 * Creates every page from the KJA block patterns (with placeholder copy and
 * clearly-marked placeholder images), builds the menus, sets the front/blog
 * pages and pretty permalinks, and adds sample news posts + events.
 *
 * Idempotent: existing pages (matched by slug) are never overwritten.
 *
 * @package KJA
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', 'kja_starter_menu' );
function kja_starter_menu() {
	add_theme_page(
		__( 'KJA Setup', 'kja' ),
		__( 'KJA Setup', 'kja' ),
		'manage_options',
		'kja-setup',
		'kja_starter_screen'
	);
}

// Gentle pointer on first activation.
add_action( 'admin_notices', 'kja_starter_notice' );
function kja_starter_notice() {
	$screen = get_current_screen();
	if ( ! current_user_can( 'manage_options' ) || ( $screen && 'appearance_page_kja-setup' === $screen->id ) ) {
		return;
	}
	if ( get_option( 'kja_starter_done' ) || get_page_by_path( 'apply' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-info"><p><strong>%s</strong> %s <a href="%s">%s</a></p></div>',
		esc_html__( 'KJA theme:', 'kja' ),
		esc_html__( 'Install the starter pages, menus and sample content to get the full site structure in one click.', 'kja' ),
		esc_url( admin_url( 'themes.php?page=kja-setup' ) ),
		esc_html__( 'Open KJA Setup →', 'kja' )
	);
}

function kja_starter_screen() {
	if ( isset( $_POST['kja_install_starter'] ) && check_admin_referer( 'kja_starter' ) ) {
		$created = kja_install_starter_content();
		echo '<div class="notice notice-success"><p>' . esc_html( sprintf( __( 'Done! %d items created. Existing content was left untouched.', 'kja' ), $created ) ) . '</p></div>';
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'KJA Setup', 'kja' ); ?></h1>
		<p><?php esc_html_e( 'This installs the full site structure designed in the KJA mockups:', 'kja' ); ?></p>
		<ul style="list-style:disc;padding-left:1.5em">
			<li><?php esc_html_e( 'Pages: Home, About Us, From the Director, Fees & Payment, Apply, Campus (Kitante, Najjanankumbi, Bunga, Makindye), Learning (Academics, Arts & Culture, Sports, Leadership & Service), Blog, Gallery, Contact, Alumni (Share Your Experience)', 'kja' ); ?></li>
			<li><?php esc_html_e( 'Primary sidebar menu with icons + the two footer menus', 'kja' ); ?></li>
			<li><?php esc_html_e( 'Front page / blog page settings and pretty permalinks', 'kja' ); ?></li>
			<li><?php esc_html_e( 'Three sample news posts and two sample calendar events', 'kja' ); ?></li>
		</ul>
		<p><?php esc_html_e( 'Safe to run more than once — nothing existing is overwritten.', 'kja' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'kja_starter' ); ?>
			<p><button type="submit" name="kja_install_starter" value="1" class="button button-primary button-hero"><?php esc_html_e( 'Install starter content', 'kja' ); ?></button></p>
		</form>
	</div>
	<?php
}

/** Pattern content by slug (already-rendered block markup). */
function kja_pattern_content( $slug ) {
	$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'kja/' . $slug );
	return $pattern ? $pattern['content'] : '';
}

/** Create a page if its slug is free. Returns page ID (existing or new). */
function kja_starter_page( $slug, $title, $content, $parent = 0, $hide_cta = false ) {
	$path     = $parent ? get_post_field( 'post_name', $parent ) . '/' . $slug : $slug;
	$existing = get_page_by_path( $path );
	if ( $existing ) {
		return array( $existing->ID, 0 );
	}
	$id = wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_parent'  => $parent,
		'post_content' => $content,
	) );
	if ( $id && ! is_wp_error( $id ) ) {
		if ( $hide_cta ) {
			update_post_meta( $id, '_kja_hide_cta', '1' );
		}
		return array( $id, 1 );
	}
	return array( 0, 0 );
}

/** Swap the H1 text of pattern markup (for per-campus / per-subject pages). */
function kja_pattern_with_h1( $slug, $h1 ) {
	$content = kja_pattern_content( $slug );
	return preg_replace(
		'#(<h1 class="wp-block-heading">)(.*?)(</h1>)#',
		'$1' . esc_html( $h1 ) . '$3',
		$content,
		1
	);
}

function kja_install_starter_content() {
	$count = 0;
	$add   = function ( $result ) use ( &$count ) {
		$count += $result[1];
		return $result[0];
	};

	// ---- Pages ------------------------------------------------------------
	$home_content = implode( "\n\n", array(
		kja_pattern_content( 'home-intro' ),
		kja_pattern_content( 'stat-cards' ),
		kja_pattern_content( 'feature-images' ),
		kja_pattern_content( 'about-founder' ),
		kja_pattern_content( 'heritage-timeline' ),
		kja_pattern_content( 'campus-grid' ),
		kja_pattern_content( 'leadership-team' ),
		kja_pattern_content( 'blog-teaser' ),
	) );
	$home_id = $add( kja_starter_page( 'home', __( 'Home', 'kja' ), $home_content ) );

	$about_content = '<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">About Kampala Junior Academy</h1><!-- /wp:heading -->' . "\n\n"
		. kja_pattern_content( 'about-founder' ) . "\n\n"
		. kja_pattern_content( 'heritage-timeline' ) . "\n\n"
		. kja_pattern_content( 'leadership-team' );
	$add( kja_starter_page( 'about-us', __( 'About Us', 'kja' ), $about_content ) );

	$director_content = '<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">From the Director</h1><!-- /wp:heading -->'
		. '<!-- wp:columns {"verticalAlignment":"top"} --><div class="wp-block-columns are-vertically-aligned-top"><!-- wp:column {"width":"58%"} --><div class="wp-block-column" style="flex-basis:58%">'
		. '<!-- wp:paragraph --><p>Replace this placeholder with the Director\'s welcome message. Two to four short paragraphs work best — a warm greeting, what makes KJA special, and an invitation to visit a campus.</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph --><p><strong>Andrew Mulumba</strong><br>Managing Director, Kampala Junior Academy</p><!-- /wp:paragraph -->'
		. '</div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column">'
		. '<!-- wp:image {"sizeSlug":"large"} --><figure class="wp-block-image size-large"><img src="' . esc_url( KJA_URI . '/assets/img/placeholder-4x3.svg' ) . '" alt="Andrew Mulumba, Managing Director"/></figure><!-- /wp:image -->'
		. '</div><!-- /wp:column --></div><!-- /wp:columns -->';
	$add( kja_starter_page( 'from-the-director', __( 'From the Director', 'kja' ), $director_content ) );

	$add( kja_starter_page( 'fees', __( 'Fees & Payment', 'kja' ), kja_pattern_content( 'fees-page' ) ) );
	$add( kja_starter_page( 'apply', __( 'Apply', 'kja' ), kja_pattern_content( 'apply-page' ), 0, true ) );

	// Campus parent + four campuses.
	$campus_parent = $add( kja_starter_page( 'campus', __( 'Campus', 'kja' ),
		'<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Our Campuses</h1><!-- /wp:heading -->' . "\n\n" . kja_pattern_content( 'campus-grid' )
	) );
	foreach ( array(
		'kitante'       => 'Kampala Junior Academy, Kitante',
		'najjanankumbi' => 'Kampala Junior Academy, Najjanankumbi',
		'bunga'         => 'Kampala Junior Academy, Bunga',
		'makindye'      => 'Kampala Junior Academy, Makindye',
	) as $slug => $h1 ) {
		$add( kja_starter_page( $slug, $h1, kja_pattern_with_h1( 'campus-page', $h1 ), $campus_parent ) );
	}

	// Learning parent + four areas.
	$learning_parent = $add( kja_starter_page( 'learning', __( 'Learning', 'kja' ), kja_pattern_with_h1( 'learning-page', __( 'Learning at KJA', 'kja' ) ) ) );
	foreach ( array(
		'academics'          => 'Academics at KJA',
		'arts-culture'       => 'Arts & Culture at KJA',
		'sports'             => 'Sports at KJA',
		'leadership-service' => 'Leadership & Service at KJA',
	) as $slug => $h1 ) {
		$add( kja_starter_page( $slug, $h1, kja_pattern_with_h1( 'learning-page', $h1 ), $learning_parent ) );
	}

	$blog_id = $add( kja_starter_page( 'blog', __( 'Blog', 'kja' ), '' ) );
	$add( kja_starter_page( 'gallery', __( 'Gallery', 'kja' ), kja_pattern_content( 'gallery-page' ) ) );
	$add( kja_starter_page( 'contact', __( 'Contact', 'kja' ), kja_pattern_content( 'contact-page' ) ) );

	$alumni_parent = $add( kja_starter_page( 'alumni', __( 'Alumni', 'kja' ),
		'<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">KJA Alumni</h1><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>Once a KJA leader, always a KJA leader. Catch up with alumni stories on the blog, or share your own journey with the community.</p><!-- /wp:paragraph -->'
		. "\n\n" . kja_pattern_content( 'blog-teaser' )
	) );
	$add( kja_starter_page( 'share-your-experience', __( 'Share Your Experience', 'kja' ), kja_pattern_content( 'alumni-form-page' ), $alumni_parent ) );

	// ---- Reading settings + permalinks ---------------------------------------
	if ( $home_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}
	if ( $blog_id ) {
		update_option( 'page_for_posts', $blog_id );
	}
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	// ---- Sample news + events --------------------------------------------------
	if ( ! get_option( 'kja_starter_done' ) ) {
		$posts = array(
			array( 'KJA Celebrates Excellent 2025 PLE Results', 'Our Primary Seven class delivered outstanding Primary Leaving Examination results. Congratulations to our pupils, teachers and parents — replace this placeholder text with the full story.' ),
			array( 'Primary One and Two School Trip', 'Our youngest primary pupils enjoyed a wonderful educational trip. Replace this placeholder text with the full story and add photos.' ),
			array( 'Alumni Story: Masembe Ibrahim, Class of 2007', 'From KJA to the wider world — an alumni journey. Replace this placeholder text with the interview.' ),
		);
		foreach ( $posts as $p ) {
			$pid = wp_insert_post( array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_title'   => $p[0],
				'post_content' => '<!-- wp:paragraph --><p>' . $p[1] . '</p><!-- /wp:paragraph -->',
			) );
			if ( $pid && ! is_wp_error( $pid ) ) {
				$count++;
			}
		}

		$events = array(
			array( __( 'Term One Begins', 'kja' ), gmdate( 'Y-m-d', strtotime( '+3 weeks' ) ), __( 'All campuses', 'kja' ) ),
			array( __( 'Sports Day', 'kja' ), gmdate( 'Y-m-d', strtotime( '+6 weeks' ) ), __( 'Kitante Campus', 'kja' ) ),
		);
		foreach ( $events as $e ) {
			$eid = wp_insert_post( array(
				'post_type'    => 'kja_event',
				'post_status'  => 'publish',
				'post_title'   => $e[0],
				'post_content' => '<!-- wp:paragraph --><p>' . esc_html__( 'Details coming soon — replace this placeholder text.', 'kja' ) . '</p><!-- /wp:paragraph -->',
			) );
			if ( $eid && ! is_wp_error( $eid ) ) {
				update_post_meta( $eid, '_kja_event_date', $e[1] );
				update_post_meta( $eid, '_kja_event_location', $e[2] );
				$count++;
			}
		}
	}

	// ---- Menus ---------------------------------------------------------------
	$count += kja_starter_menus();

	update_option( 'kja_starter_done', 1 );
	flush_rewrite_rules();

	return $count;
}

/** Build the primary + footer menus and assign locations (if unassigned). */
function kja_starter_menus() {
	$created   = 0;
	$locations = get_theme_mod( 'nav_menu_locations', array() );

	$page = function ( $path ) {
		$p = get_page_by_path( $path );
		return $p ? $p->ID : 0;
	};

	// Menu item helper.
	$item = function ( $menu_id, $args, $parent = 0 ) {
		$defaults = array( 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent );
		return wp_update_nav_menu_item( $menu_id, 0, array_merge( $defaults, $args ) );
	};
	$page_item = function ( $menu_id, $title, $path, $parent = 0, $classes = '' ) use ( $item, $page ) {
		$id = $page( $path );
		if ( ! $id ) {
			return 0;
		}
		return $item( $menu_id, array(
			'menu-item-title'     => $title,
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $id,
			'menu-item-type'      => 'post_type',
			'menu-item-classes'   => $classes,
		), $parent );
	};

	// --- Primary -------------------------------------------------------------
	if ( empty( $locations['primary'] ) && ! wp_get_nav_menu_object( 'KJA Primary' ) ) {
		$menu_id = wp_create_nav_menu( 'KJA Primary' );
		if ( ! is_wp_error( $menu_id ) ) {
			$created++;
			$page_item( $menu_id, __( 'Home', 'kja' ), 'home', 0, 'kja-ico-home' );

			$about = $page_item( $menu_id, __( 'About', 'kja' ), 'about-us', 0, 'kja-ico-about' );
			$page_item( $menu_id, __( 'About Us', 'kja' ), 'about-us', $about );
			$page_item( $menu_id, __( 'From the Director', 'kja' ), 'from-the-director', $about );
			$page_item( $menu_id, __( 'Fees & Payment', 'kja' ), 'fees', $about );

			$campus = $page_item( $menu_id, __( 'Campus', 'kja' ), 'campus', 0, 'kja-ico-campus' );
			foreach ( array( 'kitante' => 'Kitante', 'najjanankumbi' => 'Najjanankumbi', 'bunga' => 'Bunga', 'makindye' => 'Makindye' ) as $slug => $label ) {
				$page_item( $menu_id, $label, 'campus/' . $slug, $campus );
			}

			$learning = $page_item( $menu_id, __( 'Learning', 'kja' ), 'learning', 0, 'kja-ico-learning' );
			foreach ( array( 'academics' => __( 'Academics', 'kja' ), 'arts-culture' => __( 'Arts & Culture', 'kja' ), 'sports' => __( 'Sports', 'kja' ), 'leadership-service' => __( 'Leadership & Service', 'kja' ) ) as $slug => $label ) {
				$page_item( $menu_id, $label, 'learning/' . $slug, $learning );
			}

			$media = $page_item( $menu_id, __( 'Media', 'kja' ), 'blog', 0, 'kja-ico-media' );
			$page_item( $menu_id, __( 'Blog', 'kja' ), 'blog', $media );
			$page_item( $menu_id, __( 'Gallery', 'kja' ), 'gallery', $media );
			$item( $menu_id, array(
				'menu-item-title' => __( 'Calendar', 'kja' ),
				'menu-item-url'   => home_url( '/calendar/' ),
				'menu-item-type'  => 'custom',
			), $media );

			$alumni = $page_item( $menu_id, __( 'Alumni', 'kja' ), 'alumni', 0, 'kja-ico-alumni' );
			$page_item( $menu_id, __( 'Blog', 'kja' ), 'blog', $alumni );
			$page_item( $menu_id, __( 'Share Your Experience', 'kja' ), 'alumni/share-your-experience', $alumni );

			$page_item( $menu_id, __( 'Contact', 'kja' ), 'contact', 0, 'kja-ico-contact' );

			$portal_id = $item( $menu_id, array(
				'menu-item-title'   => __( 'Portal', 'kja' ),
				'menu-item-url'     => kja_opt( 'portal_url', 'https://portal.kja.ug' ),
				'menu-item-type'    => 'custom',
				'menu-item-classes' => 'kja-ico-portal',
				'menu-item-target'  => '_blank',
			) );
			unset( $portal_id );

			$locations['primary'] = $menu_id;
		}
	}

	// --- Footer: About ----------------------------------------------------------
	if ( empty( $locations['footer-about'] ) && ! wp_get_nav_menu_object( 'KJA Footer About' ) ) {
		$menu_id = wp_create_nav_menu( 'KJA Footer About' );
		if ( ! is_wp_error( $menu_id ) ) {
			$created++;
			$page_item( $menu_id, __( 'Our Heritage', 'kja' ), 'about-us' );
			$page_item( $menu_id, __( 'From the Director', 'kja' ), 'from-the-director' );
			$page_item( $menu_id, __( 'Fees and Payment', 'kja' ), 'fees' );
			$locations['footer-about'] = $menu_id;
		}
	}

	// --- Footer: Media ------------------------------------------------------------
	if ( empty( $locations['footer-media'] ) && ! wp_get_nav_menu_object( 'KJA Footer Media' ) ) {
		$menu_id = wp_create_nav_menu( 'KJA Footer Media' );
		if ( ! is_wp_error( $menu_id ) ) {
			$created++;
			$page_item( $menu_id, __( 'Blog', 'kja' ), 'blog' );
			$item( $menu_id, array(
				'menu-item-title' => __( 'Calendar', 'kja' ),
				'menu-item-url'   => home_url( '/calendar/' ),
				'menu-item-type'  => 'custom',
			) );
			$page_item( $menu_id, __( 'Gallery', 'kja' ), 'gallery' );
			$locations['footer-media'] = $menu_id;
		}
	}

	set_theme_mod( 'nav_menu_locations', $locations );
	return $created;
}
