<?php
/**
 * Enqueue scripts and styles for the Versatile theme
 *
 * @package Versatile
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Google Fonts stylesheet URL.
 *
 * Filterable so sites can point the front end at self-hosted font files
 * instead of the Google Fonts CDN.
 *
 * @return string
 */
function versatile_get_google_fonts_url() {
	return apply_filters(
		'versatile_google_fonts_url',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@700;800&display=swap'
	);
}

/**
 * Font source selected in the Customizer.
 *
 * 'google' loads Inter/Manrope from the CDN; 'system' skips them entirely
 * and uses the system font stack built into the stylesheet.
 *
 * @return string 'google' or 'system'.
 */
function versatile_fonts_source() {
	return get_theme_mod( 'versatile_fonts_source', 'google' );
}

/**
 * Enqueue theme styles and scripts.
 */
function versatile_enqueue_assets() {
	$theme_version = wp_get_theme()->get( 'Version' );

	// Enqueue theme fonts: Inter (body) and Manrope (headings).
	if ( 'google' === versatile_fonts_source() ) {
		wp_enqueue_style(
			'versatile-fonts',
			versatile_get_google_fonts_url(),
			array(),
			$theme_version
		);
	}

	// Enqueue main stylesheet.
	wp_enqueue_style(
		'versatile-style',
		get_stylesheet_uri(),
		array(),
		$theme_version
	);

	wp_enqueue_style(
		'versatile-main',
		VERSATILE_THEME_URI . '/assets/css/dist/main.css',
		array( 'versatile-style' ),
		$theme_version
	);

	wp_enqueue_script(
		'versatile-main',
		VERSATILE_THEME_URI . '/assets/js/dist/main.js',
		array( 'jquery' ),
		$theme_version,
		true
	);

	// Enqueue comment reply script on single posts.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'versatile_enqueue_assets' );
