<?php
/**
 * The header for our theme
 *
 * Displays all of the <head> section and everything up till <div id="content"> OK
 *
 * @package Tracomme2023
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$bootstrap_version = get_theme_mod( 'tracomme2023_bootstrap_version', 'bootstrap4' );
$navbar_type       = get_theme_mod( 'tracomme2023_navbar_type', 'collapse' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<link rel="preload" href="<?php echo esc_url( get_stylesheet_directory_uri() . '/fonts/montserrat/montserrat-latin-normal.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
	<?php wp_head(); ?>
	<?php if ( tracomme2023_child_needs_sharethis() ) : ?>
	<script type="text/javascript" src="https://platform-api.sharethis.com/js/sharethis.js#property=6471ac9d413e9c001905a2d3&product=inline-share-buttons&source=platform" async="async"></script>
	<?php endif; ?>
</head>

<body <?php body_class(); ?> <?php tracomme2023_body_attributes(); ?>>
<?php do_action( 'wp_body_open' ); ?>
<div class="site" id="page">

	<!-- ******************* The Navbar Area ******************* -->
	<header id="wrapper-navbar" class="sticky-top">

		<a class="skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'tracomme2023' ); ?></a>

		<?php get_template_part( 'global-templates/navbar', $navbar_type . '-' . $bootstrap_version ); ?>

	</header><!-- #wrapper-navbar -->
