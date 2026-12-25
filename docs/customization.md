# Customization Guide

## Theme Structure

The Versatile theme follows a professional, modular structure:

```
versatile/
├── assets/                  # All static assets
│   ├── css/
│   │   ├── src/            # SCSS source (compiled to dist/)
│   │   └── dist/           # Compiled stylesheets (loaded by the theme)
│   ├── js/
│   │   ├── src/            # JS source (bundled to dist/)
│   │   └── dist/           # Bundled scripts (loaded by the theme)
│   └── images/             # Placeholder art for block patterns
├── template-parts/         # Reusable template components
├── patterns/               # Block patterns (2 categories, 18 layouts)
├── inc/                    # PHP includes (templates, icons, patterns, integrations)
├── docs/                   # Documentation
└── build/                  # Build configuration (webpack, zip script)
```

The theme loads only compiled files from `assets/css/dist/` and `assets/js/dist/`.

## Customization Methods

### 1. WordPress Customizer

Go to **Appearance > Customize**. The theme adds these sections:

- **Social Media** — Facebook, Twitter, Instagram, LinkedIn, YouTube URLs
- **Contact Info** — phone number, email address, physical address
- **Color Schemes** — pick one of 11 predefined schemes, or *Custom* to set your own primary and secondary colors
- **Typography** — Font Source: Google Fonts (Inter/Manrope) or system fonts (no external request)
- **Header Options** — CTA button text and URL, show social links in the header, show social links in the mobile menu
- **Footer Options** — copyright text, show/hide the theme credit

Color scheme changes preview live (`postMessage` transport).

### 2. Child Theme (Recommended)

Always use a child theme for customizations:

```css
/* child/style.css */
/*
Theme Name: Versatile Child
Template: versatile
Version: 1.0.0
*/
```

```php
<?php
// child/functions.php
add_action( 'wp_enqueue_scripts', 'child_theme_styles' );
function child_theme_styles() {
    wp_enqueue_style( 'versatile-child', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
}
```

### 3. Custom CSS

- **Appearance > Customize > Additional CSS**
- Child theme's `style.css`
- Custom CSS plugin

### 4. Template Overrides

Copy a template into your child theme, keeping the same relative path:

```
child-theme/
├── template-parts/
│   └── content/
│       └── content-single.php    # Override single post layout
├── header.php                    # Override header
└── footer.php                    # Override footer
```

## Developer Filters

The theme exposes a few extension points:

| Filter | Purpose |
|---|---|
| `versatile_google_fonts_url` | Replace the Google Fonts CDN URL (e.g. self-hosted fonts) |
| `versatile_content_width` | Override the global content width (default 1200) |
| `versatile_is_commerce_flow_page` | Override cart/checkout/account page detection (sidebar removal) |

## SCSS Development

### SCSS Structure

```scss
// assets/css/src/main.scss
@use 'abstracts/variables';
@use 'abstracts/mixins';
@use 'abstracts/functions';
```

- `abstracts/_variables.scss` — colors, fonts, breakpoints, spacing
- `abstracts/_mixins.scss` — responsive and utility mixins
- `abstracts/_functions.scss` — `rem()`, `spacer()`, `breakpoint()`
- `components/_navigation.scss` — navigation styles
- `skin/` — magazine and store skins

### Customizing Variables

Edit `assets/css/src/abstracts/_variables.scss`, then rebuild:

```scss
// Colors
$primary-color: #0f766e;
$primary-hover: #115e59;

// Typography
$font-family-base: 'Inter', sans-serif;

// Breakpoints
$breakpoints: (...);
```

```bash
npm run build:css
```

The block editor colors and presets are defined separately in `theme.json`.

## Available Scripts

```bash
npm run build        # Compile SCSS + bundle JS (production)
npm run watch        # Watch both pipelines
npm run lint         # stylelint + eslint + PHPCS
npm run format       # Auto-fix CSS/JS
npm run pot          # Regenerate languages/versatile.pot (WP-CLI)
npm run zip          # Build, pot, and package release/versatile-<version>.zip
composer test        # PHPUnit suite
```

## Block Patterns

Two pattern categories ship with the theme:

- **Versatile Sections** — hero, services, stats, testimonials, latest posts, CTA, newsletter, contact
- **Versatile** — `personal-*` (home, intro, about, work, contact, blog) and `business-*` (home, hero, about, landing)

Patterns use theme colors, typography, and spacing presets, so they restyle automatically when you switch color schemes. CTA buttons link to the `contact`-slug page when one exists, otherwise to the home page.

## WooCommerce Customization

- **Shop sidebar** — Customizer > WooCommerce > Product Catalog > Shop sidebar: built-in product filters, Shop Sidebar widgets, or none
- **Sold out** — out-of-stock products get a "Sold out" badge and a "View product" button instead of the sale flash and "Read more"
- Shop styles live in `assets/css/src/skin/_store.scss` (compiled to `dist/woocommerce.css`, loaded only on WooCommerce pages)

## Getting Help

- Check theme documentation in `docs/`
- Review code comments
- Test in a staging environment
- Use browser developer tools
