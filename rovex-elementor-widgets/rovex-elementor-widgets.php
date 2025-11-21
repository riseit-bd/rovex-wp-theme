<?php
/**
 * Plugin Name: Rovex Elementor Widgets
 * Description: Custom Elementor widgets for the Rovex theme.
 * Plugin URI:  https://themeforest.net/user/jules
 * Version:     1.0.0
 * Author:      Raise IT Solutions
 * Author URI:  https://themeforest.net/user/jules
 * Text Domain: rovex-elementor-widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Main Elementor Extension Class
 *
 * The main class that initiates and runs the plugin.
 *
 * @since 1.0.0
 */
final class Rovex_Elementor_Widgets {

	/**
	 * Plugin Version
	 *
	 * @since 1.0.0
	 *
	 * @var string The plugin version.
	 */
	const VERSION = '1.0.0';

	/**
	 * Minimum Elementor Version
	 *
	 * @since 1.0.0
	 *
	 * @var string Minimum Elementor version required to run the plugin.
	 */
	const MINIMUM_ELEMENTOR_VERSION = '2.0.0';

	/**
	 * Minimum PHP Version
	 *
	 * @since 1.0.0
	 *
	 * @var string Minimum PHP version required to run the plugin.
	 */
	const MINIMUM_PHP_VERSION = '7.0';

	/**
	 * Instance
	 *
	 * @since 1.0.0
	 *
	 * @access private
	 * @static
	 *
	 * @var Rovex_Elementor_Widgets The single instance of the class.
	 */
	private static $_instance = null;

	/**
	 * Instance
	 *
	 * Ensures only one instance of the class is loaded or can be loaded.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 * @static
	 *
	 * @return Rovex_Elementor_Widgets An instance of the class.
	 */
	public static function instance() {

		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;

	}

	/**
	 * Constructor
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function __construct() {

		add_action( 'init', [ $this, 'i18n' ] );
		add_action( 'plugins_loaded', [ $this, 'init' ] );

	}

	/**
	 * Load Textdomain
	 *
	 * Load plugin localization files.
	 *
	 * Fired by `init` action hook.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function i18n() {

		load_plugin_textdomain( 'rovex-elementor-widgets' );

	}

	/**
	 * Initialize the plugin
	 *
	 * Load the plugin only after Elementor (and other plugins) are loaded.
	 * Checks for basic plugin requirements, if they are met, it registers the custom widgets.
	 *
	 * Fired by `plugins_loaded` action hook.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function init() {

		// Check if Elementor installed and activated
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_missing_main_plugin' ] );
			return;
		}

		// Check for required Elementor version
		if ( ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );
			return;
		}

		// Check for required PHP version
		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );
			return;
		}

		// Add Plugin Actions
		add_action( 'elementor/widgets/widgets_registered', [ $this, 'init_widgets' ] );
		add_action( 'elementor/controls/controls_registered', [ $this, 'init_controls' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ] );

	}

	/**
	 * Admin notice
	 *
	 * Warning when the site doesn't have Elementor installed or activated.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function admin_notice_missing_main_plugin() {

		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor */
			esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'rovex-elementor-widgets' ),
			'<strong>' . esc_html__( 'Rovex Elementor Widgets', 'rovex-elementor-widgets' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'rovex-elementor-widgets' ) . '</strong>'
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );

	}

	/**
	 * Admin notice
	 *
	 * Warning when the site doesn't have a minimum required Elementor version.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function admin_notice_minimum_elementor_version() {

		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor 3: Required Elementor version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'rovex-elementor-widgets' ),
			'<strong>' . esc_html__( 'Rovex Elementor Widgets', 'rovex-elementor-widgets' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'rovex-elementor-widgets' ) . '</strong>',
			 self::MINIMUM_ELEMENTOR_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );

	}

	/**
	 * Admin notice
	 *
	 * Warning when the site doesn't have a minimum required PHP version.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function admin_notice_minimum_php_version() {

		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(
			/* translators: 1: Plugin name 2: PHP 3: Required PHP version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'rovex-elementor-widgets' ),
			'<strong>' . esc_html__( 'Rovex Elementor Widgets', 'rovex-elementor-widgets' ) . '</strong>',
			'<strong>' . esc_html__( 'PHP', 'rovex-elementor-widgets' ) . '</strong>',
			 self::MINIMUM_PHP_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );

	}

	/**
	 * Init Widgets
	 *
	 * Include widgets files and register them
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function init_widgets() {

		// Include Widget files
		require_once( __DIR__ . '/widgets/hero-slider.php' );
		require_once( __DIR__ . '/widgets/product-carousel.php' );
		require_once( __DIR__ . '/widgets/pricing-table.php' );
		require_once( __DIR__ . '/widgets/icon-box.php' );
		require_once( __DIR__ . '/widgets/testimonials.php' );
		require_once( __DIR__ . '/widgets/team-cards.php' );
		require_once( __DIR__ . '/widgets/animated-counters.php' );
		require_once( __DIR__ . '/widgets/advanced-forms.php' );
		require_once( __DIR__ . '/widgets/features-grid.php' );
		require_once( __DIR__ . '/widgets/gallery.php' );


		// Register widget
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Hero_Slider_Widget() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Product_Carousel_Widget() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Pricing_Table_Widget() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Icon_Box_Widget() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Testimonials_Widget() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Team_Cards_Widget() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Animated_Counters_Widget() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Advanced_Forms_Widget() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Features_Grid_Widget() );
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Gallery_Widget() );


	}

	/**
	 * Init Controls
	 *
	 * Include controls files and register them
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function init_controls() {}

	/**
	 * Enqueue Scripts
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function enqueue_scripts() {
		wp_enqueue_style( 'swiper', plugins_url( 'assets/vendor/swiper-bundle.min.css', __FILE__ ), array(), '10.0.0' );
		wp_enqueue_script( 'swiper', plugins_url( 'assets/vendor/swiper-bundle.min.js', __FILE__ ), array(), '10.0.0', true );
		wp_enqueue_script( 'isotope', plugins_url( 'assets/vendor/isotope.pkgd.min.js', __FILE__ ), array(), '3.0.6', true );
		wp_enqueue_script( 'rovex-elementor-widgets', plugins_url( 'assets/js/scripts.js', __FILE__ ), array( 'swiper', 'isotope' ), '1.0.0', true );
	}

}

Rovex_Elementor_Widgets::instance();
