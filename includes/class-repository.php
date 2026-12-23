<?php
/**
 * Reads FAQ entries.
 *
 * @package Megventure\Woo\ProductFaq
 */

namespace Megventure\Woo\ProductFaq;

defined( 'ABSPATH' ) || exit;

/**
 * Finds the published entries for a product, for categories, or all of them.
 */
final class Repository {

	public const META_SCOPE      = '_megv_faq_scope';
	public const META_PRODUCTS   = '_megv_faq_products';
	public const META_CATEGORIES = '_megv_faq_categories';

	/**
	 * Published entries, by menu order then ID. Kept for the rest of the request.
	 *
	 * @var \WP_Post[]|null
	 */
	private static $entries = null;

	/**
	 * All published entries without a password.
	 *
	 * @return \WP_Post[]
	 */
	public static function all(): array {
		if ( null === self::$entries ) {
			self::$entries = get_posts(
				array(
					'post_type'        => Post_Type::NAME,
					'post_status'      => 'publish',
					'has_password'     => false,
					'posts_per_page'   => -1,
					'orderby'          => array(
						'menu_order' => 'ASC',
						'ID'         => 'ASC',
					),
					'suppress_filters' => false,
				)
			);
		}

		return self::$entries;
	}

	/**
	 * The scope of an entry: all, products or categories. An entry without one applies to all products.
	 *
	 * @param int $entry_id Entry ID.
	 * @return string
	 */
	public static function scope( int $entry_id ): string {
		$scope = get_post_meta( $entry_id, self::META_SCOPE, true );

		return in_array( $scope, array( 'products', 'categories' ), true ) ? $scope : 'all';
	}

	/**
	 * A stored list of IDs.
	 *
	 * @param int    $entry_id Entry ID.
	 * @param string $key      Meta key.
	 * @return int[]
	 */
	public static function ids( int $entry_id, string $key ): array {
		$ids = get_post_meta( $entry_id, $key, true );

		return is_array( $ids ) ? array_values( array_filter( array_map( 'absint', $ids ) ) ) : array();
	}

	/**
	 * Entries for one product: its own first, then its categories', then those for all products.
	 *
	 * Subcategories are not included: the product has to be in a chosen category itself.
	 *
	 * @param int $product_id Product ID.
	 * @return \WP_Post[]
	 */
	public static function for_product( int $product_id ): array {
		if ( $product_id <= 0 || 'product' !== get_post_type( $product_id ) ) {
			return array();
		}

		$categories  = array_map( 'absint', wc_get_product_term_ids( $product_id, 'product_cat' ) );
		$by_product  = array();
		$by_category = array();
		$shared      = array();

		foreach ( self::all() as $entry ) {
			switch ( self::scope( $entry->ID ) ) {
				case 'products':
					if ( in_array( $product_id, self::ids( $entry->ID, self::META_PRODUCTS ), true ) ) {
						$by_product[] = $entry;
					}
					break;
				case 'categories':
					if ( array_intersect( $categories, self::ids( $entry->ID, self::META_CATEGORIES ) ) ) {
						$by_category[] = $entry;
					}
					break;
				default:
					$shared[] = $entry;
			}
		}

		return array_merge( $by_product, $by_category, $shared );
	}

	/**
	 * Entries limited to any of the given categories.
	 *
	 * @param int[] $category_ids Category term IDs.
	 * @return \WP_Post[]
	 */
	public static function for_categories( array $category_ids ): array {
		return array_values(
			array_filter(
				self::all(),
				static function ( $entry ) use ( $category_ids ) {
					return 'categories' === self::scope( $entry->ID )
						&& array_intersect( $category_ids, self::ids( $entry->ID, self::META_CATEGORIES ) );
				}
			)
		);
	}
}
