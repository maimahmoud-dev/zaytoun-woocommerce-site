<?php
/**
 * The shop hero already prints the page title; drop WooCommerce's duplicate.
 */
add_filter( 'woocommerce_show_page_title', '__return_false' );
/**
 * Zaytoun theme functions.
 *
 * @package Zaytoun
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ZAYTOUN_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function zaytoun_setup() {
	load_theme_textdomain( 'zaytoun', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'zaytoun' ),
			'footer'  => __( 'Footer menu', 'zaytoun' ),
		)
	);

	// WooCommerce.
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 900,
			'product_grid'          => array(
				'default_rows'    => 2,
				'min_rows'        => 1,
				'default_columns' => 3,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	add_image_size( 'zaytoun-card', 720, 480, true );
}
add_action( 'after_setup_theme', 'zaytoun_setup' );

/**
 * Styles and scripts.
 */
function zaytoun_assets() {
	wp_enqueue_style( 'zaytoun-style', get_stylesheet_uri(), array(), ZAYTOUN_VERSION );
	wp_enqueue_script( 'zaytoun-nav', get_template_directory_uri() . '/assets/js/nav.js', array(), ZAYTOUN_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'zaytoun_assets' );

/**
 * Remove the default WooCommerce wrappers: this theme supplies its own.
 */
function zaytoun_woocommerce_wrappers() {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
}
add_action( 'init', 'zaytoun_woocommerce_wrappers' );

/**
 * Three products per row on the shop page.
 *
 * @return int
 */
function zaytoun_loop_columns() {
	return 3;
}
add_filter( 'loop_shop_columns', 'zaytoun_loop_columns' );

/**
 * Cart link with a live item count.
 */
function zaytoun_cart_link() {
	$count = 0;
	$url   = '#';

	if ( function_exists( 'WC' ) && WC()->cart ) {
		$count = (int) WC()->cart->get_cart_contents_count();
		$url   = wc_get_cart_url();
	} elseif ( function_exists( 'wc_get_cart_url' ) ) {
		$url = wc_get_cart_url();
	}
	?>
	<a class="cart-link" href="<?php echo esc_url( $url ); ?>">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false">
			<path d="M3 5h2l2.2 10.2a2 2 0 0 0 2 1.6h7.4a2 2 0 0 0 2-1.6L20 8H6" stroke-linecap="round" stroke-linejoin="round"/>
			<circle cx="9.5" cy="20" r="1.3"/><circle cx="17" cy="20" r="1.3"/>
		</svg>
		<span class="cart-label"><?php esc_html_e( 'Cart', 'zaytoun' ); ?></span>
		<span class="cart-count"><?php echo esc_html( (string) $count ); ?></span>
	</a>
	<?php
}

/**
 * Keep the cart count fresh when something is added through AJAX.
 *
 * @param array $fragments Fragments keyed by selector.
 * @return array
 */
function zaytoun_cart_fragments( $fragments ) {
	ob_start();
	zaytoun_cart_link();
	$fragments['a.cart-link'] = ob_get_clean();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'zaytoun_cart_fragments' );

/**
 * Fallback menu until a menu is assigned in Appearance > Menus.
 */
function zaytoun_nav_fallback() {
	$shop_url = function_exists( 'wc_get_page_id' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/' );
	echo '<ul>';
	printf( '<li><a href="%s">%s</a></li>', esc_url( $shop_url ), esc_html__( 'Shop', 'zaytoun' ) );
	foreach ( array( 'about', 'journal' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			printf( '<li><a href="%s">%s</a></li>', esc_url( get_permalink( $page ) ), esc_html( get_the_title( $page ) ) );
		}
	}
	echo '</ul>';
}

/**
 * Excerpt length for blog cards.
 *
 * @param int $length Current length.
 * @return int
 */
function zaytoun_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'zaytoun_excerpt_length' );

/**
 * WooCommerce notice on the shop page: free delivery threshold.
 *
 * @return float
 */
function zaytoun_free_delivery_threshold() {
	return (float) apply_filters( 'zaytoun_free_delivery_threshold', 500 );
}
