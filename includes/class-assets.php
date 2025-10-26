<?php
/**
 * Assets Handler
 *
 * @package Aankomende_Lessen
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Assets Class
 */
class Aankomende_Lessen_Assets {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
		add_action( 'elementor/frontend/after_enqueue_styles', array( $this, 'enqueue_elementor_assets' ) );
	}

	/**
	 * Enqueue frontend assets
	 */
	public function enqueue_frontend_assets() {
		// Enqueue widget CSS
		wp_enqueue_style(
			'aankomende-lessen-widget',
			AANKOMENDE_LESSEN_URL . 'assets/css/widget.css',
			array(),
			AANKOMENDE_LESSEN_VERSION
		);

		// Enqueue widget JS
		wp_enqueue_script(
			'aankomende-lessen-widget',
			AANKOMENDE_LESSEN_URL . 'assets/js/widget.js',
			array(),
			AANKOMENDE_LESSEN_VERSION,
			true
		);
	}

	/**
	 * Enqueue Elementor-specific assets
	 */
	public function enqueue_elementor_assets() {
		// This ensures assets are loaded when Elementor is active
		wp_enqueue_style(
			'aankomende-lessen-widget',
			AANKOMENDE_LESSEN_URL . 'assets/css/widget.css',
			array(),
			AANKOMENDE_LESSEN_VERSION
		);

		wp_enqueue_script(
			'aankomende-lessen-widget',
			AANKOMENDE_LESSEN_URL . 'assets/js/widget.js',
			array(),
			AANKOMENDE_LESSEN_VERSION,
			true
		);
	}
}

// Initialize assets
new Aankomende_Lessen_Assets();

