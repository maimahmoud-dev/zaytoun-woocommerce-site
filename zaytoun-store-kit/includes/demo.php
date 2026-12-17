<?php
/**
 * Demo seeder: `wp zaytoun demo`.
 *
 * Creates the product categories, six products with images, a shipping zone,
 * cash on delivery, the About and Journal pages and the navigation.
 * Safe to run twice: existing slugs are reused.
 *
 * @package Zaytoun_Store_Kit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Attach a bundled product image.
 *
 * @param int    $post_id  Product ID.
 * @param string $filename File name inside assets/products.
 * @return int Attachment ID, or 0.
 */
function zaytoun_kit_demo_image( $post_id, $filename ) {
	$path = ZAYTOUN_KIT_PATH . 'assets/products/' . $filename;

	if ( ! file_exists( $path ) ) {
		return 0;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_zaytoun_demo_file',
			'meta_value'     => $filename,
		)
	);

	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}

	$upload = wp_upload_bits( $filename, null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}

	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/png',
			'post_title'     => sanitize_file_name( $filename ),
			'post_status'    => 'inherit',
		),
		$upload['file'],
		$post_id
	);

	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
	update_post_meta( $attachment_id, '_zaytoun_demo_file', $filename );

	return (int) $attachment_id;
}

/**
 * Seed the demo store.
 *
 * ## EXAMPLES
 *
 *     wp zaytoun demo
 *
 * @param array $args       Positional arguments.
 * @param array $assoc_args Flags.
 */
function zaytoun_kit_demo_command( $args, $assoc_args ) { // phpcs:ignore VariableAnalysis.CodeAnalysis.VariableAnalysis.UnusedVariable
	if ( ! class_exists( 'WooCommerce' ) ) {
		if ( class_exists( 'WP_CLI' ) ) {
			WP_CLI::error( 'WooCommerce must be active first: wp plugin activate woocommerce' );
		}
		return;
	}

	$categories = array(
		'olive-oil'    => 'Olive oil',
		'honey-sweets' => 'Honey and sweets',
		'pantry'       => 'Pantry',
	);

	$term_ids = array();
	foreach ( $categories as $slug => $name ) {
		$term = term_exists( $slug, 'product_cat' );
		if ( ! $term ) {
			$term = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
		}
		if ( ! is_wp_error( $term ) ) {
			$term_ids[ $slug ] = is_array( $term ) ? (int) $term['term_id'] : (int) $term;
		}
	}

	$products = array(
		array(
			'slug'    => 'extra-virgin-olive-oil-750ml',
			'name'    => 'Extra virgin olive oil, 750 ml',
			'price'   => '480',
			'cat'     => 'olive-oil',
			'badge'   => 'best',
			'image'   => 'olive-oil-750.png',
			'weight'  => '1.2',
			'short'   => 'Koroneiki olives from a single grove near Marsa Matruh, cold pressed within six hours of picking.',
			'content' => '<p>Peppery at the back of the throat, green and grassy on the nose. This is the bottle we use for salads, bread and anything that is not going on a stove.</p><p>Harvest: November 2026. Acidity: 0.32%. Store away from light and heat.</p>',
		),
		array(
			'slug'    => 'cold-pressed-olive-oil-1l',
			'name'    => 'Cold-pressed olive oil, 1 litre',
			'price'   => '620',
			'cat'     => 'olive-oil',
			'badge'   => '',
			'image'   => 'olive-oil-1l.png',
			'weight'  => '1.6',
			'short'   => 'The everyday bottle: same grove as the 750 ml, bigger size, softer finish for cooking.',
			'content' => '<p>Rounded rather than peppery, so it holds up when you cook with it. Use it for roasting vegetables, frying eggs and finishing a plate of foul.</p><p>Harvest: November 2026. Acidity: 0.38%.</p>',
		),
		array(
			'slug'    => 'wildflower-honey-500g',
			'name'    => 'Wildflower honey, 500 g',
			'price'   => '350',
			'cat'     => 'honey-sweets',
			'badge'   => 'new',
			'image'   => 'honey.png',
			'weight'  => '0.6',
			'short'   => 'Raw, unfiltered honey from hives in the Nile Delta. Crystallises in winter, which is how you know it is real.',
			'content' => '<p>Poured straight from the extractor and only strained through a cloth, so the pollen stays in. Warm the jar in a bowl of water if you want it runny again.</p><p>Not suitable for children under one year.</p>',
		),
		array(
			'slug'    => 'siwa-dates-1kg',
			'name'    => 'Siwa dates, 1 kg',
			'price'   => '240',
			'cat'     => 'pantry',
			'badge'   => '',
			'image'   => 'dates.png',
			'weight'  => '1.1',
			'short'   => 'Soft, dark dates from the Siwa oasis. Pitted, packed in a paper box.',
			'content' => '<p>Picked ripe and dried in the shade, which keeps them soft instead of leathery. Good with coffee, better with salty cheese.</p><p>Keep in the fridge once opened.</p>',
		),
		array(
			'slug'    => 'date-molasses-700g',
			'name'    => 'Date molasses, 700 g',
			'price'   => '180',
			'cat'     => 'honey-sweets',
			'badge'   => '',
			'image'   => 'molasses.png',
			'weight'  => '0.9',
			'short'   => 'Slow-cooked date syrup with nothing added. Thick, dark and slightly smoky.',
			'content' => '<p>Cooked down in copper pans until it coats a spoon. Spoon it over tahini, yoghurt or a piece of bread with butter.</p><p>Ingredients: dates. That is the whole list.</p>',
		),
		array(
			'slug'    => 'zaatar-blend-250g',
			'name'    => 'Zaatar blend, 250 g',
			'price'   => '120',
			'cat'     => 'pantry',
			'badge'   => 'new',
			'image'   => 'zaatar.png',
			'weight'  => '0.3',
			'short'   => 'Wild thyme, toasted sesame and sumac, blended in Mansoura. No salt, no fillers.',
			'content' => '<p>Equal parts thyme and sesame, a little more sumac than you would expect. Mix with olive oil for bread, or with yoghurt for a dip.</p><p>Best used within six months of opening.</p>',
		),
	);

	$order = 0;
	foreach ( $products as $data ) {
		$order++;

		$existing = get_posts(
			array(
				'post_type'      => 'product',
				'name'           => $data['slug'],
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'post_status'    => 'any',
			)
		);

		if ( ! empty( $existing ) ) {
			continue;
		}

		$product = new WC_Product_Simple();
		$product->set_name( $data['name'] );
		$product->set_slug( $data['slug'] );
		$product->set_status( 'publish' );
		$product->set_catalog_visibility( 'visible' );
		$product->set_description( $data['content'] );
		$product->set_short_description( $data['short'] );
		$product->set_regular_price( $data['price'] );
		$product->set_price( $data['price'] );
		$product->set_manage_stock( true );
		$product->set_stock_quantity( 40 );
		$product->set_weight( $data['weight'] );
		$product->set_menu_order( $order );
		$product->set_sku( 'ZY-' . strtoupper( substr( md5( $data['slug'] ), 0, 6 ) ) );

		if ( isset( $term_ids[ $data['cat'] ] ) ) {
			$product->set_category_ids( array( $term_ids[ $data['cat'] ] ) );
		}

		$product_id = $product->save();

		if ( ! $product_id ) {
			continue;
		}

		$image_id = zaytoun_kit_demo_image( $product_id, $data['image'] );
		if ( $image_id ) {
			set_post_thumbnail( $product_id, $image_id );
		}

		if ( '' !== $data['badge'] ) {
			update_post_meta( $product_id, '_zaytoun_badge', $data['badge'] );
		}
	}

	// Shipping: one zone for Egypt, flat rate plus free delivery over 500 EGP.
	$zones      = WC_Shipping_Zones::get_zones();
	$has_egypt  = false;
	foreach ( $zones as $zone_data ) {
		if ( 'Egypt' === $zone_data['zone_name'] ) {
			$has_egypt = true;
			break;
		}
	}

	if ( ! $has_egypt ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( 'Egypt' );
		$zone->add_location( 'EG', 'country' );
		$zone->save();

		$flat_id = $zone->add_shipping_method( 'flat_rate' );
		if ( $flat_id ) {
			update_option(
				'woocommerce_flat_rate_' . $flat_id . '_settings',
				array(
					'title'      => 'Delivery in Egypt',
					'tax_status' => 'none',
					'cost'       => '60',
				)
			);
		}

		$free_id = $zone->add_shipping_method( 'free_shipping' );
		if ( $free_id ) {
			update_option(
				'woocommerce_free_shipping_' . $free_id . '_settings',
				array(
					'title'      => 'Free delivery over 500 EGP',
					'requires'   => 'min_amount',
					'min_amount' => '500',
				)
			);
		}

		$pickup_id = $zone->add_shipping_method( 'local_pickup' );
		if ( $pickup_id ) {
			update_option(
				'woocommerce_local_pickup_' . $pickup_id . '_settings',
				array(
					'title' => 'Pickup in Mansoura',
					'cost'  => '0',
				)
			);
		}
	}

	// Cash on delivery.
	update_option(
		'woocommerce_cod_settings',
		array(
			'enabled'      => 'yes',
			'title'        => 'Cash on delivery',
			'description'  => 'Pay the courier when the box arrives.',
			'instructions' => 'Have the exact amount ready if you can.',
		)
	);

	// Store settings.
	update_option( 'blogname', 'Zaytoun' );
	update_option( 'blogdescription', 'Olive oil, honey and pantry staples' );
	update_option( 'woocommerce_currency', 'EGP' );
	update_option( 'woocommerce_currency_pos', 'right_space' );
	update_option( 'woocommerce_price_num_decimals', 0 );
	update_option( 'woocommerce_default_country', 'EG:EGY' );
	update_option( 'woocommerce_store_address', '24 El Geish Street' );
	update_option( 'woocommerce_store_city', 'Mansoura' );
	update_option( 'woocommerce_store_postcode', '35511' );
	update_option( 'woocommerce_enable_guest_checkout', 'yes' );
	update_option( 'woocommerce_calc_taxes', 'no' );
	update_option( 'woocommerce_weight_unit', 'kg' );
	update_option( 'woocommerce_dimension_unit', 'cm' );
	update_option( 'permalink_structure', '/%postname%/' );
	update_option( 'timezone_string', 'Africa/Cairo' );

	// Pages.
	$about = get_page_by_path( 'about' );
	if ( ! $about ) {
		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'About Zaytoun',
				'post_name'    => 'about',
				'post_author'  => 1,
				'post_content' => '<p>Zaytoun is a two-person pantry shop in Mansoura. We buy olive oil from one grove, honey from three beekeepers and zaatar from a blender two streets away, then pack every order ourselves.</p><p>We started in 2024 because the good oil never reached the shop down the road: it was all going to Cairo or abroad. So we bought a van, drove west, and started bringing it back.</p>',
			)
		);
	}

	$journal = get_page_by_path( 'journal' );
	if ( ! $journal ) {
		$journal_id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => 'Journal',
				'post_name'   => 'journal',
				'post_author' => 1,
			)
		);
	} else {
		$journal_id = (int) $journal->ID;
	}

	$home = get_page_by_path( 'home' );
	if ( ! $home ) {
		$home_id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => 'Zaytoun',
				'post_name'   => 'home',
				'post_author' => 1,
			)
		);
	} else {
		$home_id = (int) $home->ID;
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home_id );
	update_option( 'page_for_posts', $journal_id );

	// Navigation.
	$menu_name = 'Primary';
	$nav       = wp_get_nav_menu_object( $menu_name );

	if ( ! $nav ) {
		$nav_id = wp_create_nav_menu( $menu_name );
	} else {
		$nav_id = (int) $nav->term_id;
		foreach ( wp_get_nav_menu_items( $nav_id ) as $item ) {
			wp_delete_post( $item->ID, true );
		}
	}

	if ( ! is_wp_error( $nav_id ) ) {
		$shop_id = (int) wc_get_page_id( 'shop' );
		$links   = array(
			array( 'Shop', $shop_id ),
			array( 'Journal', $journal_id ),
			array( 'About', (int) get_page_by_path( 'about' )->ID ),
		);

		foreach ( $links as $link ) {
			wp_update_nav_menu_item(
				$nav_id,
				0,
				array(
					'menu-item-title'     => $link[0],
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $link[1],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}

		$locations            = (array) get_theme_mod( 'nav_menu_locations' );
		$locations['primary'] = $nav_id;
		$locations['footer']  = $nav_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}


	// Remove the WordPress starter content so the demo opens clean.
	foreach ( array( 'hello-world' ) as $default_slug ) {
		$default_post = get_page_by_path( $default_slug, OBJECT, 'post' );
		if ( $default_post ) {
			wp_delete_post( $default_post->ID, true );
		}
	}

	$default_page = get_page_by_path( 'sample-page' );
	if ( $default_page ) {
		wp_delete_post( $default_page->ID, true );
	}

	flush_rewrite_rules();

	if ( class_exists( 'WP_CLI' ) ) {
		WP_CLI::success( 'Zaytoun demo store is ready: 6 products, 3 categories, an Egypt shipping zone, cash on delivery and the pages.' );
	}
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'zaytoun demo', 'zaytoun_kit_demo_command' );
}
