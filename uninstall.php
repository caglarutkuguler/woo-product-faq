<?php
/**
 * Removes the settings, and the FAQ entries only if the shop asked for that.
 *
 * @package Megventure\Woo\ProductFaq
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

/**
 * Cleans up one site.
 */
function megv_faq_uninstall_site() {
	if ( 'yes' === get_option( 'megv_faq_delete_data' ) ) {
		$megv_faq_ids = get_posts(
			array(
				'post_type'      => 'megv_faq',
				'post_status'    => array_values( get_post_stati() ),
				'posts_per_page' => -1,
				'fields'         => 'ids',
			)
		);

		foreach ( $megv_faq_ids as $megv_faq_id ) {
			wp_delete_post( $megv_faq_id, true );
		}
	}

	foreach ( array( 'megv_faq_tab_title', 'megv_faq_tab_priority', 'megv_faq_open_first', 'megv_faq_schema', 'megv_faq_delete_data' ) as $megv_faq_option ) {
		delete_option( $megv_faq_option );
	}
}

if ( is_multisite() ) {
	$megv_faq_sites = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);

	foreach ( $megv_faq_sites as $megv_faq_site_id ) {
		switch_to_blog( $megv_faq_site_id );
		megv_faq_uninstall_site();
		restore_current_blog();
	}
} else {
	megv_faq_uninstall_site();
}
