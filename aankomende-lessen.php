<?php
/**
 * Plugin Name: Aankomende Lessen
 * Description: A custom Elementor widget for displaying upcoming lessons with expandable cards
 * Version: 	1.0.4
 * Author:      Al Imran Akash
 * Author URI:  https://profiles.wordpress.org/al-imran-akash/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: aankomende-lessen
 * Domain Path: /languages
 * Requires Plugins: elementor
 * Requires at least: 5.0
 * Requires PHP: 7.4
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants
define( 'AANKOMENDE_LESSEN_VERSION', '1.0.0' );
define( 'AANKOMENDE_LESSEN_PATH', plugin_dir_path( __FILE__ ) );
define( 'AANKOMENDE_LESSEN_URL', plugin_dir_url( __FILE__ ) );

// Load required files
require_once AANKOMENDE_LESSEN_PATH . 'includes/class-assets.php';

/**
 * Main Plugin Class
 */
class Aankomende_Lessen_Plugin {

	/**
	 * Constructor
	 */
	public function __construct() {
		// Load plugin text domain
		add_action( 'init', array( $this, 'load_textdomain' ) );

		// Initialize Elementor widget
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );

		// Enqueue admin styles
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_styles' ) );
		add_action( 'wp_enqueue_style', array( $this, 'enqueue_front_styles' ) );
	}

	/**
	 * Load plugin text domain for translations
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			'aankomende-lessen',
			false,
			dirname( plugin_basename( __FILE__ ) ) . '/languages'
		);
	}

	/**
	 * Register Elementor widgets
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 */
	public function register_widgets( $widgets_manager ) {
		require_once AANKOMENDE_LESSEN_PATH . 'includes/widgets/class-lesson-widget.php';
		$widgets_manager->register( new \Elementor\Lesson_Widget() );
	}

	/**
	 * Enqueue admin styles
	 */
	public function enqueue_admin_styles() {
		wp_enqueue_style(
			'aankomende-lessen-admin',
			AANKOMENDE_LESSEN_URL . 'assets/css/admin.css',
			array(),
			AANKOMENDE_LESSEN_VERSION
		);
	}

	/**
	 * Enqueue admin styles
	 */
	public function enqueue_front_styles() {
	    wp_enqueue_style( 'elementor-icons', 'https://toptotoeyoga.nl/wp-content/plugins/elementor/assets/lib/eicons/css/elementor-icons.min.css', [], time() );
	}
}

// Initialize the plugin
new Aankomende_Lessen_Plugin();
