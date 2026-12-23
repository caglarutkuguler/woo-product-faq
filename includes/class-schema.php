<?php
/**
 * FAQPage structured data.
 *
 * @package Megventure\Woo\ProductFaq
 */

namespace Megventure\Woo\ProductFaq;

defined( 'ABSPATH' ) || exit;

/**
 * Collects the entries shown on a page and prints one FAQPage block for them.
 */
final class Schema {

	/**
	 * Entries to describe, keyed by ID so that none is listed twice.
	 *
	 * @var \WP_Post[]
	 */
	private static $entries = array();

	/**
	 * Hooks the output.
	 */
	public static function register(): void {
		add_action( 'wp_footer', array( self::class, 'output' ), 5 );
	}

	/**
	 * Whether structured data is switched on in the settings.
	 */
	public static function is_enabled(): bool {
		return 'no' !== get_option( 'megv_faq_schema', 'yes' );
	}

	/**
	 * Adds entries that are visible on the current page.
	 *
	 * @param \WP_Post[] $entries Entries.
	 */
	public static function add( array $entries ): void {
		foreach ( $entries as $entry ) {
			self::$entries[ $entry->ID ] = $entry;
		}
	}

	/**
	 * Prints the JSON-LD block, if there is anything to describe.
	 */
	public static function output(): void {
		$questions = array();

		foreach ( self::$entries as $entry ) {
			$question = self::plain_text( get_the_title( $entry ) );
			$answer   = self::plain_text( $entry->post_content );

			if ( '' === $question || '' === $answer ) {
				continue;
			}

			$questions[] = array(
				'@type'          => 'Question',
				'name'           => $question,
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $answer,
				),
			);
		}

		if ( ! $questions ) {
			return;
		}

		$json = wp_json_encode(
			array(
				'@context'   => 'https://schema.org',
				'@type'      => 'FAQPage',
				'mainEntity' => $questions,
			),
			JSON_HEX_TAG | JSON_HEX_AMP
		);

		if ( $json ) {
			wp_print_inline_script_tag( $json, array( 'type' => 'application/ld+json' ) );
		}
	}

	/**
	 * Reduces HTML to one line of plain text.
	 *
	 * @param string $html HTML.
	 * @return string
	 */
	private static function plain_text( string $html ): string {
		// Keep words apart where a block or a line ends.
		$html = preg_replace( '#<br\s*/?>|</(?:p|li|div|h[1-6]|tr|td|th)>#i', '$0 ', strip_shortcodes( $html ) );
		$text = html_entity_decode( wp_strip_all_tags( (string) $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );

		return trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
	}
}
