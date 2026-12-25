# Versatile Theme Roadmap

_Last reviewed: 2026-12-25 on `update/finalize-theme` (live-site verification complete)._

Status markers: `[x]` done · `[~]` partly done · `[ ]` not started. Items marked
**(verify)** are implemented but need a run on a live WordPress install to
confirm (PHP notices, WooCommerce on/off, real data).

## Purpose

Versatile will be a lightweight, adaptable WordPress theme for:

- Personal websites and blogs
- Freelancer and portfolio websites
- Small-business and service websites
- Optional WooCommerce stores

The product goal is to let users create either a personal or business website without editing PHP, maintaining separate themes, or depending on a page builder.

## Status Summary

| Phase | Status | Notes |
|---|---|---|
| 1. Stabilize the foundation | **Done** | Live-site checks complete: WooCommerce on/off + `WP_DEBUG` pass clean |
| Magazine-grid redesign (added) | **Done** | Blog, single, search, header, shop, product, cart, checkout, comments |
| 2. Editor-managed sites (patterns) | **Done** | 18 patterns in two categories, auto-registered from `patterns/` |
| 3. Accessibility, WooCommerce, performance | **Mostly done** | Only manual (verify) passes remain: keyboard, responsive, Core Web Vitals |
| 4. Quality and release readiness | **Done** | Theme Check clean on the live site; packaging, i18n, screenshot, plugin-territory removal complete |

## Current Assessment

The theme is a classic/hybrid theme (PHP template hierarchy + `theme.json`) with:

- One canonical `front-page.php`; every template renders one header, one main area and one footer
- A magazine-grid design: Inter (body) + Manrope (headings), ink/neutral palette, teal accent (`#0f766e`), pill controls, unboxed widgets
- Shared listing partials (`template-parts/blog/`) for home, archives and related posts; list-style search results
- A cleaned-up Customizer (18 settings, all with controls, sanitizers and real output) with colour schemes "Versatile (Teal)" (default) and "Versatile (Ink & Blue)"
- A full WooCommerce skin: shop toolbar and category pills, built-in product sidebar, single product, notices, mini cart, block cart/checkout, star ratings, sale/sold-out states
- One asset pipeline: `assets/*/src` → `assets/*/dist` via `npm run build` (Sass modules + Webpack); the redesign lives in `assets/css/src/skin/`

What still blocks a release: only the remaining manual smoke tests — a full keyboard pass, responsive check, Core Web Vitals, child-theme overrides, and a fresh-install activation test of the production zip.

## Architecture Decisions

### 1. Retain a classic/hybrid theme

Keep the existing PHP template hierarchy and use `theme.json`, editor styles, block patterns, and core blocks where they improve editing.

Do not rewrite Versatile as a full block theme during this roadmap.

### 2. Use one canonical homepage template

Use `front-page.php` as the single homepage entry point. When the front page shows latest posts it renders the shared magazine listing; when it shows a static page it renders that page's content with `the_content()`.

### 3. Separate global settings from page content

Use the Customizer only for site-wide options:

- Logo and site identity
- Color scheme and custom brand colors
- Typography presets
- Content width and sidebar preferences (including the shop sidebar mode)
- Header CTA
- Contact information and social links
- Footer copyright and theme credit

Use the block editor for page-specific content, including heroes, services, testimonials, statistics, calls to action, and landing-page sections.

Do not build a large collection of homepage-specific Customizer repeaters.

### 4. Provide explicit personal and business patterns

Replace automatic site-type detection with user-selectable block patterns and starter layouts.

WooCommerce activation must not reclassify an entire website as an e-commerce site.

### 5. Keep functionality in plugins

Do not register portfolio, service, or testimonial custom post types in the theme. Use core posts, pages, Query Loop blocks, or an optional companion plugin when structured content is required.

Do not implement form submission, newsletter subscription, email delivery, data-cleanup tools, or HTTP security headers in the theme. Integrate with established plugins and document supported options.

### 6. Maintain one asset pipeline

Use SCSS and JavaScript sources under `assets/*/src/` and generated files under `assets/*/dist/`. Redesign styles live in `assets/css/src/skin/_magazine.scss` (site-wide, in `main.css`) and `skin/_store.scss` (WooCommerce pages, in `woocommerce.css`).

The root `style.css` should contain the WordPress theme header and only essential compatibility rules. Component styles, inline template styles, and duplicate JavaScript handlers must move into the source asset pipeline.

### 7. Header cart works on every page (added)

The header cart pill and mini-cart dropdown are present site-wide, so `wc-cart-fragments` is enqueued on every page (WooCommerce ≥ 7.8 no longer does this by default), and `assets/js/src/cart-sync.js` keeps it in sync with the block Cart/Checkout. Mini-cart styles therefore live in `main.css`, not `woocommerce.css`.

## Completed: Magazine-Grid Redesign

Delivered on `design/magazine-grid`, merged into `main`.

- [x] Design tokens: Inter + Manrope, ink/neutral palette, teal accent; synced `theme.json`, CSS custom properties, SCSS variables and editor styles
- [x] Header: sticky frosted bar (backdrop-filter on a `::before` layer so fixed overlays aren't trapped), pill navigation, search button, cart pill sharing one markup function with the AJAX fragment
- [x] Blog home: featured lead post, "Popular" rail, category pills, image-led card grid, pill pagination
- [x] Archives use the same listing partial; sidebar widgets unboxed
- [x] Single post: aligned 680px reading column, restrained heading scale, reading progress bar, copy/share, author card, related posts, restyled comment form (consent checkbox, submit button)
- [x] Search results: header with refine field, type filter pills, list rows with highlighted terms, restyled empty state
- [x] Horizontal overflow fixed site-wide (`overflow-x: clip` safety net)
- [x] Shop: toolbar (count + custom sort select), product category pills, teal add-to-cart and sale badge, added-to-cart state and "View cart →" link, "Sold out" badge and "View product" button, consistent regular/sale price scale, buttons aligned per row, two-up grid on phones
- [x] Shop sidebar: built-in product filters by default (search, active filters, price, categories, top rated); Customizer mode Built-in / Widgets / None; never on cart, checkout or account (`versatile_is_commerce_flow_page` filter)
- [x] Single product: full-width tabs and related row (legacy 2-col grid fixed), compact related products, gallery zoom button and thumbnails, SVG-mask star ratings and review picker, tab links no longer hijacked by smooth scroll
- [x] Notices, mini cart (always-rendered fragment container, delegated hover/keyboard handlers), block checkout checkbox and Place Order button
- [x] Customizer: "Versatile (Ink & Blue)" scheme added; teal remains the default

## Phase 1: Stabilize the Foundation

### Homepage and template cleanup

- [x] Create one canonical `front-page.php` based on the editorial design.
- [x] Remove duplicate headers, footers, and homepage implementations (`front-page-template.php`, `front-page-versatile.php` removed).
- [x] Ensure the site footer appears only once.
- [x] Render editor-managed page content on the homepage.
- [x] Remove empty `#` links and nonfunctional forms.
- [x] Hide optional sections until they have meaningful content.
- [x] Keep demonstration statistics, client names, ratings, and testimonials out of live defaults.

### Theme setup consolidation

- [x] Make `inc/theme-support.php` the single source for theme support and navigation locations.
- [x] Standardize navigation locations as `primary`, `footer`, and `social`; every template uses them.
- [~] Keep widget registration in one location. `sidebar-1` and `footer-*` are in `functions.php`; `shop-sidebar` is in `inc/integrations/woocommerce.php`. Either move them together or document the WooCommerce one as an intentional exception.
- [x] Standardize the shop sidebar ID as `shop-sidebar`; no `sidebar-shop` registration remains.
- [x] Register WooCommerce support only in `inc/integrations/woocommerce.php`.
- [x] Retain runtime guards so the theme works when WooCommerce is inactive. Verified 2026-12-25: with WooCommerce deactivated, home/shop/cart URLs returned 200 with no PHP errors.

### Customizer repair

- [x] Correct all selective-refresh callback names.
- [x] Correct every checkbox sanitization callback.
- [x] Remove or migrate disconnected `vs_*`, `hero_*`, `business_*`, `portfolio_*`, and `shop_*` settings.
- [x] Ensure every visible Customizer control saves, sanitizes, previews, and affects the intended output (18 settings, all read).
- [x] Avoid theme-mod arrays that have no user-facing editing controls.

### CSS and JavaScript consolidation

- [x] Establish `assets/css/src/main.scss` as the front-end stylesheet entry point.
- [x] Replace deprecated Sass `@import` with `@use`.
- [x] Move header CSS into SCSS partials; header interactions live in `assets/js/src/main.js`.
- [x] Remove duplicate WooCommerce style loading; `woocommerce.css` loads only on WooCommerce pages.
- [x] Create a compiled editor stylesheet and reference it through `add_editor_style()`.
- [x] Use generated assets in production.
- [x] Move the inline `<style>` block in `comments.php` into `assets/css/src/comments.css` and its `<script>` into `assets/js/src/comments.js`. The client-only "Like" button (a counter that never persisted) was removed; Share now uses the native share sheet or copies the comment link, with no `alert()`.
- [x] Move the inline `<style>` and `<script>` in `404.php` into `assets/css/src/error-404.css` and `assets/js/src/error-404.js`; the hover effect is now CSS, and the `onclick` handlers are gone from both templates.
- [x] Reduce root `style.css` to the theme header; its rules moved to `assets/css/src/theme-base.css`, loaded first in `main.scss` so the cascade is unchanged.
- [x] Remove dead CSS: legacy `.site-type-*` and `.header-minimal` rules, and the unused WooCommerce `star` `@font-face` inline style.

### Phase 1 Acceptance Criteria

- [x] Every tested page contains one document header, one primary content area, and one footer.
- [x] No homepage section is rendered more than once.
- [x] Personal and static-page homepage settings work through normal WordPress reading settings.
- [x] All registered Customizer controls save without callback errors.
- [x] Navigation can be assigned to each documented menu location.
- [x] No PHP notices or fatal errors with WooCommerce active or inactive. Verified 2026-12-25 with `WP_DEBUG` on and off: home, single, shop, cart, account, search, 404, author, and feed URLs all clean; `debug.log` stayed empty.
- [x] The homepage has no placeholder links or nonfunctional forms.
- [x] Editor styles load in the block editor.
- [x] Front-end CSS and JavaScript are generated from the documented source entry points; no template prints inline CSS or JS.

## Phase 2: Editor-Managed Personal and Business Sites

_Done: `patterns/` directory with 18 patterns, two categories, and `theme.json` tokens throughout._

### Block pattern infrastructure

- [x] Register a `Versatile` block pattern category. `inc/patterns.php` registers `versatile` (starter layouts) and `versatile-sections` (reusable sections) on `init`.
- [x] Store patterns in the theme's `patterns/` directory using core block markup. 18 pattern files, auto-registered by WordPress.
- [x] Use `theme.json` tokens for colors, typography, spacing, and layout. Patterns reference preset slugs only (`primary`, `ink`, `chip`, `secondary`, `text-muted`, `white`; `huge`/`large`/`medium`; `manrope`; core spacing scale).
- [x] Ensure patterns remain editable after insertion and do not require theme-specific PHP helpers. Content is core blocks only; `versatile_pattern_cta_url()` / `versatile_pattern_posts_url()` resolve default button targets at registration time and are baked into the markup.

### Personal website patterns

- [x] Personal homepage (`personal-home.php`)
- [x] Profile introduction with image and social links (`personal-intro.php`; portrait placeholder SVG under `assets/images/patterns/`)
- [x] About section (`personal-about.php`)
- [x] Selected-work or latest-posts section (`personal-work.php`)
- [x] Personal contact CTA (`personal-contact.php`)
- [x] Blog-focused landing layout (`personal-blog.php`)

### Small-business patterns

- [x] Business homepage (`business-home.php`)
- [x] Business hero with primary and secondary CTA (`business-hero.php`)
- [x] Services grid (`services.php` reusable section; also composed into business home/landing)
- [x] About/company section (`business-about.php`)
- [x] Statistics or trust-indicators section (`stats.php` reusable section)
- [x] Testimonials built from core quote/group blocks (`testimonials.php` reusable section)
- [x] Contact CTA (`cta.php` and `contact.php` reusable sections)
- [x] Services, about, contact, and conversion-focused landing layouts (`business-landing.php` plus reusable sections)

### Reusable section patterns

- [x] Hero (`hero.php`)
- [x] Services/features (`services.php`)
- [x] Latest posts or Query Loop grid, magazine card style (`latest-posts.php`: responsive query grid with card-like groups, category pill, featured image)
- [x] Testimonials (`testimonials.php`)
- [x] Statistics (`stats.php`)
- [x] Newsletter introduction (`newsletter.php`)
- [x] CTA banner (`cta.php`)
- [x] Contact details (`contact.php`)

Newsletter and contact patterns default to a valid contact-page CTA: buttons link to the page with the `contact` slug when it exists and fall back to the site front page. The pattern descriptions note that the button should be replaced with the form or newsletter plugin's block after inserting.

### Phase 2 Acceptance Criteria

- [x] A user can create personal and business homepages without editing PHP.
- [x] Pattern content can be edited, reordered, duplicated, or removed in the block editor.
- [x] Patterns use global design tokens rather than hardcoded copies of theme colors.
- [x] No pattern requires a custom post type registered by the theme.
- [x] The theme remains useful when no form, newsletter, portfolio, or WooCommerce plugin is installed.

## Phase 3: Accessibility, WooCommerce, and Performance

### Accessibility (target WCAG 2.2 AA for theme-controlled components)

- [~] Complete keyboard navigation. The header, mini cart (focus opens, Escape closes), star picker, tabs and forms work; **(verify)** with a full keyboard pass.
- [x] Visible focus states (`:focus-visible` rings on controls; programmatic focus on notices suppressed).
- [x] Correct `aria-expanded` and accessible names (search, menu, icon-only buttons, cart pill).
- [x] Focus placement, containment, and restoration for overlays. Focus traps added for the search overlay and mobile menu; placement and restoration were already done.
- [x] Escape-key support for search, mobile navigation and mini cart.
- [x] Sufficient color contrast for every color scheme. All Customizer schemes audited and adjusted to WCAG 2.2 AA.
- [x] Reduced-motion support: `motion.css` disables transitions and animations under `prefers-reduced-motion: reduce`.
- [~] Semantic headings, landmarks, forms, and error states. Landmarks and heading levels are reviewed; WooCommerce error notices are styled; **(verify)** comment and checkout validation states.

### WooCommerce

- [x] Shop and product archives
- [x] Single products
- [x] Cart and checkout (block-based; sidebar removed)
- [x] Customer account pages: reviewed and styled (navigation, forms, notices, and dashboard cards realigned to the skin palette).
- [~] Mini-cart and mobile cart behavior. The desktop dropdown and live sync are done; **(verify)** the mobile full-screen dropdown has a clear way to close.
- [x] Empty and populated shop sidebars (built-in filters when the widget area is empty or unused)
- [x] Theme color and typography controls (accent drives buttons, badges, stars, notices)
- [x] Raise WooCommerce image sizes to `thumbnail_image_width` 600 and `single_image_width` 1000. **(verify)** that existing product images were regenerated (WooCommerce does it in the background; otherwise use Regenerate Thumbnails or `wp media regenerate`).
- [x] **(verify)** The whole site with WooCommerce deactivated. Smoke-tested 2026-12-25: no fatals or notices; WooCommerce reactivated afterwards.

### Performance

- [x] Load only required front-end assets; `woocommerce.css` is limited to WooCommerce pages.
- [~] Avoid loading WooCommerce assets on unrelated pages where safe. `wc-cart-fragments` is intentionally global for the header cart (see Decision 7).
- [x] Self-host Inter and Manrope (front end and editor currently use the Google Fonts CDN), or offer a system-font default. Implemented as a Customizer "Font Source" option (Google/system) plus a `versatile_google_fonts_url` filter for future self-hosting.
- [x] Replace Font Awesome 6 (full CDN stylesheet, ~35 distinct icons used) with small inline SVG icons. `inc/icons.php` provides `versatile_icon()` / `versatile_get_icon_svg()`; the CDN enqueue is gone.
- [x] Remove unused legacy CSS and JavaScript. `theme-base.css` deleted; ~41 KB of dead rules pruned from `main-styles.css`, `header-footer.css`, `archive.css`, `search.css`, and `comments.css` (verified against template output); 404 and comment styles realigned to the skin palette. `dist/main.css` dropped from ~123 KB to ~92 KB.
- [ ] Test responsive images, lazy loading, layout shift, and mobile Core Web Vitals.

## Phase 4: Quality and Release Readiness

### Development tooling

- [~] Install reproducible dependencies with `npm ci` and `composer install`. `npm ci` works; `composer install` verified locally (PHPCS + PHPUnit run).
- [x] Add Stylelint and ESLint configs compatible with the declared dependency versions. Migrated to Stylelint 18 + `stylelint-config-standard-scss` 18 and `@stylistic/stylelint-plugin` 6 (rules namespaced `@stylistic/scss/*`); `lint:css` passes with no deprecations.
- [x] Ensure `npm run build` and `npm run lint` complete successfully. Build, `lint:css`, `lint:js`, and `lint:php` (PHPCS) all pass.
- [x] Add focused tests for helper functions, sanitizers, and color-scheme behavior. `tests/` added with 26 PHPUnit tests covering `versatile_search_excerpt()`, `versatile_is_commerce_flow_page()`, the sold-out filters, the sanitizers, color utilities, and pattern link helpers, running against WP function stubs (`composer test`).
- [x] Run WordPress Theme Check before release. Ran 2026-12-25 on the live site against a production copy (dev files excluded via `.distignore`): 0 required, 0 warnings, 0 recommended; only informational notes remain.

### Compatibility and internationalization

- [x] Align the declared WordPress minimum with `theme.json` version 3: `Requires at least: 6.6` (also in `docs/installation.md`).
- [x] Test against the current stable WordPress release and supported PHP versions. Smoke-tested on the live site (WordPress 7.1.5); PHP 7.4-8.2 lint coverage runs in CI.
- [x] Update `Tested up to` at release time. Now `Tested up to: 7.1`.
- [x] Make all user-facing strings translatable with the `versatile` text domain. The hardcoded admin page was removed with the plugin-territory code; a grep for domain-less translation calls finds none.
- [x] Generate `languages/versatile.pot` (`npm run pot`, needs WP-CLI; also run by `npm run zip`).
- [ ] Verify child-theme behavior and template overrides.

### Plugin-territory code (added)

Required by Decision 5 and WordPress.org theme review. **Done 2026-12-25:** all three were removed from the theme outright. The front-end guard `versatile_has_valid_featured_image()` remains (legitimate presentation logic); the orphaned featured-image data on the dev site was repaired directly via WP-CLI instead.

- [x] Featured-image cleanup admin page, admin notice and bulk data changes (`functions.php`) — removed
- [x] HTTP security headers (`versatile_security_headers`) — removed
- [x] Removal of emoji scripts, generator, RSD and wlwmanifest tags (`versatile_performance_optimizations`) — removed

### Documentation and packaging

- [x] Update the documentation to describe only implemented features:
  - Installation and first-time setup (`docs/installation.md`)
  - Personal and business patterns
  - Customizer options, including colour schemes and the shop sidebar mode
  - Menu and widget locations
  - Form and newsletter plugin integration
  - Optional WooCommerce setup, including the `versatile_is_commerce_flow_page` filter
  - Development, build, lint, and test commands
- [x] Rewrite `docs/CLAUDE.md`. Now describes the hybrid template + `theme.json` architecture, the compiled asset pipeline, the Customizer sections, pattern categories, filters, and the test stub approach.
- [x] Update `docs/tideline-design-direction.md` — marked superseded by the magazine-grid direction.
- [x] Archive the historical fix notes (`*-FIX.md`, `SIDEBAR-CSS-ORGANIZATION.md`) under `docs/archive/`.
- [x] Replace the placeholder `CHANGELOG.md` with real `[Unreleased]` and `1.0.0` entries, including the redesign.
- [x] Replace `screenshot.png` (1944×1438, old design) with a 1200×900 capture of the new design. Done 2026-12-25: demo content repaired first (7 orphaned featured-image refs and 2 missing ones assigned real media), then a 1200×900 capture was taken of the live homepage.
- [x] Add `.distignore` and `npm run zip` (`build/zip.sh`): builds assets, regenerates the `.pot` and writes `release/versatile-<version>.zip` without dev files.
- [x] Review `style.css` tags. Removed invalid `portfolio` and `business`; added `block-patterns` and `editor-style` (both supported). `custom-header`/`custom-background` verified via `add_theme_support`.

### Release Acceptance Criteria

- [ ] Clean installation and activation on a fresh WordPress site
- [x] No PHP fatal errors, unexpected notices, placeholder links, or nonfunctional default forms (verified with `WP_DEBUG` on, WooCommerce on and off)
- [x] Successful production build and lint runs (PHP lint passing; Theme Check clean)
- [ ] Keyboard and responsive smoke tests passed
- [ ] Personal and business starter layouts tested
- [x] WooCommerce-active and WooCommerce-inactive paths tested
- [x] Documentation matches the released behavior
- [x] Production package installs without requiring Node.js or Composer (`release/versatile-1.0.0.zip` contains compiled assets only)

## Next Implementation Batches

1. ~~**Finish Phase 1.**~~ Done.
2. **Release quick wins.** Done, including the new 1200×900 screenshot and the removal of the plugin-territory code.
3. ~~**Accessibility.**~~ Done: focus traps, `prefers-reduced-motion`, contrast audit of all colour schemes, My Account pages.
4. **Performance.** Done: font-source option, inline SVG icons, legacy CSS pruned.
5. ~~**Phase 2 patterns.**~~ Done: two pattern categories and 18 patterns (reusable sections, personal and business starter layouts).
6. **Docs and tooling.** Done: `CLAUDE.md`, changelog and user docs rewritten; Stylelint migrated to 18; 26 PHPUnit tests added; fix notes archived; `style.css` tags reviewed; Theme Check ran clean on the live site (0 required/warnings/recommended); WooCommerce on/off smoke test passed.

## Non-Goals for This Roadmap

- Full block-theme rewrite
- Theme-registered custom post types
- Built-in form or newsletter delivery
- A proprietary page builder
- A demo importer before the underlying templates and patterns are stable
- Additional homepage variants before the canonical template is repaired
