<?php
/**
 * The [megv_faq] shortcode.
 *
 * @package Megventure\Woo\ProductFaq
 */

namespace Megventure\Woo\ProductFaq;

defined( 'ABSPATH' ) || exit;

/**
 * Lists entries on any page, for example a shop-wide FAQ page.
 */
final class Shortcode {

	/**
	 * Registers the shortcode.
	 */
	public static function register(): void {
		add_shortcode( 'megv_faq', array( self::class, 'render' ) );
	}

	/**
	 * Renders the shortcode.
	 *
	 * Without attributes every published entry is listed. product_id lists what that product's tab lists;
	 * category (IDs or slugs, comma separated) lists the entries limited to those categories.
	 *
	 * @param array|string $atts Attributes.
	 * @return string
	 */
	public static function render( $atts ): string {
		$atts = shortcode_atts(
			array(
				'product_id' => '',
				'category'   => '',
				'limit'      => '',
				'schema'     => '',
			),
			$atts,
			'megv_faq'
		);

		if ( '' !== $atts['product_id'] ) {
			$product_id = absint( $atts['product_id'] );
			$visible    = 'publish' === get_post_status( $product_id ) && ! post_password_required( $product_id );
			$entries    = $visible ? Repository::for_product( $product_id ) : array();
		} elseif ( '' !== $atts['category'] ) {
			$entries = Repository::for_categories( self::category_ids( (string) $atts['category'] ) );
		} else {
			$entries = Repository::all();
		}

		$limit = absint( $atts['limit'] );

		if ( $limit > 0 ) {
			$entries = array_slice( $entries, 0, $limit );
		}

		if ( ! $entries ) {
			return '';
		}

		$schema = strtolower( sanitize_text_field( $atts['schema'] ) );

		if ( 'yes' === $schema || ( 'no' !== $schema && Schema::is_enabled() ) ) {
			Schema::add( $entries );
		}

		wp_enqueue_style( Renderer::STYLE );

		return Renderer::accordion( $entries );
	}

	/**
	 * Turns a comma separated list of category IDs or slugs into term IDs.
	 *
	 * @param string $value Attribute value.
	 * @return int[]
	 */
	private static function category_ids( string $value ): array {
		$ids = array();

		foreach ( array_filter( array_map( 'trim', explode( ',', $value ) ) ) as $item ) {
			$term = get_term_by( 'slug', sanitize_title( $item ), 'product_cat' );

			if ( $term ) {
				$ids[] = (int) $term->term_id;
			} elseif ( ctype_digit( $item ) ) {
				$ids[] = (int) $item;
			}
		}

		return $ids;
	}
}
