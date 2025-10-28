<?php
/**
 * Lesson Widget for Elementor
 *
 * @package Aankomende_Lessen
 */

namespace Elementor;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lesson Widget Class
 */
class Lesson_Widget extends Widget_Base {

	/**
	 * Get widget name
	 */
	public function get_name() {
		return 'lesson_widget';
	}

	/**
	 * Get widget title
	 */
	public function get_title() {
		return __( 'Upcoming Lessons', 'aankomende-lessen' );
	}

	/**
	 * Get widget icon
	 */
	public function get_icon() {
		return 'eicon-calendar';
	}

	/**
	 * Get widget categories
	 */
	public function get_categories() {
		return array( 'general' );
	}

	/**
	 * Get script dependencies
	 */
	public function get_script_depends() {
		return array( 'aankomende-lessen-widget' );
	}

	/**
	 * Get style dependencies
	 */
	public function get_style_depends() {
		return array( 'aankomende-lessen-widget', 'elementor-icons', 'elementor-icons-css' );
	}

	/**
	 * Register widget controls
	 */
	protected function register_controls() {
		// Content Section
		$this->start_controls_section(
			'content_section',
			array(
				'label' => __( 'Content', 'aankomende-lessen' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'widget_title',
			array(
				'label'       => __( 'Widget Title', 'aankomende-lessen' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Aankomende Lessen', 'aankomende-lessen' ),
				'placeholder' => __( 'Enter title', 'aankomende-lessen' ),
			)
		);

		$this->add_control(
			'accordion_style',
			array(
				'label'   => __( 'Accordion Style', 'aankomende-lessen' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'expanded',
				'options' => array(
					'collapsed' => __( 'Collapsed (Click to Expand)', 'aankomende-lessen' ),
					'expanded'  => __( 'Expanded (Show Details)', 'aankomende-lessen' ),
				),
			)
		);

		$this->add_control(
			'image_size',
			array(
				'label'   => __( 'Featured Image Size', 'aankomende-lessen' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'large',
				'options' => array(
					'thumbnail' => __( 'Small (100x100)', 'aankomende-lessen' ),
					'medium'    => __( 'Medium (300x300)', 'aankomende-lessen' ),
					'large'     => __( 'Large (500x500)', 'aankomende-lessen' ),
					'full'      => __( 'Full Size', 'aankomende-lessen' ),
				),
			)
		);

		$this->add_control(
		    'accordion_open_icon',
		    [
		        'label' => __( 'Open Icon', 'aankomende-lessen' ),
		        'type' => Controls_Manager::ICONS,
		        'default' => [
		            'value' => 'eicon-chevron-up',
		            'library' => 'elementor',
		        ],
		    ]
		);

		$this->add_control(
		    'accordion_close_icon',
		    [
		        'label' => __( 'Close Icon', 'aankomende-lessen' ),
		        'type' => Controls_Manager::ICONS,
		        'default' => [
		            'value' => 'eicon-chevron-down',
		            'library' => 'elementor',
		        ],
		    ]
		);


		// Repeater for lessons
		$repeater = new Repeater();

		$repeater->add_control(
			'lesson_image',
			array(
				'label'   => __( 'Lesson Image', 'aankomende-lessen' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array(
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				),
			)
		);

		$repeater->add_control(
			'lesson_title',
			array(
				'label'       => __( 'Lesson Title', 'aankomende-lessen' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Lesson Title', 'aankomende-lessen' ),
				'placeholder' => __( 'Enter lesson title', 'aankomende-lessen' ),
			)
		);

		$repeater->add_control(
			'lesson_subtitle',
			array(
				'label'       => __( 'Lesson Subtitle', 'aankomende-lessen' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Lesson Subtitle', 'aankomende-lessen' ),
				'placeholder' => __( 'Enter lesson subtitle', 'aankomende-lessen' ),
			)
		);

		$repeater->add_control(
			'lesson_date',
			array(
				'label'       => __( 'Lesson Date', 'aankomende-lessen' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Dinsdag 14 oktober', 'aankomende-lessen' ),
				'placeholder' => __( 'e.g., Dinsdag 14 oktober', 'aankomende-lessen' ),
			)
		);

		$repeater->add_control(
			'lesson_time',
			array(
				'label'       => __( 'Lesson Time', 'aankomende-lessen' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( '19:00', 'aankomende-lessen' ),
				'placeholder' => __( 'e.g., 19:00', 'aankomende-lessen' ),
			)
		);

		$repeater->add_control(
			'lesson_end_time',
			array(
				'label'       => __( 'End Time', 'aankomende-lessen' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( '20:15', 'aankomende-lessen' ),
				'placeholder' => __( 'e.g., 20:15', 'aankomende-lessen' ),
			)
		);

		$repeater->add_control(
			'lesson_location',
			array(
				'label'       => __( 'Location', 'aankomende-lessen' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Nieuwe Sint Jansstraat 35', 'aankomende-lessen' ),
				'placeholder' => __( 'Enter location', 'aankomende-lessen' ),
			)
		);

		$repeater->add_control(
			'lesson_description',
			array(
				'label'       => __( 'Short Description', 'aankomende-lessen' ),
				'type'        => Controls_Manager::WYSIWYG,
				'default'     => __( 'Balans tussen lichaam en geest', 'aankomende-lessen' ),
				'placeholder' => __( 'Enter short description', 'aankomende-lessen' ),
				'rows'        => 4,
			)
		);

		$repeater->add_control(
			'lesson_content',
			array(
				'label'       => __( 'Full Description', 'aankomende-lessen' ),
				'type'        => Controls_Manager::WYSIWYG,
				'default'     => __( 'Full lesson description goes here', 'aankomende-lessen' ),
				'placeholder' => __( 'Enter full description', 'aankomende-lessen' ),
			)
		);

		$repeater->add_control(
			'lesson_requirements',
			array(
				'label'       => __( 'What You Will Learn', 'aankomende-lessen' ),
				'type'        => Controls_Manager::WYSIWYG,
				'default'     => __( '<ul><li>Item 1</li><li>Item 2</li></ul>', 'aankomende-lessen' ),
				'placeholder' => __( 'Enter what students will learn', 'aankomende-lessen' ),
			)
		);

		$repeater->add_control(
			'lesson_notes',
			array(
				'label'       => __( 'Important Notes', 'aankomende-lessen' ),
				'type'        => Controls_Manager::WYSIWYG,
				'default'     => __( 'Important information about the lesson', 'aankomende-lessen' ),
				'placeholder' => __( 'Enter important notes', 'aankomende-lessen' ),
			)
		);

		$this->add_control(
			'lessons',
			array(
				'label'       => __( 'Lessons', 'aankomende-lessen' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'lesson_title'       => __( 'Hatha Yoga Les', 'aankomende-lessen' ),
						'lesson_subtitle'    => __( 'Balans tussen lichaam en geest', 'aankomende-lessen' ),
						'lesson_date'        => __( 'Dinsdag 14 oktober', 'aankomende-lessen' ),
						'lesson_time'        => __( '19:00', 'aankomende-lessen' ),
						'lesson_end_time'    => __( '20:15', 'aankomende-lessen' ),
						'lesson_location'    => __( 'Nieuwe Sint Jansstraat 35', 'aankomende-lessen' ),
						'lesson_description' => __( 'Balans tussen lichaam en geest', 'aankomende-lessen' ),
					),
				),
				'title_field' => '{{{ lesson_title }}}',
			)
		);

		$this->end_controls_section();

		// Style Section - Title
		$this->start_controls_section(
			'title_style_section',
			array(
				'label' => __( 'Title Style', 'aankomende-lessen' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => __( 'Title Color', 'aankomende-lessen' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#5a9b8f',
				'selectors' => array(
					'{{WRAPPER}} .al-widget-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'label'    => __( 'Title Typography', 'aankomende-lessen' ),
				'selector' => '{{WRAPPER}} .al-widget-title',
			)
		);

		$this->end_controls_section();

		// Style Section - Cards
		$this->start_controls_section(
			'card_style_section',
			array(
				'label' => __( 'Card Style', 'aankomende-lessen' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'card_background',
			array(
				'label'     => __( 'Card Background', 'aankomende-lessen' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .al-lesson-card' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'card_border',
				'label'    => __( 'Card Border', 'aankomende-lessen' ),
				'selector' => '{{WRAPPER}} .al-lesson-card',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'label'    => __( 'Card Shadow', 'aankomende-lessen' ),
				'selector' => '{{WRAPPER}} .al-lesson-card',
			)
		);

		$this->end_controls_section();

		// Style Section - Lesson Title
		$this->start_controls_section(
			'lesson_title_style_section',
			array(
				'label' => __( 'Lesson Title Style', 'aankomende-lessen' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'lesson_title_color',
			array(
				'label'     => __( 'Lesson Title Color', 'aankomende-lessen' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#5a9b8f',
				'selectors' => array(
					'{{WRAPPER}} .al-lesson-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'lesson_title_typography',
				'label'    => __( 'Lesson Title Typography', 'aankomende-lessen' ),
				'selector' => '{{WRAPPER}} .al-lesson-title',
			)
		);

		$this->end_controls_section();

		// Style Section - Description
		$this->start_controls_section(
			'description_style_section',
			array(
				'label' => __( 'Description Style', 'aankomende-lessen' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'description_color',
			array(
				'label'     => __( 'Description Color', 'aankomende-lessen' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#999999',
				'selectors' => array(
					'{{WRAPPER}} .al-lesson-description' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'description_typography',
				'label'    => __( 'Description Typography', 'aankomende-lessen' ),
				'selector' => '{{WRAPPER}} .al-lesson-description',
			)
		);

		$this->end_controls_section();

		// Style Section - Meta Info
		$this->start_controls_section(
			'meta_style_section',
			array(
				'label' => __( 'Meta Info Style', 'aankomende-lessen' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'meta_color',
			array(
				'label'     => __( 'Meta Color', 'aankomende-lessen' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#999999',
				'selectors' => array(
					'{{WRAPPER}} .al-lesson-meta' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'meta_typography',
				'label'    => __( 'Meta Typography', 'aankomende-lessen' ),
				'selector' => '{{WRAPPER}} .al-lesson-meta',
			)
		);

		$this->end_controls_section();

		// Style Section - Expanded Content
		$this->start_controls_section(
			'expanded_content_style_section',
			array(
				'label' => __( 'Expanded Content Style', 'aankomende-lessen' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'expanded_bg_color',
			array(
				'label'     => __( 'Background Color', 'aankomende-lessen' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#f9f9f9',
				'selectors' => array(
					'{{WRAPPER}} .al-card-content' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'expanded_text_color',
			array(
				'label'     => __( 'Text Color', 'aankomende-lessen' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#666666',
				'selectors' => array(
					'{{WRAPPER}} .al-card-content' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'expanded_typography',
				'label'    => __( 'Content Typography', 'aankomende-lessen' ),
				'selector' => '{{WRAPPER}} .al-card-content',
			)
		);

		$this->add_control(
			'expanded_padding',
			array(
				'label'      => __( 'Padding', 'aankomende-lessen' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'default'    => array(
					'top'    => '20',
					'right'  => '20',
					'bottom' => '20',
					'left'   => '20',
					'unit'   => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}} .al-card-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		// Style Section - Image
		$this->start_controls_section(
			'image_style_section',
			array(
				'label' => __( 'Image Style', 'aankomende-lessen' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'image_border_radius',
			array(
				'label'      => __( 'Border Radius', 'aankomende-lessen' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'default'    => array(
					'top'    => '8',
					'right'  => '8',
					'bottom' => '8',
					'left'   => '8',
					'unit'   => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}} .al-lesson-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'image_shadow',
				'label'    => __( 'Image Shadow', 'aankomende-lessen' ),
				'selector' => '{{WRAPPER}} .al-lesson-image',
			)
		);

		$this->end_controls_section();

		// Style Section - Spacing
		$this->start_controls_section(
			'spacing_style_section',
			array(
				'label' => __( 'Spacing', 'aankomende-lessen' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'card_gap',
			array(
				'label'      => __( 'Gap Between Cards', 'aankomende-lessen' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 50,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 20,
				),
				'selectors'  => array(
					'{{WRAPPER}} .al-lessons-container' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'card_padding',
			array(
				'label'      => __( 'Card Padding', 'aankomende-lessen' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'default'    => array(
					'top'    => '20',
					'right'  => '20',
					'bottom' => '20',
					'left'   => '20',
					'unit'   => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}} .al-card-header' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render widget output
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		?>
		<div class="aankomende-lessen-widget">
			<?php if ( ! empty( $settings['widget_title'] ) ) : ?>
				<h2 class="al-widget-title"><?php echo esc_html( $settings['widget_title'] ); ?></h2>
			<?php endif; ?>

			<div class="al-lessons-container">
				<?php
				if ( ! empty( $settings['lessons'] ) ) {
					foreach ( $settings['lessons'] as $index => $lesson ) {
						$this->render_lesson_card( $lesson, $index );
					}
				} else {
					echo '<p>' . esc_html__( 'No lessons added yet. Add lessons using the repeater control.', 'aankomende-lessen' ) . '</p>';
				}
				?>
			</div>
		</div>
		<?php
	}

	/**
	 * Render individual lesson card
	 */
	private function render_lesson_card( $lesson, $index ) {
		$settings 			= $this->get_settings_for_display();
		$accordion_style 	= isset( $settings['accordion_style'] ) ? $settings['accordion_style'] : 'expanded';
		$image_size 		= isset( $settings['image_size'] ) ? $settings['image_size'] : 'large';
		$is_expanded 		= 'expanded' === $accordion_style;
		
		$open_icon  = ! empty( $settings['open_icon'] ) ? $settings['open_icon'] : ['value' => 'fas fa-chevron-down', 'library' => 'fa-solid'];
		$close_icon = ! empty( $settings['close_icon'] ) ? $settings['close_icon'] : ['value' => 'fas fa-chevron-up', 'library' => 'fa-solid'];


		// Extract lesson data
		$lesson_image = isset( $lesson['lesson_image'] ) ? $lesson['lesson_image'] : array();
		$lesson_title = isset( $lesson['lesson_title'] ) ? $lesson['lesson_title'] : '';
		$lesson_subtitle = isset( $lesson['lesson_subtitle'] ) ? $lesson['lesson_subtitle'] : '';
		$lesson_date = isset( $lesson['lesson_date'] ) ? $lesson['lesson_date'] : '';
		$lesson_time = isset( $lesson['lesson_time'] ) ? $lesson['lesson_time'] : '';
		$lesson_end_time = isset( $lesson['lesson_end_time'] ) ? $lesson['lesson_end_time'] : '';
		$lesson_location = isset( $lesson['lesson_location'] ) ? $lesson['lesson_location'] : '';
		$lesson_description = isset( $lesson['lesson_description'] ) ? $lesson['lesson_description'] : '';
		$lesson_content = isset( $lesson['lesson_content'] ) ? $lesson['lesson_content'] : '';
		$lesson_requirements = isset( $lesson['lesson_requirements'] ) ? $lesson['lesson_requirements'] : '';
		$lesson_notes = isset( $lesson['lesson_notes'] ) ? $lesson['lesson_notes'] : '';

		?>
		<div class="al-lesson-card" data-lesson-index="<?php echo esc_attr( $index ); ?>" data-accordion-style="<?php echo esc_attr( $accordion_style ); ?>">
			<!-- Header Section -->
			<div class="al-card-header">
				<!-- Left: Image and Info -->
				<div class="al-header-left">
					<!-- Small Image in Header -->
					<?php if ( ! empty( $lesson_image['url'] ) ) : ?>
						<div class="al-header-image">
							<img src="<?php echo esc_url( $lesson_image['url'] ); ?>" alt="<?php echo esc_attr( $lesson_title ); ?>" />
						</div>
					<?php endif; ?>

					<!-- Title and Meta in Header -->
					<div class="al-header-info">
						<h3 class="al-lesson-title"><?php echo esc_html( $lesson_title ); ?></h3>
						<?php if ( ! empty( $lesson_subtitle ) ) : ?>
							<p class="al-lesson-description"><?php echo esc_html( $lesson_subtitle ); ?></p>
						<?php endif; ?>

						<div class="al-lesson-meta">
							<?php if ( ! empty( $lesson_date ) ) : ?>
								<span class="al-meta-date">
									<i class="eicon-calendar"></i>
									<?php echo esc_html( $lesson_date ); ?>
								</span>
							<?php endif; ?>

							<?php if ( ! empty( $lesson_time ) ) : ?>
								<span class="al-meta-time">
									<i class="eicon-clock"></i>
									<?php echo esc_html( $lesson_time ); ?>
									<?php if ( ! empty( $lesson_end_time ) ) : ?>
										- <?php echo esc_html( $lesson_end_time ); ?>
									<?php endif; ?>
								</span>
							<?php endif; ?>
						</div>
					</div>
				</div>

				<!-- Right: Toggle Button with Arrow -->
				<button class="al-card-toggle" aria-expanded="<?php echo $is_expanded ? 'true' : 'false'; ?>">
					<?php \Elementor\Icons_Manager::render_icon( $open_icon, [ 'aria-hidden' => 'true' ] ); ?>
					<?php \Elementor\Icons_Manager::render_icon( $close_icon, [ 'aria-hidden' => 'true' ] ); ?>
				</button>

			</div>

			<!-- Expanded Content Section -->
			<div class="al-card-content" style="<?php echo $is_expanded ? '' : 'display: none;'; ?>">
				<div class="al-content-wrapper">
					<!-- Two Column Layout: Image Left, Content Right -->
					<div class="al-expanded-layout">
						<!-- Left Column: Large Image -->
						<?php if ( ! empty( $lesson_image['url'] ) ) : ?>
							<div class="al-expanded-image">
								<img src="<?php echo esc_url( $lesson_image['url'] ); ?>" alt="<?php echo esc_attr( $lesson_title ); ?>" />
							</div>
						<?php endif; ?>

						<!-- Right Column: All Content -->
						<div class="al-expanded-content">
							<!-- Main Description -->
							<?php if ( ! empty( $lesson_description ) ) : ?>
								<div class="al-content-section al-excerpt-section">
									<p class="al-excerpt-text"><?php echo wp_kses_post( $lesson_description ); ?></p>
								</div>
							<?php endif; ?>

							<!-- What You Will Learn -->
							<?php if ( ! empty( $lesson_requirements ) ) : ?>
								<div class="al-content-section al-requirements-section">
									<h4 class="al-section-title">
										<i class="eicon-star"></i>
										<?php esc_html_e( 'What you will learn:', 'aankomende-lessen' ); ?>
									</h4>
									<div class="al-requirements-content">
										<?php echo wp_kses_post( $lesson_requirements ); ?>
									</div>
								</div>
							<?php endif; ?>

							<!-- Important Notes -->
							<?php if ( ! empty( $lesson_notes ) ) : ?>
								<div class="al-content-section al-notes-section">
									<h4 class="al-section-title">
										<i class="eicon-info-circle"></i>
										<?php esc_html_e( 'Important notes:', 'aankomende-lessen' ); ?>
									</h4>
									<div class="al-notes-content">
										<?php echo wp_kses_post( $lesson_notes ); ?>
									</div>
								</div>
							<?php endif; ?>

							<!-- Lesson Details -->
							<div class="al-lesson-details">
								<?php if ( ! empty( $lesson_location ) ) : ?>
									<div class="al-detail-item">
										<i class="eicon-location"></i>
										<span><?php echo esc_html( $lesson_location ); ?></span>
									</div>
								<?php endif; ?>

								<?php if ( ! empty( $lesson_date ) ) : ?>
									<div class="al-detail-item">
										<i class="eicon-calendar"></i>
										<span><?php echo esc_html( $lesson_date ); ?></span>
									</div>
								<?php endif; ?>

								<?php if ( ! empty( $lesson_time ) ) : ?>
									<div class="al-detail-item">
										<i class="eicon-clock"></i>
										<span><?php echo esc_html( $lesson_time ); ?></span>
									</div>
								<?php endif; ?>
							</div>

							<!-- Full Content -->
							<?php if ( ! empty( $lesson_content ) ) : ?>
								<div class="al-content-section al-footer-text">
									<div class="al-footer-note">
										<?php echo wp_kses_post( $lesson_content ); ?>
									</div>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}

