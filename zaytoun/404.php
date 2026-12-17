<?php
/**
 * Not found.
 *
 * @package Zaytoun
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="entry-header">
	<div class="wrap">
		<span class="meta">404</span>
		<h1><?php esc_html_e( 'We could not find that shelf.', 'zaytoun' ); ?></h1>
		<p><?php esc_html_e( 'The page has moved or never existed. The shop is still open.', 'zaytoun' ); ?></p>
		<p><a class="button" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the shop', 'zaytoun' ); ?></a></p>
	</div>
</section>
<?php
get_footer();
