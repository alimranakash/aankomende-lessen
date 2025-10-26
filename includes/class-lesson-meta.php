<?php
/**
 * Lesson Meta Fields Handler
 *
 * @package Aankomende_Lessen
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lesson Meta Class
 */
class Aankomende_Lessen_Meta {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
		add_action( 'save_post_lesson', array( $this, 'save_meta_fields' ) );
	}

	/**
	 * Add meta boxes to lesson post type
	 */
	public function add_meta_boxes() {
		add_meta_box(
			'lesson_details',
			__( 'Lesson Details', 'aankomende-lessen' ),
			array( $this, 'render_meta_box' ),
			'lesson',
			'normal',
			'high'
		);
	}

	/**
	 * Render meta box
	 *
	 * @param \WP_Post $post Post object.
	 */
	public function render_meta_box( $post ) {
		wp_nonce_field( 'lesson_meta_nonce', 'lesson_meta_nonce' );

		$lesson_date = get_post_meta( $post->ID, '_lesson_date', true );
		$lesson_time = get_post_meta( $post->ID, '_lesson_time', true );
		$lesson_end_time = get_post_meta( $post->ID, '_lesson_end_time', true );
		$lesson_description = get_post_meta( $post->ID, '_lesson_description', true );
		$lesson_location = get_post_meta( $post->ID, '_lesson_location', true );
		$lesson_requirements = get_post_meta( $post->ID, '_lesson_requirements', true );
		$lesson_notes = get_post_meta( $post->ID, '_lesson_notes', true );

		?>
		<div class="lesson-meta-box">
			<div class="meta-field">
				<label for="lesson_date"><?php esc_html_e( 'Lesson Date', 'aankomende-lessen' ); ?></label>
				<input
					type="text"
					id="lesson_date"
					name="lesson_date"
					value="<?php echo esc_attr( $lesson_date ); ?>"
					placeholder="<?php esc_attr_e( 'e.g., Dinsdag 7 oktober', 'aankomende-lessen' ); ?>"
				/>
			</div>

			<div class="meta-field">
				<label for="lesson_time"><?php esc_html_e( 'Start Time', 'aankomende-lessen' ); ?></label>
				<input
					type="time"
					id="lesson_time"
					name="lesson_time"
					value="<?php echo esc_attr( $lesson_time ); ?>"
				/>
			</div>

			<div class="meta-field">
				<label for="lesson_end_time"><?php esc_html_e( 'End Time', 'aankomende-lessen' ); ?></label>
				<input
					type="time"
					id="lesson_end_time"
					name="lesson_end_time"
					value="<?php echo esc_attr( $lesson_end_time ); ?>"
				/>
			</div>

			<div class="meta-field">
				<label for="lesson_location"><?php esc_html_e( 'Location', 'aankomende-lessen' ); ?></label>
				<input
					type="text"
					id="lesson_location"
					name="lesson_location"
					value="<?php echo esc_attr( $lesson_location ); ?>"
					placeholder="<?php esc_attr_e( 'e.g., Nieuwe Sint Jansstraat 35', 'aankomende-lessen' ); ?>"
				/>
			</div>

			<div class="meta-field">
				<label for="lesson_description"><?php esc_html_e( 'Short Description', 'aankomende-lessen' ); ?></label>
				<textarea
					id="lesson_description"
					name="lesson_description"
					placeholder="<?php esc_attr_e( 'e.g., Een zachte uitnodiging om te rusten', 'aankomende-lessen' ); ?>"
				><?php echo esc_textarea( $lesson_description ); ?></textarea>
			</div>

			<div class="meta-field">
				<label for="lesson_requirements"><?php esc_html_e( 'What You Will Learn', 'aankomende-lessen' ); ?></label>
				<textarea
					id="lesson_requirements"
					name="lesson_requirements"
					placeholder="<?php esc_attr_e( 'List what participants will learn (use bullet points or HTML)', 'aankomende-lessen' ); ?>"
				><?php echo esc_textarea( $lesson_requirements ); ?></textarea>
				<small><?php esc_html_e( 'You can use HTML or bullet points', 'aankomende-lessen' ); ?></small>
			</div>

			<div class="meta-field">
				<label for="lesson_notes"><?php esc_html_e( 'Important Notes', 'aankomende-lessen' ); ?></label>
				<textarea
					id="lesson_notes"
					name="lesson_notes"
					placeholder="<?php esc_attr_e( 'Add any important notes or requirements', 'aankomende-lessen' ); ?>"
				><?php echo esc_textarea( $lesson_notes ); ?></textarea>
				<small><?php esc_html_e( 'You can use HTML or bullet points', 'aankomende-lessen' ); ?></small>
			</div>
		</div>
		<?php
	}

	/**
	 * Save meta fields
	 *
	 * @param int $post_id Post ID.
	 */
	public function save_meta_fields( $post_id ) {
		// Verify nonce
		if ( ! isset( $_POST['lesson_meta_nonce'] ) || ! wp_verify_nonce( $_POST['lesson_meta_nonce'], 'lesson_meta_nonce' ) ) {
			return;
		}

		// Check if user has permission
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// Save lesson date
		if ( isset( $_POST['lesson_date'] ) ) {
			update_post_meta( $post_id, '_lesson_date', sanitize_text_field( $_POST['lesson_date'] ) );
		}

		// Save lesson time
		if ( isset( $_POST['lesson_time'] ) ) {
			update_post_meta( $post_id, '_lesson_time', sanitize_text_field( $_POST['lesson_time'] ) );
		}

		// Save lesson end time
		if ( isset( $_POST['lesson_end_time'] ) ) {
			update_post_meta( $post_id, '_lesson_end_time', sanitize_text_field( $_POST['lesson_end_time'] ) );
		}

		// Save lesson location
		if ( isset( $_POST['lesson_location'] ) ) {
			update_post_meta( $post_id, '_lesson_location', sanitize_text_field( $_POST['lesson_location'] ) );
		}

		// Save lesson description
		if ( isset( $_POST['lesson_description'] ) ) {
			update_post_meta( $post_id, '_lesson_description', sanitize_textarea_field( $_POST['lesson_description'] ) );
		}

		// Save lesson requirements
		if ( isset( $_POST['lesson_requirements'] ) ) {
			update_post_meta( $post_id, '_lesson_requirements', wp_kses_post( $_POST['lesson_requirements'] ) );
		}

		// Save lesson notes
		if ( isset( $_POST['lesson_notes'] ) ) {
			update_post_meta( $post_id, '_lesson_notes', wp_kses_post( $_POST['lesson_notes'] ) );
		}
	}
}

// Initialize lesson meta
new Aankomende_Lessen_Meta();

