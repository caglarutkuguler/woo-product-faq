=== MEG Product FAQ for WooCommerce ===
Contributors: megventure
Tags: faq, woocommerce, product faq, product tabs, accordion
Requires at least: 7.1
Tested up to: 7.2
Requires PHP: 8.1
Requires Plugins: woocommerce
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add questions and answers to product pages: for all products, selected products or product categories.

== Description ==

Write an answer once and show it where it applies. Each FAQ entry is a question (the title) and an answer (the content), and you choose where it appears:

* on all products,
* on selected products,
* on products in selected categories. Subcategories are not included automatically.

Products with at least one matching entry get an "FAQ" tab. A product's own entries are listed first, then those of its categories, then the ones for all products. Within each group the "Order" field sets the sequence. Products without entries get no tab.

The list uses native `<details>` and `<summary>` elements, so it opens and closes with the keyboard and without JavaScript.

= Shortcode =

`[megv_faq]` lists entries on any page.

* `[megv_faq]` lists every published entry.
* `[megv_faq product_id="123"]` lists the entries shown on that product.
* `[megv_faq category="clothing,hoodies"]` lists the entries limited to those categories (slugs or IDs).
* `limit="5"` shows at most that many entries.
* `schema="yes"` or `schema="no"` turns FAQPage structured data on or off for this list, overriding the setting.

= Structured data =

Pages that show entries can include FAQPage JSON-LD that describes the listed questions, with answers reduced to plain text. It can be switched off. Search engines decide for themselves whether and how to use structured data; Google no longer shows FAQ rich results.

= Settings =

Under WooCommerce > Settings > Products > Product FAQ: tab title, tab priority, first answer open, structured data, and whether FAQ entries are deleted when the plugin is deleted.

The plugin sends no requests to external services.

== Installation ==

1. Install and activate WooCommerce.
2. Upload the plugin folder to `/wp-content/plugins/`, or install it from Plugins > Add New, then activate it.
3. Go to WooCommerce > Product FAQs and add your first entry.

== Frequently Asked Questions ==

= Why is there no FAQ tab on a product? =

No published entry matches that product. Check the entry's "Show this entry on" box. Password protected entries are not listed.

= My theme does not show product tabs. Can I still use the plugin? =

The shortcode works on any page or in any content area that runs shortcodes. Use `[megv_faq product_id="123"]` for one product.

= Can visitors submit questions? =

No. Entries are written by users who can manage WooCommerce.

= What happens to my entries if I delete the plugin? =

They stay in the database unless you turn on "Delete all FAQ entries when the plugin is deleted". The plugin's settings are removed either way.

== Screenshots ==

1. The FAQ tab on a product page.
2. FAQ entries under WooCommerce > Product FAQs.
3. An entry shown on selected products.
4. An entry shown on selected product categories.
5. Settings under WooCommerce > Settings > Products > Product FAQ.
6. Entries listed on a page with the [megv_faq] shortcode.

== Changelog ==

= 1.0.0 =
* First release.
