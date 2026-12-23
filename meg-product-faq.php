<?php
/**
 * Plugin Name:          MEG Product FAQ for WooCommerce
 * Description:          Adds an FAQ tab with questions and answers to product pages, for all products, selected products or product categories.
 * Version:              1.0.0
 * Requires at least:    7.1
 * Requires PHP:         8.1
 * Requires Plugins:     woocommerce
 * WC requires at least: 10.0
 * WC tested up to:      11.4
 * Author:               MEG Venture
 * Author URI:           https://megventure.com
 * License:              GPLv2 or later
 * License URI:          https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:          meg-product-faq
 * Domain Path:          /languages
 *
 * @package Megventure\Woo\ProductFaq
 */

defined( 'ABSPATH' ) || exit;

define( 'MEGV_FAQ_VERSION', '1.0.0' );
define( 'MEGV_FAQ_FILE', __FILE__ );

require_once __DIR__ . '/includes/class-plugin.php';

\Megventure\Woo\ProductFaq\Plugin::register();
