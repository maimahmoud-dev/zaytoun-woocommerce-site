<?php
/**
 * Site footer.
 *
 * @package Zaytoun
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>

<footer class="site-footer">
	<div class="wrap">
		<div class="footer-grid">
			<div>
				<h3><?php esc_html_e( 'Zaytoun', 'zaytoun' ); ?></h3>
				<p><?php esc_html_e( 'Olive oil, honey and pantry staples from small Egyptian producers. Packed in Mansoura, shipped across Egypt.', 'zaytoun' ); ?></p>
			</div>
			<div>
				<h3><?php esc_html_e( 'Orders', 'zaytoun' ); ?></h3>
				<p>
					<?php esc_html_e( 'Delivery in 2-4 working days', 'zaytoun' ); ?><br>
					<?php esc_html_e( 'Free delivery over 500 EGP', 'zaytoun' ); ?><br>
					<a href="mailto:orders@zaytoun.example">orders@zaytoun.example</a>
				</p>
			</div>
			<div>
				<h3><?php esc_html_e( 'Pages', 'zaytoun' ); ?></h3>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'fallback_cb'    => 'zaytoun_nav_fallback',
						'depth'          => 1,
					)
				);
				?>
			</div>
		</div>
		<div class="footer-bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
			<span><?php esc_html_e( 'Hand-coded WooCommerce theme in PHP. No page builders.', 'zaytoun' ); ?></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
