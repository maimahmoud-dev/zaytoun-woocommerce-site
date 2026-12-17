<?php
/**
 * Product badges: a small piece of product meta rendered on the shop loop and the product page.
 *
 * @package Zaytoun_Store_Kit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The badge choices.
 *
 * @return array
 */
function zaytoun_kit_badge_choices() {
	return array(
		''      => __( 'No badge', 'zaytoun-store-kit' ),
		'new'   => __( 'New', 'zaytoun-store-kit' ),
		'best'  => __( 'Best seller', 'zaytoun-store-kit' ),
		'offer' => __( 'On offer', 'zaytoun-store-kit' ),
	);
}

/**
 * Add the badge box to the product editor.
 */
function zaytoun_kit_add_badge_box() {
	add_meta_box(
		'zaytoun-badge',
		__( 'Shop badge', 'zaytoun-store-kit' ),
		'zaytoun_kit_render_badge_box',
		'product',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'zaytoun_kit_add_badge_box' );

/**
 * Render the badge select.
 *
 * @param WP_Post $post Product being edited.
 */
function zaytoun_kit_render_badge_box( $post ) {
	wp_nonce_field( 'zaytoun_kit_save_badge', 'zaytoun_kit_nonce' );
	$current = get_post_meta( $post->ID, '_zaytoun_badge', true );
	?>
	<p>
		<label class="screen-reader-text" for="zaytoun-badge"><?php esc_html_e( 'Badge', 'zaytoun-store-kit' ); ?></label>
		<select name="zaytoun_badge" id="zaytoun-badge" class="widefat">
			<?php foreach ( zaytoun_kit_badge_choices() as $value => $label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $current, $value ); ?>>
					<?php echo esc_html( $label ); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</p>
	<p class="description"><?php esc_html_e( 'Shown on the shop grid and on the product page.', 'zaytoun-store-kit' ); ?></p>
	<?php
}

/**
 * Save the badge.
 *
 * @param int $post_id Product ID.
 */
function zaytoun_kit_save_badge( $post_id ) {
	if ( ! isset( $_POST['zaytoun_kit_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['zaytoun_kit_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'zaytoun_kit_save_badge' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$choices = array_keys( zaytoun_kit_badge_choices() );
	$value   = isset( $_POST['zaytoun_badge'] ) ? sanitize_key( wp_unslash( $_POST['zaytoun_badge'] ) ) : '';

	if ( '' === $value || ! in_array( $value, $choices, true ) ) {
		delete_post_meta( $post_id, '_zaytoun_badge' );
		return;
	}

	update_post_meta( $post_id, '_zaytoun_badge', $value );
}
add_action( 'save_post_product', 'zaytoun_kit_save_badge' );

/**
 * Print the badge for a product.
 *
 * @param int    $product_id  Product ID.
 * @param string $extra_class Extra class, used on the single product page.
 */
function zaytoun_kit_print_badge( $product_id = 0, $extra_class = '' ) {
	$product_id = $product_id ? $product_id : get_the_ID();
	$badge      = get_post_meta( $product_id, '_zaytoun_badge', true );

	if ( '' === $badge ) {
		return;
	}

	$choices = zaytoun_kit_badge_choices();
	if ( ! isset( $choices[ $badge ] ) ) {
		return;
	}

	printf(
		'<span class="zy-badge zy-badge-%1$s %2$s">%3$s</span>',
		esc_attr( $badge ),
		esc_attr( $extra_class ),
		esc_html( $choices[ $badge ] )
	);
}

/**
 * Badge on the shop grid.
 */
function zaytoun_kit_loop_badge() {
	zaytoun_kit_print_badge();
}
add_action( 'woocommerce_before_shop_loop_item_title', 'zaytoun_kit_loop_badge', 5 );

/**
 * Badge on the single product page.
 */
function zaytoun_kit_single_badge() {
	zaytoun_kit_print_badge( 0, 'zy-badge-single' );
}
add_action( 'woocommerce_single_product_summary', 'zaytoun_kit_single_badge', 4 );
