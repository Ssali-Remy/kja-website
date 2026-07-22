<?php
/**
 * Header: announcement bar, brand bar (mobile/tablet), sidebar navigation
 * (desktop) / slide-in drawer (mobile — toggled by the fixed bottom bar
 * rendered in footer.php, as designed in the mockups).
 *
 * @package KJA
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#kja-main"><?php esc_html_e( 'Skip to content', 'kja' ); ?></a>

<?php kja_announcement_bar(); ?>

<header class="kja-mobilebar">
	<a class="kja-mobilebar__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<span class="kja-brandmark"><?php kja_logo_img( 'kja-brandmark__img' ); ?></span>
		<span class="kja-mobilebar__title"><?php bloginfo( 'name' ); ?></span>
	</a>
</header>

<div class="kja-shell">
	<div class="kja-layout">

		<div id="kja-sidebar" class="kja-sidebar">
			<div class="kja-sidebar__inner">
				<a class="kja-sidebar__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="kja-brandmark"><?php kja_logo_img( 'kja-brandmark__img' ); ?></span>
					<span class="kja-sidebar__title"><?php bloginfo( 'name' ); ?></span>
				</a>
				<nav class="kja-nav" aria-label="<?php esc_attr_e( 'Primary', 'kja' ); ?>">
					<?php
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'kja-nav__list',
						'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
						'walker'         => new KJA_Nav_Walker(),
						'fallback_cb'    => 'kja_nav_fallback',
					) );
					?>
				</nav>
			</div>
		</div>

		<main id="kja-main" class="kja-main">
