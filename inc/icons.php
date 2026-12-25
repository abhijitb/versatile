<?php
/**
 * Inline SVG icons for the Versatile theme.
 *
 * Replaces the Font Awesome CDN stylesheet: every icon used in templates is
 * inlined as a small SVG that inherits the surrounding text color and size.
 *
 * @package Versatile
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Icon definitions.
 *
 * UI icons are 24x24 stroke glyphs drawn with the current text color and a
 * 2px stroke; brand icons are filled paths.
 *
 * @param string $name Icon name.
 * @return array{content: string, stroke: bool}|false Icon definition.
 */
function versatile_get_icon( $name ) {
	$icons = array(
		// UI glyphs.
		'search'               => array(
			'content' => '<circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>',
			'stroke'  => true,
		),
		'chevron-right'        => array(
			'content' => '<path d="M9 18l6-6-6-6"/>',
			'stroke'  => true,
		),
		'chevron-left'         => array(
			'content' => '<path d="M15 18l-6-6 6-6"/>',
			'stroke'  => true,
		),
		'arrow-right'          => array(
			'content' => '<path d="M5 12h14M12 5l7 7-7 7"/>',
			'stroke'  => true,
		),
		'arrow-left'           => array(
			'content' => '<path d="M19 12H5M12 19l-7-7 7-7"/>',
			'stroke'  => true,
		),
		'times'                => array(
			'content' => '<path d="M18 6L6 18M6 6l12 12"/>',
			'stroke'  => true,
		),
		'reply'                => array(
			'content' => '<path d="M9 14L4 9l5-5"/><path d="M20 20v-7a4 4 0 0 0-4-4H4"/>',
			'stroke'  => true,
		),
		'file-alt'             => array(
			'content' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8M16 17H8"/>',
			'stroke'  => true,
		),
		'comments'             => array(
			'content' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
			'stroke'  => true,
		),
		'user'                 => array(
			'content' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
			'stroke'  => true,
		),
		'share'                => array(
			'content' => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.59 13.51l6.83 3.98M15.41 6.51l-6.82 3.98"/>',
			'stroke'  => true,
		),
		'question-circle'      => array(
			'content' => '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/>',
			'stroke'  => true,
		),
		'paper-plane'          => array(
			'content' => '<path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/>',
			'stroke'  => true,
		),
		'lock'                 => array(
			'content' => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
			'stroke'  => true,
		),
		'life-ring'            => array(
			'content' => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/><path d="M4.93 4.93l4.24 4.24M14.83 14.83l4.24 4.24M14.83 9.17l4.24-4.24M4.93 19.07l4.24-4.24"/>',
			'stroke'  => true,
		),
		'hourglass-half'       => array(
			'content' => '<path d="M5 22h14M5 2h14"/><path d="M17 22v-4.17a2 2 0 0 0-.59-1.41L12 12l-4.41 4.42A2 2 0 0 0 7 17.83V22"/><path d="M7 2v4.17a2 2 0 0 0 .59 1.41L12 12l4.41-4.42A2 2 0 0 0 17 6.17V2"/>',
			'stroke'  => true,
		),
		'home'                 => array(
			'content' => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/>',
			'stroke'  => true,
		),
		'globe'                => array(
			'content' => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
			'stroke'  => true,
		),
		'folder'               => array(
			'content' => '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>',
			'stroke'  => true,
		),
		'external-link-alt'    => array(
			'content' => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14L21 3"/>',
			'stroke'  => true,
		),
		'exclamation-triangle' => array(
			'content' => '<path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><path d="M12 9v4M12 17h.01"/>',
			'stroke'  => true,
		),
		'envelope'             => array(
			'content' => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 6l-10 7L2 6"/>',
			'stroke'  => true,
		),
		'edit'                 => array(
			'content' => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>',
			'stroke'  => true,
		),
		'crown'                => array(
			'content' => '<path d="M2 18h20"/><path d="M2 18l2-10 5 4 3-7 3 7 5-4 2 10z"/>',
			'stroke'  => true,
		),
		'clock'                => array(
			'content' => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
			'stroke'  => true,
		),
		'calendar-plus'        => array(
			'content' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M12 14v6M9 17h6"/>',
			'stroke'  => true,
		),
		'calendar-alt'         => array(
			'content' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
			'stroke'  => true,
		),
		// Brand icons (filled).
		'youtube'              => array(
			'content' => '<path d="M23.5 6.19a3.02 3.02 0 0 0-2.12-2.14C19.5 3.55 12 3.55 12 3.55s-7.5 0-9.38.5A3.02 3.02 0 0 0 .5 6.19C0 8.07 0 12 0 12s0 3.93.5 5.81a3.02 3.02 0 0 0 2.12 2.14c1.88.5 9.38.5 9.38.5s7.5 0 9.38-.5a3.02 3.02 0 0 0 2.12-2.14C24 15.93 24 12 24 12s0-3.93-.5-5.81zM9.55 15.57V8.43L15.82 12l-6.27 3.57z"/>',
			'stroke'  => false,
		),
		'twitter'              => array(
			'content' => '<path d="M23.95 4.57a10 10 0 0 1-2.83.78 4.94 4.94 0 0 0 2.16-2.73 9.9 9.9 0 0 1-3.13 1.2A4.92 4.92 0 0 0 16.28 2c-2.72 0-4.92 2.2-4.92 4.92 0 .39.04.77.13 1.13A13.96 13.96 0 0 1 1.64 2.9a4.9 4.9 0 0 0-.67 2.48c0 1.7.87 3.21 2.19 4.1a4.9 4.9 0 0 1-2.23-.62v.06c0 2.39 1.7 4.38 3.95 4.83a4.9 4.9 0 0 1-2.22.08 4.93 4.93 0 0 0 4.6 3.42A9.87 9.87 0 0 1 0 19.54a13.94 13.94 0 0 0 7.55 2.21c9.06 0 14.01-7.5 14.01-14.01 0-.21 0-.43-.01-.64a10 10 0 0 0 2.46-2.56z"/>',
			'stroke'  => false,
		),
		'instagram'            => array(
			'content' => '<path d="M12 2.16c3.2 0 3.58.01 4.85.07 1.17.05 1.8.25 2.23.41.56.22.96.48 1.38.9.42.42.68.82.9 1.38.16.42.36 1.06.41 2.23.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.05 1.17-.25 1.8-.41 2.23-.22.56-.48.96-.9 1.38-.42.42-.82.68-1.38.9-.42.16-1.06.36-2.23.41-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-1.17-.05-1.8-.25-2.23-.41a3.7 3.7 0 0 1-1.38-.9 3.7 3.7 0 0 1-.9-1.38c-.16-.42-.36-1.06-.41-2.23-.06-1.27-.07-1.65-.07-4.85s.01-3.58.07-4.85c.05-1.17.25-1.8.41-2.23.22-.56.48-.96.9-1.38.42-.42.82-.68 1.38-.9.42-.16 1.06-.36 2.23-.41 1.27-.06 1.65-.07 4.85-.07M12 0C8.74 0 8.33.01 7.05.07 5.78.13 4.9.33 4.14.63c-.79.3-1.46.72-2.13 1.38A5.9 5.9 0 0 0 .63 4.14C.33 4.9.13 5.78.07 7.05.01 8.33 0 8.74 0 12s.01 3.67.07 4.95c.06 1.27.26 2.15.56 2.91.31.79.72 1.46 1.38 2.13a5.9 5.9 0 0 0 2.13 1.38c.76.3 1.64.5 2.91.56C8.33 23.99 8.74 24 12 24s3.67-.01 4.95-.07c1.27-.06 2.15-.26 2.91-.56a5.9 5.9 0 0 0 2.13-1.38 5.9 5.9 0 0 0 1.38-2.13c.3-.76.5-1.64.56-2.91.06-1.28.07-1.69.07-4.95s-.01-3.67-.07-4.95c-.06-1.27-.26-2.15-.56-2.91a5.9 5.9 0 0 0-1.38-2.13A5.9 5.9 0 0 0 19.86.63c-.76-.3-1.64-.5-2.91-.56C15.67.01 15.26 0 12 0zm0 5.84a6.16 6.16 0 1 0 0 12.32 6.16 6.16 0 0 0 0-12.32zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm7.85-10.4a1.44 1.44 0 1 1-2.88 0 1.44 1.44 0 0 1 2.88 0z"/>',
			'stroke'  => false,
		),
		'facebook'             => array(
			'content' => '<path d="M24 12.07C24 5.4 18.63 0 12 0S0 5.4 0 12.07c0 6.03 4.39 11.03 10.13 11.93v-8.44H7.08v-3.49h3.05V9.41c0-3.02 1.79-4.7 4.53-4.7 1.31 0 2.68.24 2.68.24v2.97h-1.51c-1.49 0-1.96.93-1.96 1.89v2.26h3.33l-.53 3.49h-2.8V24C19.61 23.1 24 18.1 24 12.07z"/>',
			'stroke'  => false,
		),
		'facebook-f'           => array(
			'content' => '<path d="M9.1 23.69v-7.98H6.63v-3.67h2.47V10.4c0-4.09 1.85-5.98 5.86-5.98.4 0 .96.05 1.47.11.5.06 1 .14 1.35.21v3.28a9.42 9.42 0 0 0-1.33-.05c-.72 0-1.26.1-1.67.31-.36.17-.6.4-.7.62-.14.3-.22.67-.22 1.24v1.62h3.92l-.53 3.67h-3.39v7.98C19.4 23.24 24 18.18 24 12.04 24 5.4 18.63 0 12 0S0 5.4 0 12.04c0 6.1 4.6 11.15 10.6 11.95l-1.5-.3z"/>',
			'stroke'  => false,
		),
		'linkedin'             => array(
			'content' => '<path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zm1.78 13.02H3.55V9h3.57v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/>',
			'stroke'  => false,
		),
		'linkedin-in'          => array(
			'content' => '<path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zm1.78 13.02H3.55V9h3.57v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/>',
			'stroke'  => false,
		),
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : false;
}

/**
 * Build an inline SVG icon.
 *
 * @param string $name Icon name (see versatile_get_icon()).
 * @param array  $args {
 *     Optional. Additional attributes.
 *
 *     @type string $class Extra CSS classes, space separated.
 * }
 * @return string SVG markup, or an empty string for unknown names.
 */
function versatile_get_icon_svg( $name, $args = array() ) {
	$icon = versatile_get_icon( $name );

	if ( ! $icon ) {
		return '';
	}

	$args  = wp_parse_args( $args, array( 'class' => '' ) );
	$class = 'icon icon-' . sanitize_html_class( $name );

	if ( $args['class'] ) {
		foreach ( explode( ' ', $args['class'] ) as $extra ) {
			$class .= ' ' . sanitize_html_class( $extra );
		}
	}

	$fill        = $icon['stroke'] ? 'none' : 'currentColor';
	$stroke_attr = $icon['stroke'] ? ' stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"' : '';

	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 24 24" fill="' . esc_attr( $fill ) . '"' . $stroke_attr . ' aria-hidden="true" focusable="false">' . $icon['content'] . '</svg>';
}

/**
 * Render an inline SVG icon.
 *
 * @param string $name Icon name (see versatile_get_icon()).
 * @param array  $args Optional. See versatile_get_icon_svg().
 * @return void
 */
function versatile_icon( $name, $args = array() ) {
	echo versatile_get_icon_svg( $name, $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static, curated SVG markup.
}
