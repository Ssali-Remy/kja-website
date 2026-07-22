<?php
/**
 * KJA theme bootstrap.
 *
 * Each concern lives in its own file under /inc — keep it that way so the
 * next developer can find things.
 *
 * @package KJA
 */

defined( 'ABSPATH' ) || exit;

define( 'KJA_VERSION', '1.0.0' );
define( 'KJA_DIR', get_template_directory() );
define( 'KJA_URI', get_template_directory_uri() );

require KJA_DIR . '/inc/setup.php';        // Theme supports, menus, image sizes.
require KJA_DIR . '/inc/enqueue.php';      // CSS/JS/fonts, performance trims.
require KJA_DIR . '/inc/customizer.php';   // Site settings (announcement bar, contacts, keys…).
require KJA_DIR . '/inc/nav.php';          // Menu walker (icons, submenu toggles) + fallback.
require KJA_DIR . '/inc/template-tags.php';// Reusable render helpers for templates.
require KJA_DIR . '/inc/cpt.php';          // Events + form submissions post types.
require KJA_DIR . '/inc/meta.php';         // Per-page options (hide CTA band) + event details.
require KJA_DIR . '/inc/forms.php';        // Built-in forms: inquiry, contact, alumni, newsletter.
require KJA_DIR . '/inc/blocks.php';       // Block pattern category + block styles.
require KJA_DIR . '/inc/schema.php';       // schema.org EducationalOrganization JSON-LD.
require KJA_DIR . '/inc/analytics.php';    // Google Tag Manager (ID set in Customizer).
require KJA_DIR . '/inc/seo.php';          // Meta description fallback when no SEO plugin.
require KJA_DIR . '/inc/starter.php';      // One-click starter pages/menus installer (admin).
