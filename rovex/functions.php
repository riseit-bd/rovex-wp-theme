<?php
/**
 * Rovex functions and definitions
 *
 * @package Rovex
 */

/**
 * Require the TGM Plugin Activation class.
 */
require get_template_directory() . '/inc/class-tgm-plugin-activation.php';

add_action( 'tgmpa_register', 'rovex_register_required_plugins' );

/**
 * Register the required plugins for this theme.
 */
function rovex_register_required_plugins() {
	$plugins = array(
		array(
			'name'     => 'Elementor',
			'slug'     => 'elementor',
			'required' => true,
		),
		array(
			'name'     => 'WooCommerce',
			'slug'     => 'woocommerce',
			'required' => true,
		),
		array(
			'name'     => 'Kirki Customizer Framework',
			'slug'     => 'kirki',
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
require get_template_directory() . '/inc/kirki.php';
add_action( 'after_setup_theme', 'rovex_woocommerce_support' ); function rovex_woocommerce_support() { add_theme_support( 'woocommerce' ); }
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
 * Add One Click Demo Import to TGM.
 */
function rovex_register_ocdi_plugin( $plugins ) {
	$plugins[] = array(
		'name'     => 'One Click Demo Import',
		'slug'     => 'one-click-demo-import',
		'required' => true,
	);
	return $plugins;
}
add_filter( 'tgmpa_plugins', 'rovex_register_ocdi_plugin' );
/**
 * Define the demo import files for the One Click Demo Import plugin.
 */
function rovex_ocdi_import_files() {
    return array(
        array(
            'import_file_name'           => 'Fashion Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/fashion/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/fashion/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/fashion/customizer.dat',
            'import_preview_image_url'   => '',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Gadgets Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/gadgets/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/gadgets/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/gadgets/customizer.dat',
            'import_preview_image_url'   => '',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Furniture Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/furniture/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/furniture/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/furniture/customizer.dat',
            'import_preview_image_url'   => '',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Jewelry Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/jewelry/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/jewelry/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/jewelry/customizer.dat',
            'import_preview_image_url'   => '',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Beauty Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/beauty/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/beauty/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/beauty/customizer.dat',
            'import_preview_image_url'   => '',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Kids Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/kids/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/kids/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/kids/customizer.dat',
            'import_preview_image_url'   => '',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Sports Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/sports/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/sports/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/sports/customizer.dat',
            'import_preview_image_url'   => '',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Electronics Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/electronics/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/electronics/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/electronics/customizer.dat',
            'import_preview_image_url'   => '',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Organic Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/organic/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/organic/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/organic/customizer.dat',
            'import_preview_image_url'   => '',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
        array(
            'import_file_name'           => 'Marketplace Demo',
            'import_file_url'            => get_template_directory_uri() . '/demo-content/marketplace/content.xml',
            'import_widget_file_url'     => get_template_directory_uri() . '/demo-content/marketplace/widgets.wie',
            'import_customizer_file_url' => get_template_directory_uri() . '/demo-content/marketplace/customizer.dat',
            'import_preview_image_url'   => '',
            'import_notice'              => __( 'After you import this demo, you will have to setup the slider separately.', 'rovex' ),
        ),
    );
}
add_filter( 'ocdi/import_files', 'rovex_ocdi_import_files' );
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
