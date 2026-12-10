<?php
/**
 * Plugin Name:       New Wave Creative — Landing
 * Description:        Registers the "NWC Landing" page template plus five "NWC Ad" service landing templates. Loads its own CSS/JS only on pages using that template, so the rest of the site is untouched.
 * Version:           1.1.0
 * Author:            New Wave Creative
 * License:           GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'NWC_LANDING_DIR', plugin_dir_path( __FILE__ ) );
define( 'NWC_LANDING_URL', plugin_dir_url( __FILE__ ) );

/** Template identifier stored as the page's _wp_page_template meta. */
const NWC_LANDING_SLUG = 'nwc-landing';

/**
 * Ad landing pages (ChatGPT ads). Each one is its own template in the
 * Page Attributes → Template dropdown. Copy lives in ad-pages/<file>.php.
 *   template slug => [ dropdown label, content file ]
 */
function nwc_ad_templates() {
	return array(
		'nwc-ad-wordpress' => array( 'NWC Ad — WordPress Development', 'wordpress-development.php' ),
		'nwc-ad-ai'        => array( 'NWC Ad — AI Implementation', 'ai-implementation.php' ),
		'nwc-ad-marketing' => array( 'NWC Ad — Marketing Support & CRM', 'marketing-support.php' ),
		'nwc-ad-search'    => array( 'NWC Ad — SEO, SEM & AEO', 'search-marketing.php' ),
		'nwc-ad-local'     => array( 'NWC Ad — Middle Tennessee Agency', 'middle-tennessee-agency.php' ),
	);
}

/** The current page's template slug if it is one of ours, else ''. */
function nwc_current_template() {
	if ( ! is_page() ) { return ''; }
	$slug = get_page_template_slug( get_queried_object_id() );
	if ( NWC_LANDING_SLUG === $slug || isset( nwc_ad_templates()[ $slug ] ) ) {
		return $slug;
	}
	return '';
}

/**
 * Versioned asset URL (adds ?v=<filemtime>) so browsers/CDNs always fetch the
 * current file — otherwise <img>/<video> tags cache indefinitely across deploys.
 *
 * @param string $rel path relative to the plugin's assets/ dir, e.g. "logo.png".
 */
function nwc_landing_asset( $rel ) {
	$path = NWC_LANDING_DIR . 'assets/' . ltrim( $rel, '/' );
	$ver  = file_exists( $path ) ? filemtime( $path ) : '1';
	return esc_url( NWC_LANDING_URL . 'assets/' . ltrim( $rel, '/' ) . '?v=' . $ver );
}

/**
 * 1. Add "NWC Landing" to the Page Attributes → Template dropdown.
 *    Works regardless of the active theme (theme_page_templates fires for any theme).
 */
add_filter( 'theme_page_templates', function ( $templates ) {
	$templates[ NWC_LANDING_SLUG ] = 'NWC Landing';
	foreach ( nwc_ad_templates() as $slug => $info ) {
		$templates[ $slug ] = $info[0];
	}
	return $templates;
} );

/**
 * 2. When a page uses our template, render our file instead of the theme's.
 */
add_filter( 'template_include', function ( $template ) {
	$slug = nwc_current_template();
	if ( NWC_LANDING_SLUG === $slug ) {
		$custom = NWC_LANDING_DIR . 'templates/landing-template.php';
	} elseif ( '' !== $slug ) {
		$custom = NWC_LANDING_DIR . 'templates/ad-template.php';
	} else {
		return $template;
	}
	return file_exists( $custom ) ? $custom : $template;
} );

/**
 * 3. Enqueue CSS/JS + fonts ONLY on pages using our template.
 *    filemtime() versioning busts the cache automatically on every deploy.
 */
add_action( 'wp_enqueue_scripts', function () {
	if ( '' === nwc_current_template() ) { return; }

	$css   = NWC_LANDING_DIR . 'assets/css/styles.css';
	$js    = NWC_LANDING_DIR . 'assets/js/main.js';
	$lenis = NWC_LANDING_DIR . 'assets/js/lenis.min.js';

	wp_enqueue_style(
		'nwc-landing-fonts',
		'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Onest:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'nwc-landing',
		NWC_LANDING_URL . 'assets/css/styles.css',
		array(),
		file_exists( $css ) ? filemtime( $css ) : '1.0.0'
	);
	// Lenis smooth scroll (the same library Framer/MEDVi use) — loaded first.
	wp_enqueue_script(
		'nwc-lenis',
		NWC_LANDING_URL . 'assets/js/lenis.min.js',
		array(),
		file_exists( $lenis ) ? filemtime( $lenis ) : '1.3.25',
		true
	);
	wp_enqueue_script(
		'nwc-landing',
		NWC_LANDING_URL . 'assets/js/main.js',
		array( 'nwc-lenis' ), // ensure Lenis global exists before main.js runs
		file_exists( $js ) ? filemtime( $js ) : '1.0.0',
		true // in footer, after DOM
	);
} );
