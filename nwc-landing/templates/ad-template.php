<?php
/**
 * Ad landing page template (ChatGPT ads). Loaded by the plugin when a page
 * selects one of the "NWC Ad — …" templates. It looks up which content file
 * belongs to that template (see nwc_ad_templates() in nwc-landing.php), loads
 * the copy into $P, then renders the shared layout in template-parts/ad-landing.php.
 *
 * Standalone document like landing-template.php: own nav/footer, but keeps
 * wp_head()/wp_footer() so enqueued assets, analytics and SEO plugins still load.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$A     = esc_url( NWC_LANDING_URL . 'assets/' );
$slug  = get_page_template_slug( get_queried_object_id() );
$ads   = nwc_ad_templates();
$P     = include NWC_LANDING_DIR . 'ad-pages/' . $ads[ $slug ][1];
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="color-scheme" content="light">
	<meta name="darkreader-lock">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'nwc-landing-page nwc-ad-page' ); ?>>
<?php include NWC_LANDING_DIR . 'template-parts/ad-landing.php'; ?>
<?php wp_footer(); ?>
</body>
</html>
