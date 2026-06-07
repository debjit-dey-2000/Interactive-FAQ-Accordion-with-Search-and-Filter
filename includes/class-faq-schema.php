<?php
/**
 * FAQ Schema Class.
 *
 * Generates valid JSON-LD structured data for FAQ pages
 * following Google's FAQ Rich Result standards.
 *
 * @package Interactive_FAQ_Accordion
 * @since   1.0.0
 */

namespace IFAQ;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class FAQ_Schema
 *
 * Handles the generation and output of FAQ structured data
 * in JSON-LD format for search engine rich results.
 *
 * @since 1.0.0
 */
class FAQ_Schema {

	/**
	 * Generate the FAQ schema structured data array.
	 *
	 * Creates a valid FAQPage JSON-LD schema array from the provided
	 * FAQ items. Only items with the 'enabled' flag set to true (or
	 * items without an explicit 'enabled' key) are included.
	 *
	 * @since  1.0.0
	 * @access public
	 * @static
	 * @param  array $faqs {
	 *     Array of FAQ items.
	 *
	 *     @type string $question The FAQ question text.
	 *     @type string $answer   The FAQ answer text (may contain HTML).
	 *     @type bool   $enabled  Optional. Whether this FAQ item should be included. Default true.
	 * }
	 * @return array|null The structured data array for JSON encoding, or null if no valid FAQs.
	 */
	public static function generate_schema( $faqs ) {
		if ( empty( $faqs ) || ! is_array( $faqs ) ) {
			return null;
		}

		$main_entity = array();

		foreach ( $faqs as $faq ) {
			// Skip disabled FAQ items.
			if ( isset( $faq['enabled'] ) && ! $faq['enabled'] ) {
				continue;
			}

			// Ensure both question and answer are present.
			$question = isset( $faq['question'] ) ? trim( $faq['question'] ) : '';
			$answer   = isset( $faq['answer'] ) ? trim( $faq['answer'] ) : '';

			if ( empty( $question ) || empty( $answer ) ) {
				continue;
			}

			// Strip HTML tags from answer but preserve basic text content.
			// Google allows HTML in acceptedAnswer but we strip for clean schema output.
			$clean_answer = wp_strip_all_tags( $answer );

			// Decode any remaining HTML entities.
			$clean_answer = html_entity_decode( $clean_answer, ENT_QUOTES, 'UTF-8' );

			// Normalize whitespace.
			$clean_answer = preg_replace( '/\s+/', ' ', $clean_answer );
			$clean_answer = trim( $clean_answer );

			$main_entity[] = array(
				'@type'          => 'Question',
				'name'           => sanitize_text_field( $question ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $clean_answer,
				),
			);
		}

		// Return null if no valid FAQ items were found.
		if ( empty( $main_entity ) ) {
			return null;
		}

		$schema = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $main_entity,
		);

		return $schema;
	}

	/**
	 * Render the FAQ schema as a JSON-LD script tag.
	 *
	 * Generates the structured data and outputs it within a
	 * <script type="application/ld+json"> tag. Intended to be
	 * hooked into wp_footer for output in the page footer.
	 *
	 * @since  1.0.0
	 * @access public
	 * @static
	 * @param  array $faqs Array of FAQ items. See generate_schema() for format.
	 * @return void Outputs the schema script tag directly.
	 */
	public static function render_schema( $faqs ) {
		$schema = self::generate_schema( $faqs );

		if ( is_null( $schema ) ) {
			return;
		}

		$json = wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT );

		if ( false === $json ) {
			return;
		}

		// Output the JSON-LD script tag.
		echo '<script type="application/ld+json">' . "\n";
		echo $json; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON-LD structured data must not be escaped.
		echo "\n" . '</script>' . "\n";
	}

	/**
	 * Hook the schema rendering into wp_footer.
	 *
	 * Registers a wp_footer action that outputs the FAQ schema
	 * for the given FAQ items.
	 *
	 * @since  1.0.0
	 * @access public
	 * @static
	 * @param  array $faqs Array of FAQ items. See generate_schema() for format.
	 * @return void
	 */
	public static function output_schema_in_footer( $faqs ) {
		add_action(
			'wp_footer',
			function () use ( $faqs ) {
				self::render_schema( $faqs );
			}
		);
	}
}
