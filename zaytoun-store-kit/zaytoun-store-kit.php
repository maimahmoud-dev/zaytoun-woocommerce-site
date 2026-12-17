<?php
/**
 * Plugin Name:       Zaytoun Store Kit
 * Plugin URI:        https://github.com/maimahmoud-dev/zaytoun-store-kit
 * Description:       Product badges and a free-delivery notice for the Zaytoun WooCommerce theme. Also ships the demo seeder (wp zaytoun demo).
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * WC requires at least: 8.0
 * Author:            Mai Mahmoud
 * Author URI:        https://maimahmoud-dev.github.io/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       zaytoun-store-kit
 *
 * @package Zaytoun_Store_Kit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ZAYTOUN_KIT_VERSION', '1.0.0' );
define( 'ZAYTOUN_KIT_PATH', plugin_dir_path( __FILE__ ) );

require_once ZAYTOUN_KIT_PATH . 'includes/badges.php';
require_once ZAYTOUN_KIT_PATH . 'includes/delivery.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once ZAYTOUN_KIT_PATH . 'includes/demo.php';
}

/**
 * Refuse to do anything if WooCommerce is missing.
 */
function zaytoun_kit_notice() {
	if ( class_exists( 'WooCommerce' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html__( 'Zaytoun Store Kit needs WooCommerce to be installed and active.', 'zaytoun-store-kit' )
	);
}
add_action( 'admin_notices', 'zaytoun_kit_notice' );
