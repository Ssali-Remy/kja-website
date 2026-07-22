<?php
/**
 * Footer: yellow enrol CTA band, black footer (newsletter + menus + socials),
 * and the mobile bottom "Menu" bar that opens the navigation drawer.
 *
 * @package KJA
 */
?>
		</main><!-- #kja-main -->
	</div><!-- .kja-layout -->
</div><!-- .kja-shell -->

<?php kja_enrol_cta_band(); ?>

<footer class="kja-footer">
	<div class="kja-footer__inner">
		<div class="kja-footer__brand">
			<span class="kja-footer__logo"><?php kja_logo_img( 'kja-footer__logo-img' ); ?></span>
			<p class="kja-footer__name"><?php bloginfo( 'name' ); ?></p>
			<p class="kja-footer__tagline"><?php echo esc_html( kja_opt( 'footer_tagline', __( 'For Future Leaders', 'kja' ) ) ); ?></p>
		</div>

		<div class="kja-footer__col kja-footer__newsletter">
			<h2 class="kja-footer__heading"><?php esc_html_e( 'Newsletter', 'kja' ); ?></h2>
			<p><?php echo esc_html( kja_opt( 'newsletter_blurb', __( 'Subscribe to our newsletter for updates.', 'kja' ) ) ); ?></p>
			<?php echo do_shortcode( '[kja_newsletter]' ); ?>
		</div>

		<nav class="kja-footer__col" aria-label="<?php esc_attr_e( 'Footer — About', 'kja' ); ?>">
			<h2 class="kja-footer__heading"><?php esc_html_e( 'About', 'kja' ); ?></h2>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer-about',
				'container'      => false,
				'menu_class'     => 'kja-footer__menu',
				'depth'          => 1,
				'fallback_cb'    => 'kja_footer_about_fallback',
			) );
			?>
			<a class="kja-btn kja-btn--yellow kja-btn--sm kja-footer__apply" href="<?php echo esc_url( kja_opt( 'apply_url', '/apply/' ) ); ?>">
				<svg class="kja-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
				<?php echo esc_html( kja_opt( 'cta_btn_label', __( 'Apply to KJA Today', 'kja' ) ) ); ?>
			</a>
		</nav>

		<nav class="kja-footer__col" aria-label="<?php esc_attr_e( 'Footer — Media', 'kja' ); ?>">
			<h2 class="kja-footer__heading"><?php esc_html_e( 'Media', 'kja' ); ?></h2>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer-media',
				'container'      => false,
				'menu_class'     => 'kja-footer__menu',
				'depth'          => 1,
				'fallback_cb'    => 'kja_footer_media_fallback',
			) );
			?>
		</nav>
	</div>

	<div class="kja-footer__bottom">
		<?php kja_social_icons(); ?>
		<p class="kja-footer__copyright">
			<?php echo esc_html( str_replace( '{year}', gmdate( 'Y' ), kja_opt( 'copyright', '© Copyright {year} Kampala Junior Academy All Rights Reserved.' ) ) ); ?>
		</p>
	</div>
</footer>

<div class="kja-menubar">
	<button type="button" class="kja-menubar__btn" aria-expanded="false" aria-controls="kja-sidebar" data-menu-toggle>
		<span class="kja-menubar__label"><?php esc_html_e( 'Menu', 'kja' ); ?></span>
		<svg class="kja-menubar__icon kja-menubar__icon--open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
		<svg class="kja-menubar__icon kja-menubar__icon--close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6 6 18"/></svg>
	</button>
</div>
<div class="kja-drawer-overlay" data-menu-overlay hidden></div>

<?php wp_footer(); ?>
</body>
</html>
<?php
/** Footer "About" column fallback (until a menu is assigned). */
function kja_footer_about_fallback() {
	echo '<ul class="kja-footer__menu">'
		. '<li><a href="' . esc_url( home_url( '/about-us/' ) ) . '">' . esc_html__( 'Our Heritage', 'kja' ) . '</a></li>'
		. '<li><a href="' . esc_url( home_url( '/from-the-director/' ) ) . '">' . esc_html__( 'From the Director', 'kja' ) . '</a></li>'
		. '<li><a href="' . esc_url( home_url( '/fees/' ) ) . '">' . esc_html__( 'Fees and Payment', 'kja' ) . '</a></li>'
		. '</ul>';
}

/** Footer "Media" column fallback. */
function kja_footer_media_fallback() {
	echo '<ul class="kja-footer__menu">'
		. '<li><a href="' . esc_url( home_url( '/blog/' ) ) . '">' . esc_html__( 'Blog', 'kja' ) . '</a></li>'
		. '<li><a href="' . esc_url( home_url( '/calendar/' ) ) . '">' . esc_html__( 'Calendar', 'kja' ) . '</a></li>'
		. '<li><a href="' . esc_url( home_url( '/gallery/' ) ) . '">' . esc_html__( 'Gallery', 'kja' ) . '</a></li>'
		. '</ul>';
}
