<?php
/**
 * Block pattern registration.
 *
 * Pattern files live in /patterns and are registered automatically by
 * WordPress. This file registers the pattern categories those files use
 * and the small helpers that supply sensible default links.
 *
 * @package Versatile
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register block pattern categories.
 */
function versatile_register_pattern_categories() {
	register_block_pattern_category(
		'versatile',
		array(
			'label'       => __( 'Versatile', 'versatile' ),
			'description' => __( 'Starter layouts for personal sites, blogs, and small businesses.', 'versatile' ),
		)
	);

	register_block_pattern_category(
		'versatile-sections',
		array(
			'label'       => __( 'Versatile Sections', 'versatile' ),
			'description' => __( 'Reusable hero, content, testimonial, and call-to-action sections.', 'versatile' ),
		)
	);
}
add_action( 'init', 'versatile_register_pattern_categories', 9 );

/**
 * Default contact call-to-action URL for patterns.
 *
 * Resolves to the page with the `contact` slug when one exists and falls
 * back to the site front page. The URL is baked into the pattern at insert
 * time, so users can replace the resulting button with a form plugin's
 * block without touching PHP.
 *
 * @return string
 */
function versatile_pattern_cta_url() {
	$versatile_contact_page = get_page_by_path( 'contact' );

	return $versatile_contact_page instanceof WP_Post ? get_permalink( $versatile_contact_page ) : home_url( '/' );
}

/**
 * Default blog index URL for patterns.
 *
 * @return string
 */
function versatile_pattern_posts_url() {
	$versatile_posts_page = get_option( 'page_for_posts' );

	return $versatile_posts_page ? get_permalink( (int) $versatile_posts_page ) : home_url( '/' );
}
