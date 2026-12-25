# Installation Guide

## Requirements

- WordPress 6.6 or higher (theme.json v3)
- PHP 7.4 or higher

For development: Node.js (npm), Composer, and optionally WP-CLI (for `npm run pot`).

## Installation Methods

### Method 1: Upload via WordPress Admin

1. Download the theme ZIP file
2. Go to **Appearance > Themes** in your WordPress admin
3. Click **Add New** then **Upload Theme**
4. Choose the ZIP file and click **Install Now**
5. Click **Activate** to enable the theme

### Method 2: Manual Installation

1. Download and extract the theme files
2. Upload the `versatile` folder to `/wp-content/themes/`
3. Go to **Appearance > Themes** in WordPress admin
4. Find "Versatile" and click **Activate**

### Method 3: Development Setup

```bash
# Inside wp-content/themes/versatile
npm ci             # frontend tooling
composer install   # PHPCS + PHPUnit

# Build production assets (also run by npm run zip)
npm run build

# Or watch while developing
npm run watch
```

## Post-Installation Setup

### 1. Configure Menus

Create menus under **Appearance > Menus** and assign them to the theme locations:

- **Primary Menu** — main site navigation (mobile menu is generated from it)
- **Footer Menu**
- **Social Links Menu** — icons rendered as inline SVGs in the header and/or footer

### 2. Set Up Widgets

Under **Appearance > Widgets**, the theme registers:

- **Sidebar** — shown on posts, archives, and pages (not on cart, checkout, or My Account)
- **Footer Column 1–4**
- **Shop Sidebar** — only when WooCommerce is active and the sidebar mode is set to widgets (see below)

### 3. Customize Theme Settings

Go to **Appearance > Customize**:

- **Social Media** — Facebook, Twitter, Instagram, LinkedIn, YouTube URLs
- **Contact Info** — phone number, email address, physical address
- **Color Schemes** — 11 predefined schemes plus a custom scheme with primary/secondary color overrides
- **Typography** — Font Source: Google Fonts (Inter/Manrope) or system fonts
- **Header Options** — CTA button text and URL, social links in the header and mobile menu
- **Footer Options** — copyright text and theme credit

### 4. Build Your Homepage with Patterns

Open any page in the block editor and use the **Versatile** and **Versatile Sections** pattern categories:

- **Personal site** — insert the *Personal home* pattern, then add intro, work, contact, and blog sections
- **Business site** — insert the *Business home* (or *Business landing*) pattern

Patterns are starter layouts, not locked templates: every block remains editable. CTA buttons link to the page with the `contact` slug when one exists, otherwise to the home page.

### 5. Forms and Newsletters

The newsletter and contact patterns are plain layouts. Drop in a form block from your preferred plugin (e.g. Contact Form 7, WPForms, Gravity Forms) where the pattern's button sits.

### 6. Optional WooCommerce Setup

When WooCommerce is active, the theme automatically:

- Enqueues `woocommerce.css` only on WooCommerce pages
- Shows a shop sidebar on product listings and product pages — choose **WooCommerce > Product Catalog > Shop sidebar** in the Customizer: built-in product filters, Shop Sidebar widgets, or none (full width)
- Removes the page sidebar on cart, checkout, and My Account pages
- Replaces the sale flash with a "Sold out" badge and uses a "View product" button on out-of-stock products

## Troubleshooting

**Theme doesn't activate:**
- Check PHP version (7.4+ required)
- Check WordPress version (6.6+ required)
- Ensure all files were uploaded correctly

**Styles not loading:**
- Clear any caching plugins
- Run `npm run build` if using the development version (the `assets/css/dist/` files are compiled)

**Menu not displaying:**
- Create and assign menus in **Appearance > Menus**
- Check that the menu location is set correctly

### Getting Help

- Check the documentation in the `docs/` folder
- Review the theme's GitHub issues
