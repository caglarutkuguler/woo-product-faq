<?php
/**
 * The FAQ entry post type.
 *
 * @package Megventure\Woo\ProductFaq
 */

namespace Megventure\Woo\ProductFaq;

defined( 'ABSPATH' ) || exit;

/**
 * Registers megv_faq: the title is the question, the content is the answer.
 */
final class Post_Type {

	public const NAME = 'megv_faq';

	/**
	 * Hooks the registration.
	 */
	public static function register(): void {
		add_action( 'init', array( self::class, 'register_post_type' ) );
		add_filter( 'enter_title_here', array( self::class, 'title_placeholder' ), 10, 2 );
	}

	/**
	 * Registers the post type under the WooCommerce menu, for users who manage the shop.
	 */
	public static function register_post_type(): void {
		$capability = 'manage_woocommerce';

		register_post_type(
			self::NAME,
			array(
				'labels'          => array(
					'name'               => __( 'Product FAQs', 'meg-product-faq' ),
					'singular_name'      => __( 'Product FAQ', 'meg-product-faq' ),
					'menu_name'          => __( 'Product FAQs', 'meg-product-faq' ),
					'all_items'          => __( 'Product FAQs', 'meg-product-faq' ),
					'add_new'            => __( 'Add FAQ entry', 'meg-product-faq' ),
					'add_new_item'       => __( 'Add FAQ entry', 'meg-product-faq' ),
					'edit_item'          => __( 'Edit FAQ entry', 'meg-product-faq' ),
					'new_item'           => __( 'New FAQ entry', 'meg-product-faq' ),
					'search_items'       => __( 'Search FAQ entries', 'meg-product-faq' ),
					'not_found'          => __( 'No FAQ entries found.', 'meg-product-faq' ),
					'not_found_in_trash' => __( 'No FAQ entries found in Trash.', 'meg-product-faq' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => 'woocommerce',
				'show_in_rest'    => false,
				'supports'        => array( 'title', 'editor', 'page-attributes' ),
				'rewrite'         => false,
				'query_var'       => false,
				'map_meta_cap'    => true,
				'capability_type' => self::NAME,
				'capabilities'    => array(
					'create_posts'           => $capability,
					'edit_posts'             => $capability,
					'edit_others_posts'      => $capability,
					'edit_private_posts'     => $capability,
					'edit_published_posts'   => $capability,
					'publish_posts'          => $capability,
					'read_private_posts'     => $capability,
					'delete_posts'           => $capability,
					'delete_others_posts'    => $capability,
					'delete_private_posts'   => $capability,
					'delete_published_posts' => $capability,
				),
			)
		);
	}

	/**
	 * Says that the title field takes the question.
	 *
	 * @param string   $placeholder Default placeholder.
	 * @param \WP_Post $post        Post being edited.
	 * @return string
	 */
	public static function title_placeholder( $placeholder, $post ) {
		if ( self::NAME === $post->post_type ) {
			return __( 'Enter the question', 'meg-product-faq' );
		}

		return $placeholder;
	}
}
