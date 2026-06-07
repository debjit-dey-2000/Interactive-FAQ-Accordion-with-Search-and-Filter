<?php
/**
 * AJAX Handler Class.
 *
 * Handles AJAX requests for FAQ search functionality,
 * including query filtering and category-based filtering.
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
 * Class Ajax_Handler
 *
 * Processes AJAX search requests from the FAQ Accordion widget,
 * filtering FAQ items based on search query and category.
 *
 * @since 1.0.0
 */
class Ajax_Handler {

	/**
	 * Ajax_Handler constructor.
	 *
	 * Registers AJAX action hooks for both logged-in and non-logged-in users.
	 *
	 * @since  1.0.0
	 * @access public
	 */
	public function __construct() {
		add_action( 'wp_ajax_ifaq_search_faqs', array( $this, 'search_faqs' ) );
		add_action( 'wp_ajax_nopriv_ifaq_search_faqs', array( $this, 'search_faqs' ) );
	}

	/**
	 * Handle FAQ search AJAX request.
	 *
	 * Receives a search query, FAQ data (as JSON), and optional settings.
	 * Filters FAQs based on the search query (matching against question and answer text)
	 * and optional category filter. Returns matched FAQ indices for frontend highlighting.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void Outputs JSON response and terminates execution.
	 */
	public function search_faqs() {
		// Verify nonce for security.
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'ifaq_search_nonce' ) ) {
			wp_send_json_error(
				array(
					'message' => esc_html__( 'Security verification failed.', 'interactive-faq-accordion' ),
				),
				403
			);
		}

		// Get and sanitize the search query.
		$search_query = '';
		if ( isset( $_POST['search_query'] ) ) {
			$search_query = sanitize_text_field( wp_unslash( $_POST['search_query'] ) );
		} elseif ( isset( $_POST['search_term'] ) ) {
			$search_query = sanitize_text_field( wp_unslash( $_POST['search_term'] ) );
		}

		// Get and decode FAQ data.
		$faq_data_raw = isset( $_POST['faq_data'] ) ? wp_unslash( $_POST['faq_data'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$faq_data     = json_decode( $faq_data_raw, true );

		if ( ! is_array( $faq_data ) ) {
			wp_send_json_error(
				array(
					'message' => esc_html__( 'Invalid FAQ data provided.', 'interactive-faq-accordion' ),
				),
				400
			);
		}

		// Get and sanitize optional settings.
		$settings_raw = isset( $_POST['settings'] ) ? wp_unslash( $_POST['settings'] ) : '{}'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$settings     = json_decode( $settings_raw, true );

		if ( ! is_array( $settings ) ) {
			$settings = array();
		}

		// Get category filter if provided.
		$category_filter = isset( $settings['category'] ) ? sanitize_text_field( $settings['category'] ) : '';

		// Check search in answers option.
		$search_in_answers = true;
		if ( isset( $_POST['search_in_answers'] ) ) {
			$search_in_answers = '1' === $_POST['search_in_answers'] || 'true' === $_POST['search_in_answers'];
		} elseif ( isset( $settings['search_in_answers'] ) ) {
			$search_in_answers = (bool) $settings['search_in_answers'];
		}

		// Sanitize FAQ data.
		$sanitized_faqs = $this->sanitize_faq_data( $faq_data );

		// Filter FAQs based on search query, category, and answer search preference.
		$results = $this->filter_faqs( $sanitized_faqs, $search_query, $category_filter, $search_in_answers );

		wp_send_json_success( $results['matched_indices'] );
	}

	/**
	 * Sanitize FAQ data array.
	 *
	 * Processes each FAQ item to ensure question and answer content
	 * is properly sanitized for safe usage.
	 *
	 * @since  1.0.0
	 * @access private
	 * @param  array $faq_data Raw FAQ data array.
	 * @return array Sanitized FAQ data array.
	 */
	private function sanitize_faq_data( $faq_data ) {
		$sanitized = array();

		foreach ( $faq_data as $faq ) {
			$sanitized[] = array(
				'question' => isset( $faq['question'] ) ? sanitize_text_field( $faq['question'] ) : '',
				'answer'   => isset( $faq['answer'] ) ? wp_kses_post( $faq['answer'] ) : '',
				'category' => isset( $faq['category'] ) ? sanitize_text_field( $faq['category'] ) : '',
			);
		}

		return $sanitized;
	}

	/**
	 * Filter FAQs based on search query and category.
	 *
	 * Searches through both question and answer text of each FAQ item.
	 * If a category filter is provided, only FAQs matching that category
	 * are included in the results.
	 *
	 * @since  1.0.0
	 * @access private
	 * @param  array  $faqs              Sanitized FAQ data array.
	 * @param  string $search_query      The search term to filter by.
	 * @param  string $category_filter   Optional category to filter by.
	 * @param  bool   $search_in_answers Whether to search inside answer content.
	 * @return array {
	 *     Filtered results.
	 *
	 *     @type array $matched_indices Array of zero-based indices of matched FAQ items.
	 *     @type int   $total_count     Total number of matched items.
	 * }
	 */
	private function filter_faqs( $faqs, $search_query, $category_filter = '', $search_in_answers = true ) {
		$matched_indices = array();
		$search_lower    = mb_strtolower( $search_query, 'UTF-8' );

		foreach ( $faqs as $index => $faq ) {
			// Apply category filter if specified.
			if ( ! empty( $category_filter ) && ! empty( $faq['category'] ) ) {
				$faq_cats = array_map( 'trim', explode( ',', mb_strtolower( $faq['category'], 'UTF-8' ) ) );
				if ( ! in_array( mb_strtolower( $category_filter, 'UTF-8' ), $faq_cats, true ) ) {
					continue;
				}
			}

			// If search query is empty, all items match (within category filter).
			if ( empty( $search_query ) ) {
				$matched_indices[] = $index;
				continue;
			}

			// Search in question text.
			$question_lower = mb_strtolower( $faq['question'], 'UTF-8' );
			if ( mb_strpos( $question_lower, $search_lower ) !== false ) {
				$matched_indices[] = $index;
				continue;
			}

			// Search in answer text (strip HTML tags for plain text search).
			if ( $search_in_answers ) {
				$answer_plain = wp_strip_all_tags( $faq['answer'] );
				$answer_lower = mb_strtolower( $answer_plain, 'UTF-8' );
				if ( mb_strpos( $answer_lower, $search_lower ) !== false ) {
					$matched_indices[] = $index;
					continue;
				}
			}
		}

		return array(
			'matched_indices' => $matched_indices,
			'total_count'     => count( $matched_indices ),
		);
	}
}
