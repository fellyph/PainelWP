<?php
/**
 * PainelWP Block Theme functions and definitions.
 *
 * @package painelwp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register pattern categories.
 */
function painelwp_register_pattern_categories() {
	register_block_pattern_category( 'painelwp-hero', array(
		'label' => __( 'PainelWP — Hero', 'painelwp' ),
	) );
	register_block_pattern_category( 'painelwp-sections', array(
		'label' => __( 'PainelWP — Seções', 'painelwp' ),
	) );
	register_block_pattern_category( 'painelwp-cards', array(
		'label' => __( 'PainelWP — Cards', 'painelwp' ),
	) );
	register_block_pattern_category( 'painelwp-cta', array(
		'label' => __( 'PainelWP — CTA', 'painelwp' ),
	) );
}
add_action( 'init', 'painelwp_register_pattern_categories' );

/**
 * Theme setup.
 */
function painelwp_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
	register_nav_menus( array(
		'primary'   => __( 'Menu Principal', 'painelwp' ),
		'footer'    => __( 'Menu Rodapé', 'painelwp' ),
		'social'    => __( 'Links Sociais', 'painelwp' ),
	) );
}
add_action( 'after_setup_theme', 'painelwp_setup' );

/**
 * Enqueue theme stylesheet.
 */
function painelwp_enqueue_styles() {
	wp_enqueue_style(
		'painelwp-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'painelwp_enqueue_styles' );

/**
 * Preload primary font for performance.
 */
function painelwp_preload_fonts() {
	echo '<link rel="preload" href="' . esc_url( get_theme_file_uri( 'assets/fonts/plus-jakarta-sans/PlusJakartaSans.woff2' ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
}
add_action( 'wp_head', 'painelwp_preload_fonts', 1 );
