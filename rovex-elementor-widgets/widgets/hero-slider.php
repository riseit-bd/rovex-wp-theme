<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Elementor Hero Slider Widget.
 *
 * Elementor widget that inserts a hero slider into the page.
 *
 * @since 1.0.0
 */
class Hero_Slider_Widget extends \Elementor\Widget_Base {

	/**
	 * Get widget name.
	 *
	 * Retrieve Hero Slider widget name.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'hero-slider';
	}

	/**
	 * Get widget title.
	 *
	 * Retrieve Hero Slider widget title.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return __( 'Hero Slider', 'rovex-elementor-widgets' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Hero Slider widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-slides';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Hero Slider widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'rovex' ];
	}

	/**
	 * Register Hero Slider widget controls.
	 *
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected function _register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'Content', 'rovex-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'slide_title',
			[
				'label' => __( 'Title', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Slide Title' , 'rovex-elementor-widgets' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'slide_description',
			[
				'label' => __( 'Description', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => __( 'Slide Description' , 'rovex-elementor-widgets' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'slide_background',
			[
				'label' => __( 'Background Image', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
			]
		);

		$this->add_control(
			'slides',
			[
				'label' => __( 'Slides', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'slide_title' => __( 'Slide 1 Title', 'rovex-elementor-widgets' ),
						'slide_description' => __( 'Slide 1 Description', 'rovex-elementor-widgets' ),
					],
					[
						'slide_title' => __( 'Slide 2 Title', 'rovex-elementor-widgets' ),
						'slide_description' => __( 'Slide 2 Description', 'rovex-elementor-widgets' ),
					],
				],
				'title_field' => '{{{ slide_title }}}',
			]
		);

		$this->end_controls_section();

	}

	/**
	 * Render Hero Slider widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected function render() {

		$settings = $this->get_settings_for_display();

		if ( $settings['slides'] ) {
			echo '<div class="hero-slider swiper-container">';
			echo '<div class="swiper-wrapper">';
			foreach (  $settings['slides'] as $slide ) {
				echo '<div class="swiper-slide hero-slide" style="background-image: url(' . esc_url( $slide['slide_background']['url'] ) . ');">';
				echo '<div class="hero-slide-content">';
				echo '<h2>' . esc_html( $slide['slide_title'] ) . '</h2>';
				echo '<p>' . esc_html( $slide['slide_description'] ) . '</p>';
				echo '</div>';
				echo '</div>';
			}
			echo '</div>';
			echo '<div class="swiper-pagination"></div>';
			echo '<div class="swiper-button-next"></div>';
			echo '<div class="swiper-button-prev"></div>';
			echo '</div>';
		}

	}

}
