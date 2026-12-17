<?php
/**
 * Site header.
 *
 * @package Zaytoun
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'zaytoun' ); ?></a>

<header class="site-header">
	<div class="wrap header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<svg class="brand-mark" viewBox="0 0 40 40" aria-hidden="true" focusable="false">
					<path d="M20 33V14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
					<path d="M20 20c-6 0-9-3-9-8 5 0 9 3 9 8Z" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/>
					<path d="M20 17c5.5 0 8.5-3 8.5-7.5-4.8 0-8.5 2.8-8.5 7.5Z" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/>
					<circle cx="13.5" cy="27" r="2.6" fill="currentColor"/>
					<circle cx="24" cy="29" r="2.1" fill="currentColor"/>
				</svg>
				<span>
					<span class="brand-name"><?php bloginfo( 'name' ); ?></span>
					<span class="brand-tag"><?php bloginfo( 'description' ); ?></span>
				</span>
			<?php endif; ?>
		</a>

		<button class="nav-toggle" type="button" aria-controls="site-navigation" aria-expanded="false">
			<?php esc_html_e( 'Menu', 'zaytoun' ); ?>
		</button>

		<nav class="main-nav" id="site-navigation" aria-label="<?php esc_attr_e( 'Primary menu', 'zaytoun' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'zaytoun_nav_fallback',
					'depth'          => 1,
				)
			);
			?>
		</nav>

		<div class="header-actions">
			<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
				<?php zaytoun_cart_link(); ?>
			<?php endif; ?>
		</div>
	</div>
</header>

<main id="main">
