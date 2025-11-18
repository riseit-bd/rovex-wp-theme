<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Elementor Icon Box Widget.
 *
 * @since 1.0.0
 */
class Icon_Box_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'icon-box';
	}

	public function get_title() {
		return __( 'Icon Box', 'rovex-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-icon-box';
	}

	public function get_categories() {
		return [ 'rovex' ];
	}

	protected function _register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'Content', 'rovex-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'icon',
			[
				'label' => __( 'Icon', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-star',
					'library' => 'solid',
				],
			]
		);

		$this->add_control(
			'title',
			[
				'label' => __( 'Title', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Icon Box Title', 'rovex-elementor-widgets' ),
			]
		);

		$this->add_control(
			'description',
			[
				'label' => __( 'Description', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => __( 'This is the icon box description.', 'rovex-elementor-widgets' ),
			]
		);

		$this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="icon-box">
			<div class="icon-box-icon">
				<?php \Elementor\Icons_Manager::render_icon( $settings['icon'], [ 'aria-hidden' => 'true' ] ); ?>
			</div>
			<div class="icon-box-content">
				<h3 class="icon-box-title"><?php echo esc_html( $settings['title'] ); ?></h3>
				<p class="icon-box-description"><?php echo esc_html( $settings['description'] ); ?></p>
			</div>
		</div>
		<?php
	}

}
