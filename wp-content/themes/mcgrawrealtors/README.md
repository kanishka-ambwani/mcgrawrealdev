# McGraw Realtors 🚀

A modern, highly extensible custom WordPress theme framework built by Glide Design. 
Optimized for modern infrastructure, it offers strict-type PHP 8.4 support and is fully compatible with WordPress 7.0.

## 🌟 Core Features
- **ACF Gutenberg Blocks:** Pre-configured custom blocks including Hero, FAQ, Stats, Text Columns, and Section Containers. Everything uses `acf_register_block_type()` cleanly.
- **Mega Menus & Custom Walkers:** Built-in mega menu support integrated via ACF Location Rules with customized `Walker_Nav_Menu` extending class.
- **Custom ACF Field Types:** Includes bespoke fields such as Advance Form selector, Block Labels, Date Range Pickers, and AJAX-powered Relational Taxonomies.
- **Advanced Theme Settings:** Comprehensive general options including global Hello Bars, Header/Footer Script Injection, and SVG Upload support.
- **Schema Markup (JSON-LD):** Auto-generated local business schema integration from theme options.
- **Custom Post Types & Permalinks:** Intuitive CPT registration classes with URL/slug rewrite structures specifically designed for multi-language or localized blogs.
- **Performance & Security:** Includes block visibility toggles, disabled REST API for non-admins, read-time calculations, and customized pagination layouts.

## 📂 Directory Structure

Here's an overview of the theme's core code architecture:

- `acf-json/`
  - Stores local JSON configurations for Advanced Custom Fields.
- `assets/`
  - `/src`: Contains the uncompiled source code for CSS (Sass), JavaScript, and Images.
  - `/build`: Contains the compiled, minified production-ready assets built by `@wordpress/scripts`.
- `blocks/`
  - Directory housing custom ACF Gutenberg blocks (e.g., `faq`, `hero`, `section-container`, `stats`, `text-columns`).
- `html-files/`
  - Static HTML mockups, layout definitions, or structural templates.
- `includes/`
  - `/classes`: Strongly-typed PHP 8.4 classes managing core features (custom post types, menus, schema, etc.).
  - Core logic and utility functions powering the structural integrity of the theme.
- `partials/`
  - Reusable frontend display template logic (like headers, loops, and micro-components).
- `src/`
  - Houses React-based custom block components logic, managed with `wp-scripts`.
- `templates/`
  - Standard WordPress custom page templates to apply specific layouts.

## 🛠️ Infrastructure & Compilation

The theme leverages `@wordpress/scripts` and Webpack to build assets and JavaScript modules.

### Available Commands

*   `npm run setup` — Install all dependencies via NPM and Composer.
*   `npm run start` — Starts Webpack in watch mode for active development.
*   `npm run build` — Builds unminified/minified source files for production deployment.
*   `npm run start:blocks` / `npm run build:blocks` — Compiles Block-specific JavaScript and React components for the block editor.
*   `npm run lint:css` / `npm run lint:js` — Lints CSS/JS styles and formatting.
*   `npm run format:css` / `npm run format:js` — Automatically formats CSS/JS code.
*   `npm run phpcs:report` — Runs PHP CodeSniffer for maintaining strict PHP formatting.

## 🚀 Installation

1. Upload the `starter-base-theme` directory to your `/wp-content/themes/` directory or install the zipped file from the Appearance > Themes page.
2. Activate the theme through the 'Themes' menu in WordPress.
3. Ensure **Advanced Custom Fields PRO** is installed, as this theme heavily relies on ACF Block architecture.
4. Run `npm run setup` in the root of the theme directory to install libraries and tools.

## 📋 Requirements
- **PHP:** 8.4+
- **WordPress:** 6.4+ (Tested up to 7.0)
- **Node.js:** ~= 20.14.0 (Set via `.nvmrc`)

---
*Developed by [Glide Design](https://www.glidedesign.com/)*
