<?php
/**
 * The product page tab.
 *
 * @package Megventure\Woo\ProductFaq
 */

namespace Megventure\Woo\ProductFaq;

defined( 'ABSPATH' ) || exit;

/**
 * Adds the FAQ tab to products that have entries.
 */
final class Product_Tab {

	/**
	 * Hooks the tab.
	 */
	public static function register(): void {
		add_filter( 'woocommerce_product_tabs', array( self::class, 'add_tab' ) );
	}

	/**
	 * The tab title from the settings, or "FAQ".
	 */
	public static function title(): string {
		$title = trim( (string) get_option( 'megv_faq_tab_title', '' ) );

		return '' === $title ? __( 'FAQ', 'meg-product-faq' ) : $title;
	}

	/**
	 * Adds the tab.
	 *
	 * @param array $tabs Product tabs.
	 * @return array
	 */
	public static function add_tab( $tabs ) {
		global $product;

		if ( ! $product instanceof \WC_Product || ! Repository::for_product( $product->get_id() ) ) {
			return $tabs;
		}

		$tabs['megv_faq'] = array(
			'title'    => esc_html( self::title() ),
			'priority' => absint( get_option( 'megv_faq_tab_priority', 25 ) ),
			'callback' => array( self::class, 'render' ),
		);

		return $tabs;
	}

	/**
	 * Prints the tab content.
	 */
	public static function render(): void {
		global $product;

		if ( ! $product instanceof \WC_Product ) {
			return;
		}

		$entries = Repository::for_product( $product->get_id() );

		if ( Schema::is_enabled() ) {
			Schema::add( $entries );
		}

		printf( '<h2>%s</h2>', esc_html( self::title() ) );

		// The renderer escapes everything it returns.
		echo Renderer::accordion( $entries ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
