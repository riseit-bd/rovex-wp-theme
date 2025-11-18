<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Elementor Testimonials Widget.
 *
 * @since 1.0.0
 */
class Testimonials_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'testimonials';
	}

	public function get_title() {
		return __( 'Testimonials', 'rovex-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-testimonial-carousel';
	}

	public function get_categories() {
		return [ 'rovex' ];
	}

	protected function _register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'Testimonials', 'rovex-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'quote',
			[
				'label' => __( 'Quote', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => __( 'This is an amazing product. I highly recommend it to everyone!', 'rovex-elementor-widgets' ),
			]
		);

		$repeater->add_control(
			'author_name',
			[
				'label' => __( 'Author Name', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'John Doe', 'rovex-elementor-widgets' ),
			]
		);

		$repeater->add_control(
			'author_title',
			[
				'label' => __( 'Author Title', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'CEO, Company', 'rovex-elementor-widgets' ),
			]
		);

		$repeater->add_control(
			'author_image',
			[
				'label' => __( 'Author Image', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
			]
		);

		$this->add_control(
			'testimonials',
			[
				'label' => __( 'Testimonial Items', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'quote' => __( 'This is an amazing product. I highly recommend it to everyone!', 'rovex-elementor-widgets' ),
						'author_name' => __( 'John Doe', 'rovex-elementor-widgets' ),
						'author_title' => __( 'CEO, Company', 'rovex-elementor-widgets' ),
					],
				],
				'title_field' => '{{{ author_name }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="testimonials-slider swiper-container">
			<div class="swiper-wrapper">
				<?php foreach ( $settings['testimonials'] as $testimonial ) : ?>
					<div class="swiper-slide">
						<div class="testimonial-item">
							<div class="testimonial-quote"><?php echo esc_html( $testimonial['quote'] ); ?></div>
							<div class="testimonial-author">
								<?php if ( ! empty( $testimonial['author_image']['url'] ) ) : ?>
									<img src="<?php echo esc_url( $testimonial['author_image']['url'] ); ?>" alt="<?php echo esc_attr( $testimonial['author_name'] ); ?>">
								<?php endif; ?>
								<div class="author-details">
									<div class="author-name"><?php echo esc_html( $testimonial['author_name'] ); ?></div>
									<div class="author-title"><?php echo esc_html( $testimonial['author_title'] ); ?></div>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="swiper-pagination"></div>
			<div class="swiper-button-next"></div>
			<div class="swiper-button-prev"></div>
		</div>
		<?php
	}
}
