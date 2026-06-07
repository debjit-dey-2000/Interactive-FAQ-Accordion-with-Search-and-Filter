<?php
/**
 * Plugin Name: Interactive FAQ Accordion with Search
 * Plugin URI: https://github.com/debjit-dey-2000/interactive-faq-accordion.git
 * Description: An interactive FAQ accordion widget for Elementor with AJAX-powered search, category filtering, and FAQ schema support.
 * Version: 1.0.7
 * Author: Debjit Dey
 * Author URI: https://www.linkedin.com/in/debjit-dey-11d2000/
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: interactive-faq-accordion
 * Domain Path: /languages
 * Elementor tested up to: 3.25
 * Elementor Pro tested up to: 3.25
 * Requires at least: 5.8
 * Requires PHP: 7.4
 *
 * @package Interactive_FAQ_Accordion
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin version.
 *
 * @var string
 */
define( 'IFAQ_VERSION', '1.0.7' );

/**
 * Plugin directory path.
 *
 * @var string
 */
define( 'IFAQ_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Plugin directory URL.
 *
 * @var string
 */
define( 'IFAQ_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Plugin main file path.
 *
 * @var string
 */
define( 'IFAQ_PLUGIN_FILE', __FILE__ );

/**
 * Plugin basename.
 *
 * @var string
 */
define( 'IFAQ_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Check if Elementor is installed and activated.
 *
 * @since 1.0.0
 * @return bool True if Elementor is active, false otherwise.
 */
function ifaq_is_elementor_active() {
	return did_action( 'elementor/loaded' );
}

/**
 * Display an admin notice if Elementor is not active.
 *
 * @since 1.0.0
 * @return void
 */
function ifaq_elementor_missing_notice() {
	if ( isset( $_GET['activate'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		unset( $_GET['activate'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}

	$message = sprintf(
		/* translators: 1: Plugin name 2: Elementor */
		esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'interactive-faq-accordion' ),
		'<strong>' . esc_html__( 'Interactive FAQ Accordion with Search', 'interactive-faq-accordion' ) . '</strong>',
		'<strong>' . esc_html__( 'Elementor', 'interactive-faq-accordion' ) . '</strong>'
	);

	printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', wp_kses_post( $message ) );
}

/**
 * Initialize the plugin.
 *
 * Loads the main plugin class after all plugins are loaded,
 * ensuring Elementor is available.
 *
 * @since 1.0.0
 * @return void
 */
function ifaq_init() {
	// Check if Elementor is active.
	if ( ! ifaq_is_elementor_active() ) {
		add_action( 'admin_notices', 'ifaq_elementor_missing_notice' );
		return;
	}

	// Load the main plugin class.
	require_once IFAQ_PLUGIN_DIR . 'includes/class-plugin.php';

	// Initialize the plugin.
	\IFAQ\Plugin::instance();
}
add_action( 'plugins_loaded', 'ifaq_init' );

/**
 * Plugin activation hook callback.
 *
 * Performs tasks required on plugin activation such as
 * version checks and setting default options.
 *
 * @since 1.0.0
 * @return void
 */
function ifaq_activate() {
	// Check if Elementor is installed and activated.
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	if ( ! is_plugin_active( 'elementor/elementor.php' ) ) {
		deactivate_plugins( IFAQ_PLUGIN_BASENAME );
		wp_die(
			esc_html__( 'Interactive FAQ Accordion with Search requires Elementor to be installed and activated.', 'interactive-faq-accordion' ),
			esc_html__( 'Plugin Activation Error', 'interactive-faq-accordion' ),
			array( 'back_link' => true )
		);
	}

	// Check minimum PHP version.
	if ( version_compare( PHP_VERSION, '7.4', '<' ) ) {
		deactivate_plugins( IFAQ_PLUGIN_BASENAME );
		wp_die(
			esc_html__( 'Interactive FAQ Accordion with Search requires PHP 7.4 or higher.', 'interactive-faq-accordion' ),
			esc_html__( 'Plugin Activation Error', 'interactive-faq-accordion' ),
			array( 'back_link' => true )
		);
	}

	// Check minimum WordPress version.
	if ( version_compare( get_bloginfo( 'version' ), '5.8', '<' ) ) {
		deactivate_plugins( IFAQ_PLUGIN_BASENAME );
		wp_die(
			esc_html__( 'Interactive FAQ Accordion with Search requires WordPress 5.8 or higher.', 'interactive-faq-accordion' ),
			esc_html__( 'Plugin Activation Error', 'interactive-faq-accordion' ),
			array( 'back_link' => true )
		);
	}

	// Store plugin version in the database.
	update_option( 'ifaq_version', IFAQ_VERSION );

	// Flush rewrite rules.
	flush_rewrite_rules();
}
register_activation_hook( IFAQ_PLUGIN_FILE, 'ifaq_activate' );

/**
 * Plugin deactivation hook callback.
 *
 * Performs cleanup tasks on plugin deactivation.
 *
 * @since 1.0.0
 * @return void
 */
function ifaq_deactivate() {
	// Flush rewrite rules on deactivation.
	flush_rewrite_rules();
}
register_deactivation_hook( IFAQ_PLUGIN_FILE, 'ifaq_deactivate' );

/**
 * Automatically deactivate the plugin if Elementor is deactivated.
 *
 * @since 1.0.8
 * @param string $plugin The path to the deactivated plugin file, relative to the plugins directory.
 * @return void
 */
function ifaq_on_deactivated_plugin( $plugin ) {
	if ( 'elementor/elementor.php' === $plugin ) {
		deactivate_plugins( IFAQ_PLUGIN_BASENAME );
	}
}
add_action( 'deactivated_plugin', 'ifaq_on_deactivated_plugin' );

/**
 * Check if Elementor is active on admin init and deactivate if missing.
 *
 * Provides a fallback deactivation check in the admin dashboard.
 *
 * @since 1.0.8
 * @return void
 */
function ifaq_check_elementor_dependency() {
	if ( is_admin() && ! ifaq_is_elementor_active() ) {
		deactivate_plugins( IFAQ_PLUGIN_BASENAME );
		add_action( 'admin_notices', 'ifaq_elementor_missing_notice' );
	}
}
add_action( 'admin_init', 'ifaq_check_elementor_dependency' );

