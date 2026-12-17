=== Zaytoun Store Kit ===
Contributors: maimahmoud-dev
Tags: woocommerce, badges, shipping, demo content
Requires at least: 6.4
Tested up to: 6.7
Requires PHP: 7.4
WC requires at least: 8.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Product badges and a free-delivery notice for the Zaytoun WooCommerce theme, plus a demo seeder.

== Description ==

Two small pieces of WooCommerce work, both written with the plugin API rather than a page builder:

1. **Shop badge** - a "Shop badge" box on the product editor (New / Best seller / On offer). The badge is stored as `_zaytoun_badge` post meta and printed on the shop grid (`woocommerce_before_shop_loop_item_title`) and on the product page (`woocommerce_single_product_summary`). Values are validated against a fixed list before saving.
2. **Free delivery notice** - a progress bar in the cart and above the payment box at checkout that tells the shopper how much more to spend to reach free delivery. The threshold comes from the `zaytoun_kit_free_delivery_threshold` filter (default 500).

== Demo content ==

With WP-CLI:

    wp zaytoun demo

Creates three product categories, six products with images and badges, an Egypt shipping zone (flat rate 60 EGP, free delivery over 500 EGP, local pickup), enables cash on delivery, and creates the Home, About and Journal pages with the navigation.

== Changelog ==

= 1.0.0 =
* First release.
