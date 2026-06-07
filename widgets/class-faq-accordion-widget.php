<?php
/**
 * Interactive FAQ Accordion Widget
 *
 * Elementor widget that creates an interactive FAQ accordion
 * with search functionality, category filtering, and FAQ schema support.
 *
 * @package IFAQ\Widgets
 * @since   1.0.0
 */

namespace IFAQ\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class FAQ_Accordion_Widget
 *
 * Custom Elementor widget for interactive FAQ accordion with search,
 * category filtering, expand/collapse all, and JSON-LD FAQ schema.
 *
 * @since 1.0.0
 */
class FAQ_Accordion_Widget extends Widget_Base {

	/**
	 * Get widget name.
	 *
	 * Retrieve the widget name used internally by Elementor.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'ifaq-accordion';
	}

	/**
	 * Get widget title.
	 *
	 * Retrieve the widget title displayed in the Elementor panel.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return string Widget title.
	 */
	public function get_title() {
		return esc_html__( 'Interactive FAQ Accordion', 'interactive-faq-accordion' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve the widget icon displayed in the Elementor panel.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return string Widget icon CSS class.
	 */
	public function get_icon() {
		return 'eicon-accordion';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the widget belongs to.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return array( 'ws-elementor-widgets' );
	}

	/**
	 * Get widget keywords.
	 *
	 * Retrieve the list of keywords for widget search.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return array Widget keywords.
	 */
	public function get_keywords() {
		return array( 'faq', 'accordion', 'search', 'filter', 'questions', 'answers' );
	}

	/**
	 * Get script dependencies.
	 *
	 * Retrieve the list of script dependencies the widget requires.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return array Widget script dependencies.
	 */
	public function get_script_depends() {
		return array( 'ifaq-accordion' );
	}

	/**
	 * Get style dependencies.
	 *
	 * Retrieve the list of style dependencies the widget requires.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return array Widget style dependencies.
	 */
	public function get_style_depends() {
		return array( 'ifaq-accordion' );
	}

	/**
	 * Register widget controls.
	 *
	 * Add input fields to allow the user to customize the widget settings.
	 *
	 * @since  1.0.0
	 * @access protected
	 */
	protected function register_controls() {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	/*--------------------------------------------------------------
	 * CONTENT TAB
	 *--------------------------------------------------------------*/

	/**
	 * Register content tab controls.
	 *
	 * Adds all content-related sections and controls.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function register_content_controls() {
		$this->register_sources_section();
		$this->register_layout_section();
		$this->register_interactions_section();
		$this->register_search_filter_section();
	}

	/**
	 * Register Sources section.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function register_sources_section() {

		$this->start_controls_section(
			'section_sources',
			array(
				'label' => esc_html__( 'Sources', 'interactive-faq-accordion' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		// FAQ Source Selection.
		$this->add_control(
			'faq_source',
			array(
				'label'   => esc_html__( 'Data Source', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'repeater'  => esc_html__( 'Elementor Repeater', 'interactive-faq-accordion' ),
					'acf'       => esc_html__( 'ACF Repeater', 'interactive-faq-accordion' ),
					'post_type' => esc_html__( 'Post Type', 'interactive-faq-accordion' ),
				),
				'default' => 'repeater',
			)
		);

		// ACF Field Name.
		$this->add_control(
			'acf_field_name',
			array(
				'label'       => esc_html__( 'ACF Repeater Field Name', 'interactive-faq-accordion' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => 'e.g., faq_list',
				'description' => esc_html__( 'Enter the name of your ACF Repeater field.', 'interactive-faq-accordion' ),
				'condition'   => array(
					'faq_source' => 'acf',
				),
			)
		);

		// ACF Question Subfield.
		$this->add_control(
			'acf_question_subfield',
			array(
				'label'       => esc_html__( 'Question Subfield Key', 'interactive-faq-accordion' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'question',
				'description' => esc_html__( 'ACF subfield key for the question.', 'interactive-faq-accordion' ),
				'condition'   => array(
					'faq_source' => 'acf',
				),
			)
		);

		// ACF Answer Subfield.
		$this->add_control(
			'acf_answer_subfield',
			array(
				'label'       => esc_html__( 'Answer Subfield Key', 'interactive-faq-accordion' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'answer',
				'description' => esc_html__( 'ACF subfield key for the answer.', 'interactive-faq-accordion' ),
				'condition'   => array(
					'faq_source' => 'acf',
				),
			)
		);

		// ACF Category Subfield.
		$this->add_control(
			'acf_category_subfield',
			array(
				'label'       => esc_html__( 'Category Subfield Key', 'interactive-faq-accordion' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'category',
				'description' => esc_html__( 'ACF subfield key for the category (optional).', 'interactive-faq-accordion' ),
				'condition'   => array(
					'faq_source' => 'acf',
				),
			)
		);

		// ACF Image Subfield.
		$this->add_control(
			'acf_image_subfield',
			array(
				'label'       => esc_html__( 'Image Subfield Key', 'interactive-faq-accordion' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'image',
				'description' => esc_html__( 'ACF subfield key for the image (optional).', 'interactive-faq-accordion' ),
				'condition'   => array(
					'faq_source' => 'acf',
				),
			)
		);

		// Post Type Options.
		$post_types = get_post_types( array( 'public' => true ), 'objects' );
		$post_type_options = array();
		if ( ! empty( $post_types ) ) {
			foreach ( $post_types as $pt ) {
				// Only show default posts ('post') and custom post types (non-builtin public post types)
				if ( 'post' === $pt->name || ! $pt->_builtin ) {
					// Exclude elementor internal template post types
					if ( strpos( $pt->name, 'elementor_' ) === 0 ) {
						continue;
					}
					$post_type_options[ $pt->name ] = $pt->label;
				}
			}
		}

		$taxonomies = get_taxonomies( array( 'public' => true ), 'objects' );
		$taxonomy_options = array();
		if ( ! empty( $taxonomies ) ) {
			foreach ( $taxonomies as $tax ) {
				$taxonomy_options[ $tax->name ] = $tax->label;
			}
		}

		// Post Type Select.
		$this->add_control(
			'post_type_select',
			array(
				'label'     => esc_html__( 'Select Post Type', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => $post_type_options,
				'default'   => 'post',
				'condition' => array(
					'faq_source' => 'post_type',
				),
			)
		);

		// Post Type Taxonomy.
		$this->add_control(
			'post_type_taxonomy',
			array(
				'label'       => esc_html__( 'Select Taxonomy for Category', 'interactive-faq-accordion' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => $taxonomy_options,
				'default'     => 'category',
				'description' => esc_html__( 'Taxonomy used to group FAQs (Category filter).', 'interactive-faq-accordion' ),
				'condition'   => array(
					'faq_source' => 'post_type',
				),
			)
		);

		// Post Type Posts Per Page / Limit.
		$this->add_control(
			'post_type_posts_per_page',
			array(
				'label'       => esc_html__( 'Number of Posts', 'interactive-faq-accordion' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => -1,
				'description' => esc_html__( 'Enter -1 to fetch all posts.', 'interactive-faq-accordion' ),
				'condition'   => array(
					'faq_source' => 'post_type',
				),
			)
		);

		// Post Type OrderBy.
		$this->add_control(
			'post_type_orderby',
			array(
				'label'     => esc_html__( 'Order By', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => array(
					'date'       => esc_html__( 'Date', 'interactive-faq-accordion' ),
					'title'      => esc_html__( 'Title', 'interactive-faq-accordion' ),
					'menu_order' => esc_html__( 'Menu Order', 'interactive-faq-accordion' ),
					'rand'       => esc_html__( 'Random', 'interactive-faq-accordion' ),
					'ID'         => esc_html__( 'ID', 'interactive-faq-accordion' ),
				),
				'default'   => 'date',
				'condition' => array(
					'faq_source' => 'post_type',
				),
			)
		);

		// Post Type Order.
		$this->add_control(
			'post_type_order',
			array(
				'label'     => esc_html__( 'Order', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => array(
					'ASC'  => esc_html__( 'Ascending', 'interactive-faq-accordion' ),
					'DESC' => esc_html__( 'Descending', 'interactive-faq-accordion' ),
				),
				'default'   => 'DESC',
				'condition' => array(
					'faq_source' => 'post_type',
				),
			)
		);

		$repeater = new Repeater();

		// FAQ Question.
		$repeater->add_control(
			'faq_question',
			array(
				'label'       => esc_html__( 'Question', 'interactive-faq-accordion' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'FAQ Question', 'interactive-faq-accordion' ),
				'label_block' => true,
				'dynamic'     => array(
					'active' => true,
				),
			)
		);

		// FAQ Answer.
		$repeater->add_control(
			'faq_answer',
			array(
				'label'   => esc_html__( 'Answer', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::WYSIWYG,
				'default' => esc_html__( 'FAQ Answer content goes here.', 'interactive-faq-accordion' ),
				'dynamic' => array(
					'active' => true,
				),
			)
		);

		// FAQ Category.
		$repeater->add_control(
			'faq_category',
			array(
				'label'       => esc_html__( 'Category', 'interactive-faq-accordion' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
				'dynamic'     => array(
					'active' => true,
				),
			)
		);

		// FAQ Icon.
		$repeater->add_control(
			'faq_icon',
			array(
				'label'   => esc_html__( 'Icon', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array(
					'value'   => 'fa fa-question-circle',
					'library' => 'fa-solid',
				),
			)
		);

		// FAQ Image.
		$repeater->add_control(
			'faq_image',
			array(
				'label'   => esc_html__( 'Image', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array(
					'url' => '',
				),
			)
		);

		// FAQ Custom CSS Class.
		$repeater->add_control(
			'faq_custom_class',
			array(
				'label'       => esc_html__( 'Custom CSS Class', 'interactive-faq-accordion' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
			)
		);

		// FAQ Schema Enabled.
		$repeater->add_control(
			'faq_schema_enabled',
			array(
				'label'        => esc_html__( 'Enable FAQ Schema', 'interactive-faq-accordion' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'interactive-faq-accordion' ),
				'label_off'    => esc_html__( 'No', 'interactive-faq-accordion' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		// Add the repeater to the widget.
		$this->add_control(
			'faq_items',
			array(
				'label'       => esc_html__( 'FAQ Items', 'interactive-faq-accordion' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'condition'   => array(
					'faq_source' => 'repeater',
				),
				'default'     => array(
					array(
						'faq_question'       => esc_html__( 'What is this FAQ plugin?', 'interactive-faq-accordion' ),
						'faq_answer'         => esc_html__( 'This is an interactive FAQ accordion plugin for Elementor that supports search, category filtering, and FAQ schema markup.', 'interactive-faq-accordion' ),
						'faq_category'       => esc_html__( 'General', 'interactive-faq-accordion' ),
						'faq_schema_enabled' => 'yes',
					),
					array(
						'faq_question'       => esc_html__( 'How do I add new FAQ items?', 'interactive-faq-accordion' ),
						'faq_answer'         => esc_html__( 'Click the "Add Item" button in the FAQ Items section of the widget settings to add new questions and answers.', 'interactive-faq-accordion' ),
						'faq_category'       => esc_html__( 'Usage', 'interactive-faq-accordion' ),
						'faq_schema_enabled' => 'yes',
					),
					array(
						'faq_question'       => esc_html__( 'Does it support FAQ schema?', 'interactive-faq-accordion' ),
						'faq_answer'         => esc_html__( 'Yes, this widget generates JSON-LD structured data for FAQ rich results in Google Search. You can enable or disable it per item.', 'interactive-faq-accordion' ),
						'faq_category'       => esc_html__( 'Features', 'interactive-faq-accordion' ),
						'faq_schema_enabled' => 'yes',
					),
				),
				'title_field' => '{{{ faq_question }}}',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register Layout section.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function register_layout_section() {

		$this->start_controls_section(
			'section_layout',
			array(
				'label' => esc_html__( 'Layout', 'interactive-faq-accordion' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		// Layout Type.
		$this->add_control(
			'layout_type',
			array(
				'label'   => esc_html__( 'Layout Type', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'normal' => esc_html__( 'Normal Accordion', 'interactive-faq-accordion' ),
					'image'  => esc_html__( 'Image Accordion', 'interactive-faq-accordion' ),
				),
				'default' => 'normal',
			)
		);

		// Image Position.
		$this->add_control(
			'image_position',
			array(
				'label'   => esc_html__( 'Image Position', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'left'  => esc_html__( 'Left', 'interactive-faq-accordion' ),
					'right' => esc_html__( 'Right', 'interactive-faq-accordion' ),
				),
				'default'   => 'right',
				'condition' => array(
					'layout_type' => 'image',
				),
			)
		);

		// Image Transition.
		$this->add_control(
			'image_transition',
			array(
				'label'   => esc_html__( 'Image Transition', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'fade'  => esc_html__( 'Fade', 'interactive-faq-accordion' ),
					'zoom'  => esc_html__( 'Zoom', 'interactive-faq-accordion' ),
					'slide' => esc_html__( 'Slide', 'interactive-faq-accordion' ),
				),
				'default'   => 'fade',
				'condition' => array(
					'layout_type' => 'image',
				),
			)
		);

		// Image Transition Duration.
		$this->add_control(
			'image_transition_duration',
			array(
				'label'     => esc_html__( 'Image Transition Duration (ms)', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array(
						'min'  => 100,
						'max'  => 3000,
						'step' => 50,
					),
				),
				'default'   => array(
					'size' => 400,
					'unit' => 'px',
				),
				'selectors' => array(
					'{{WRAPPER}}' => '--ifaq-image-transition-duration: {{SIZE}}ms;',
				),
				'condition' => array(
					'layout_type' => 'image',
				),
			)
		);

		// Item Position (Responsive alignment).
		$this->add_responsive_control(
			'item_position',
			array(
				'label'     => esc_html__( 'Item Position', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'    => array(
						'title' => esc_html__( 'Left', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center'  => array(
						'title' => esc_html__( 'Center', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'   => array(
						'title' => esc_html__( 'Right', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-text-align-right',
					),
					'justify' => array(
						'title' => esc_html__( 'Justify', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-text-align-justify',
					),
				),
				'default'   => 'left',
				'selectors' => array(
					'{{WRAPPER}} .ifaq-question'      => 'text-align: {{VALUE}};',
					'{{WRAPPER}} .ifaq-question-text' => 'text-align: {{VALUE}};',
					'{{WRAPPER}} .ifaq-answer'        => 'text-align: {{VALUE}};',
				),
			)
		);

		// Icon Options Group Label.
		$this->add_control(
			'icon_heading',
			array(
				'label'     => esc_html__( 'Icon', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		// Icon Position (Responsive).
		$this->add_responsive_control(
			'icon_position',
			array(
				'label'     => esc_html__( 'Position', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'1' => array(
						'title' => esc_html__( 'Left', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-h-align-left',
					),
					'3' => array(
						'title' => esc_html__( 'Right', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-h-align-right',
					),
				),
				'default'   => '3',
				'selectors' => array(
					'{{WRAPPER}} .ifaq-toggle-icon' => '--ifaq-toggle-order: {{VALUE}};',
				),
			)
		);

		// Expand Icon.
		$this->add_control(
			'faq_expand_icon',
			array(
				'label'       => esc_html__( 'Expand', 'interactive-faq-accordion' ),
				'type'        => Controls_Manager::ICONS,
				'description' => esc_html__( 'Select or upload an icon to show when accordion is closed.', 'interactive-faq-accordion' ),
			)
		);

		// Collapse Icon.
		$this->add_control(
			'faq_collapse_icon',
			array(
				'label'       => esc_html__( 'Collapse', 'interactive-faq-accordion' ),
				'type'        => Controls_Manager::ICONS,
				'description' => esc_html__( 'Select or upload an icon to show when accordion is active.', 'interactive-faq-accordion' ),
			)
		);

		// Title HTML Tag choose option.
		$this->add_control(
			'title_tag',
			array(
				'label'   => esc_html__( 'Title HTML Tag', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'h1'   => 'h1',
					'h2'   => 'h2',
					'h3'   => 'h3',
					'h4'   => 'h4',
					'h5'   => 'h5',
					'h6'   => 'h6',
					'p'    => 'p',
					'span' => 'span',
					'div'  => 'div',
				),
				'default' => 'div',
				'separator' => 'before',
			)
		);

		// FAQ Schema.
		$this->add_control(
			'enable_schema_global',
			array(
				'label'        => esc_html__( 'FAQ Schema', 'interactive-faq-accordion' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'interactive-faq-accordion' ),
				'label_off'    => esc_html__( 'No', 'interactive-faq-accordion' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Generates JSON-LD structured data for FAQ rich results', 'interactive-faq-accordion' ),
			)
		);

		// Enable Load More.
		$this->add_control(
			'enable_load_more',
			array(
				'label'        => esc_html__( 'Enable Load More', 'interactive-faq-accordion' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'interactive-faq-accordion' ),
				'label_off'    => esc_html__( 'No', 'interactive-faq-accordion' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			)
		);

		// Initial Items.
		$this->add_control(
			'load_more_limit',
			array(
				'label'     => esc_html__( 'Initial Items to Show', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array(
						'min'  => 1,
						'max'  => 50,
						'step' => 1,
					),
				),
				'default'   => array(
					'size' => 10,
					'unit' => 'px',
				),
				'condition' => array(
					'enable_load_more' => 'yes',
				),
			)
		);

		// Items to Reveal on Click.
		$this->add_control(
			'load_more_increment',
			array(
				'label'     => esc_html__( 'Items to Show on Click', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array(
						'min'  => 1,
						'max'  => 50,
						'step' => 1,
					),
				),
				'default'   => array(
					'size' => 5,
					'unit' => 'px',
				),
				'condition' => array(
					'enable_load_more' => 'yes',
				),
			)
		);

		// Button Text.
		$this->add_control(
			'load_more_text',
			array(
				'label'       => esc_html__( 'Button Text', 'interactive-faq-accordion' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Load More', 'interactive-faq-accordion' ),
				'placeholder' => esc_html__( 'Load More', 'interactive-faq-accordion' ),
				'condition'   => array(
					'enable_load_more' => 'yes',
				),
			)
		);

		// Button Icon.
		$this->add_control(
			'load_more_icon',
			array(
				'label'       => esc_html__( 'Button Icon', 'interactive-faq-accordion' ),
				'type'        => Controls_Manager::ICONS,
				'condition'   => array(
					'enable_load_more' => 'yes',
				),
			)
		);

		// Icon Position.
		$this->add_control(
			'load_more_icon_position',
			array(
				'label'     => esc_html__( 'Icon Position', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => array(
					'before' => esc_html__( 'Before Text', 'interactive-faq-accordion' ),
					'after'  => esc_html__( 'After Text', 'interactive-faq-accordion' ),
				),
				'default'   => 'after',
				'condition' => array(
					'enable_load_more' => 'yes',
					'load_more_icon[value]!' => '', // only show if an icon is selected!
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register Interactions section.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function register_interactions_section() {

		$this->start_controls_section(
			'section_interactions',
			array(
				'label' => esc_html__( 'Interactions', 'interactive-faq-accordion' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		// Default State.
		$this->add_control(
			'default_state',
			array(
				'label'   => esc_html__( 'Default State', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'first'     => esc_html__( 'First expanded', 'interactive-faq-accordion' ),
					'collapsed' => esc_html__( 'All collapsed', 'interactive-faq-accordion' ),
					'expanded'  => esc_html__( 'All expanded', 'interactive-faq-accordion' ),
				),
				'default' => 'first',
			)
		);

		// Max Items Expanded (Mode).
		$this->add_control(
			'max_items_expanded',
			array(
				'label'   => esc_html__( 'Max Items Expanded', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'single'   => esc_html__( 'One', 'interactive-faq-accordion' ),
					'multiple' => esc_html__( 'Multiple', 'interactive-faq-accordion' ),
				),
				'default' => 'single',
			)
		);

		// Animation Duration slider.
		$this->add_control(
			'animation_duration',
			array(
				'label'   => esc_html__( 'Animation Duration (ms)', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => array(
					'px' => array(
						'min'  => 0,
						'max'  => 2000,
						'step' => 50,
					),
				),
				'default' => array(
					'size' => 400,
					'unit' => 'px',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register Search & Filter Settings section.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function register_search_filter_section() {

		$this->start_controls_section(
			'section_search_filter',
			array(
				'label' => esc_html__( 'Search & Filter Settings', 'interactive-faq-accordion' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		// Enable Category Filter.
		$this->add_control(
			'enable_category_filter',
			array(
				'label'        => esc_html__( 'Enable Category Filter', 'interactive-faq-accordion' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'interactive-faq-accordion' ),
				'label_off'    => esc_html__( 'No', 'interactive-faq-accordion' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		// Filter Type.
		$this->add_control(
			'filter_type',
			array(
				'label'   => esc_html__( 'Filter Type', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'dropdown' => esc_html__( 'Dropdown', 'interactive-faq-accordion' ),
					'buttons'  => esc_html__( 'Buttons', 'interactive-faq-accordion' ),
					'tabs'     => esc_html__( 'Tabs', 'interactive-faq-accordion' ),
				),
				'default' => 'buttons',
				'condition' => array(
					'enable_category_filter' => 'yes',
				),
			)
		);

		// Show Filter Counts.
		$this->add_control(
			'show_filter_counts',
			array(
				'label'        => esc_html__( 'Show Counts', 'interactive-faq-accordion' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'interactive-faq-accordion' ),
				'label_off'    => esc_html__( 'No', 'interactive-faq-accordion' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition' => array(
					'enable_category_filter' => 'yes',
				),
			)
		);

		// Show All Button.
		$this->add_control(
			'show_all_button',
			array(
				'label'        => esc_html__( 'Show All Button', 'interactive-faq-accordion' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'interactive-faq-accordion' ),
				'label_off'    => esc_html__( 'No', 'interactive-faq-accordion' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition' => array(
					'enable_category_filter' => 'yes',
				),
			)
		);

		// All Button Text.
		$this->add_control(
			'all_button_text',
			array(
				'label'   => esc_html__( 'All Button Text', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'All', 'interactive-faq-accordion' ),
				'condition' => array(
					'enable_category_filter' => 'yes',
				),
			)
		);

		// Enable Search.
		$this->add_control(
			'enable_search',
			array(
				'label'        => esc_html__( 'Enable Search', 'interactive-faq-accordion' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'interactive-faq-accordion' ),
				'label_off'    => esc_html__( 'No', 'interactive-faq-accordion' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator' => 'before',
			)
		);

		// Search Placeholder.
		$this->add_control(
			'search_placeholder',
			array(
				'label'   => esc_html__( 'Search Placeholder', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Search FAQs...', 'interactive-faq-accordion' ),
				'condition' => array(
					'enable_search' => 'yes',
				),
			)
		);

		// No Results Text.
		$this->add_control(
			'no_results_text',
			array(
				'label'   => esc_html__( 'No Results Text', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'No FAQs found.', 'interactive-faq-accordion' ),
				'condition' => array(
					'enable_search' => 'yes',
				),
			)
		);

		// No Results Alignment (Responsive).
		$this->add_responsive_control(
			'no_results_alignment',
			array(
				'label'     => esc_html__( 'No Results Alignment', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .ifaq-no-results' => 'text-align: {{VALUE}}; justify-content: {{VALUE}};',
				),
				'condition' => array(
					'enable_search' => 'yes',
				),
			)
		);

		// Enable AJAX Search.
		$this->add_control(
			'enable_ajax_search',
			array(
				'label'        => esc_html__( 'Enable AJAX Search', 'interactive-faq-accordion' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'interactive-faq-accordion' ),
				'label_off'    => esc_html__( 'No', 'interactive-faq-accordion' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition' => array(
					'enable_search' => 'yes',
				),
			)
		);

		// Minimum Search Characters.
		$this->add_control(
			'min_search_chars',
			array(
				'label'   => esc_html__( 'Minimum Characters', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 1,
				'min'     => 1,
				'max'     => 10,
				'condition' => array(
					'enable_search' => 'yes',
				),
			)
		);

		// Search Delay.
		$this->add_control(
			'search_delay',
			array(
				'label'   => esc_html__( 'Search Delay (ms)', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 300,
				'min'     => 0,
				'max'     => 2000,
				'step'    => 50,
				'condition' => array(
					'enable_search' => 'yes',
				),
			)
		);

		// Search Answer Content.
		$this->add_control(
			'search_answer_content',
			array(
				'label'        => esc_html__( 'Search in Answers', 'interactive-faq-accordion' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'interactive-faq-accordion' ),
				'label_off'    => esc_html__( 'No', 'interactive-faq-accordion' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition' => array(
					'enable_search' => 'yes',
				),
			)
		);

		// Highlight Keywords.
		$this->add_control(
			'highlight_keywords',
			array(
				'label'        => esc_html__( 'Highlight Keywords', 'interactive-faq-accordion' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'interactive-faq-accordion' ),
				'label_off'    => esc_html__( 'No', 'interactive-faq-accordion' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition' => array(
					'enable_search' => 'yes',
				),
			)
		);

		// Show Result Count.
		$this->add_control(
			'show_result_count',
			array(
				'label'        => esc_html__( 'Show Result Count', 'interactive-faq-accordion' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'interactive-faq-accordion' ),
				'label_off'    => esc_html__( 'No', 'interactive-faq-accordion' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition' => array(
					'enable_search' => 'yes',
				),
			)
		);

		// Enable Clear Button.
		$this->add_control(
			'enable_clear_button',
			array(
				'label'        => esc_html__( 'Show Clear Button', 'interactive-faq-accordion' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'interactive-faq-accordion' ),
				'label_off'    => esc_html__( 'No', 'interactive-faq-accordion' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition' => array(
					'enable_search' => 'yes',
				),
			)
		);

		// Custom Search Icon.
		$this->add_control(
			'search_icon',
			array(
				'label'       => esc_html__( 'Search Icon', 'interactive-faq-accordion' ),
				'type'        => Controls_Manager::ICONS,
				'description' => esc_html__( 'Upload a custom SVG or pick an icon for the search field. Leave empty for the default magnifier icon.', 'interactive-faq-accordion' ),
				'condition' => array(
					'enable_search' => 'yes',
				),
			)
		);

		$this->end_controls_section();
	}

	/*--------------------------------------------------------------
	 * STYLE TAB
	 *--------------------------------------------------------------*/

	/**
	 * Register style tab controls.
	 *
	 * Adds all style-related sections and controls.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function register_style_controls() {
		$this->register_search_style_section();
		$this->register_search_filter_container_style_section();
		$this->register_filter_style_section();
		$this->register_accordion_style_section();
		$this->register_header_style_section();
		$this->register_content_style_section();
		$this->register_image_accordion_style_section();
		$this->register_load_more_style_section();
	}

	/**
	 * Register Search Box Style section.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function register_search_style_section() {

		$this->start_controls_section(
			'section_search_styles',
			array(
				'label'     => esc_html__( 'Search Box Styles', 'interactive-faq-accordion' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'enable_search' => 'yes',
				),
			)
		);

		// Search Typography.
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'search_typography',
				'label'    => esc_html__( 'Typography', 'interactive-faq-accordion' ),
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'selector' => '{{WRAPPER}} .ifaq-search-input',
			)
		);

		// Search & Filter Gap.
		$this->add_responsive_control(
			'search_filter_gap',
			array(
				'label'      => esc_html__( 'Search & Filter Gap', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
				),
				'default' => array(
					'size' => 20,
					'unit' => 'px',
				),
				'selectors' => array(
					'{{WRAPPER}} .ifaq-sidebar-column' => 'gap: {{SIZE}}{{UNIT}};',
				),
				'condition' => array(
					'enable_search' => 'yes',
				),
			)
		);

		// Search Text Color.
		$this->add_control(
			'search_text_color',
			array(
				'label'     => esc_html__( 'Text Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_TEXT,
				),
				'selectors' => array(
					'{{WRAPPER}} .ifaq-search-input' => 'color: {{VALUE}};',
				),
			)
		);

		// Search Placeholder Color.
		$this->add_control(
			'search_placeholder_color',
			array(
				'label'     => esc_html__( 'Placeholder Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-search-input::placeholder'       => 'color: {{VALUE}};',
					'{{WRAPPER}} .ifaq-search-input::-webkit-input-placeholder' => 'color: {{VALUE}};',
					'{{WRAPPER}} .ifaq-search-input::-moz-placeholder'  => 'color: {{VALUE}};',
					'{{WRAPPER}} .ifaq-search-input:-ms-input-placeholder' => 'color: {{VALUE}};',
				),
			)
		);

		// Search Background Color.
		$this->add_control(
			'search_bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-search-input' => 'background-color: {{VALUE}};',
				),
			)
		);

		// Search Border.
		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'search_border',
				'label'    => esc_html__( 'Border', 'interactive-faq-accordion' ),
				'selector' => '{{WRAPPER}} .ifaq-search-input',
			)
		);

		// Search Border Radius.
		$this->add_responsive_control(
			'search_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-search-input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Search Padding.
		$this->add_responsive_control(
			'search_padding',
			array(
				'label'      => esc_html__( 'Padding', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-search-input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Search Margin.
		$this->add_responsive_control(
			'search_margin',
			array(
				'label'      => esc_html__( 'Margin', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-search-container' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Search Width.
		$this->add_responsive_control(
			'search_width',
			array(
				'label'      => esc_html__( 'Width', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em' ),
				'range'      => array(
					'px' => array(
						'min' => 100,
						'max' => 1200,
					),
					'%'  => array(
						'min' => 10,
						'max' => 100,
					),
					'em' => array(
						'min' => 5,
						'max' => 80,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-search-container' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		// Search Height.
		$this->add_responsive_control(
			'search_height',
			array(
				'label'      => esc_html__( 'Height', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array(
					'px' => array(
						'min' => 20,
						'max' => 100,
					),
					'em' => array(
						'min' => 1,
						'max' => 10,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-search-input' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		// Search Focus Border Color.
		$this->add_control(
			'search_focus_border_color',
			array(
				'label'     => esc_html__( 'Focus Border Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-search-input:focus' => 'border-color: {{VALUE}};',
				),
			)
		);

		// Search Focus Background Color.
		$this->add_control(
			'search_focus_bg_color',
			array(
				'label'     => esc_html__( 'Focus Background Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-search-input:focus' => 'background-color: {{VALUE}};',
				),
			)
		);

		// Search Icon Size.
		$this->add_responsive_control(
			'search_icon_size',
			array(
				'label'      => esc_html__( 'Search Icon Size', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array(
					'px' => array(
						'min' => 8,
						'max' => 40,
					),
					'em' => array(
						'min' => 0.5,
						'max' => 3,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-search-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		// Search Icon Color.
		$this->add_control(
			'search_icon_color',
			array(
				'label'     => esc_html__( 'Search Icon Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-search-icon svg' => 'fill: {{VALUE}};',
				),
			)
		);

		// Clear Button Color.
		$this->add_control(
			'clear_btn_color',
			array(
				'label'     => esc_html__( 'Clear Button Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-clear-btn svg' => 'fill: {{VALUE}};',
				),
				'condition' => array(
					'enable_clear_button' => 'yes',
				),
			)
		);

		// Clear Button Hover Color.
		$this->add_control(
			'clear_btn_hover_color',
			array(
				'label'     => esc_html__( 'Clear Button Hover Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-clear-btn:hover svg' => 'fill: {{VALUE}};',
				),
				'condition' => array(
					'enable_clear_button' => 'yes',
				),
			)
		);

		// Results Count Heading.
		$this->add_control(
			'results_count_style_heading',
			array(
				'label'     => esc_html__( 'Results Count Text', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array(
					'show_result_count' => 'yes',
				),
			)
		);

		// Results Count Typography.
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'results_count_typography',
				'label'    => esc_html__( 'Typography', 'interactive-faq-accordion' ),
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'selector' => '{{WRAPPER}} .ifaq-result-count',
				'condition' => array(
					'show_result_count' => 'yes',
				),
			)
		);

		// Results Count Color.
		$this->add_control(
			'results_count_color',
			array(
				'label'     => esc_html__( 'Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-result-count' => 'color: {{VALUE}};',
				),
				'condition' => array(
					'show_result_count' => 'yes',
				),
			)
		);

		// Results Count Alignment (Responsive).
		$this->add_responsive_control(
			'results_count_alignment',
			array(
				'label'   => esc_html__( 'Alignment', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => array(
					'left' => array(
						'title' => esc_html__( 'Left', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right' => array(
						'title' => esc_html__( 'Right', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => 'left',
				'selectors' => array(
					'{{WRAPPER}} .ifaq-result-count' => 'text-align: {{VALUE}};',
				),
				'condition' => array(
					'show_result_count' => 'yes',
				),
			)
		);

		// Results Count Margin (Responsive).
		$this->add_responsive_control(
			'results_count_margin',
			array(
				'label'      => esc_html__( 'Margin', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-result-count' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition' => array(
					'show_result_count' => 'yes',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register Search & Filter Container Style section.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function register_search_filter_container_style_section() {
		$this->start_controls_section(
			'section_search_filter_container',
			array(
				'label'      => esc_html__( 'Search & Filter Container', 'interactive-faq-accordion' ),
				'tab'        => Controls_Manager::TAB_STYLE,
				'conditions' => array(
					'relation' => 'or',
					'terms'    => array(
						array(
							'name'     => 'enable_search',
							'operator' => '==',
							'value'    => 'yes',
						),
						array(
							'name'     => 'enable_category_filter',
							'operator' => '==',
							'value'    => 'yes',
						),
					),
				),
			)
		);

		// Direction.
		$this->add_responsive_control(
			'sidebar_direction',
			array(
				'label'     => esc_html__( 'Direction', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'row' => array(
						'title' => esc_html__( 'Row - Horizontal', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-arrow-right',
					),
					'column' => array(
						'title' => esc_html__( 'Column - Vertical', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-arrow-down',
					),
					'row-reverse' => array(
						'title' => esc_html__( 'Row Reverse', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-arrow-left',
					),
					'column-reverse' => array(
						'title' => esc_html__( 'Column Reverse', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-arrow-up',
					),
				),
				'default'   => 'column',
				'selectors' => array(
					'{{WRAPPER}} .ifaq-search-filter-wrap' => 'flex-direction: {{VALUE}};',
				),
			)
		);

		// Justify Content.
		$this->add_responsive_control(
			'sidebar_justify_content',
			array(
				'label'     => esc_html__( 'Justify Content', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array(
						'title' => esc_html__( 'Start', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-justify-start-h',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-justify-center-h',
					),
					'flex-end' => array(
						'title' => esc_html__( 'End', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-justify-end-h',
					),
					'space-between' => array(
						'title' => esc_html__( 'Space Between', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-justify-space-between-h',
					),
					'space-around' => array(
						'title' => esc_html__( 'Space Around', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-justify-space-around-h',
					),
					'space-evenly' => array(
						'title' => esc_html__( 'Space Evenly', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-justify-space-evenly-h',
					),
				),
				'default'   => 'flex-start',
				'selectors' => array(
					'{{WRAPPER}} .ifaq-search-filter-wrap' => 'justify-content: {{VALUE}};',
				),
			)
		);

		// Align Items.
		$this->add_responsive_control(
			'sidebar_align_items',
			array(
				'label'     => esc_html__( 'Align Items', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array(
						'title' => esc_html__( 'Start', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-align-start-v',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-align-center-v',
					),
					'flex-end' => array(
						'title' => esc_html__( 'End', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-align-end-v',
					),
					'stretch' => array(
						'title' => esc_html__( 'Stretch', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-align-stretch-v',
					),
				),
				'default'   => 'stretch',
				'selectors' => array(
					'{{WRAPPER}} .ifaq-search-filter-wrap' => 'align-items: {{VALUE}};',
				),
			)
		);

		// Gaps heading.
		$this->add_control(
			'sidebar_gaps_heading',
			array(
				'label'     => esc_html__( 'Gaps', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		// Column Gap.
		$this->add_responsive_control(
			'sidebar_column_gap',
			array(
				'label'      => esc_html__( 'Column Gap (px)', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', '%' ),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
				),
				'default' => array(
					'size' => 20,
					'unit' => 'px',
				),
				'selectors' => array(
					'{{WRAPPER}} .ifaq-search-filter-wrap' => 'column-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		// Row Gap.
		$this->add_responsive_control(
			'sidebar_row_gap',
			array(
				'label'      => esc_html__( 'Row Gap (px)', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', '%' ),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
				),
				'default' => array(
					'size' => 20,
					'unit' => 'px',
				),
				'selectors' => array(
					'{{WRAPPER}} .ifaq-search-filter-wrap' => 'row-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		// Wrap.
		$this->add_responsive_control(
			'sidebar_wrap',
			array(
				'label'     => esc_html__( 'Wrap', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'nowrap' => array(
						'title' => esc_html__( 'No Wrap', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-nowrap',
					),
					'wrap' => array(
						'title' => esc_html__( 'Wrap', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-wrap',
					),
				),
				'default'   => 'nowrap',
				'selectors' => array(
					'{{WRAPPER}} .ifaq-search-filter-wrap' => 'flex-wrap: {{VALUE}};',
				),
			)
		);

		// Background heading.
		$this->add_control(
			'sidebar_background_heading',
			array(
				'label'     => esc_html__( 'Background', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		// Background.
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'sidebar_background',
				'label'    => esc_html__( 'Background', 'interactive-faq-accordion' ),
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .ifaq-search-filter-wrap',
			)
		);

		// Border heading.
		$this->add_control(
			'sidebar_border_heading',
			array(
				'label'     => esc_html__( 'Border & Spacing', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		// Border.
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'sidebar_border',
				'label'    => esc_html__( 'Border', 'interactive-faq-accordion' ),
				'selector' => '{{WRAPPER}} .ifaq-search-filter-wrap',
			)
		);

		// Border Radius.
		$this->add_responsive_control(
			'sidebar_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-search-filter-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Padding.
		$this->add_responsive_control(
			'sidebar_padding',
			array(
				'label'      => esc_html__( 'Padding', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-search-filter-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Margin.
		$this->add_responsive_control(
			'sidebar_margin',
			array(
				'label'      => esc_html__( 'Margin', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-search-filter-wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register Category Filter Style section.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function register_filter_style_section() {

		$this->start_controls_section(
			'section_filter_styles',
			array(
				'label'     => esc_html__( 'Category Filter Styles', 'interactive-faq-accordion' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'enable_category_filter' => 'yes',
				),
			)
		);

		// Filter Typography.
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'filter_typography',
				'label'    => esc_html__( 'Typography', 'interactive-faq-accordion' ),
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'selector' => '{{WRAPPER}} .ifaq-filter-item',
			)
		);

		$this->start_controls_tabs( 'filter_style_tabs' );

		// Normal State Tab.
		$this->start_controls_tab(
			'filter_normal_tab',
			array(
				'label' => esc_html__( 'Normal', 'interactive-faq-accordion' ),
			)
		);

		// Filter Color.
		$this->add_control(
			'filter_color',
			array(
				'label'     => esc_html__( 'Text Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_TEXT,
				),
				'selectors' => array(
					'{{WRAPPER}} .ifaq-filter-item' => 'color: {{VALUE}};',
				),
			)
		);

		// Filter Background Color.
		$this->add_control(
			'filter_bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-filter-item' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover State Tab.
		$this->start_controls_tab(
			'filter_hover_tab',
			array(
				'label' => esc_html__( 'Hover', 'interactive-faq-accordion' ),
			)
		);

		// Filter Hover Color.
		$this->add_control(
			'filter_hover_color',
			array(
				'label'     => esc_html__( 'Text Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-filter-item:hover' => 'color: {{VALUE}};',
				),
			)
		);

		// Filter Hover Background Color.
		$this->add_control(
			'filter_hover_bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-filter-item:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// Active State Tab.
		$this->start_controls_tab(
			'filter_active_tab',
			array(
				'label' => esc_html__( 'Active', 'interactive-faq-accordion' ),
			)
		);

		// Filter Active Color.
		$this->add_control(
			'filter_active_color',
			array(
				'label'     => esc_html__( 'Text Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-filter-item.active' => 'color: {{VALUE}};',
				),
			)
		);

		// Filter Active Background Color.
		$this->add_control(
			'filter_active_bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-filter-item.active' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Filter Border.
		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'filter_border',
				'label'    => esc_html__( 'Border', 'interactive-faq-accordion' ),
				'selector' => '{{WRAPPER}} .ifaq-filter-item',
			)
		);

		// Filter Border Radius.
		$this->add_responsive_control(
			'filter_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-filter-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Filter Padding.
		$this->add_responsive_control(
			'filter_padding',
			array(
				'label'      => esc_html__( 'Padding', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-filter-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Filter Spacing.
		$this->add_responsive_control(
			'filter_spacing',
			array(
				'label'      => esc_html__( 'Spacing', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 50,
					),
					'em' => array(
						'min' => 0,
						'max' => 5,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-filter-container' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		// Filter Alignment.
		$this->add_responsive_control(
			'filter_alignment',
			array(
				'label'     => esc_html__( 'Alignment', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array(
						'title' => esc_html__( 'Left', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center'     => array(
						'title' => esc_html__( 'Center', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-text-align-center',
					),
					'flex-end'   => array(
						'title' => esc_html__( 'Right', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => 'flex-start',
				'selectors' => array(
					'{{WRAPPER}} .ifaq-filter-container' => 'justify-content: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register Accordion Style section.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function register_accordion_style_section() {

		$this->start_controls_section(
			'section_accordion_styles',
			array(
				'label' => esc_html__( 'Accordion', 'interactive-faq-accordion' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		// Space between Items (Responsive Slider).
		$this->add_responsive_control(
			'accordion_spacing',
			array(
				'label'      => esc_html__( 'Space between Items', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
					'em' => array(
						'min' => 0,
						'max' => 5,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-items-container' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		// Distance from content (Responsive Slider).
		$this->add_responsive_control(
			'distance_from_content',
			array(
				'label'      => esc_html__( 'Distance from content', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
					'em' => array(
						'min' => 0,
						'max' => 5,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-answer' => 'margin-top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		// Transition Duration.
		$this->add_control(
			'accordion_transition_duration',
			array(
				'label'      => esc_html__( 'Transition Duration (ms)', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 2000,
						'step' => 50,
					),
				),
				'default'    => array(
					'size' => 300,
					'unit' => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}}' => '--ifaq-transition-speed: {{SIZE}}ms;',
				),
			)
		);

		// Accordion Item Normal / Hover / Active states tabs.
		$this->start_controls_tabs( 'accordion_item_style_tabs' );

		// Normal State.
		$this->start_controls_tab(
			'accordion_item_normal_tab',
			array(
				'label' => esc_html__( 'Normal', 'interactive-faq-accordion' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'accordion_item_bg',
				'label'    => esc_html__( 'Background Type', 'interactive-faq-accordion' ),
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .ifaq-item',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'accordion_item_border',
				'label'    => esc_html__( 'Border Type', 'interactive-faq-accordion' ),
				'selector' => '{{WRAPPER}} .ifaq-item',
			)
		);

		$this->add_responsive_control(
			'accordion_item_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'accordion_item_padding',
			array(
				'label'      => esc_html__( 'Padding', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-question' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover State.
		$this->start_controls_tab(
			'accordion_item_hover_tab',
			array(
				'label' => esc_html__( 'Hover', 'interactive-faq-accordion' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'accordion_item_bg_hover',
				'label'    => esc_html__( 'Background Type', 'interactive-faq-accordion' ),
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .ifaq-item:hover',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'accordion_item_border_hover',
				'label'    => esc_html__( 'Border Type', 'interactive-faq-accordion' ),
				'selector' => '{{WRAPPER}} .ifaq-item:hover',
			)
		);

		$this->add_responsive_control(
			'accordion_item_border_radius_hover',
			array(
				'label'      => esc_html__( 'Border Radius', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-item:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'accordion_item_padding_hover',
			array(
				'label'      => esc_html__( 'Padding', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-question:hover' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		// Active State.
		$this->start_controls_tab(
			'accordion_item_active_tab',
			array(
				'label' => esc_html__( 'Active', 'interactive-faq-accordion' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'accordion_item_bg_active',
				'label'    => esc_html__( 'Background Type', 'interactive-faq-accordion' ),
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .ifaq-item.active',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'accordion_item_border_active',
				'label'    => esc_html__( 'Border Type', 'interactive-faq-accordion' ),
				'selector' => '{{WRAPPER}} .ifaq-item.active',
			)
		);

		$this->add_responsive_control(
			'accordion_item_border_radius_active',
			array(
				'label'      => esc_html__( 'Border Radius', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-item.active' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'accordion_item_padding_active',
			array(
				'label'      => esc_html__( 'Padding', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-item.active .ifaq-question' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Register Header Style section.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function register_header_style_section() {

		$this->start_controls_section(
			'section_header_styles',
			array(
				'label' => esc_html__( 'Header', 'interactive-faq-accordion' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);



		// Title Heading.
		$this->add_control(
			'title_style_heading',
			array(
				'label'     => esc_html__( 'Title', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::HEADING,
			)
		);

		// Typography.
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Typography', 'interactive-faq-accordion' ),
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_PRIMARY,
				),
				'selector' => '{{WRAPPER}} .ifaq-question-text',
			)
		);

		// Title Normal / Hover / Active states tabs.
		$this->start_controls_tabs( 'title_style_tabs' );

		// Normal State.
		$this->start_controls_tab(
			'title_normal_tab',
			array(
				'label' => esc_html__( 'Normal', 'interactive-faq-accordion' ),
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_PRIMARY,
				),
				'selectors' => array(
					'{{WRAPPER}} .ifaq-question-text' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'title_text_shadow',
				'label'    => esc_html__( 'Text Shadow', 'interactive-faq-accordion' ),
				'selector' => '{{WRAPPER}} .ifaq-question-text',
			)
		);

		$this->add_control(
			'title_stroke_width',
			array(
				'label'     => esc_html__( 'Text Stroke Width', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array(
						'min' => 0,
						'max' => 10,
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .ifaq-question-text' => '-webkit-text-stroke-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'title_stroke_color',
			array(
				'label'     => esc_html__( 'Text Stroke Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-question-text' => '-webkit-text-stroke-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover State.
		$this->start_controls_tab(
			'title_hover_tab',
			array(
				'label' => esc_html__( 'Hover', 'interactive-faq-accordion' ),
			)
		);

		$this->add_control(
			'title_color_hover',
			array(
				'label'     => esc_html__( 'Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-question:hover .ifaq-question-text' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'title_text_shadow_hover',
				'label'    => esc_html__( 'Text Shadow', 'interactive-faq-accordion' ),
				'selector' => '{{WRAPPER}} .ifaq-question:hover .ifaq-question-text',
			)
		);

		$this->add_control(
			'title_stroke_width_hover',
			array(
				'label'     => esc_html__( 'Text Stroke Width', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array(
						'min' => 0,
						'max' => 10,
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .ifaq-question:hover .ifaq-question-text' => '-webkit-text-stroke-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'title_stroke_color_hover',
			array(
				'label'     => esc_html__( 'Text Stroke Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-question:hover .ifaq-question-text' => '-webkit-text-stroke-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// Active State.
		$this->start_controls_tab(
			'title_active_tab',
			array(
				'label' => esc_html__( 'Active', 'interactive-faq-accordion' ),
			)
		);

		$this->add_control(
			'title_color_active',
			array(
				'label'     => esc_html__( 'Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-item.active .ifaq-question-text' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'title_text_shadow_active',
				'label'    => esc_html__( 'Text Shadow', 'interactive-faq-accordion' ),
				'selector' => '{{WRAPPER}} .ifaq-item.active .ifaq-question-text',
			)
		);

		$this->add_control(
			'title_stroke_width_active',
			array(
				'label'     => esc_html__( 'Text Stroke Width', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array(
						'min' => 0,
						'max' => 10,
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .ifaq-item.active .ifaq-question-text' => '-webkit-text-stroke-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'title_stroke_color_active',
			array(
				'label'     => esc_html__( 'Text Stroke Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-item.active .ifaq-question-text' => '-webkit-text-stroke-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Icon Heading.
		$this->add_control(
			'icon_style_heading',
			array(
				'label'     => esc_html__( 'Icon', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		// Size.
		$this->add_responsive_control(
			'icon_size',
			array(
				'label'      => esc_html__( 'Size', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array(
					'px' => array(
						'min' => 8,
						'max' => 60,
					),
					'em' => array(
						'min' => 0.5,
						'max' => 5,
					),
				),
				'default' => array(
					'size' => 15,
					'unit' => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-toggle-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .ifaq-toggle-icon i'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .ifaq-question-icon'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .ifaq-question-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		// Icon Normal / Hover / Active states tabs.
		$this->start_controls_tabs( 'icon_style_tabs' );

		// Normal State.
		$this->start_controls_tab(
			'icon_normal_tab',
			array(
				'label' => esc_html__( 'Normal', 'interactive-faq-accordion' ),
			)
		);

		$this->add_control(
			'icon_color',
			array(
				'label'     => esc_html__( 'Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-toggle-icon svg'    => 'fill: {{VALUE}}; stroke: {{VALUE}};',
					'{{WRAPPER}} .ifaq-toggle-icon i'      => 'color: {{VALUE}};',
					'{{WRAPPER}} .ifaq-question-icon'      => 'color: {{VALUE}};',
					'{{WRAPPER}} .ifaq-question-icon svg'  => 'fill: {{VALUE}}; stroke: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover State.
		$this->start_controls_tab(
			'icon_hover_tab',
			array(
				'label' => esc_html__( 'Hover', 'interactive-faq-accordion' ),
			)
		);

		$this->add_control(
			'icon_hover_color',
			array(
				'label'     => esc_html__( 'Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-question:hover .ifaq-toggle-icon svg'   => 'fill: {{VALUE}}; stroke: {{VALUE}};',
					'{{WRAPPER}} .ifaq-question:hover .ifaq-toggle-icon i'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .ifaq-question:hover .ifaq-question-icon'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .ifaq-question:hover .ifaq-question-icon svg' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// Active State.
		$this->start_controls_tab(
			'icon_active_tab',
			array(
				'label' => esc_html__( 'Active', 'interactive-faq-accordion' ),
			)
		);

		$this->add_control(
			'icon_active_color',
			array(
				'label'     => esc_html__( 'Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-item.active .ifaq-toggle-icon svg'   => 'fill: {{VALUE}}; stroke: {{VALUE}};',
					'{{WRAPPER}} .ifaq-item.active .ifaq-toggle-icon i'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .ifaq-item.active .ifaq-question-icon'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .ifaq-item.active .ifaq-question-icon svg' => 'fill: {{VALUE}}; stroke: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Register Content Style section.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function register_content_style_section() {

		$this->start_controls_section(
			'section_content_styles',
			array(
				'label' => esc_html__( 'Content', 'interactive-faq-accordion' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		// Typography.
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'content_typography',
				'label'    => esc_html__( 'Typography', 'interactive-faq-accordion' ),
				'global'   => array(
					'default' => Global_Typography::TYPOGRAPHY_TEXT,
				),
				'selector' => '{{WRAPPER}} .ifaq-answer-inner',
			)
		);

		// Color.
		$this->add_control(
			'content_color',
			array(
				'label'     => esc_html__( 'Text Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'global'    => array(
					'default' => Global_Colors::COLOR_TEXT,
				),
				'selectors' => array(
					'{{WRAPPER}} .ifaq-answer-inner' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'content_bg',
				'label'    => esc_html__( 'Background Type', 'interactive-faq-accordion' ),
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .ifaq-answer',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'content_border',
				'label'    => esc_html__( 'Border Type', 'interactive-faq-accordion' ),
				'selector' => '{{WRAPPER}} .ifaq-answer',
			)
		);

		$this->add_responsive_control(
			'content_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-answer' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_padding',
			array(
				'label'      => esc_html__( 'Padding', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-answer-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register Image Accordion Style section.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function register_image_accordion_style_section() {

		$this->start_controls_section(
			'section_image_accordion_styles',
			array(
				'label'     => esc_html__( 'Image Accordion Styles', 'interactive-faq-accordion' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'layout_type' => 'image',
				),
			)
		);

		// Image Column Width (Responsive).
		$this->add_responsive_control(
			'image_width',
			array(
				'label'      => esc_html__( 'Image Column Width', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%', 'px' ),
				'range'      => array(
					'%' => array(
						'min' => 10,
						'max' => 90,
					),
					'px' => array(
						'min' => 100,
						'max' => 800,
					),
				),
				'default' => array(
					'size' => 40,
					'unit' => '%',
				),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-image-column' => '--ifaq-image-col-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		// Sticky Top Offset (Responsive).
		$this->add_responsive_control(
			'image_sticky_top_offset',
			array(
				'label'      => esc_html__( 'Sticky Top Offset', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'vh' ),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 300,
						'step' => 1,
					),
				),
				'default' => array(
					'size' => 24,
					'unit' => 'px',
				),
				'selectors' => array(
					'{{WRAPPER}} .ifaq-image-column' => 'top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		// Image Aspect Ratio.
		$this->add_control(
			'image_aspect_ratio',
			array(
				'label'   => esc_html__( 'Image Aspect Ratio', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'auto' => esc_html__( 'Auto', 'interactive-faq-accordion' ),
					'1/1'  => esc_html__( '1:1 Square', 'interactive-faq-accordion' ),
					'4/3'  => esc_html__( '4:3 Standard', 'interactive-faq-accordion' ),
					'16/9' => esc_html__( '16:9 Widescreen', 'interactive-faq-accordion' ),
					'3/2'  => esc_html__( '3:2 Classic', 'interactive-faq-accordion' ),
				),
				'default'   => 'auto',
				'selectors' => array(
					'{{WRAPPER}} .ifaq-image-inner' => 'aspect-ratio: {{VALUE}};',
				),
			)
		);

		// Image Object Fit.
		$this->add_control(
			'image_object_fit',
			array(
				'label'   => esc_html__( 'Image Object Fit', 'interactive-faq-accordion' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'cover'   => esc_html__( 'Cover', 'interactive-faq-accordion' ),
					'contain' => esc_html__( 'Contain', 'interactive-faq-accordion' ),
					'fill'    => esc_html__( 'Fill', 'interactive-faq-accordion' ),
				),
				'default'   => 'cover',
				'selectors' => array(
					'{{WRAPPER}} .ifaq-image-column img' => 'object-fit: {{VALUE}};',
				),
			)
		);

		// Image Padding (Responsive).
		$this->add_responsive_control(
			'image_padding',
			array(
				'label'      => esc_html__( 'Padding', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-image-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Image Border Group.
		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'image_border',
				'label'    => esc_html__( 'Border Type', 'interactive-faq-accordion' ),
				'selector' => '{{WRAPPER}} .ifaq-image-inner',
			)
		);

		// Image Border Radius (Responsive).
		$this->add_responsive_control(
			'image_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-image-inner, {{WRAPPER}} .ifaq-image-inner img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Image Box Shadow Group.
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'image_box_shadow',
				'label'    => esc_html__( 'Box Shadow', 'interactive-faq-accordion' ),
				'selector' => '{{WRAPPER}} .ifaq-image-inner',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register Load More Style section.
	 *
	 * @since  1.1.0
	 * @access private
	 */
	private function register_load_more_style_section() {

		$this->start_controls_section(
			'section_load_more_styles',
			array(
				'label'     => esc_html__( 'Load More Button', 'interactive-faq-accordion' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'enable_load_more' => 'yes',
				),
			)
		);

		// Alignment.
		$this->add_responsive_control(
			'load_more_align',
			array(
				'label'     => esc_html__( 'Alignment', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'interactive-faq-accordion' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .ifaq-load-more-container' => 'justify-content: {{VALUE}}; display: flex;',
				),
			)
		);

		// Spacing.
		$this->add_responsive_control(
			'load_more_spacing',
			array(
				'label'      => esc_html__( 'Distance from Accordion', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', '%' ),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 150,
						'step' => 1,
					),
				),
				'default'    => array(
					'size' => 30,
					'unit' => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-load-more-container' => 'margin-top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		// Typography.
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'load_more_typography',
				'label'    => esc_html__( 'Typography', 'interactive-faq-accordion' ),
				'selector' => '{{WRAPPER}} .ifaq-load-more-btn',
			)
		);

		// Button Tabs.
		$this->start_controls_tabs( 'load_more_btn_tabs' );

		// Normal State Tab.
		$this->start_controls_tab(
			'load_more_btn_normal',
			array(
				'label' => esc_html__( 'Normal', 'interactive-faq-accordion' ),
			)
		);

		$this->add_control(
			'load_more_color',
			array(
				'label'     => esc_html__( 'Text Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-load-more-btn' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'load_more_bg',
			array(
				'label'     => esc_html__( 'Background Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-load-more-btn' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'load_more_border_color',
			array(
				'label'     => esc_html__( 'Border Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-load-more-btn' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover State Tab.
		$this->start_controls_tab(
			'load_more_btn_hover',
			array(
				'label' => esc_html__( 'Hover', 'interactive-faq-accordion' ),
			)
		);

		$this->add_control(
			'load_more_color_hover',
			array(
				'label'     => esc_html__( 'Text Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-load-more-btn:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'load_more_bg_hover',
			array(
				'label'     => esc_html__( 'Background Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-load-more-btn:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'load_more_border_color_hover',
			array(
				'label'     => esc_html__( 'Border Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-load-more-btn:hover' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Border Group.
		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'load_more_border',
				'label'     => esc_html__( 'Border Type', 'interactive-faq-accordion' ),
				'selector'  => '{{WRAPPER}} .ifaq-load-more-btn',
				'separator' => 'before',
			)
		);

		// Border Radius (Responsive).
		$this->add_responsive_control(
			'load_more_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-load-more-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Padding (Responsive).
		$this->add_responsive_control(
			'load_more_padding',
			array(
				'label'      => esc_html__( 'Padding', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-load-more-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		// Box Shadow Group.
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'load_more_box_shadow',
				'label'    => esc_html__( 'Box Shadow', 'interactive-faq-accordion' ),
				'selector' => '{{WRAPPER}} .ifaq-load-more-btn',
			)
		);

		$this->add_control(
			'heading_load_more_icon_style',
			array(
				'label'     => esc_html__( 'Button Icon Styles', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array(
					'load_more_icon[value]!' => '',
				),
			)
		);

		// Icon Gap (Responsive).
		$this->add_responsive_control(
			'load_more_icon_gap',
			array(
				'label'      => esc_html__( 'Icon Spacing (Gap)', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 50,
						'step' => 1,
					),
				),
				'default'    => array(
					'size' => 8,
					'unit' => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-btn-icon-before' => 'margin-right: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .ifaq-btn-icon-after'  => 'margin-left: {{SIZE}}{{UNIT}};',
				),
				'condition' => array(
					'load_more_icon[value]!' => '',
				),
			)
		);

		// Icon Size (Responsive).
		$this->add_responsive_control(
			'load_more_icon_size',
			array(
				'label'      => esc_html__( 'Icon Size', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::SLIDER,
				'range'      => array(
					'px' => array(
						'min'  => 5,
						'max'  => 100,
						'step' => 1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-btn-icon svg, {{WRAPPER}} .ifaq-btn-icon i' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; font-size: {{SIZE}}{{UNIT}}; display: flex; align-items: center; justify-content: center;',
				),
				'condition' => array(
					'load_more_icon[value]!' => '',
				),
			)
		);

		// Icon Padding (Responsive).
		$this->add_responsive_control(
			'load_more_icon_padding',
			array(
				'label'      => esc_html__( 'Icon Padding', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-btn-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition' => array(
					'load_more_icon[value]!' => '',
				),
			)
		);

		// Icon Border Radius (Responsive).
		$this->add_responsive_control(
			'load_more_icon_border_radius',
			array(
				'label'      => esc_html__( 'Icon Border Radius', 'interactive-faq-accordion' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifaq-btn-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition' => array(
					'load_more_icon[value]!' => '',
				),
			)
		);

		// Icon Tabs.
		$this->start_controls_tabs(
			'load_more_icon_style_tabs',
			array(
				'condition' => array(
					'load_more_icon[value]!' => '',
				),
			)
		);

		// Normal.
		$this->start_controls_tab(
			'load_more_icon_style_normal',
			array(
				'label' => esc_html__( 'Normal', 'interactive-faq-accordion' ),
			)
		);

		$this->add_control(
			'load_more_icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-btn-icon' => 'color: {{VALUE}}; fill: {{VALUE}};',
					'{{WRAPPER}} .ifaq-btn-icon svg' => 'color: {{VALUE}}; fill: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'load_more_icon_bg',
			array(
				'label'     => esc_html__( 'Icon Background Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-btn-icon' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// Hover.
		$this->start_controls_tab(
			'load_more_icon_style_hover',
			array(
				'label' => esc_html__( 'Hover', 'interactive-faq-accordion' ),
			)
		);

		$this->add_control(
			'load_more_icon_color_hover',
			array(
				'label'     => esc_html__( 'Icon Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-load-more-btn:hover .ifaq-btn-icon' => 'color: {{VALUE}}; fill: {{VALUE}};',
					'{{WRAPPER}} .ifaq-load-more-btn:hover .ifaq-btn-icon svg' => 'color: {{VALUE}}; fill: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'load_more_icon_bg_hover',
			array(
				'label'     => esc_html__( 'Icon Background Color', 'interactive-faq-accordion' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifaq-load-more-btn:hover .ifaq-btn-icon' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/*--------------------------------------------------------------
	 * RENDER
	 *--------------------------------------------------------------*/

	/**
	 * Render widget output on the frontend.
	 *
	 * Generates the final HTML markup for the FAQ accordion widget,
	 * including search box, category filters, accordion items, and
	 * optional JSON-LD FAQ schema.
	 *
	 * @since  1.0.0
	 * @access protected
	 */
	protected function render() {
		$settings  = $this->get_settings_for_display();
		$widget_id = $this->get_id();

		// Extract settings for data attributes.
		$accordion_mode    = ! empty( $settings['max_items_expanded'] ) ? $settings['max_items_expanded'] : ( ! empty( $settings['accordion_mode'] ) ? $settings['accordion_mode'] : 'single' );
		$animation_type    = ! empty( $settings['animation_type'] ) ? $settings['animation_type'] : 'slide';
		$animation_speed   = ! empty( $settings['animation_duration']['size'] ) ? absint( $settings['animation_duration']['size'] ) : ( ! empty( $settings['animation_speed']['size'] ) ? absint( $settings['animation_speed']['size'] ) : 400 );
		$default_state     = ! empty( $settings['default_state'] ) ? $settings['default_state'] : 'first';
		$default_open_item = isset( $settings['default_open_item'] ) ? absint( $settings['default_open_item'] ) : 0;
		$title_tag         = ! empty( $settings['title_tag'] ) ? $settings['title_tag'] : 'div';
		$enable_search     = ! empty( $settings['enable_search'] ) && 'yes' === $settings['enable_search'];
		$enable_category   = ! empty( $settings['enable_category_filter'] ) && 'yes' === $settings['enable_category_filter'];
		$faq_source        = ! empty( $settings['faq_source'] ) ? $settings['faq_source'] : 'repeater';
		$layout_type       = ! empty( $settings['layout_type'] ) ? $settings['layout_type'] : 'normal';
		$image_position    = ! empty( $settings['image_position'] ) ? $settings['image_position'] : 'right';
		$image_transition  = ! empty( $settings['image_transition'] ) ? $settings['image_transition'] : 'fade';
		$faq_items         = array();

		if ( 'acf' === $faq_source ) {
			$acf_field_name = ! empty( $settings['acf_field_name'] ) ? trim( $settings['acf_field_name'] ) : '';
			if ( ! empty( $acf_field_name ) && function_exists( 'get_field' ) ) {
				$acf_repeater = get_field( $acf_field_name );
				if ( is_array( $acf_repeater ) ) {
					$q_sub = ! empty( $settings['acf_question_subfield'] ) ? trim( $settings['acf_question_subfield'] ) : 'question';
					$a_sub = ! empty( $settings['acf_answer_subfield'] ) ? trim( $settings['acf_answer_subfield'] ) : 'answer';
					$c_sub = ! empty( $settings['acf_category_subfield'] ) ? trim( $settings['acf_category_subfield'] ) : 'category';
					$img_sub = ! empty( $settings['acf_image_subfield'] ) ? trim( $settings['acf_image_subfield'] ) : 'image';

					foreach ( $acf_repeater as $row ) {
						$faq_items[] = array(
							'faq_question'       => isset( $row[ $q_sub ] ) ? $row[ $q_sub ] : '',
							'faq_answer'         => isset( $row[ $a_sub ] ) ? $row[ $a_sub ] : '',
							'faq_category'       => isset( $row[ $c_sub ] ) ? $row[ $c_sub ] : '',
							'faq_icon'           => array( 'value' => '', 'library' => '' ),
							'faq_custom_class'   => '',
							'faq_schema_enabled' => 'yes',
							'faq_image'          => isset( $row[ $img_sub ] ) ? $row[ $img_sub ] : '',
						);
					}
				}
			}
		} elseif ( 'post_type' === $faq_source ) {
			$selected_post_type = ! empty( $settings['post_type_select'] ) ? $settings['post_type_select'] : 'post';
			$taxonomy = ! empty( $settings['post_type_taxonomy'] ) ? $settings['post_type_taxonomy'] : 'category';
			$posts_per_page = isset( $settings['post_type_posts_per_page'] ) ? intval( $settings['post_type_posts_per_page'] ) : -1;
			$orderby = ! empty( $settings['post_type_orderby'] ) ? $settings['post_type_orderby'] : 'date';
			$order = ! empty( $settings['post_type_order'] ) ? $settings['post_type_order'] : 'DESC';

			$query_args = array(
				'post_type'      => $selected_post_type,
				'posts_per_page' => $posts_per_page,
				'orderby'        => $orderby,
				'order'          => $order,
				'post_status'    => 'publish',
			);

			$query = new \WP_Query( $query_args );
			if ( $query->have_posts() ) {
				while ( $query->have_posts() ) {
					$query->the_post();
					$post_id = get_the_ID();

					// Taxonomy terms (comma-separated list representing Category)
					$term_names = array();
					if ( ! empty( $taxonomy ) ) {
						$terms = wp_get_post_terms( $post_id, $taxonomy, array( 'fields' => 'names' ) );
						if ( ! is_wp_error( $terms ) && is_array( $terms ) ) {
							$term_names = $terms;
						}
					}
					$category_val = implode( ', ', $term_names );

					// Featured Image
					$faq_image_val = '';
					if ( has_post_thumbnail( $post_id ) ) {
						$thumbnail_id = get_post_thumbnail_id( $post_id );
						$faq_image_val = array(
							'id'  => $thumbnail_id,
							'url' => wp_get_attachment_image_url( $thumbnail_id, 'full' ),
						);
					}

					$faq_items[] = array(
						'faq_question'       => get_the_title(),
						'faq_answer'         => get_the_content(),
						'faq_category'       => $category_val,
						'faq_icon'           => array( 'value' => '', 'library' => '' ),
						'faq_custom_class'   => '',
						'faq_schema_enabled' => 'yes',
						'faq_image'          => $faq_image_val,
					);
				}
				wp_reset_postdata();
			}
		} else {
			$faq_items = ! empty( $settings['faq_items'] ) ? $settings['faq_items'] : array();
		}
		$icon_position     = ! empty( $settings['icon_position'] ) ? $settings['icon_position'] : 'right';

		// Search settings.
		$search_placeholder    = ! empty( $settings['search_placeholder'] ) ? $settings['search_placeholder'] : '';
		$no_results_text       = ! empty( $settings['no_results_text'] ) ? $settings['no_results_text'] : '';
		$enable_ajax_search    = ! empty( $settings['enable_ajax_search'] ) && 'yes' === $settings['enable_ajax_search'];
		$min_search_chars      = isset( $settings['min_search_chars'] ) ? absint( $settings['min_search_chars'] ) : 1;
		$search_delay          = isset( $settings['search_delay'] ) ? absint( $settings['search_delay'] ) : 300;
		$search_answer_content = ! empty( $settings['search_answer_content'] ) && 'yes' === $settings['search_answer_content'];
		$highlight_keywords    = ! empty( $settings['highlight_keywords'] ) && 'yes' === $settings['highlight_keywords'];
		$show_result_count     = ! empty( $settings['show_result_count'] ) && 'yes' === $settings['show_result_count'];
		$enable_clear_button   = ! empty( $settings['enable_clear_button'] ) && 'yes' === $settings['enable_clear_button'];

		// Category filter settings.
		$filter_type        = ! empty( $settings['filter_type'] ) ? $settings['filter_type'] : 'buttons';
		$show_filter_counts = ! empty( $settings['show_filter_counts'] ) && 'yes' === $settings['show_filter_counts'];
		$show_all_button    = ! empty( $settings['show_all_button'] ) && 'yes' === $settings['show_all_button'];
		$all_button_text    = ! empty( $settings['all_button_text'] ) ? $settings['all_button_text'] : esc_html__( 'All', 'interactive-faq-accordion' );

		// Schema.
		$enable_schema_global = ! empty( $settings['enable_schema_global'] ) && 'yes' === $settings['enable_schema_global'];

		// Load More settings.
		$enable_load_more    = ! empty( $settings['enable_load_more'] ) && 'yes' === $settings['enable_load_more'] ? 'true' : 'false';
		$load_more_limit     = ! empty( $settings['load_more_limit']['size'] ) ? absint( $settings['load_more_limit']['size'] ) : 10;
		$load_more_increment = ! empty( $settings['load_more_increment']['size'] ) ? absint( $settings['load_more_increment']['size'] ) : 5;
		$load_more_text      = ! empty( $settings['load_more_text'] ) ? $settings['load_more_text'] : esc_html__( 'Load More', 'interactive-faq-accordion' );
		$image_transition_duration = ! empty( $settings['image_transition_duration']['size'] ) ? absint( $settings['image_transition_duration']['size'] ) : 400;

		// Extract unique categories.
		$categories      = array();
		$category_counts = array();
		foreach ( $faq_items as $item ) {
			$item_cats = ! empty( $item['faq_category'] ) ? explode( ',', $item['faq_category'] ) : array();
			foreach ( $item_cats as $cat ) {
				$cat = trim( $cat );
				if ( '' !== $cat ) {
					if ( ! in_array( $cat, $categories, true ) ) {
						$categories[]           = $cat;
						$category_counts[ $cat ] = 0;
					}
					$category_counts[ $cat ]++;
				}
			}
		}

		// Widget wrapper open.
		$wrapper_classes = 'ifaq-wrapper ifaq-layout-' . esc_attr( $layout_type );
		?>
		<div
			id="ifaq-widget-<?php echo esc_attr( $widget_id ); ?>"
			class="<?php echo esc_attr( $wrapper_classes ); ?>"
			data-accordion-mode="<?php echo esc_attr( $accordion_mode ); ?>"
			data-animation-type="<?php echo esc_attr( $animation_type ); ?>"
			data-animation-speed="<?php echo esc_attr( $animation_speed ); ?>"
			data-default-open="<?php echo esc_attr( $default_open_item ); ?>"
			data-default-state="<?php echo esc_attr( $default_state ); ?>"
			data-enable-search="<?php echo esc_attr( $enable_search ? 'true' : 'false' ); ?>"
			data-enable-ajax="<?php echo esc_attr( $enable_ajax_search ? 'true' : 'false' ); ?>"
			data-min-chars="<?php echo esc_attr( $min_search_chars ); ?>"
			data-min-search-chars="<?php echo esc_attr( $min_search_chars ); ?>"
			data-search-delay="<?php echo esc_attr( $search_delay ); ?>"
			data-search-answers="<?php echo esc_attr( $search_answer_content ? 'true' : 'false' ); ?>"
			data-search-in-answers="<?php echo esc_attr( $search_answer_content ? 'true' : 'false' ); ?>"
			data-highlight="<?php echo esc_attr( $highlight_keywords ? 'true' : 'false' ); ?>"
			data-highlight-keywords="<?php echo esc_attr( $highlight_keywords ? 'true' : 'false' ); ?>"
			data-show-result-count="<?php echo esc_attr( $show_result_count ? 'true' : 'false' ); ?>"
			data-enable-filter="<?php echo esc_attr( $enable_category ? 'true' : 'false' ); ?>"
			data-icon-position="<?php echo esc_attr( $icon_position ); ?>"
			data-enable-load-more="<?php echo esc_attr( $enable_load_more ); ?>"
			data-load-more-limit="<?php echo esc_attr( $load_more_limit ); ?>"
			data-load-more-increment="<?php echo esc_attr( $load_more_increment ); ?>"
			data-image-transition-duration="<?php echo esc_attr( $image_transition_duration ); ?>"
		>

		<?php
		$has_sidebar = ( 'normal' === $layout_type && ( $enable_search || ( $enable_category && ! empty( $categories ) ) ) );
		if ( $has_sidebar ) :
			?>
			<div class="ifaq-two-column-layout">
				<div class="ifaq-sidebar-column">
			<?php
		endif;

		$has_search_filter = ( $enable_search || ( $enable_category && ! empty( $categories ) ) );
		if ( $has_search_filter ) :
			?>
			<div class="ifaq-search-filter-wrap">
			<?php
		endif;

		/*--- Search Box ---*/
		if ( $enable_search ) :
			// Determine search icon — custom icon or default SVG.
			$search_icon = ! empty( $settings['search_icon'] ) ? $settings['search_icon'] : array();
			$has_custom_icon = ! empty( $search_icon['value'] );
			?>
			<div class="ifaq-search-container ifaq-search-wrapper">
				<input
					type="text"
					class="ifaq-search-input"
					placeholder="<?php echo esc_attr( $search_placeholder ); ?>"
					aria-label="<?php echo esc_attr( $search_placeholder ); ?>"
					autocomplete="off"
				/>
				<?php if ( $enable_clear_button ) : ?>
					<button type="button" class="ifaq-clear-btn" aria-label="<?php esc_attr_e( 'Clear search', 'interactive-faq-accordion' ); ?>" style="display:none;">
						<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<line x1="18" y1="6" x2="6" y2="18"></line>
							<line x1="6" y1="6" x2="18" y2="18"></line>
						</svg>
					</button>
				<?php endif; ?>
				<span class="ifaq-search-icon" aria-hidden="true">
					<?php if ( $has_custom_icon ) : ?>
						<?php \Elementor\Icons_Manager::render_icon( $search_icon, array( 'aria-hidden' => 'true' ) ); ?>
					<?php else : ?>
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<circle cx="11" cy="11" r="8"></circle>
							<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
						</svg>
					<?php endif; ?>
				</span>
			</div>
			<?php
		endif;


		/*--- Category Filter ---*/
		if ( $enable_category && ! empty( $categories ) ) :
			$total_items = count( $faq_items );

			if ( 'dropdown' === $filter_type ) :
				?>
				<div class="ifaq-filter-container ifaq-filter-dropdown-wrapper">
					<select class="ifaq-filter-dropdown ifaq-filter-select ifaq-filter-item" aria-label="<?php esc_attr_e( 'Filter by category', 'interactive-faq-accordion' ); ?>">
						<?php if ( $show_all_button ) : ?>
							<option value="all">
								<?php echo esc_html( $all_button_text ); ?>
								<?php if ( $show_filter_counts ) : ?>
									(<?php echo esc_html( $total_items ); ?>)
								<?php endif; ?>
							</option>
						<?php endif; ?>
						<?php foreach ( $categories as $cat ) : ?>
							<option value="<?php echo esc_attr( sanitize_title( $cat ) ); ?>">
								<?php echo esc_html( $cat ); ?>
								<?php if ( $show_filter_counts && isset( $category_counts[ $cat ] ) ) : ?>
									(<?php echo esc_html( $category_counts[ $cat ] ); ?>)
								<?php endif; ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<?php
			else :
				// Buttons or Tabs.
				$filter_class = 'tabs' === $filter_type ? 'ifaq-filter-tabs' : 'ifaq-filter-buttons';
				$item_filter_class = 'tabs' === $filter_type ? 'ifaq-filter-tab' : 'ifaq-filter-btn';
				?>
				<div class="ifaq-filter-wrapper ifaq-filter-container <?php echo esc_attr( $filter_class ); ?>" role="tablist" aria-label="<?php esc_attr_e( 'Filter by category', 'interactive-faq-accordion' ); ?>">
					<?php if ( $show_all_button ) : ?>
						<button
							type="button"
							class="<?php echo esc_attr( $item_filter_class ); ?> ifaq-filter-item active"
							data-filter="all"
							role="tab"
							aria-selected="true"
						>
							<?php echo esc_html( $all_button_text ); ?>
							<?php if ( $show_filter_counts ) : ?>
								<span class="ifaq-filter-count">(<?php echo esc_html( $total_items ); ?>)</span>
							<?php endif; ?>
						</button>
					<?php endif; ?>
					<?php foreach ( $categories as $cat ) : ?>
						<button
							type="button"
							class="<?php echo esc_attr( $item_filter_class ); ?> ifaq-filter-item<?php echo ( ! $show_all_button && $cat === $categories[0] ) ? ' active' : ''; ?>"
							data-filter="<?php echo esc_attr( sanitize_title( $cat ) ); ?>"
							role="tab"
							aria-selected="<?php echo ( ! $show_all_button && $cat === $categories[0] ) ? 'true' : 'false'; ?>"
						>
							<?php echo esc_html( $cat ); ?>
							<?php if ( $show_filter_counts && isset( $category_counts[ $cat ] ) ) : ?>
								<span class="ifaq-filter-count">(<?php echo esc_html( $category_counts[ $cat ] ); ?>)</span>
							<?php endif; ?>
						</button>
					<?php endforeach; ?>
				</div>
				<?php
			endif;
		endif;

		if ( $has_search_filter ) :
			?>
			</div><?php // .ifaq-search-filter-wrap ?>
			<?php
		endif;

		/*--- Result Count span ---*/
		if ( $enable_search && $show_result_count ) : ?>
			<span class="ifaq-result-count" aria-live="polite" style="display:none;"></span>
		<?php endif; ?>

		<!-- No Results Message -->
		<div class="ifaq-no-results" aria-live="polite">
			<?php echo esc_html( $no_results_text ); ?>
		</div>
		<?php

		if ( $has_sidebar ) :
			?>
				</div><?php // .ifaq-sidebar-column ?>
				<div class="ifaq-content-column">
			<?php
		endif;


		/*--- FAQ Items ---*/
		if ( ! empty( $faq_items ) ) :
			// Determine first active or default image
			$first_active_image = '';
			$first_active_alt   = '';
			$initial_item_index = 0;
			if ( 'expanded' === $default_state || 'first' === $default_state ) {
				$initial_item_index = 0;
			} elseif ( $default_open_item > 0 && $default_open_item <= count( $faq_items ) ) {
				$initial_item_index = $default_open_item - 1;
			}

			if ( isset( $faq_items[ $initial_item_index ] ) ) {
				$initial_item = $faq_items[ $initial_item_index ];
				$init_img     = ! empty( $initial_item['faq_image'] ) ? $initial_item['faq_image'] : '';
				if ( ! empty( $init_img ) ) {
					if ( is_array( $init_img ) ) {
						$first_active_image = ! empty( $init_img['url'] ) ? $init_img['url'] : '';
						$first_active_alt   = ! empty( $init_img['alt'] ) ? $init_img['alt'] : '';
					} elseif ( is_string( $init_img ) ) {
						if ( is_numeric( $init_img ) ) {
							$first_active_image = wp_get_attachment_image_url( intval( $init_img ), 'full' );
							$first_active_alt   = get_post_meta( intval( $init_img ), '_wp_attachment_image_alt', true );
						} else {
							$first_active_image = $init_img;
						}
					} elseif ( is_numeric( $init_img ) ) {
						$first_active_image = wp_get_attachment_image_url( intval( $init_img ), 'full' );
						$first_active_alt   = get_post_meta( intval( $init_img ), '_wp_attachment_image_alt', true );
					}
				}
			}

			// If the active item has no image, default to the first available image in the list
			if ( empty( $first_active_image ) ) {
				foreach ( $faq_items as $item ) {
					$img = ! empty( $item['faq_image'] ) ? $item['faq_image'] : '';
					if ( ! empty( $img ) ) {
						if ( is_array( $img ) ) {
							$first_active_image = ! empty( $img['url'] ) ? $img['url'] : '';
							$first_active_alt   = ! empty( $img['alt'] ) ? $img['alt'] : '';
						} elseif ( is_string( $img ) ) {
							if ( is_numeric( $img ) ) {
								$first_active_image = wp_get_attachment_image_url( intval( $img ), 'full' );
								$first_active_alt   = get_post_meta( intval( $img ), '_wp_attachment_image_alt', true );
							} else {
								$first_active_image = $img;
							}
						} elseif ( is_numeric( $img ) ) {
							$first_active_image = wp_get_attachment_image_url( intval( $img ), 'full' );
							$first_active_alt   = get_post_meta( intval( $img ), '_wp_attachment_image_alt', true );
						}
						break;
					}
				}
			}


			$is_image_layout = ( 'image' === $layout_type );
			if ( $is_image_layout ) :
				?>
				<div class="ifaq-image-accordion-layout ifaq-image-pos-<?php echo esc_attr( $image_position ); ?>">
					<div class="ifaq-accordion-column">
				<?php
			endif;
			?>
			<div class="ifaq-accordion ifaq-items-container">
				<?php
				foreach ( $faq_items as $index => $item ) :
					$question       = ! empty( $item['faq_question'] ) ? $item['faq_question'] : '';
					$answer         = ! empty( $item['faq_answer'] ) ? $item['faq_answer'] : '';
					$category       = ! empty( $item['faq_category'] ) ? trim( $item['faq_category'] ) : '';
					$category_slug  = '' !== $category ? sanitize_title( $category ) : '';
					$custom_class   = ! empty( $item['faq_custom_class'] ) ? $item['faq_custom_class'] : '';

					$image_url = '';
					$image_alt = '';
					if ( ! empty( $item['faq_image'] ) ) {
						$img = $item['faq_image'];
						if ( is_array( $img ) ) {
							$image_url = ! empty( $img['url'] ) ? $img['url'] : '';
							$image_alt = ! empty( $img['alt'] ) ? $img['alt'] : '';
						} elseif ( is_string( $img ) ) {
							if ( is_numeric( $img ) ) {
								$image_url = wp_get_attachment_image_url( intval( $img ), 'full' );
								$image_alt = get_post_meta( intval( $img ), '_wp_attachment_image_alt', true );
							} else {
								$image_url = $img;
							}
						} elseif ( is_numeric( $img ) ) {
							$image_url = wp_get_attachment_image_url( intval( $img ), 'full' );
							$image_alt = get_post_meta( intval( $img ), '_wp_attachment_image_alt', true );
						}
					}

					$is_default_open = false;
					if ( 'first' === $default_state && 0 === $index ) {
						$is_default_open = true;
					} elseif ( 'expanded' === $default_state ) {
						$is_default_open = true;
					} elseif ( $default_open_item > 0 && ( $index + 1 ) === $default_open_item ) {
						$is_default_open = true;
					}

					$item_id    = 'ifaq-item-' . $widget_id . '-' . $index;
					$header_id  = 'ifaq-header-' . $widget_id . '-' . $index;
					$panel_id   = 'ifaq-panel-' . $widget_id . '-' . $index;

					$item_classes = array( 'ifaq-accordion-item', 'ifaq-item' );
					if ( ! empty( $item['_id'] ) ) {
						$item_classes[] = 'elementor-repeater-item-' . esc_attr( $item['_id'] );
					}
					if ( $is_default_open ) {
						$item_classes[] = 'active';
					}
					if ( '' !== $custom_class ) {
						$item_classes[] = esc_attr( $custom_class );
					}
					?>
					<div
						id="<?php echo esc_attr( $item_id ); ?>"
						class="<?php echo esc_attr( implode( ' ', $item_classes ) ); ?>"
						data-category="<?php echo esc_attr( $category_slug ); ?>"
						data-index="<?php echo esc_attr( $index ); ?>"
						data-faq-image="<?php echo esc_url( $image_url ); ?>"
						data-faq-image-alt="<?php echo esc_attr( $image_alt ); ?>"
					>
						<<?php echo esc_attr( $title_tag ); ?> class="ifaq-question-title-wrap">
							<div
								id="<?php echo esc_attr( $header_id ); ?>"
								class="ifaq-question"
								role="button"
								aria-expanded="<?php echo $is_default_open ? 'true' : 'false'; ?>"
								aria-controls="<?php echo esc_attr( $panel_id ); ?>"
							>
								<?php
								// Question icon (user-selected) — rendered before text if icon position is left, or toggle icon is left.
								if ( ! empty( $item['faq_icon'] ) && ! empty( $item['faq_icon']['value'] ) ) :
									?>
									<span class="ifaq-question-icon" aria-hidden="true">
										<?php \Elementor\Icons_Manager::render_icon( $item['faq_icon'], array( 'aria-hidden' => 'true' ) ); ?>
									</span>
								<?php endif; ?>

								<span class="ifaq-question-text"><?php echo esc_html( $question ); ?></span>

								<?php // Toggle icon (expand/collapse). ?>
								<span class="ifaq-toggle-icon" aria-hidden="true">
									<span class="ifaq-toggle-icon-expand">
										<?php
										$expand_icon = ! empty( $settings['faq_expand_icon'] ) ? $settings['faq_expand_icon'] : array();
										if ( ! empty( $expand_icon['value'] ) ) :
											\Elementor\Icons_Manager::render_icon( $expand_icon, array( 'aria-hidden' => 'true' ) );
										else :
											?>
											<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
												<line x1="12" y1="5" x2="12" y2="19"></line>
												<line x1="5" y1="12" x2="19" y2="12"></line>
											</svg>
											<?php
										endif;
										?>
									</span>
									<span class="ifaq-toggle-icon-collapse">
										<?php
										$collapse_icon = ! empty( $settings['faq_collapse_icon'] ) ? $settings['faq_collapse_icon'] : array();
										if ( ! empty( $collapse_icon['value'] ) ) :
											\Elementor\Icons_Manager::render_icon( $collapse_icon, array( 'aria-hidden' => 'true' ) );
										else :
											?>
											<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
												<line x1="5" y1="12" x2="19" y2="12"></line>
											</svg>
											<?php
										endif;
										?>
									</span>
								</span>
							</div>
						</<?php echo esc_attr( $title_tag ); ?>>

						<div
							id="<?php echo esc_attr( $panel_id ); ?>"
							class="ifaq-answer"
							role="region"
							aria-labelledby="<?php echo esc_attr( $header_id ); ?>"
							<?php if ( ! $is_default_open ) : ?>
								style="display:none;"
							<?php endif; ?>
						>
							<div class="ifaq-answer-inner ifaq-answer-content">
								<?php echo wp_kses_post( $answer ); ?>
							</div>
						</div>
					</div>
					<?php
				endforeach;
				?>
			</div>
			<?php
			// Render the Load More button container inside the accordion column / wrapper
			if ( 'true' === $enable_load_more ) :
				$load_more_icon_position = ! empty( $settings['load_more_icon_position'] ) ? $settings['load_more_icon_position'] : 'after';
				$has_icon                = ! empty( $settings['load_more_icon']['value'] );
				?>
				<div class="ifaq-load-more-container">
					<button type="button" class="ifaq-load-more-btn">
						<?php if ( $has_icon && 'before' === $load_more_icon_position ) : ?>
							<span class="ifaq-btn-icon ifaq-btn-icon-before" aria-hidden="true">
								<?php \Elementor\Icons_Manager::render_icon( $settings['load_more_icon'], array( 'aria-hidden' => 'true' ) ); ?>
							</span>
						<?php endif; ?>

						<span class="ifaq-btn-text"><?php echo esc_html( $load_more_text ); ?></span>

						<?php if ( $has_icon && 'after' === $load_more_icon_position ) : ?>
							<span class="ifaq-btn-icon ifaq-btn-icon-after" aria-hidden="true">
								<?php \Elementor\Icons_Manager::render_icon( $settings['load_more_icon'], array( 'aria-hidden' => 'true' ) ); ?>
							</span>
						<?php endif; ?>
					</button>
				</div>
				<?php
			endif;

			if ( $is_image_layout ) :
				?>
					</div><?php // .ifaq-accordion-column ?>
					<div class="ifaq-image-column" data-image-transition="<?php echo esc_attr( $image_transition ); ?>">
						<div class="ifaq-image-inner">
							<?php if ( ! empty( $first_active_image ) ) : ?>
								<img class="ifaq-image-preview ifaq-img-active" src="<?php echo esc_url( $first_active_image ); ?>" alt="<?php echo esc_attr( $first_active_alt ); ?>" />
							<?php else : ?>
								<div class="ifaq-image-placeholder"></div>
							<?php endif; ?>
						</div>
					</div>
				<?php
			endif;
		endif;

		if ( $has_sidebar ) :
			?>
				</div><?php // .ifaq-content-column ?>
			</div><?php // .ifaq-two-column-layout ?>
			<?php
		endif;
		?>
		</div><?php // .ifaq-wrapper ?>

		<?php
	}

	private function render_faq_schema( $faq_items ) {
		$schema_items = array();

		foreach ( $faq_items as $item ) {
			// Only include items with schema enabled.
			if ( empty( $item['faq_schema_enabled'] ) || 'yes' !== $item['faq_schema_enabled'] ) {
				continue;
			}

			$question = ! empty( $item['faq_question'] ) ? wp_strip_all_tags( $item['faq_question'] ) : '';
			$answer   = ! empty( $item['faq_answer'] ) ? wp_strip_all_tags( $item['faq_answer'] ) : '';

			if ( '' === $question || '' === $answer ) {
				continue;
			}

			$schema_items[] = array(
				'@type'          => 'Question',
				'name'           => $question,
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $answer,
				),
			);
		}

		if ( empty( $schema_items ) ) {
			return;
		}

		$schema = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $schema_items,
		);

		?>
		<script type="application/ld+json"><?php echo wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?></script>
		<?php
	}

	/**
	 * Render widget output in the editor.
	 *
	 * Written as a Backbone JavaScript template and used to generate
	 * the live preview. Since this widget uses PHP rendering, we
	 * return a minimal template.
	 *
	 * @since  1.0.0
	 * @access protected
	 */
	protected function content_template() {
		// This widget uses PHP rendering; no Backbone template needed.
		return '';
	}
}
