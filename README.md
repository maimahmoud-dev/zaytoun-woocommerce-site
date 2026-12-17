# Zaytoun — a hand-coded WooCommerce theme and store plugin

A small WooCommerce store for a two-person pantry shop in Mansoura: a custom theme written in PHP (no page builder, no theme framework) and a companion plugin that adds product badges and a free-delivery notice.

**Live preview:** https://maimahmoud-dev.github.io/zaytoun-woocommerce-site/ — a static HTML build of the pages the theme renders (the same markup and CSS), published with GitHub Pages. It is a preview, not a running store: cart, checkout and order emails need the real WooCommerce install described below.

## What is in here

| Folder | What it is |
| --- | --- |
| `zaytoun/` | The theme: header with a live cart counter, storefront front page, shop wrapper, product page layout, blog index, single post, page, 404, responsive CSS, a little vanilla JS for the mobile nav. |
| `zaytoun-store-kit/` | The plugin: a product badge meta box (New / Best seller / On offer), a free-delivery progress notice in the cart and at checkout, a pickup note, and a WP-CLI demo seeder. |
| `docs/` | The static preview published on GitHub Pages. |
| `screenshot-*.png` | Phone and desktop screenshots. |

## The stack

- PHP 7.4+ (WordPress 6.4+, WooCommerce 8+, tested on WooCommerce 9.x)
- WooCommerce hooks (`woocommerce_before_shop_loop_item_title`, `woocommerce_single_product_summary`, `woocommerce_before_cart`, `woocommerce_review_order_before_payment`, `woocommerce_add_to_cart_fragments`), a product meta box with nonce and validation, `WC_Product_Simple` in the seeder, `WC_Shipping_Zone` for the shipping setup
- CSS custom properties, CSS grid, one small vanilla JS file
- No Elementor, no page builder, no jQuery in the theme

## How to run it

**Option 1: a normal WordPress install.** Copy `zaytoun/` into `wp-content/themes/`, `zaytoun-store-kit/` into `wp-content/plugins/`, install and activate WooCommerce, then activate the theme and the plugin, and run:

```bash
wp zaytoun demo
```

That creates three product categories, six products with images, an Egypt shipping zone (flat 60 EGP, free delivery over 500 EGP, local pickup), enables cash on delivery, and creates the Home, About and Journal pages with the navigation.

**Option 2: WordPress Playground** (no hosting, runs in the browser):

```bash
npx @wp-playground/cli@latest server \
  --mount=./zaytoun:/wordpress/wp-content/themes/zaytoun \
  --mount=./zaytoun-store-kit:/wordpress/wp-content/plugins/zaytoun-store-kit
```

then install WooCommerce from the plugins screen and run `wp zaytoun demo` in the Playground CLI terminal.

## What the plugin does

- **Shop badge** — a select on the product editor, stored as `_zaytoun_badge` post meta, printed on the shop grid and on the product page. Values are checked against a fixed list before saving.
- **Free delivery notice** — a progress bar in the cart and above the payment box at checkout that tells the shopper how much more to spend. The threshold comes from the `zaytoun_kit_free_delivery_threshold` filter (default 500 EGP).
- **Cart counter** — the header count updates through `woocommerce_add_to_cart_fragments`, so adding a product does not reload the page.
- **`wp zaytoun demo`** — builds the whole store from scratch in one command.

## Screenshots

| Phone (390 px) | Desktop (1440 px) |
| --- | --- |
| ![Phone](screenshot-phone-home.png) | ![Desktop](screenshot-desktop-home.png) |

More: `screenshot-desktop-shop.png`, `screenshot-desktop-product.png`, `screenshot-desktop-cart.png`, `screenshot-phone-shop.png`.

## Notes

- The six product images are illustrations drawn for this project, not stock photos.
- Prices, products and the shop itself are demo content.
