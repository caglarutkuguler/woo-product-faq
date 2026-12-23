<?php
/**
 * Plugin bootstrap.
 *
 * @package Megventure\Woo\ProductFaq
 */

namespace Megventure\Woo\ProductFaq;

defined( 'ABSPATH' ) || exit;

/**
 * Loads the plugin's parts once WooCommerce is known to be there.
 */
final class Plugin {

	/**
	 * Registers the early hooks.
	 */
	public static function register(): void {
		add_action( 'before_woocommerce_init', array( self::class, 'declare_compatibility' ) );
		add_action( 'plugins_loaded', array( self::class, 'load' ) );
	}

	/**
	 * Declares compatibility with WooCommerce features. The plugin touches neither orders nor the cart.
	 */
	public static function declare_compatibility(): void {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', MEGV_FAQ_FILE, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', MEGV_FAQ_FILE, true );
		}
	}

	/**
	 * Starts the plugin, or shows one notice when WooCommerce is not active.
	 */
	public static function load(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', array( self::class, 'missing_woocommerce_notice' ) );
			return;
		}

		require_once __DIR__ . '/class-post-type.php';
		require_once __DIR__ . '/class-repository.php';
		require_once __DIR__ . '/class-schema.php';
		require_once __DIR__ . '/class-renderer.php';
		require_once __DIR__ . '/class-product-tab.php';
		require_once __DIR__ . '/class-shortcode.php';

		Post_Type::register();
		Schema::register();
		Renderer::register();
		Product_Tab::register();
		Shortcode::register();

		if ( is_admin() ) {
			require_once __DIR__ . '/class-meta-box.php';
			require_once __DIR__ . '/class-settings.php';

			Meta_Box::register();
			Settings::register();
		}
	}

	/**
	 * Tells an administrator why nothing happens.
	 */
	public static function missing_woocommerce_notice(): void {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__( 'MEG Product FAQ for WooCommerce needs WooCommerce to be installed and active.', 'meg-product-faq' )
		);
	}
}
