<?php
/**
 * Kirki Customizer Framework configuration.
 *
 * @package Rovex
 */

if ( ! class_exists( 'Kirki' ) ) {
	return;
}

/**
 * Add the theme configuration.
 */
Kirki::add_config( 'rovex', array(
	'capability'  => 'edit_theme_options',
	'option_type' => 'theme_mod',
) );

/**
 * Add the Global Typography section.
 */
Kirki::add_section( 'typography', array(
	'title'      => esc_html__( 'Global Typography', 'rovex' ),
	'priority'   => 10,
) );

/**
 * Add the Global Colors section.
 */
Kirki::add_section( 'colors', array(
	'title'      => esc_html__( 'Global Colors', 'rovex' ),
	'priority'   => 10,
) );

/**
 * Add the Header & Footer section.
 */
Kirki::add_section( 'header_footer', array(
	'title'      => esc_html__( 'Header & Footer', 'rovex' ),
	'priority'   => 10,
) );
