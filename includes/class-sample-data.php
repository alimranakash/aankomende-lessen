<?php
/**
 * Sample Data Generator
 *
 * @package Aankomende_Lessen
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sample Data Class
 */
class Aankomende_Lessen_Sample_Data {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'admin_init', array( $this, 'maybe_create_sample_data' ) );
	}

	/**
	 * Create sample data on first activation
	 */
	public function maybe_create_sample_data() {
		$option_key = 'aankomende_lessen_sample_data_created';

		if ( get_option( $option_key ) ) {
			return;
		}

		$this->create_sample_lessons();
		update_option( $option_key, true );
	}

	/**
	 * Create sample lesson posts
	 */
	private function create_sample_lessons() {
		$lessons = array(
			array(
				'title'       => 'Restorative Yoga Les',
				'description' => 'Een zachte uitnodiging om te rusten',
				'date'        => 'Dinsdag 7 oktober',
				'time'        => '18:00',
				'end_time'    => '20:15',
				'content'     => 'Restorative yoga is a gentle practice that focuses on relaxation and healing. This class is perfect for beginners and those looking to unwind after a long day.',
			),
			array(
				'title'       => 'Hatha Yoga Les',
				'description' => 'Balans tussen lichaam en geest',
				'date'        => 'Dinsdag 14 oktober',
				'time'        => '19:00',
				'end_time'    => '20:15',
				'content'     => 'Hatha yoga is a traditional form of yoga that emphasizes physical postures and breathing techniques. This class will help you build strength and flexibility.',
			),
			array(
				'title'       => 'Hatha Yoga Les',
				'description' => 'Balans tussen lichaam en geest',
				'date'        => 'Dinsdag 21 oktober',
				'time'        => '18:00',
				'end_time'    => '20:15',
				'content'     => 'Join us for another session of Hatha yoga. This class is suitable for all levels and will help you achieve balance in your body and mind.',
			),
			array(
				'title'       => 'Iyengar Style Yoga Les',
				'description' => 'Precisie en uitlijning',
				'date'        => 'Maandag 27 oktober',
				'time'        => '18:00',
				'end_time'    => '20:15',
				'content'     => 'Iyengar yoga focuses on precise alignment and the use of props to support your practice. This class is ideal for those who want to deepen their understanding of yoga postures.',
			),
		);

		foreach ( $lessons as $lesson ) {
			$post_id = wp_insert_post( array(
				'post_type'    => 'lesson',
				'post_title'   => $lesson['title'],
				'post_content' => $lesson['content'],
				'post_status'  => 'publish',
			) );

			if ( $post_id ) {
				update_post_meta( $post_id, '_lesson_date', $lesson['date'] );
				update_post_meta( $post_id, '_lesson_time', $lesson['time'] );
				update_post_meta( $post_id, '_lesson_end_time', $lesson['end_time'] );
				update_post_meta( $post_id, '_lesson_description', $lesson['description'] );
			}
		}
	}
}

// Initialize sample data
new Aankomende_Lessen_Sample_Data();

