<?php
/**
 * Front-end markup.
 *
 * @package Megventure\Woo\ProductFaq
 */

namespace Megventure\Woo\ProductFaq;

defined( 'ABSPATH' ) || exit;

/**
 * Renders entries as native details elements, which open and close without JavaScript.
 */
final class Renderer {

	public const STYLE = 'meg-product-faq';

	/**
	 * Hooks the stylesheet registration.
	 */
	public static function register(): void {
		add_action( 'wp_enqueue_scripts', array( self::class, 'register_style' ) );
	}

	/**
	 * Registers the stylesheet and loads it on product pages that have entries.
	 */
	public static function register_style(): void {
		wp_register_style( self::STYLE, plugins_url( 'assets/css/faq.css', MEGV_FAQ_FILE ), array(), MEGV_FAQ_VERSION );

		if ( is_product() && Repository::for_product( get_queried_object_id() ) ) {
			wp_enqueue_style( self::STYLE );
		}
	}

	/**
	 * The accordion for a list of entries.
	 *
	 * @param \WP_Post[] $entries Entries to list.
	 * @return string Escaped HTML.
	 */
	public static function accordion( array $entries ): string {
		$open_first = 'yes' === get_option( 'megv_faq_open_first', 'no' );

		$html = '<div class="megv-faq">';

		foreach ( array_values( $entries ) as $index => $entry ) {
			$html .= sprintf(
				'<details class="megv-faq__item"%1$s><summary class="megv-faq__question">%2$s</summary><div class="megv-faq__answer">%3$s</div></details>',
				( $open_first && 0 === $index ) ? ' open' : '',
				esc_html( get_the_title( $entry ) ),
				wp_kses_post( wpautop( wptexturize( $entry->post_content ) ) )
			);
		}

		return $html . '</div>';
	}
}
