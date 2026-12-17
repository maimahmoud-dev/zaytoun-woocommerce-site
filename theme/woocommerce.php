<?php
/**
 * WooCommerce wrapper: shop, product, cart and checkout all render inside it.
 *
 * @package Zaytoun
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<?php if ( is_shop() || is_product_taxonomy() ) : ?>
	<section class="shop-hero">
		<div class="wrap">
			<span class="eyebrow"><?php esc_html_e( 'Small producers, short shelf', 'zaytoun' ); ?></span>
			<h1>
				<?php
				if ( is_shop() && wc_get_page_id( 'shop' ) > 0 ) {
					echo esc_html( get_the_title( wc_get_page_id( 'shop' ) ) );
				} else {
					echo esc_html( woocommerce_page_title( false ) );
				}
				?>
			</h1>
			<p><?php esc_html_e( 'Six things we actually cook with. Every order is packed by hand and shipped from Mansoura within one working day.', 'zaytoun' ); ?></p>
		</div>
	</section>
<?php endif; ?>

<div class="wrap shop-wrap">
	<?php
	if ( ! is_product() ) {
		woocommerce_breadcrumb();
	}
	woocommerce_content();
	?>
</div>

<?php
get_footer();
