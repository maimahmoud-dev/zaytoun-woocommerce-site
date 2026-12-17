<?php
/**
 * Storefront home page.
 *
 * @package Zaytoun
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="shop-hero">
	<div class="wrap">
		<span class="eyebrow"><?php esc_html_e( 'Packed in Mansoura, shipped across Egypt', 'zaytoun' ); ?></span>
		<h1><?php esc_html_e( 'Olive oil, honey and pantry staples from small Egyptian producers.', 'zaytoun' ); ?></h1>
		<p><?php esc_html_e( 'Six things we actually cook with. Free delivery over 500 EGP, cash on delivery, and a real person answering the phone.', 'zaytoun' ); ?></p>
		<p style="margin-top: 26px;">
			<a class="button alt" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">
				<?php esc_html_e( 'Browse the shelf', 'zaytoun' ); ?>
			</a>
		</p>
	</div>
</section>

<div class="wrap shop-wrap">
	<?php if ( shortcode_exists( 'products' ) ) : ?>
		<h2><?php esc_html_e( "This month's shelf", 'zaytoun' ); ?></h2>
		<?php echo do_shortcode( '[products limit="6" columns="3" orderby="menu_order" order="ASC"]' ); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Install and activate WooCommerce to see the shop.', 'zaytoun' ); ?></p>
	<?php endif; ?>

	<div class="post-grid" style="padding-bottom: 0;">
		<article class="post-card">
			<div class="body">
				<h3><?php esc_html_e( 'Packed by hand', 'zaytoun' ); ?></h3>
				<p><?php esc_html_e( 'Bottles are wrapped in paper and packed the same day the order comes in. Nothing sits in a warehouse.', 'zaytoun' ); ?></p>
			</div>
		</article>
		<article class="post-card">
			<div class="body">
				<h3><?php esc_html_e( 'Free delivery over 500 EGP', 'zaytoun' ); ?></h3>
				<p><?php esc_html_e( 'A flat 60 EGP anywhere in Egypt below that, and free pickup from the shop in Mansoura.', 'zaytoun' ); ?></p>
			</div>
		</article>
		<article class="post-card">
			<div class="body">
				<h3><?php esc_html_e( 'Cash on delivery', 'zaytoun' ); ?></h3>
				<p><?php esc_html_e( 'Pay the courier when the box arrives. Card payments are coming with the next courier contract.', 'zaytoun' ); ?></p>
			</div>
		</article>
	</div>
</div>

<?php
get_footer();
