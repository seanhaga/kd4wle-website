<?php
/**
 * KD4WLE FLMesh — child theme of Nirvata
 *
 * @package kd4wle_flmesh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue parent (Nirvata) stylesheet, then child stylesheet.
 */
function kd4wle_flmesh_enqueue_styles() {
	$parent = wp_get_theme()->parent();
	if ( ! $parent ) {
		return;
	}

	$parent_handle = 'nirvata-parent';

	wp_enqueue_style(
		$parent_handle,
		get_template_directory_uri() . '/style.css',
		array(),
		$parent->get( 'Version' )
	);

	wp_enqueue_style(
		'kd4wle-flmesh',
		get_stylesheet_uri(),
		array( $parent_handle ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'kd4wle_flmesh_enqueue_styles', 20 );
