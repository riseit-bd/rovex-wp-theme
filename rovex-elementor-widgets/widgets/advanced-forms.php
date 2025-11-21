<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Elementor Advanced Forms Widget.
 *
 * @since 1.0.0
 */
class Advanced_Forms_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'advanced-forms';
	}

	public function get_title() {
		return __( 'Advanced Forms', 'rovex-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	public function get_categories() {
		return [ 'rovex' ];
	}

	protected function _register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'Form', 'rovex-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'form_id',
			[
				'label' => __( 'Select Form', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => $this->get_contact_form_7_forms(),
			]
		);

		$this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		if ( ! empty( $settings['form_id'] ) ) {
			echo do_shortcode( '[contact-form-7 id="' . esc_attr( $settings['form_id'] ) . '"]' );
		}
	}

	private function get_contact_form_7_forms() {
		$forms = array();
		if ( class_exists( 'WPCF7_ContactForm' ) ) {
			$cf7_forms = get_posts( array(
				'post_type' => 'wpcf7_contact_form',
				'posts_per_page' => -1,
			) );

			if ( ! empty( $cf7_forms ) ) {
				foreach ( $cf7_forms as $form ) {
					$forms[ $form->ID ] = $form->post_title;
				}
			}
		}
		return $forms;
	}
}
