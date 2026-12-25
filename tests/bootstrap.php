<?php
/**
 * PHPUnit bootstrap.
 *
 * Defines minimal WordPress function stubs so the theme's include files can
 * load and be unit tested outside of a WordPress installation. Tests steer
 * behavior through the `__wp_stubs` global and reset it in setUp().
 *
 * @package Versatile
 */

define( 'ABSPATH', __DIR__ . '/' );

/**
 * Reset all stub state to defaults.
 */
function wptest_reset() {
	$GLOBALS['__wp_stubs'] = array(
		'theme_mods'      => array(),
		'options'         => array(),
		'has_excerpt'     => false,
		'excerpt'         => '',
		'content'         => '',
		'search_query'    => '',
		'page_by_path'    => null,
		'permalinks'      => array(),
		'filters'         => array(),
		'is_cart'         => false,
		'is_checkout'     => false,
		'is_account_page' => false,
	);
}

/**
 * Get or set a stub value.
 *
 * @param string $key   Stub key.
 * @param mixed  $value When provided, sets the stub value.
 * @return mixed The current stub value.
 */
function wptest( $key, $value = null ) {
	if ( null !== $value ) {
		$GLOBALS['__wp_stubs'][ $key ] = $value;
	}
	return $GLOBALS['__wp_stubs'][ $key ];
}

/**
 * Minimal WP_Post stand-in for instanceof checks.
 */
class WP_Post {}

// ---------------------------------------------------------------------------
// Hook and registration stubs (no-ops).
// ---------------------------------------------------------------------------

function add_action() {}

function add_filter() {}

function register_block_pattern_category() {}

// ---------------------------------------------------------------------------
// Translation and escaping stubs.
// ---------------------------------------------------------------------------

function __( $text ) {
	return $text;
}

function _e( $text ) {
	echo $text; // phpcs:ignore WordPress.Security.EscapeOutput
}

function esc_html__( $text ) {
	return $text;
}

function esc_html_e( $text ) {
	echo esc_html( $text ); // phpcs:ignore WordPress.Security.EscapeOutput
}

function esc_attr__( $text ) {
	return $text;
}

function esc_attr_e( $text ) {
	echo esc_attr( $text ); // phpcs:ignore WordPress.Security.EscapeOutput
}

function esc_html( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

function esc_attr( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

function esc_url( $url ) {
	return $url;
}

function esc_url_raw( $url ) {
	return $url;
}

// ---------------------------------------------------------------------------
// Options and theme mods.
// ---------------------------------------------------------------------------

function get_theme_mod( $name, $default = false ) {
	$mods = $GLOBALS['__wp_stubs']['theme_mods'];
	return array_key_exists( $name, $mods ) ? $mods[ $name ] : $default;
}

function get_option( $name, $default = false ) {
	$options = $GLOBALS['__wp_stubs']['options'];
	return array_key_exists( $name, $options ) ? $options[ $name ] : $default;
}

// ---------------------------------------------------------------------------
// Content and query stubs.
// ---------------------------------------------------------------------------

function has_excerpt() {
	return $GLOBALS['__wp_stubs']['has_excerpt'];
}

function get_the_excerpt() {
	return $GLOBALS['__wp_stubs']['excerpt'];
}

function get_the_content() {
	return $GLOBALS['__wp_stubs']['content'];
}

function strip_shortcodes( $content ) {
	return $content;
}

function get_search_query() {
	return $GLOBALS['__wp_stubs']['search_query'];
}

function wp_strip_all_tags( $text ) {
	return strip_tags( $text );
}

function wp_trim_words( $text, $num_words = 55, $more = null ) {
	$words = preg_split( '/\s+/', trim( $text ) );
	if ( count( $words ) > $num_words ) {
		$text = implode( ' ', array_slice( $words, 0, $num_words ) );
		if ( $more ) {
			$text .= $more;
		}
	}
	return $text;
}

// ---------------------------------------------------------------------------
// Permalinks and page lookup.
// ---------------------------------------------------------------------------

function home_url( $path = '' ) {
	return 'http://example.test' . $path;
}

function get_page_by_path() {
	return $GLOBALS['__wp_stubs']['page_by_path'];
}

function get_permalink( $post = 0 ) {
	if ( $post instanceof WP_Post ) {
		return 'http://example.test/contact/';
	}
	$permalinks = $GLOBALS['__wp_stubs']['permalinks'];
	$key        = (int) $post;
	return isset( $permalinks[ $key ] ) ? $permalinks[ $key ] : 'http://example.test/';
}

// ---------------------------------------------------------------------------
// Conditional helpers.
// ---------------------------------------------------------------------------

function is_cart() {
	return $GLOBALS['__wp_stubs']['is_cart'];
}

function is_checkout() {
	return $GLOBALS['__wp_stubs']['is_checkout'];
}

function is_account_page() {
	return $GLOBALS['__wp_stubs']['is_account_page'];
}

function apply_filters( $hook, $value ) {
	$filters = $GLOBALS['__wp_stubs']['filters'];
	return isset( $filters[ $hook ] ) ? $filters[ $hook ]( $value ) : $value;
}

// ---------------------------------------------------------------------------
// Load the theme includes under test.
// ---------------------------------------------------------------------------

wptest_reset();

require_once __DIR__ . '/../inc/customizer/customizer-setup.php';
require_once __DIR__ . '/../inc/template-tags.php';
require_once __DIR__ . '/../inc/patterns.php';
