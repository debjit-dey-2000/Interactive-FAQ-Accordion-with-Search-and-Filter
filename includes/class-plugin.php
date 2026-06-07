<?php
/**
 * Main Plugin Class.
 *
 * Handles core plugin functionality including dependency checks,
 * widget registration, asset enqueuing, and AJAX initialization.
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
 * Class Plugin
 *
 * Singleton class that bootstraps all plugin features.
 *
 * @since 1.0.0
 */
final class Plugin {

	/**
	 * Minimum Elementor version required.
	 *
	 * @since 1.0.0
	 * @var string
	 */
	const MINIMUM_ELEMENTOR_VERSION = '3.0.0';

	/**
	 * Singleton instance.
	 *
	 * @since  1.0.0
	 * @access private
	 * @var    Plugin|null
	 */
	private static $instance = null;

	/**
	 * Returns the singleton instance of the plugin.
	 *
	 * Ensures only one instance of Plugin is loaded or can be loaded.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return Plugin The singleton instance.
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Plugin constructor.
	 *
	 * Initializes the plugin by setting up hooks and loading dependencies.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function __construct() {
		// Load plugin text domain for translations.
		$this->load_textdomain();

		// Check for minimum Elementor version.
		if ( ! $this->is_compatible() ) {
			add_action( 'admin_notices', array( $this, 'admin_notice_minimum_elementor_version' ) );
			return;
		}

		// Register widget category.
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_widget_categories' ) );

		// Register widgets.
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );

		// Register frontend scripts.
		add_action( 'elementor/frontend/after_register_scripts', array( $this, 'register_frontend_scripts' ) );

		// Register frontend styles.
		add_action( 'elementor/frontend/after_register_styles', array( $this, 'register_frontend_styles' ) );

		// Initialize AJAX handler.
		$this->init_ajax_handler();
	}

	/**
	 * Load plugin text domain for translations.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function load_textdomain() {
		load_plugin_textdomain(
			'interactive-faq-accordion',
			false,
			dirname( IFAQ_PLUGIN_BASENAME ) . '/languages'
		);
	}

	/**
	 * Check if the installed Elementor version meets the minimum requirement.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return bool True if Elementor version is compatible, false otherwise.
	 */
	private function is_compatible() {
		if ( ! defined( 'ELEMENTOR_VERSION' ) ) {
			return false;
		}

		return version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' );
	}

	/**
	 * Display admin notice for minimum Elementor version requirement.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function admin_notice_minimum_elementor_version() {
		if ( isset( $_GET['activate'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			unset( $_GET['activate'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor 3: Required Elementor version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'interactive-faq-accordion' ),
			'<strong>' . esc_html__( 'Interactive FAQ Accordion with Search', 'interactive-faq-accordion' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'interactive-faq-accordion' ) . '</strong>',
			self::MINIMUM_ELEMENTOR_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', wp_kses_post( $message ) );
	}

	/**
	 * Register custom widget categories with Elementor.
	 *
	 * Adds the 'ws-elementor-widgets' category to the Elementor panel.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  \Elementor\Elements_Manager $elements_manager Elementor elements manager instance.
	 * @return void
	 */
	public function register_widget_categories( $elements_manager ) {
		$elements_manager->add_category(
			'ws-elementor-widgets',
			array(
				'title' => esc_html__( 'WS Elementor Widgets', 'interactive-faq-accordion' ),
				'icon'  => 'fa fa-plug',
			)
		);
	}

	/**
	 * Register plugin widgets with Elementor.
	 *
	 * Loads and instantiates the Widget_Loader class to register all custom widgets.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager instance.
	 * @return void
	 */
	public function register_widgets( $widgets_manager ) {
		require_once IFAQ_PLUGIN_DIR . 'includes/class-widget-loader.php';

		$widget_loader = new Widget_Loader();
		$widget_loader->register_widgets( $widgets_manager );
	}

	/**
	 * Register frontend scripts.
	 *
	 * Registers the FAQ accordion JavaScript file and localizes script data.
	 * Scripts are only enqueued when the widget is actually used on a page.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function register_frontend_scripts() {
		wp_register_script(
			'ifaq-accordion',
			IFAQ_PLUGIN_URL . 'assets/js/faq-accordion.js',
			array(),
			IFAQ_VERSION,
			true
		);

		wp_localize_script(
			'ifaq-accordion',
			'ifaqData',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'ifaq_search_nonce' ),
			)
		);
	}

	/**
	 * Register frontend styles.
	 *
	 * Registers the FAQ accordion CSS file.
	 * Styles are only enqueued when the widget is actually used on a page.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function register_frontend_styles() {
		wp_register_style(
			'ifaq-accordion',
			IFAQ_PLUGIN_URL . 'assets/css/faq-accordion.css',
			array(),
			IFAQ_VERSION
		);
	}

	/**
	 * Initialize the AJAX handler.
	 *
	 * Loads and instantiates the Ajax_Handler class to handle
	 * search requests from the frontend.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function init_ajax_handler() {
		require_once IFAQ_PLUGIN_DIR . 'includes/class-ajax-handler.php';

		new Ajax_Handler();
	}

	/**
	 * Prevent cloning of the singleton instance.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function __clone() {
		// Prevent cloning.
	}

	/**
	 * Prevent unserializing of the singleton instance.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 * @throws \Exception If unserialization is attempted.
	 */
	public function __wakeup() {
		throw new \Exception( 'Cannot unserialize a singleton.' );
	}
}
