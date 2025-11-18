<?php
/**
 * Kirki Customizer Framework configuration.
 *
 * @package Top_Seller_Theme
 */

if ( ! class_exists( 'Kirki' ) ) {
	return;
}

/**
 * Add the theme's configuration.
 */
Kirki::add_config(
	'rovex',
	array(
		'capability'  => 'edit_theme_options',
		'option_type' => 'theme_mod',
	)
);

/**
 * Add the main panel.
 */
Kirki::add_panel(
	'rovex_panel',
	array(
		'priority' => 10,
		'title'    => esc_html__( 'Rovex Options', 'rovex' ),
	)
);

/**
 * Add the Colors section.
 */
Kirki::add_section(
	'rovex_colors',
	array(
		'title'    => esc_html__( 'Colors', 'rovex' ),
		'panel'    => 'rovex_panel',
		'priority' => 10,
	)
);

/**
 * Add the Mega Menu control.
 */
Kirki::add_field(
	'rovex',
	array(
		'type'     => 'toggle',
		'settings' => 'mega_menu',
		'label'    => esc_html__( 'Enable Mega Menu', 'rovex' ),
		'section'  => 'header_section',
		'default'  => '1',
		'priority' => 10,
	)
);

/**
 * Add the Typography section.
 */
Kirki::add_section(
	'rovex_typography',
	array(
		'title'    => esc_html__( 'Typography', 'rovex' ),
		'panel'    => 'rovex_panel',
		'priority' => 20,
	)
);

/**
 * Add the body font control.
 */
Kirki::add_field(
	'rovex',
	array(
		'type'     => 'typography',
		'settings' => 'body_font',
		'label'    => esc_html__( 'Body Font', 'rovex' ),
		'section'  => 'rovex_typography',
		'default'  => array(
			'font-family'    => 'Roboto',
			'variant'        => 'regular',
			'font-size'      => '16px',
			'line-height'    => '1.5',
			'letter-spacing' => '0',
			'color'          => '#333333',
			'text-transform' => 'none',
		),
		'priority' => 10,
		'output'   => array(
			array(
				'element' => 'body',
			),
		),
	)
);

/**
 * Add the WooCommerce section.
 */
Kirki::add_section(
	'rovex_woocommerce',
	array(
		'title'    => esc_html__( 'WooCommerce', 'rovex' ),
		'panel'    => 'rovex_panel',
		'priority' => 30,
	)
);

/**
 * Add the variation swatches control.
 */
Kirki::add_field(
	'rovex',
	array(
		'type'     => 'toggle',
		'settings' => 'variation_swatches',
		'label'    => esc_html__( 'Enable Variation Swatches', 'rovex' ),
		'section'  => 'rovex_woocommerce',
		'default'  => '1',
		'priority' => 10,
	)
);

/**
 * Add the heading font control.
 */
Kirki::add_field(
	'rovex',
	array(
		'type'     => 'typography',
		'settings' => 'heading_font',
		'label'    => esc_html__( 'Heading Font', 'rovex' ),
		'section'  => 'rovex_typography',
		'default'  => array(
			'font-family'    => 'Montserrat',
			'variant'        => '700',
			'font-size'      => '32px',
			'line-height'    => '1.2',
			'letter-spacing' => '0',
			'color'          => '#111111',
			'text-transform' => 'none',
		),
		'priority' => 20,
		'output'   => array(
			array(
				'element' => array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ),
			),
		),
	)
);

/**
 * Add the primary color control.
 */
Kirki::add_field(
	'rovex',
	array(
		'type'     => 'color',
		'settings' => 'primary_color',
		'label'    => esc_html__( 'Primary Color', 'rovex' ),
		'section'  => 'rovex_colors',
		'default'  => '#0073aa',
		'priority' => 10,
	)
);
