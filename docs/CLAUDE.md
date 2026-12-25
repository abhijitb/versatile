# CLAUDE.md

This file provides guidance to coding assistants when working with code in this repository.

## Theme Overview

**Versatile** is a hybrid WordPress theme (classic PHP templates + `theme.json` v3) for personal sites, blogs, and small businesses, with optional WooCommerce support.

- Requires WordPress 6.6+, PHP 7.4+
- Text domain: `versatile`
- All custom PHP functions use the `versatile_` prefix
- No runtime PHP dependencies; all tooling is dev-only (npm + Composer)

## Architecture & File Structure

### Root Templates

- `index.php`, `front-page.php`, `single.php`, `page.php`, `page-landing.php`
- `archive.php`, `author.php`, `search.php`, `searchform.php`, `404.php`
- `comments.php`, `header.php`, `footer.php`, `sidebar.php`
- `style.css` (theme header only; styles live in `assets/css`), `theme.json`

### Template Parts (`template-parts/`)

- `blog/` — `listing.php`, `related.php`, `trending.php`
- `content/` — `content-single.php`, `content-archive.php`, `content-featured.php`, `content-search.php`, `content-none.php`, `author-bio.php`
- `header/` — `site-branding.php`, `site-navigation.php`
- `footer/` — `footer-widgets.php`, `site-info.php`
- `navigation/` — `pagination.php`, `post-navigation.php`

### Includes (`inc/`)

- `enqueue-scripts.php` — asset loading, front-page/single/archive conditions
- `template-functions.php`, `template-tags.php` — display helpers
- `theme-support.php` — theme supports, menus, editor styles, starter content
- `icons.php` — inline SVG icon registry (`versatile_icon()`, `versatile_get_icon_svg()`)
- `patterns.php` — block pattern categories + pattern link helpers
- `customizer/customizer-setup.php` — all Customizer sections and color schemes
- `integrations/woocommerce.php` — shop layout, sidebar modes, sold-out badges (loads only when WooCommerce is active)

### Block Patterns (`patterns/`)

18 patterns in two categories, auto-registered from the theme:

- **Versatile Sections** — hero, services, stats, testimonials, latest posts, CTA, newsletter, contact
- **Versatile** — `personal-*` (home, intro, about, work, contact, blog) and `business-*` (home, hero, about, landing) starter layouts

Pattern file format: PHP file-header comment (`Title`, `Slug`, `Categories`, `Description`, `Keywords`) followed by block markup. PHP inside the markup (e.g. `versatile_pattern_cta_url()`) is evaluated at registration. CTA links fall back to the page with the `contact` slug, then the home URL; blog links use `page_for_posts`.

### Assets (`assets/`)

- `css/src/` — SCSS compiled to `css/dist/`:
  - `main.scss` → `dist/main.css` (front end)
  - `editor-style.scss` → `dist/editor-style.css` (block editor)
  - `store.scss` → `dist/woocommerce.css` (loaded only on WooCommerce pages)
  - `abstracts/` (`_variables.scss`, `_mixins.scss`, `_functions.scss`), `components/_navigation.scss`, `skin/_magazine.scss`, `skin/_store.scss`
- `js/src/` — bundled to `js/dist/` via webpack
- `images/patterns/` — SVG placeholder art for patterns

### Design Tokens (`theme.json`)

- Colors: `primary` #0f766e, `primary-hover` #115e59, `ink`/`text` #111318, `text-muted` #5b6170, `secondary` #f6f7f9, `chip` #f2f7f6, `border` #e6e8ec, `white` #ffffff
- Fonts: Inter (body), Manrope (headings)
- Layout: content 760px, wide 1280px

## Development Workflow

### Install

```bash
npm ci          # frontend tooling
composer install # phpcs, phpunit
```

### Scripts

| Command | Purpose |
|---|---|
| `npm run build` | Compile SCSS + bundle JS (production) |
| `npm run build:css` / `build:js` | Single pipeline stage |
| `npm run watch` | Parallel sass/webpack watch |
| `npm run lint` | stylelint + eslint + PHPCS |
| `npm run format` | Auto-fix CSS/JS |
| `npm run pot` | Regenerate `languages/versatile.pot` (needs WP-CLI) |
| `npm run zip` | Build + pot + `build/zip.sh` → `release/versatile-<version>.zip` |
| `composer lint` / `composer test` | PHPCS / PHPUnit |

### Linting Standards

- **PHP**: `phpcs.xml` — WordPress coding standards + PHPCompatibility (7.4+). `tests/` is excluded from PHPCS; CI (`php-lint.yml`) fails on errors only.
- **CSS**: Stylelint 18 with `stylelint-config-standard-scss` + `@stylistic/stylelint-plugin` (rules namespaced `@stylistic/scss/*`). 4-space indent, single quotes. Generated `dist/` CSS is ignored.
- **JS**: ESLint — 4-space indent, unix linebreaks, single quotes, semicolons.

### Tests

PHPUnit 9 (`./vendor/bin/phpunit`, configured in `phpunit.xml.dist`). Tests run without WordPress: `tests/bootstrap.php` stubs the WP functions the includes need, steered through `wptest_reset()` / `wptest($key, $value)` in `setUp()`. Keep new stubs out of the engine-reserved names (`function_exists`, `class_exists` cannot be redeclared). Covered: color utilities, sanitizers, search excerpt, pattern link helpers, commerce flow detection.

## Key Features & APIs

### Customizer (six sections)

- **Social Media** — Facebook, Twitter, Instagram, LinkedIn, YouTube URLs
- **Contact Info** — phone, email, address
- **Color Schemes** — 11 predefined schemes (`versatile_get_color_schemes()`; default `versatile_teal`) plus a `custom` scheme with primary/secondary color overrides. Scheme CSS is emitted by `versatile_color_scheme_css()` with `postMessage` transport
- **Typography** — Font Source: Google Fonts (Inter/Manrope from CDN) or system fonts. The Google URL is filterable via `versatile_google_fonts_url`
- **Header Options** — CTA button text/URL, social links in header, social links in mobile menu
- **Footer Options** — copyright text, theme credit toggle

### WooCommerce (`inc/integrations/woocommerce.php`)

- Loads only when WooCommerce is active
- Shop sidebar mode (`versatile_shop_sidebar`): `builtin` (product filters), `widgets` (Shop Sidebar area), `none` (full width)
- Sold-out badge replaces the sale flash; "View product" button instead of "Read more"
- `versatile_is_commerce_flow_page()` (filterable) detects cart/checkout/account pages; `page.php` and the sidebar drop out on those pages

### Menus & Widgets

- Menus: Primary, Footer, Social Links
- Widgets: `sidebar-1`, `footer-1` … `footer-4`, plus the WooCommerce Shop Sidebar

## Important Notes

- **Plugin-territory code is still present (deferred by roadmap Decision 5)**: featured-image cleanup admin page, HTTP security headers, and emoji/RSD/wlwmanifest removals in `functions.php`. Do not expand them; they are slated for extraction or removal before a .org release.
- Escape all output; all user-facing strings use the `versatile` text domain.
- `theme.json` v3 requires WordPress 6.6+; keep `Requires at least` in `style.css` aligned.
- Rebuild `assets/css/dist/*` (`npm run build:css`) after SCSS changes; regenerate the POT after adding strings.
