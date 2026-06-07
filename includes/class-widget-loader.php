<?php
/**
 * Widget Loader Class.
 *
 * Responsible for loading and registering all custom Elementor widgets
 * provided by the plugin.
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
 * Class Widget_Loader
 *
 * Loads widget class files and registers them with Elementor's widget manager.
 *
 * @since 1.0.0
 */
class Widget_Loader {

	/**
	 * Register all plugin widgets with Elementor.
	 *
	 * Includes the widget class files and registers each widget
	 * with the Elementor widgets manager.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager instance.
	 * @return void
	 */
	public function register_widgets( $widgets_manager ) {
		// Include the FAQ Accordion widget class.
		require_once IFAQ_PLUGIN_DIR . 'widgets/class-faq-accordion-widget.php';

		// Register the FAQ Accordion widget.
		$widgets_manager->register( new \IFAQ\Widgets\FAQ_Accordion_Widget() );
	}
}
