<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Elementor Pricing Table Widget.
 *
 * @since 1.0.0
 */
class Pricing_Table_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'pricing-table';
	}

	public function get_title() {
		return __( 'Pricing Table', 'rovex-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-price-table';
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
			'title',
			[
				'label' => __( 'Title', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Standard Plan', 'rovex-elementor-widgets' ),
			]
		);

		$this->add_control(
			'price',
			[
				'label' => __( 'Price', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => __( '$29', 'rovex-elementor-widgets' ),
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'feature',
			[
				'label' => __( 'Feature', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			]
		);

		$this->add_control(
			'features',
			[
				'label' => __( 'Features', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[ 'feature' => __( 'Feature #1', 'rovex-elementor-widgets' ) ],
					[ 'feature' => __( 'Feature #2', 'rovex-elementor-widgets' ) ],
					[ 'feature' => __( 'Feature #3', 'rovex-elementor-widgets' ) ],
				],
				'title_field' => '{{{ feature }}}',
			]
		);

		$this->add_control(
			'button_text',
			[
				'label' => __( 'Button Text', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Choose Plan', 'rovex-elementor-widgets' ),
			]
		);

		$this->add_control(
			'button_link',
			[
				'label' => __( 'Button Link', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => __( 'https://your-link.com', 'rovex-elementor-widgets' ),
			]
		);

		$this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="pricing-table">
			<div class="pricing-table-header">
				<h3 class="pricing-table-title"><?php echo esc_html( $settings['title'] ); ?></h3>
				<div class="pricing-table-price"><?php echo esc_html( $settings['price'] ); ?></div>
			</div>
			<ul class="pricing-table-features">
				<?php foreach ( $settings['features'] as $feature ) : ?>
					<li><?php echo esc_html( $feature['feature'] ); ?></li>
				<?php endforeach; ?>
			</ul>
			<div class="pricing-table-footer">
				<a href="<?php echo esc_url( $settings['button_link']['url'] ); ?>" class="elementor-button">
					<?php echo esc_html( $settings['button_text'] ); ?>
				</a>
			</div>
		</div>
		<?php
	}

}
