<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Elementor Product Carousel Widget.
 *
 * Elementor widget that inserts a product carousel into the page.
 *
 * @since 1.0.0
 */
class Product_Carousel_Widget extends \Elementor\Widget_Base {

	/**
	 * Get widget name.
	 *
	 * Retrieve Product Carousel widget name.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'product-carousel';
	}

	/**
	 * Get widget title.
	 *
	 * Retrieve Product Carousel widget title.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return __( 'Product Carousel', 'rovex-elementor-widgets' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Product Carousel widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-posts-carousel';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Product Carousel widget belongs to.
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
	 * Register Product Carousel widget controls.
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

		$this->add_control(
			'product_ids',
			[
				'label' => __( 'Products', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::SELECT2,
				'multiple' => true,
				'options' => $this->get_products(),
				'label_block' => true,
			]
		);

		$this->add_control(
			'slides_per_view',
			[
				'label' => __( 'Slides Per View', 'rovex-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'min' => 1,
				'max' => 6,
				'step' => 1,
				'default' => 4,
			]
		);

		$this->end_controls_section();

	}

	/**
	 * Render Product Carousel widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected function render() {

		$settings = $this->get_settings_for_display();

		if ( $settings['product_ids'] ) {
			echo '<div class="product-carousel swiper-container">';
			echo '<div class="swiper-wrapper">';
			foreach ( $settings['product_ids'] as $product_id ) {
				$product = wc_get_product( $product_id );
				echo '<div class="swiper-slide">';
				echo '<a href="' . get_permalink( $product_id ) . '">';
				echo $product->get_image();
				echo '<h3>' . $product->get_name() . '</h3>';
				echo '<span class="price">' . $product->get_price_html() . '</span>';
				echo '</a>';
				echo '</div>';
			}
			echo '</div>';
			echo '<div class="swiper-pagination"></div>';
			echo '<div class="swiper-button-next"></div>';
			echo '<div class="swiper-button-prev"></div>';
			echo '</div>';
		}

	}

	/**
	 * Get a list of all products.
	 *
	 * @return array
	 */
	protected function get_products() {
		$products = get_posts(
			array(
				'post_type'      => 'product',
				'posts_per_page' => -1,
			)
		);

		$options = array();
		if ( ! empty( $products ) ) {
			foreach ( $products as $product ) {
				$options[ $product->ID ] = $product->post_title;
			}
		}
		return $options;
	}

}
