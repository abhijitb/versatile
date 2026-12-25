# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

Work on the `update/finalize-theme` branch: the magazine-grid redesign, Phase 2 block patterns, accessibility, performance, and tooling batches of the roadmap.

### Added

- **Block patterns**: 18 starter patterns in two categories — *Versatile Sections* (hero, services, stats, testimonials, latest posts, CTA, newsletter, contact) and *Versatile* (personal and business site layouts). CTA links resolve to the `contact`-slug page or fall back to the home URL (`inc/patterns.php`).
- **Inline SVG icon system** (`inc/icons.php`): `versatile_icon()` / `versatile_get_icon_svg()` replace the Font Awesome CDN stylesheet.
- **System-font option**: Customizer *Typography > Font Source* switches between Google Fonts (Inter/Manrope) and a device font stack; the Google URL is filterable via `versatile_google_fonts_url`.
- **WooCommerce shop sidebar modes** (`versatile_shop_sidebar`): built-in product filters, Shop Sidebar widgets, or none (full width).
- **Sold-out product handling**: dark-red "Sold out" badge replaces the sale flash; "View product" button replaces the generic "Read more" on out-of-stock products.
- **Commerce-flow detection**: `versatile_is_commerce_flow_page()` (filterable) removes the page sidebar on cart, checkout, and My Account pages.
- **PHPUnit test suite**: 26 tests covering color utilities, sanitizers, search excerpts, pattern link helpers, and commerce-flow detection, running against WP function stubs (no WordPress install required).
- **`readme.txt`** for the WordPress.org directory (installation, FAQ, changelog, license) and a `Theme URI` in the style header.
- **Accessibility**: focus traps for the search overlay and mobile menu, `prefers-reduced-motion` rules, contrast-audited color schemes, styled WooCommerce My Account pages.

### Changed

- **Redesign**: magazine-grid look — teal accent (#0f766e), Inter/Manrope typography, new header, listing, sidebar, single-post, and shop layouts.
- **WordPress 6.6 minimum** (`theme.json` v3; `Requires at least: 6.6`).
- **CSS pipeline**: legacy flat CSS pruned (~41 KB of dead rules removed); `theme-base.css` deleted; skin styles consolidated under `assets/css/src/skin/`.
- **Stylelint 15 → 18** with `stylelint-config-standard-scss` 18 and `@stylistic/stylelint-plugin` 6 (`@stylistic/scss/*` rules); modern Sass module functions (`sass:math`, `sass:meta`); `clip` replaced with `clip-path`.
- **Customizer color schemes**: all 11 schemes contrast-audited; default scheme is Versatile Teal.
- `Tested up to: 7.1`; the 404 search form now uses `get_search_form()`; WordPress core classes (`.alignleft`, `.wp-caption`, `.gallery-caption`, etc.) styled.

### Removed

- Plugin-territory code from `functions.php` (WordPress.org requirement): head cleanup (`versatile_performance_optimizations`), HTTP security headers (`versatile_security_headers`), and the featured-image admin tools (cleanup page, dashboard notice, bulk sweep). The front-end guard `versatile_has_valid_featured_image()` remains, so image rendering is unchanged.

### Fixed

- Comment form consent checkbox and Post Comment button styling.
- Mini cart count and hover state after AJAX add-to-cart and cart-fragments refresh.
- Header cart count stays in sync with the block Cart/Checkout pages.
- Horizontal overflow and uneven single-post typography.
- Product tabs jumping to top; star ratings now rendered.
- Corrected a copy-pasted translator comment in `page.php`.
- Featured-image validation now compares against `home_url()` instead of `get_site_url()` (clears a Theme Check INFO and matches permalink patterns).

### Tooling

- `phpunit.xml.dist` and `tests/` added; `composer test` runs the suite.
- `languages/versatile.pot` regenerated (WP-CLI `npm run pot`).
- `docs/CLAUDE.md` rewritten; installation and customization guides updated; historical fix notes archived under `docs/archive/`.
- Theme Check ran clean on the live site against a production-only copy: 0 required, 0 warnings, 0 recommended.
- `.distignore` tightened (`tests`, `phpunit.xml.dist`, `docs`, `.qoder` excluded); production zip verified to contain only compiled assets plus `readme.txt`.
- `screenshot.png` replaced with a 1200×900 capture of the current design.
- Stylelint coverage extended to the flat `.css` sources imported by the Sass entries.

## [1.0.0] - 2024-01-01

### Added

- Initial release of the Versatile WordPress theme.
- Responsive, mobile-first design with a modular `template-parts/` structure.
- SCSS architecture with variables, mixins, and functions.
- WooCommerce integration with shop-specific styling.
- Customizer integration (social links, contact info, header and footer options).
- Multiple widget areas (sidebar + 4 footer columns) and three menu locations.
- Translation-ready strings and SEO-friendly markup.
