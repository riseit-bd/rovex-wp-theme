<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Elementor Features Grid Widget.
 *
 * @since 1.0.0
 */
class Features_Grid_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'features-grid';
	}

	public function get_title() {
		return __( 'Features Grid', 'rovex-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-info-box';
	}

	public function get_categories() {
		return [ 'rovex' ];
	}

	protected function _register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'Features', 'rovex-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'feature_icon',
			[
				'label' => __( 'Icon', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-check',
					'library' => 'solid',
				],
			]
		);

		$repeater->add_control(
			'feature_title',
			[
				'label' => __( 'Title', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Feature Title', 'rovex-elementor-widgets' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'feature_description',
			[
				'label' => __( 'Description', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => __( 'Feature Description', 'rovex-elementor-widgets' ),
			]
		);

		$this->add_control(
			'features',
			[
				'label' => __( 'Features', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'feature_title' => __( 'Feature #1', 'rovex-elementor-widgets' ),
						'feature_description' => __( 'Feature Description', 'rovex-elementor-widgets' ),
					],
					[
						'feature_title' => __( 'Feature #2', 'rovex-elementor-widgets' ),
						'feature_description' => __( 'Feature Description', 'rovex-elementor-widgets' ),
					],
					[
						'feature_title' => __( 'Feature #3', 'rovex-elementor-widgets' ),
						'feature_description' => __( 'Feature Description', 'rovex-elementor-widgets' ),
					],
				],
				'title_field' => '{{{ feature_title }}}',
			]
		);

		$this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="features-grid">
			<?php foreach ( $settings['features'] as $feature ) : ?>
				<div class="feature-item">
					<div class="feature-icon">
						<?php \Elementor\Icons_Manager::render_icon( $feature['feature_icon'], [ 'aria-hidden' => 'true' ] ); ?>
					</div>
					<div class="feature-content">
						<h3 class="feature-title"><?php echo esc_html( $feature['feature_title'] ); ?></h3>
						<p class="feature-description"><?php echo esc_html( $feature['feature_description'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
