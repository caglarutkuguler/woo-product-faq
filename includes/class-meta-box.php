<?php
/**
 * The scope meta box.
 *
 * @package Megventure\Woo\ProductFaq
 */

namespace Megventure\Woo\ProductFaq;

defined( 'ABSPATH' ) || exit;

/**
 * Chooses which products show an entry.
 */
final class Meta_Box {

	private const NONCE_ACTION = 'megv_faq_save_scope';
	private const NONCE_NAME   = 'megv_faq_scope_nonce';

	/**
	 * Hooks the meta box.
	 */
	public static function register(): void {
		add_action( 'add_meta_boxes_' . Post_Type::NAME, array( self::class, 'add' ) );
		add_action( 'save_post_' . Post_Type::NAME, array( self::class, 'save' ) );
		add_action( 'admin_enqueue_scripts', array( self::class, 'enqueue' ), 20 );
	}

	/**
	 * Adds the meta box.
	 */
	public static function add(): void {
		add_meta_box( 'megv-faq-scope', __( 'Show this entry on', 'meg-product-faq' ), array( self::class, 'render' ), Post_Type::NAME, 'normal', 'high' );
	}

	/**
	 * Loads WooCommerce's enhanced selects on the entry edit screen.
	 *
	 * @param string $hook_suffix Current admin page.
	 */
	public static function enqueue( $hook_suffix ): void {
		$screen = get_current_screen();

		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) || ! $screen || Post_Type::NAME !== $screen->post_type ) {
			return;
		}

		wp_enqueue_script( 'wc-enhanced-select' );
		wp_enqueue_style( 'woocommerce_admin_styles' );
	}

	/**
	 * Prints the fields.
	 *
	 * @param \WP_Post $post Entry being edited.
	 */
	public static function render( $post ): void {
		$scope      = Repository::scope( $post->ID );
		$products   = Repository::ids( $post->ID, Repository::META_PRODUCTS );
		$categories = Repository::ids( $post->ID, Repository::META_CATEGORIES );
		$choices    = array(
			'all'        => __( 'All products', 'meg-product-faq' ),
			'products'   => __( 'Selected products', 'meg-product-faq' ),
			'categories' => __( 'Selected product categories', 'meg-product-faq' ),
		);

		wp_nonce_field( self::NONCE_ACTION, self::NONCE_NAME );

		echo '<fieldset><legend class="screen-reader-text">' . esc_html__( 'Show this entry on', 'meg-product-faq' ) . '</legend>';

		foreach ( $choices as $value => $label ) {
			printf(
				'<p><label><input type="radio" name="%1$s" value="%2$s"%3$s> %4$s</label></p>',
				esc_attr( Repository::META_SCOPE ),
				esc_attr( $value ),
				checked( $scope, $value, false ),
				esc_html( $label )
			);
		}

		echo '</fieldset>';

		printf(
			'<p><label for="megv-faq-products"><strong>%1$s</strong></label><br><select id="megv-faq-products" class="wc-product-search" multiple="multiple" style="width:100%%" name="%2$s[]" data-action="woocommerce_json_search_products" data-placeholder="%3$s">',
			esc_html__( 'Products', 'meg-product-faq' ),
			esc_attr( Repository::META_PRODUCTS ),
			esc_attr__( 'Search for a product…', 'meg-product-faq' )
		);

		foreach ( $products as $product_id ) {
			$product = wc_get_product( $product_id );

			if ( $product ) {
				printf(
					'<option value="%1$s" selected="selected">%2$s</option>',
					esc_attr( (string) $product_id ),
					esc_html( wp_strip_all_tags( $product->get_formatted_name() ) )
				);
			}
		}

		echo '</select></p>';

		printf(
			'<p><label for="megv-faq-categories"><strong>%1$s</strong></label><br><select id="megv-faq-categories" class="wc-enhanced-select" multiple="multiple" style="width:100%%" name="%2$s[]" data-placeholder="%3$s">',
			esc_html__( 'Product categories', 'meg-product-faq' ),
			esc_attr( Repository::META_CATEGORIES ),
			esc_attr__( 'Choose categories…', 'meg-product-faq' )
		);

		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
			)
		);

		foreach ( is_array( $terms ) ? $terms : array() as $term ) {
			printf(
				'<option value="%1$s"%2$s>%3$s</option>',
				esc_attr( (string) $term->term_id ),
				selected( in_array( (int) $term->term_id, $categories, true ), true, false ),
				esc_html( self::term_path( $term ) )
			);
		}

		echo '</select></p>';

		echo '<p class="description">' . esc_html__( 'Only the field that matches the choice above is used. Subcategories are not included automatically; select each one. Lower "Order" values appear first.', 'meg-product-faq' ) . '</p>';
	}

	/**
	 * Saves the scope.
	 *
	 * @param int $post_id Entry ID.
	 */
	public static function save( $post_id ): void {
		if ( ! isset( $_POST[ self::NONCE_NAME ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE_NAME ] ) ), self::NONCE_ACTION ) ) {
			return;
		}

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$scope = isset( $_POST[ Repository::META_SCOPE ] ) ? sanitize_key( wp_unslash( $_POST[ Repository::META_SCOPE ] ) ) : 'all';

		if ( ! in_array( $scope, array( 'all', 'products', 'categories' ), true ) ) {
			$scope = 'all';
		}

		$products   = isset( $_POST[ Repository::META_PRODUCTS ] ) ? array_map( 'absint', (array) wp_unslash( $_POST[ Repository::META_PRODUCTS ] ) ) : array();
		$categories = isset( $_POST[ Repository::META_CATEGORIES ] ) ? array_map( 'absint', (array) wp_unslash( $_POST[ Repository::META_CATEGORIES ] ) ) : array();

		update_post_meta( $post_id, Repository::META_SCOPE, $scope );
		update_post_meta( $post_id, Repository::META_PRODUCTS, array_values( array_filter( $products ) ) );
		update_post_meta( $post_id, Repository::META_CATEGORIES, array_values( array_filter( $categories ) ) );
	}

	/**
	 * A category name with its parents, so that equal names can be told apart.
	 *
	 * @param \WP_Term $term Category.
	 * @return string
	 */
	private static function term_path( $term ): string {
		$names = array( $term->name );

		foreach ( get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) as $ancestor_id ) {
			$ancestor = get_term( $ancestor_id, 'product_cat' );

			if ( $ancestor instanceof \WP_Term ) {
				array_unshift( $names, $ancestor->name );
			}
		}

		return html_entity_decode( implode( ' › ', $names ), ENT_QUOTES, 'UTF-8' );
	}
}
