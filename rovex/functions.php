<?php
/**
 * Rovex functions and definitions
 *
 * @package Rovex
 */

if ( ! function_exists( 'rovex_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function rovex_setup() {
		// Make theme available for translation.
		load_theme_textdomain( 'rovex', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		// Let WordPress manage the document title.
		add_theme_support( 'title-tag' );

		// Enable support for Post Thumbnails on posts and pages.
		add_theme_support( 'post-thumbnails' );

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus(
			array(
				'menu-1' => esc_html__( 'Primary', 'rovex' ),
			)
		);

		// Switch default core markup for search form, comment form, and comments to output valid HTML5.
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// Set up the WordPress core custom background feature.
		add_theme_support(
			'custom-background',
			apply_filters(
				'rovex_custom_background_args',
				array(
					'default-color' => 'ffffff',
					'default-image' => '',
				)
			)
		);

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		// Add support for core custom logo.
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 250,
				'width'       => 250,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);

		// Add support for WooCommerce.
		add_theme_support( 'woocommerce' );
	}
endif;
add_action( 'after_setup_theme', 'rovex_setup' );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function rovex_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'rovex' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'rovex' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Shop Sidebar', 'rovex' ),
			'id'            => 'sidebar-shop',
			'description'   => esc_html__( 'Add widgets here.', 'rovex' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'rovex_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function rovex_scripts() {
	wp_enqueue_style( 'rovex-style', get_stylesheet_uri(), array(), '1.0' );

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_script( 'rovex-woocommerce', get_template_directory_uri() . '/js/woocommerce.js', array( 'jquery' ), '1.0', true );
		wp_localize_script( 'rovex-woocommerce', 'woocommerce_params', array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'rovex_nonce' ),
		) );
	}
}
add_action( 'wp_enqueue_scripts', 'rovex_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Load Kirki configuration.
 */
require get_template_directory() . '/inc/kirki.php';

/**
 * Load Mega Menu Walker.
 */
require get_template_directory() . '/inc/class-rovex-mega-menu-walker.php';

/**
 * Load TGM Plugin Activation.
 */
require get_template_directory() . '/inc/TGM-Plugin-Activation/class-tgm-plugin-activation.php';

add_action( 'tgmpa_register', 'rovex_register_required_plugins' );

/**
 * AJAX handler for the product quick view.
 */
function rovex_quick_view() {
	check_ajax_referer( 'rovex_nonce', 'nonce' );
	if ( isset( $_REQUEST['product_id'] ) ) {
		$product_id = intval( $_REQUEST['product_id'] );
		global $post, $product;
		$post = get_post( $product_id );
		$product = wc_get_product( $product_id );
		if ( $product ) {
			// Get Quick view template
			ob_start();
			wc_get_template_part( 'content', 'quick-view' );
			$quick_view_html = ob_get_clean();
			echo $quick_view_html;
		}
	}
	wp_die();
}
add_action( 'wp_ajax_rovex_quick_view', 'rovex_quick_view' );
add_action( 'wp_ajax_nopriv_rovex_quick_view', 'rovex_quick_view' );

/**
 * AJAX handler for the product search.
 */
function rovex_ajax_search() {
	check_ajax_referer( 'rovex_nonce', 'nonce' );
	if ( isset( $_REQUEST['search_term'] ) ) {
		$search_term = sanitize_text_field( $_REQUEST['search_term'] );
		$args = array(
			'post_type' => 'product',
			's' => $search_term,
		);
		$query = new WP_Query( $args );
		if ( $query->have_posts() ) {
			while ( $query->have_posts() ) {
				$query->the_post();
				?>
				<div class="search-result">
					<a href="<?php the_permalink(); ?>">
						<?php the_post_thumbnail( 'thumbnail' ); ?>
						<div class="search-result-details">
							<span class="search-result-title"><?php the_title(); ?></span>
							<span class="search-result-price"><?php echo wc_get_product( get_the_ID() )->get_price_html(); ?></span>
						</div>
					</a>
				</div>
				<?php
			}
		} else {
			echo '<p>' . esc_html__( 'No products found', 'rovex' ) . '</p>';
		}
		wp_reset_postdata();
	}
	wp_die();
}
add_action( 'wp_ajax_rovex_ajax_search', 'rovex_ajax_search' );
add_action( 'wp_ajax_nopriv_rovex_ajax_search', 'rovex_ajax_search' );


/**
 * AJAX handler for the product filters.
 */
function rovex_ajax_filter() {
	check_ajax_referer( 'rovex_nonce', 'nonce' );
	$args = array(
		'post_type' => 'product',
		'posts_per_page' => wc_get_default_products_per_row() * wc_get_default_product_rows_per_page(),
	);

	if ( isset( $_POST['orderby'] ) ) {
		$args['orderby'] = sanitize_text_field( $_POST['orderby'] );
	}

	if ( isset( $_POST['product_cat'] ) ) {
		$args['tax_query'][] = array(
			'taxonomy' => 'product_cat',
			'field' => 'slug',
			'terms' => sanitize_text_field( $_POST['product_cat'] ),
		);
	}

	if ( isset( $_POST['min_price'] ) && isset( $_POST['max_price'] ) ) {
		$args['meta_query'][] = array(
			'key' => '_price',
			'value' => array( sanitize_text_field( $_POST['min_price'] ), sanitize_text_field( $_POST['max_price'] ) ),
			'compare' => 'BETWEEN',
			'type' => 'NUMERIC',
		);
	}

	$query = new WP_Query( $args );

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			wc_get_template_part( 'content', 'product' );
		}
	} else {
		woocommerce_product_loop_start();
		wc_get_template( 'loop/no-products-found.php' );
		woocommerce_product_loop_end();
	}

	wp_reset_postdata();
	wp_die();
}
add_action( 'wp_ajax_rovex_ajax_filter', 'rovex_ajax_filter' );
add_action( 'wp_ajax_nopriv_rovex_ajax_filter', 'rovex_ajax_filter' );


/**
 * Replace the default WooCommerce variation dropdowns with swatches.
 */
function rovex_variation_swatches( $html, $args ) {
	if ( ! get_theme_mod( 'variation_swatches', true ) ) {
		return $html;
	}

	$swatches = '';
	$options = $args['options'];
	$product = $args['product'];
	$attribute = $args['attribute'];

	if ( empty( $options ) && ! empty( $product ) && ! empty( $attribute ) ) {
		$attributes = $product->get_variation_attributes();
		$options = $attributes[$attribute];
	}

	if ( ! empty( $options ) ) {
		$swatches .= '<div class="variation-swatches">';
		foreach ( $options as $option ) {
			$swatches .= '<span class="swatch" data-value="' . esc_attr( $option ) . '">' . esc_html( $option ) . '</span>';
		}
		$swatches .= '</div>';
		$html = $swatches;
	}

	return $html;
}
add_filter( 'woocommerce_dropdown_variation_attribute_options_html', 'rovex_variation_swatches', 10, 2 );


/**
 * AJAX update mini cart.
 */
function rovex_header_add_to_cart_fragment( $fragments ) {
	ob_start();
	?>
	<a class="cart-contents" href="<?php echo esc_url( wc_get_cart_url() ); ?>" title="<?php esc_attr_e( 'View your shopping cart', 'rovex' ); ?>">
		<span class="count"><?php echo wp_kses_data( sprintf( _n( '%d item', '%d items', WC()->cart->get_cart_contents_count(), 'rovex' ), WC()->cart->get_cart_contents_count() ) ); ?></span> - <?php echo wp_kses_post( WC()->cart->get_cart_total() ); ?>
	</a>
	<?php
	$fragments['a.cart-contents'] = ob_get_clean();

	ob_start();
	woocommerce_mini_cart();
	$fragments['div.widget_shopping_cart_content'] = ob_get_clean();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'rovex_header_add_to_cart_fragment' );


/**
 * Register the required plugins for this theme.
 */
function rovex_register_required_plugins() {
	$plugins = array(
		array(
			'name'     => 'Kirki Customizer Framework',
			'slug'     => 'kirki',
			'required' => true,
		),
		array(
			'name'     => 'One Click Demo Import',
			'slug'     => 'one-click-demo-import',
			'required' => true,
		),
		array(
			'name'     => 'Rovex Elementor Widgets',
			'slug'     => 'rovex-elementor-widgets',
			'source'   => get_template_directory() . '/plugins/rovex-elementor-widgets.zip',
			'required' => true,
		),
	);

	$config = array(
		'id'           => 'rovex',
		'default_path' => '',
		'menu'         => 'tgmpa-install-plugins',
		'parent_slug'  => 'themes.php',
		'capability'   => 'edit_theme_options',
		'has_notices'  => true,
		'dismissable'  => true,
		'dismiss_msg'  => '',
		'is_automatic' => false,
		'message'      => '',
	);

	tgmpa( $plugins, $config );
}

/**
 * Define the demo import files for the One Click Demo Import plugin.
 */
function rovex_ocdi_import_files() {
    return array(
        array(
            'import_file_name'           => 'Bags Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/bags/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/bags/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/bags/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/bags/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Bakery Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/bakery/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/bakery/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/bakery/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/bakery/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Barber Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/barber/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/barber/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/barber/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/barber/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Beauty Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/beauty/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/beauty/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/beauty/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/beauty/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Bike Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/bike/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/bike/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/bike/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/bike/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Books Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/books/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/books/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/books/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/books/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Cafe Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/cafe/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/cafe/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/cafe/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/cafe/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Car Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/car/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/car/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/car/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/car/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Carpenter Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/carpenter/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/carpenter/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/carpenter/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/carpenter/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Charity Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/charity/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/charity/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/charity/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/charity/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Church Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/church/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/church/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/church/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/church/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Cosmetics Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/cosmetics/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/cosmetics/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/cosmetics/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/cosmetics/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Electrician Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/electrician/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/electrician/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/electrician/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/electrician/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Electronics Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/electronics/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/electronics/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/electronics/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/electronics/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Fashion Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/fashion/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/fashion/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/fashion/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/fashion/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Fitness Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/fitness/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/fitness/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/fitness/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/fitness/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Flowers Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/flowers/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/flowers/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/flowers/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/flowers/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Furniture Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/furniture/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/furniture/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/furniture/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/furniture/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Gadgets Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/gadgets/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/gadgets/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/gadgets/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/gadgets/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Games Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/games/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/games/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/games/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/games/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Handmade Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/handmade/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/handmade/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/handmade/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/handmade/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Hospital Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/hospital/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/hospital/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/hospital/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/hospital/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Hotel Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/hotel/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/hotel/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/hotel/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/hotel/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Jewelry Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/jewelry/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/jewelry/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/jewelry/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/jewelry/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Kids Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/kids/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/kids/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/kids/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/kids/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Law Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/law/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/law/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/law/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/law/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Lingerie Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/lingerie/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/lingerie/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/lingerie/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/lingerie/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Marketplace Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/marketplace/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/marketplace/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/marketplace/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/marketplace/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Music Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/music/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/music/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/music/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/music/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Organic Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/organic/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/organic/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/organic/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/organic/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Painter Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/painter/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/painter/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/painter/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/painter/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Perfume Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/perfume/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/perfume/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/perfume/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/perfume/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Pet Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/pet/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/pet/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/pet/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/pet/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Photography Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/photography/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/photography/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/photography/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/photography/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Plumber Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/plumber/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/plumber/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/plumber/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/plumber/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Pottery Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/pottery/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/pottery/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/pottery/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/pottery/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Restaurant Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/restaurant/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/restaurant/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/restaurant/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/restaurant/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'School Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/school/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/school/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/school/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/school/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Shoes Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/shoes/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/shoes/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/shoes/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/shoes/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Spa Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/spa/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/spa/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/spa/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/spa/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Sports Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/sports/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/sports/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/sports/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/sports/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Sunglasses Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/sunglasses/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/sunglasses/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/sunglasses/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/sunglasses/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Tattoo Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/tattoo/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/tattoo/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/tattoo/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/tattoo/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Tools Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/tools/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/tools/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/tools/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/tools/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Toys Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/toys/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/toys/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/toys/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/toys/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Travel Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/travel/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/travel/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/travel/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/travel/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'University Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/university/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/university/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/university/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/university/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Watches Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/watches/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/watches/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/watches/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/watches/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Wedding Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/wedding/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/wedding/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/wedding/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/wedding/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Wine Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/wine/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/wine/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/wine/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/wine/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Yoga Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/yoga/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/yoga/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/yoga/customizer.dat',
            'import_preview_image_url'   => get_template_directory_uri() . '/demo-content/yoga/screenshot.png',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
    );
}
add_filter( 'ocdi/import_files', 'rovex_ocdi_import_files' );
