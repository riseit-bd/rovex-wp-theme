<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Elementor Animated Counters Widget.
 *
 * @since 1.0.0
 */
class Animated_Counters_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'animated-counters';
	}

	public function get_title() {
		return __( 'Animated Counters', 'rovex-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-counter';
	}

	public function get_categories() {
		return [ 'rovex' ];
	}

	protected function _register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'Counter', 'rovex-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'starting_number',
			[
				'label' => __( 'Starting Number', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'default' => 0,
			]
		);

		$this->add_control(
			'ending_number',
			[
				'label' => __( 'Ending Number', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'default' => 100,
			]
		);

		$this->add_control(
			'prefix',
			[
				'label' => __( 'Number Prefix', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			]
		);

		$this->add_control(
			'suffix',
			[
				'label' => __( 'Number Suffix', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			]
		);

		$this->add_control(
			'duration',
			[
				'label' => __( 'Animation Duration', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'default' => 2000,
			]
		);

		$this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="animated-counter" data-starting-number="<?php echo esc_attr( $settings['starting_number'] ); ?>" data-ending-number="<?php echo esc_attr( $settings['ending_number'] ); ?>" data-duration="<?php echo esc_attr( $settings['duration'] ); ?>">
			<span class="animated-counter-prefix"><?php echo esc_html( $settings['prefix'] ); ?></span>
			<span class="animated-counter-number"><?php echo esc_html( $settings['starting_number'] ); ?></span>
			<span class="animated-counter-suffix"><?php echo esc_html( $settings['suffix'] ); ?></span>
		</div>
		<?php
	}
}
