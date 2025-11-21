<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Elementor Gallery Widget.
 *
 * @since 1.0.0
 */
class Gallery_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'gallery';
	}

	public function get_title() {
		return __( 'Gallery', 'rovex-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_categories() {
		return [ 'rovex' ];
	}

	protected function _register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'Gallery', 'rovex-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'gallery_images',
			[
				'label' => __( 'Add Images', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::GALLERY,
				'default' => [],
			]
		);

		$this->add_control(
			'gallery_filter',
			[
				'label' => __( 'Enable Filter', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => __( 'Yes', 'rovex-elementor-widgets' ),
				'label_off' => __( 'No', 'rovex-elementor-widgets' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		$this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$images = $settings['gallery_images'];

		if ( ! empty( $images ) ) {
			$categories = array();
			if ( 'yes' === $settings['gallery_filter'] ) {
				foreach ( $images as $image ) {
					$attachment = get_post( $image['id'] );
					$terms = get_the_terms( $attachment, 'attachment_category' );
					if ( ! empty( $terms ) ) {
						foreach ( $terms as $term ) {
							$categories[ $term->slug ] = $term->name;
						}
					}
				}
			}
			?>
			<div class="gallery-wrapper">
				<?php if ( 'yes' === $settings['gallery_filter'] && ! empty( $categories ) ) : ?>
					<ul class="gallery-filters">
						<li><a href="#" data-filter="*"><?php echo esc_html__( 'All', 'rovex-elementor-widgets' ); ?></a></li>
						<?php foreach ( $categories as $slug => $name ) : ?>
							<li><a href="#" data-filter=".<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<div class="gallery-grid">
					<?php foreach ( $images as $image ) : ?>
						<?php
						$attachment = get_post( $image['id'] );
						$terms = get_the_terms( $attachment, 'attachment_category' );
						$class = '';
						if ( ! empty( $terms ) ) {
							foreach ( $terms as $term ) {
								$class .= ' ' . $term->slug;
							}
						}
						?>
						<div class="gallery-item<?php echo esc_attr( $class ); ?>">
							<a href="<?php echo esc_url( $image['url'] ); ?>" data-elementor-open-lightbox="yes" data-elementor-lightbox-gallery="gallery-<?php echo esc_attr( $this->get_id() ); ?>">
								<?php echo wp_get_attachment_image( $image['id'], 'medium_large' ); ?>
							</a>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<?php
		}
	}
}
