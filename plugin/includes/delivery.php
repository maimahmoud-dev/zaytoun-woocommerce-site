<?php
/**
 * Free delivery notice for the cart and the checkout.
 *
 * @package Zaytoun_Store_Kit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Order subtotal that earns free delivery.
 *
 * @return float
 */
function zaytoun_kit_free_delivery_threshold() {
	return (float) apply_filters( 'zaytoun_kit_free_delivery_threshold', 500 );
}

/**
 * Print the progress notice.
 */
function zaytoun_kit_delivery_notice() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return;
	}

	$threshold = zaytoun_kit_free_delivery_threshold();
	if ( $threshold <= 0 ) {
		return;
	}

	$subtotal = (float) WC()->cart->get_subtotal();
	$left     = $threshold - $subtotal;
	$percent  = min( 100, max( 0, ( $subtotal / $threshold ) * 100 ) );

	echo '<div class="zy-delivery">';

	if ( $left > 0 ) {
		printf(
			'<p>%s</p>',
			sprintf(
				/* translators: %s: amount left to spend, already formatted by WooCommerce. */
				esc_html__( 'Add %s more for free delivery.', 'zaytoun-store-kit' ),
				wp_kses_post( wc_price( $left ) )
			)
		);
	} else {
		printf(
			'<p><strong>%s</strong> %s</p>',
			esc_html__( 'Free delivery unlocked.', 'zaytoun-store-kit' ),
			esc_html__( 'This order ships on us.', 'zaytoun-store-kit' )
		);
	}

	printf(
		'<div class="zy-delivery-bar" role="progressbar" aria-valuenow="%1$d" aria-valuemin="0" aria-valuemax="100"><span style="width:%1$d%%"></span></div>',
		(int) round( $percent )
	);

	echo '</div>';
}
add_action( 'woocommerce_before_cart', 'zaytoun_kit_delivery_notice' );
add_action( 'woocommerce_review_order_before_payment', 'zaytoun_kit_delivery_notice' );

/**
 * Pickup note at checkout.
 */
function zaytoun_kit_pickup_note() {
	echo '<p class="zy-delivery" style="margin-top:0;">';
	esc_html_e( 'Mansoura pickup is free: choose "Local pickup" at checkout and we will message you when the order is packed.', 'zaytoun-store-kit' );
	echo '</p>';
}
add_action( 'woocommerce_review_order_after_shipping', 'zaytoun_kit_pickup_note' );
