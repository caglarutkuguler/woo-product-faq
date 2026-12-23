<?php
/**
 * Settings section.
 *
 * @package Megventure\Woo\ProductFaq
 */

namespace Megventure\Woo\ProductFaq;

defined( 'ABSPATH' ) || exit;

/**
 * Adds WooCommerce > Settings > Products > Product FAQ. WooCommerce checks the nonce and capability on save.
 */
final class Settings {

	private const SECTION = 'megv_faq';

	/**
	 * Hooks the section.
	 */
	public static function register(): void {
		add_filter( 'woocommerce_get_sections_products', array( self::class, 'add_section' ) );
		add_filter( 'woocommerce_get_settings_products', array( self::class, 'fields' ), 10, 2 );
		add_filter( 'plugin_action_links_' . plugin_basename( MEGV_FAQ_FILE ), array( self::class, 'action_links' ) );
	}

	/**
	 * Adds the section.
	 *
	 * @param array $sections Sections of the Products tab.
	 * @return array
	 */
	public static function add_section( $sections ) {
		$sections[ self::SECTION ] = __( 'Product FAQ', 'meg-product-faq' );

		return $sections;
	}

	/**
	 * The fields of the section.
	 *
	 * @param array  $settings Fields of the current section.
	 * @param string $section  Current section.
	 * @return array
	 */
	public static function fields( $settings, $section ) {
		if ( self::SECTION !== $section ) {
			return $settings;
		}

		return array(
			array(
				'title' => __( 'Product FAQ', 'meg-product-faq' ),
				'type'  => 'title',
				'desc'  => __( 'Add questions and answers under WooCommerce > Product FAQs. To list them on any page, use the [megv_faq] shortcode.', 'meg-product-faq' ),
				'id'    => 'megv_faq_options',
			),
			array(
				'title'       => __( 'Tab title', 'meg-product-faq' ),
				'desc_tip'    => __( 'Leave empty to use "FAQ".', 'meg-product-faq' ),
				'id'          => 'megv_faq_tab_title',
				'type'        => 'text',
				'default'     => '',
				'placeholder' => __( 'FAQ', 'meg-product-faq' ),
			),
			array(
				'title'             => __( 'Tab priority', 'meg-product-faq' ),
				'desc_tip'          => __( 'Lower numbers come first. WooCommerce uses 10 for Description, 20 for Additional information and 30 for Reviews.', 'meg-product-faq' ),
				'id'                => 'megv_faq_tab_priority',
				'type'              => 'number',
				'default'           => '25',
				'custom_attributes' => array(
					'min'  => '0',
					'step' => '1',
				),
			),
			array(
				'title'   => __( 'First question', 'meg-product-faq' ),
				'desc'    => __( 'Show the first answer open', 'meg-product-faq' ),
				'id'      => 'megv_faq_open_first',
				'type'    => 'checkbox',
				'default' => 'no',
			),
			array(
				'title'   => __( 'Structured data', 'meg-product-faq' ),
				'desc'    => __( 'Output FAQPage JSON-LD for the listed questions', 'meg-product-faq' ),
				'id'      => 'megv_faq_schema',
				'type'    => 'checkbox',
				'default' => 'yes',
			),
			array(
				'title'   => __( 'Uninstall', 'meg-product-faq' ),
				'desc'    => __( 'Delete all FAQ entries when the plugin is deleted', 'meg-product-faq' ),
				'id'      => 'megv_faq_delete_data',
				'type'    => 'checkbox',
				'default' => 'no',
			),
			array(
				'type' => 'sectionend',
				'id'   => 'megv_faq_options',
			),
		);
	}

	/**
	 * Adds a Settings link on the Plugins screen.
	 *
	 * @param array $links Action links.
	 * @return array
	 */
	public static function action_links( $links ) {
		array_unshift(
			$links,
			sprintf(
				'<a href="%1$s">%2$s</a>',
				esc_url( admin_url( 'admin.php?page=wc-settings&tab=products&section=' . self::SECTION ) ),
				esc_html__( 'Settings', 'meg-product-faq' )
			)
		);

		return $links;
	}
}
