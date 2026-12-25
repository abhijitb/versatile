<?php
/**
 * Versatile functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Versatile
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Theme version.
if ( ! defined( 'VERSATILE_VERSION' ) ) {
	define( 'VERSATILE_VERSION', '1.0.0' );
}

// Theme directory path.
if ( ! defined( 'VERSATILE_THEME_DIR' ) ) {
	define( 'VERSATILE_THEME_DIR', get_template_directory() );
}

// Theme directory URI.
if ( ! defined( 'VERSATILE_THEME_URI' ) ) {
	define( 'VERSATILE_THEME_URI', get_template_directory_uri() );
}

/**
 * Load theme includes.
 */
require_once VERSATILE_THEME_DIR . '/inc/theme-support.php';
require_once VERSATILE_THEME_DIR . '/inc/enqueue-scripts.php';
require_once VERSATILE_THEME_DIR . '/inc/icons.php';
require_once VERSATILE_THEME_DIR . '/inc/patterns.php';
require_once VERSATILE_THEME_DIR . '/inc/template-functions.php';
require_once VERSATILE_THEME_DIR . '/inc/template-tags.php';
require_once VERSATILE_THEME_DIR . '/inc/customizer/customizer-setup.php';

// Load integration files.
require_once VERSATILE_THEME_DIR . '/inc/integrations/woocommerce.php';

/**
 * Register widget area.
 */
function versatile_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'versatile' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'versatile' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	// Footer widget areas.
	for ( $i = 1; $i <= 4; $i++ ) {
		register_sidebar(
			array(
				// translators: %d is the footer column number.
				'name'          => sprintf( esc_html__( 'Footer %d', 'versatile' ), $i ),
				'id'            => 'footer-' . $i,
				// translators: %d is the footer column number.
				'description'   => sprintf( esc_html__( 'Add widgets here to appear in footer column %d.', 'versatile' ), $i ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}
}
add_action( 'widgets_init', 'versatile_widgets_init' );

if ( ! function_exists( 'versatile_social_links' ) ) {
	/**
	 * Social Links Function.
	 *
	 * @return void
	 */
	function versatile_social_links() {
		$social_links = array(
			'facebook'  => get_theme_mod( 'versatile_facebook_url', '' ),
			'twitter'   => get_theme_mod( 'versatile_twitter_url', '' ),
			'instagram' => get_theme_mod( 'versatile_instagram_url', '' ),
			'linkedin'  => get_theme_mod( 'versatile_linkedin_url', '' ),
			'youtube'   => get_theme_mod( 'versatile_youtube_url', '' ),
		);

		$social_icons = array(
			'facebook'  => 'facebook-f',
			'twitter'   => 'twitter',
			'instagram' => 'instagram',
			'linkedin'  => 'linkedin-in',
			'youtube'   => 'youtube',
		);

		foreach ( $social_links as $platform => $url ) {
			if ( $url ) {
				echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener" class="social-link social-' . esc_attr( $platform ) . '">';
				versatile_icon( $social_icons[ $platform ] );
				echo '<span class="screen-reader-text">' . esc_html( ucfirst( $platform ) ) . '</span>';
				echo '</a>';
			}
		}
	}
}

if ( ! function_exists( 'versatile_fallback_menu' ) ) {
	/**
	 * Fallback Menu Function.
	 *
	 * @param array $args Navigation menu arguments.
	 * @return void
	 */
	function versatile_fallback_menu( $args = array() ) {
		$menu_id    = ! empty( $args['menu_id'] ) ? $args['menu_id'] : 'primary-menu';
		$menu_class = ! empty( $args['menu_class'] ) ? $args['menu_class'] : 'primary-menu';

		echo '<ul id="' . esc_attr( $menu_id ) . '" class="' . esc_attr( $menu_class ) . '">';
		echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'versatile' ) . '</a></li>';

		// Add some default pages.
		$pages = get_pages(
			array(
				'sort_column' => 'menu_order',
				'number'      => 5,
			)
		);
		foreach ( $pages as $page ) {
			echo '<li><a href="' . esc_url( get_permalink( $page->ID ) ) . '">' . esc_html( $page->post_title ) . '</a></li>';
		}

		if ( current_user_can( 'manage_options' ) ) {
			echo '<li><a href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">' . esc_html__( 'Add Menu', 'versatile' ) . '</a></li>';
		}
		echo '</ul>';
	}
}

if ( ! function_exists( 'versatile_get_placeholder_image' ) ) {
	/**
	 * Generate placeholder image for posts without featured images.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	function versatile_get_placeholder_image( $post_id = null ) {
		if ( ! $post_id ) {
			$post_id = get_the_ID();
		}

		$unique_id = 'post-' . $post_id;

		ob_start();
		?>
		<div class="post-placeholder-image">
			<svg viewBox="0 0 400 250" class="placeholder-svg">
				<!-- Background gradient -->
				<defs>
					<linearGradient id="bgGradient-<?php echo esc_attr( $unique_id ); ?>" x1="0%" y1="0%" x2="100%" y2="100%">
						<stop offset="0%" style="stop-color:#f7fafc;stop-opacity:1" />
						<stop offset="100%" style="stop-color:#e2e8f0;stop-opacity:1" />
					</linearGradient>
					<linearGradient id="vGradient-<?php echo esc_attr( $unique_id ); ?>" x1="0%" y1="0%" x2="100%" y2="100%">
						<stop offset="0%" style="stop-color:#0f766e;stop-opacity:0.4" />
						<stop offset="50%" style="stop-color:#115e59;stop-opacity:0.6" />
						<stop offset="100%" style="stop-color:#0f766e;stop-opacity:0.4" />
					</linearGradient>
					<filter id="blur-<?php echo esc_attr( $unique_id ); ?>">
						<feGaussianBlur in="SourceGraphic" stdDeviation="1"/>
					</filter>
				</defs>
				
				<!-- Background -->
				<rect width="400" height="250" fill="url(#bgGradient-<?php echo esc_attr( $unique_id ); ?>)"/>
				
				<!-- Decorative circles -->
				<circle cx="80" cy="60" r="3" fill="#cbd5e0" opacity="0.4"/>
				<circle cx="320" cy="40" r="2" fill="#cbd5e0" opacity="0.3"/>
				<circle cx="350" cy="200" r="4" fill="#cbd5e0" opacity="0.3"/>
				<circle cx="50" cy="180" r="2.5" fill="#cbd5e0" opacity="0.4"/>
				
				<!-- Main "V" design -->
				<g transform="translate(200, 125)">
					<!-- Outer V (larger, background effect) -->
					<path d="M -80 -50 L 0 70 L 80 -50" 
							stroke="url(#vGradient-<?php echo esc_attr( $unique_id ); ?>)" 
							stroke-width="24" 
							fill="none" 
							stroke-linecap="round" 
							stroke-linejoin="round" 
							opacity="0.5" 
							filter="url(#blur-<?php echo esc_attr( $unique_id ); ?>)"/>
					
					<!-- Inner V (main design) -->
					<path d="M -60 -35 L 0 50 L 60 -35" 
							stroke="url(#vGradient-<?php echo esc_attr( $unique_id ); ?>)" 
							stroke-width="12" 
							fill="none" 
							stroke-linecap="round" 
							stroke-linejoin="round" 
							opacity="0.8"/>
					
					<!-- Central accent -->
					<circle cx="0" cy="50" r="4" fill="#0f766e" opacity="0.7"/>
				</g>
				
				<!-- Theme text -->
				<text x="200" y="210" 
						text-anchor="middle" 
						fill="#718096" 
						font-family="Arial, sans-serif" 
						font-size="14" 
						font-weight="600" 
						opacity="0.8">
					Versatile
				</text>
			</svg>
		</div>
		<?php
		return ob_get_clean();
	}
}

if ( ! function_exists( 'versatile_has_valid_featured_image' ) ) {
	/**
	 * Validate if featured image is actually a valid image
	 *
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	function versatile_has_valid_featured_image( $post_id = null ) {
		if ( ! $post_id ) {
			$post_id = get_the_ID();
		}

		// First check if post has a thumbnail.
		if ( ! has_post_thumbnail( $post_id ) ) {
			return false;
		}

		// Get the attachment ID.
		$attachment_id = get_post_thumbnail_id( $post_id );
		if ( ! $attachment_id ) {
			return false;
		}

		// Get the attachment URL.
		$image_url = wp_get_attachment_image_url( $attachment_id, 'full' );
		if ( ! $image_url ) {
			return false;
		}

		// Check if the URL points to a post on the same site (common issue).
		$home_url = home_url();
		if ( strpos( $image_url, $home_url ) !== false ) {
			// Check if it's pointing to a post URL pattern.
			if ( preg_match( '#' . preg_quote( $home_url, '#' ) . '/[^/]+/?$#', $image_url ) ||
				preg_match( '#' . preg_quote( $home_url, '#' ) . '/\d{4}/\d{2}/\d{2}/[^/]+/?$#', $image_url ) ||
				strpos( $image_url, '/?p=' ) !== false ||
				strpos( $image_url, '/post/' ) !== false ) {
				return false;
			}
		}

		// Get attachment metadata.
		$attachment_meta = wp_get_attachment_metadata( $attachment_id );

		// Check if it's a valid image by checking for width/height.
		if ( empty( $attachment_meta ) || ! isset( $attachment_meta['width'] ) || ! isset( $attachment_meta['height'] ) ) {
			return false;
		}

		// Check if the URL is actually an image file.
		$image_info       = pathinfo( $image_url );
		$valid_extensions = array( 'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp' );

		if ( ! isset( $image_info['extension'] ) || ! in_array( strtolower( $image_info['extension'] ), $valid_extensions, true ) ) {
			return false;
		}

		// Additional check: Ensure the attachment is actually an image post type.
		$attachment_post = get_post( $attachment_id );
		if ( ! $attachment_post || 'attachment' !== $attachment_post->post_type ) {
			return false;
		}

		// Check MIME type.
		$mime_type = get_post_mime_type( $attachment_id );
		if ( ! $mime_type || 0 !== strpos( $mime_type, 'image/' ) ) {
			return false;
		}

		return true;
	}
}

if ( ! function_exists( 'versatile_get_post_image' ) ) {
	/**
	 * Enhanced function to get post thumbnail or placeholder.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $size Image size.
	 * @param array  $attr Image attributes.
	 * @return string
	 */
	function versatile_get_post_image( $post_id = null, $size = 'large', $attr = array() ) {
		if ( ! $post_id ) {
			$post_id = get_the_ID();
		}

		// Check if post has a valid featured image.
		if ( versatile_has_valid_featured_image( $post_id ) ) {
			return get_the_post_thumbnail( $post_id, $size, $attr );
		}

		// Return placeholder if no valid image.
		return versatile_get_placeholder_image( $post_id );
	}
}

if ( ! function_exists( 'versatile_get_small_post_image' ) ) {
	/**
	 * Get small thumbnail for post listings (like in 404 page).
	 *
	 * @param int   $post_id Post ID.
	 * @param array $size Image size.
	 * @return string
	 */
	function versatile_get_small_post_image( $post_id, $size = array( 60, 60 ) ) {
		// Check if post has a valid featured image.
		if ( versatile_has_valid_featured_image( $post_id ) ) {
			return get_the_post_thumbnail( $post_id, $size );
		}

		// Return small placeholder if no valid image.
		return '<div class="post-placeholder-thumb">
                    <svg viewBox="0 0 60 60" class="placeholder-svg-small">
                        <rect width="60" height="60" fill="#f7fafc"/>
                        <text x="30" y="35" text-anchor="middle" fill="#718096" font-size="8" font-weight="600">V</text>
                    </svg>
                </div>';
	}
}

/**
 * Add a body class for the active sidebar state.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function versatile_body_classes( $classes ) {
	if ( is_active_sidebar( 'sidebar-1' ) && ! is_page_template( 'page-landing.php' ) ) {
		$classes[] = 'has-sidebar';
	} else {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'versatile_body_classes' );

/**
 * Custom excerpt length.
 *
 * @return int
 */
function versatile_excerpt_length() {
	return 25;
}
add_filter( 'excerpt_length', 'versatile_excerpt_length', 999 );

/**
 * Custom excerpt more string.
 *
 * @return string
 */
function versatile_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'versatile_excerpt_more' );

/**
 * Add custom image sizes.
 *
 * @return void
 */
function versatile_custom_image_sizes() {
	add_image_size( 'versatile-featured', 800, 400, true );
	add_image_size( 'versatile-portfolio', 600, 400, true );
	add_image_size( 'versatile-testimonial', 100, 100, true );
	add_image_size( 'versatile-card', 640, 480, true );
	add_image_size( 'versatile-hero', 1280, 720, true );
	add_image_size( 'versatile-wide', 1440, 620, true );
}
add_action( 'after_setup_theme', 'versatile_custom_image_sizes' );

/**
 * Register block styles.
 *
 * @return void
 */
function versatile_register_block_styles() {
	// Register custom block styles here if needed.
}
add_action( 'init', 'versatile_register_block_styles' );

/**
 * Add preload for Google Fonts.
 *
 * @param array  $urls URLs to preload.
 * @param string $relation_type Relation type.
 * @return array
 */
function versatile_resource_hints( $urls, $relation_type ) {
	// Preconnect to the Google Fonts origin only while the CDN fonts are
	// actually queued (handle 'versatile-fonts', not 'google-fonts').
	if ( wp_style_is( 'versatile-fonts', 'queue' ) && 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'versatile_resource_hints', 10, 2 );

/**
 * Output custom CSS for color schemes.
 *
 * @return string
 */
function versatile_color_scheme_css() {
	$colors = versatile_get_current_color_scheme();

	$css = "
    :root {
        --primary-color: {$colors['primary']};
        --primary-hover: {$colors['primary_hover']};
        --secondary-color: {$colors['secondary']};
        --accent-color: {$colors['accent']};
    }
    
    /* Update button styles */
    .btn-primary,
    .wp-block-button__link,
    button[type='submit'],
    input[type='submit'],
    .woocommerce a.button.alt,
    .woocommerce button.button.alt {
        background-color: var(--primary-color) !important;
        border-color: var(--primary-color) !important;
    }
    
    .btn-primary:hover,
    .wp-block-button__link:hover,
    button[type='submit']:hover,
    input[type='submit']:hover,
    .woocommerce a.button.alt:hover,
    .woocommerce button.button.alt:hover {
        background-color: var(--primary-hover) !important;
        border-color: var(--primary-hover) !important;
    }
    
    /* Update post button styles */
    .read-more,
    .more-link,
    .continue-reading {
        color: var(--primary-color) !important;
        white-space: normal;
        overflow-wrap: break-word;
        word-break: break-word;
    }
    
    .read-more:hover,
    .more-link:hover,
    .continue-reading:hover {
        color: var(--primary-hover) !important;
        white-space: normal;
        overflow-wrap: break-word;
        word-break: break-word;
    }
    
    /* Update read more button styles */
    .read-more-btn {
        background: var(--primary-color) !important;
        color: white !important;
        border-color: var(--primary-color) !important;
    }
    
    .read-more-btn:hover {
        background: var(--primary-hover) !important;
        color: white !important;
        border-color: var(--primary-hover) !important;
    }
    
    .entry-footer a,
    .post-navigation a,
    .nav-links a,
    .page-numbers .current,
    .widget-title {
        white-space: normal;
        overflow-wrap: break-word;
        word-break: break-word;
    }
    
    .entry-footer a:hover,
    .post-navigation a:hover,
    .nav-links a:hover {
        white-space: normal;
        overflow-wrap: break-word;
        word-break: break-word;
    }
    
    /* Update link colors */
    a {
        color: var(--primary-color);
    }
    
    a:hover {
        color: var(--primary-hover);
    }
    
    /* Update navigation active states */
    .main-navigation .current_page_item > a,
    .main-navigation .current-menu-item > a,
    .main-navigation a:hover {
        color: var(--primary-color) !important;
    }
    
    /* Update form focus states */
    input[type='text']:focus,
    input[type='email']:focus,
    input[type='url']:focus,
    input[type='password']:focus,
    input[type='search']:focus,
    textarea:focus,
    select:focus {
        border-color: var(--primary-color) !important;
    }
    
    /* Update secondary backgrounds */
    .secondary-bg,
    .widget-area,
    .site-footer .widget {
        background-color: var(--secondary-color);
    }
    
    /* Update header footer overrides to use dynamic colors */
    .main-navigation a:hover,
    .main-navigation .current_page_item > a,
    .main-navigation .current-menu-item > a {
        color: var(--primary-color) !important;
    }
    
    .cta-button,
    .header-cta-button {
        background-color: var(--primary-color) !important;
        border-color: var(--primary-color) !important;
    }
    
    .cta-button:hover,
    .header-cta-button:hover {
        background-color: var(--primary-hover) !important;
        border-color: var(--primary-hover) !important;
    }
    
    .footer-menu a:hover,
    .social-link:hover {
        color: var(--primary-color) !important;
    }
    ";

	return $css;
}

/**
 * Add custom CSS to head (only for non-customizer preview).
 *
 * @return void
 */
function versatile_custom_css() {
	if ( ! is_customize_preview() ) {
		$css = versatile_color_scheme_css();
		echo '<style type="text/css" id="versatile-color-scheme">' . esc_html( $css ) . '</style>';
	}
}
add_action( 'wp_head', 'versatile_custom_css' );