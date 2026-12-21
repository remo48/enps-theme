<?php
/**
 * ENPS theme bootstrap.
 *
 * Almost everything lives in theme.json, templates/, parts/, patterns/ and
 * styles/. This file only wires up what theme.json cannot express.
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/updater.php';

add_action( 'after_setup_theme', static function (): void {
	add_editor_style( 'style.css' );
	remove_theme_support( 'core-block-patterns' );
} );

add_action( 'wp_enqueue_scripts', static function (): void {
	wp_enqueue_style(
		'enps',
		get_stylesheet_uri(),
		array(),
		(string) filemtime( get_theme_file_path( 'style.css' ) )
	);
	wp_enqueue_script(
		'enps-menu',
		get_theme_file_uri( 'assets/js/menu.js' ),
		array(),
		(string) filemtime( get_theme_file_path( 'assets/js/menu.js' ) ),
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
	wp_localize_script(
		'enps-menu',
		'enpsMenu',
		array(
			'open'  => __( 'Ouvrir le menu', 'enps' ),
			'close' => __( 'Fermer le menu', 'enps' ),
		)
	);
} );

/*
 * Favicon: a rouge square shipped with the theme. A site icon set in
 * Réglages › Général takes precedence.
 */
add_action( 'wp_head', static function (): void {
	if ( has_site_icon() ) {
		return;
	}
	printf(
		'<link rel="icon" href="%s" type="image/svg+xml" />' . "\n" .
		'<link rel="icon" href="%s" sizes="32x32" type="image/png" />' . "\n" .
		'<link rel="apple-touch-icon" href="%s" />' . "\n",
		esc_url( get_theme_file_uri( 'assets/images/favicon.svg' ) ),
		esc_url( get_theme_file_uri( 'assets/images/favicon-32.png' ) ),
		esc_url( get_theme_file_uri( 'assets/images/apple-touch-icon.png' ) )
	);
} );

/*
 * Header tagline: "Enfants Népalais – Parrainages Scolaires" is set on two
 * lines; the dash only separates the parts in the site description.
 */
add_filter( 'render_block_core/site-tagline', static function ( string $html ): string {
	return preg_replace( '/\s+[–—-]\s+/u', '<br>', $html ) ?? $html;
} );

add_action( 'init', static function (): void {
	register_block_pattern_category( 'enps', array( 'label' => 'ENPS' ) );

	$styles = array(
		'core/paragraph' => array(
			'label'     => __( 'Étiquette (a)', 'enps' ),
			'text-link' => __( 'Lien avec règle', 'enps' ),
			'lead'      => __( 'Chapeau', 'enps' ),
		),
		'core/table'     => array( 'info' => __( 'Tableau d’informations', 'enps' ) ),
		'core/columns'   => array( 'principles' => __( 'Principes', 'enps' ) ),
		'core/separator' => array(
			'hair' => __( 'Fin (1px)', 'enps' ),
			'mid'  => __( 'Moyen (2.5px)', 'enps' ),
		),
	);
	foreach ( $styles as $block => $variations ) {
		foreach ( $variations as $name => $label ) {
			register_block_style( $block, array( 'name' => $name, 'label' => $label ) );
		}
	}
} );
