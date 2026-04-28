=== McGraw Realtors ===

Contributors: Glide Design
Tags: acf-blocks, mega-menu, custom-post-types, full-width-template, theme-options, translation-ready, schema-markup
Requires at least: 6.4
Tested up to: 7.0
Requires PHP: 8.4
Stable tag: 2.0.0
License: GPLv3 or later
License URI: http://www.gnu.org/licenses/gpl-3.0.html

A modern, highly extensible custom WordPress theme framework built by Glide Design.

== Description ==

McGraw Realtors is deeply integrated with Advanced Custom Fields (ACF) and Gutenberg to provide a fast, flexible, and robust developer experience. Optimized for modern infrastructure, it offers strict-type PHP 8.4 support and is fully compatible with WordPress 7.

== Core Features ==

*   **ACF Gutenberg Blocks:** Pre-configured custom blocks including Hero, FAQ, Stats, Text Columns, and Section Containers. Everything uses `acf_register_block_type()` cleanly.
*   **Mega Menus & Custom Walkers:** Built-in mega menu support integrated via ACF Location Rules with customized `Walker_Nav_Menu` extending class.
*   **Custom ACF Field Types:** Includes bespoke fields such as Advance Form selector, Block Labels, Date Range Pickers, and AJAX-powered Relational Taxonomies.
*   **Advanced Theme Settings:** Comprehensive general options including global Hello Bars, Header/Footer Script Injection, and SVG Upload support.
*   **Schema Markup (JSON-LD):** Auto-generated local business schema integration from theme options.
*   **Custom Post Types & Permalinks:** Intuitive CPT registration classes with URL/slug rewrite structures specifically designed for multi-language or localized blogs.
*   **Performance & Security:** Includes block visibility toggles, disabled REST API for non-admins, read-time calculations, and customized pagination layouts.

== Installation ==

1. Upload the `starter-base-theme` directory to your `/wp-content/themes/` directory or install the zipped file from the Appearance > Themes page.
2. Activate the theme through the 'Themes' menu in WordPress.
3. Ensure Advanced Custom Fields PRO is installed, as this theme heavily relies on ACF Block architecture and Options pages.

== Changelog ==

= 2.0.0 =

**Enhancements**
* Updated target compatibility to PHP 8.4.
* Fully validated against WordPress 7.0 requirements.
* Refactored `Walker_Nav_Menu` to align with WP 5.9+ named arguments for PHP 8+ inheritance strictness.

**Fixes**
* strict typing and scope resolution on arrays (`list()`) and classes (`self::`).

= 1.2.0 =
**Enhancements**
* Added filter_sanitized_admin_title method to clean and sanitize admin titles for CPTs and ACF fields.
* Ensures removal of unwanted `<br>` tags and HTML entities for consistent and readable titles in the WordPress admin.
* Updated Site Icon logic and removed outdated header code for cleaner and more maintainable implementation.
* Replaced static, hard-coded wp-admin login logo with a dynamic version powered by the Theme Options header logo field.
* Restricted REST API access (wp-json) to admin users only. Added rest_authentication_errors filter via disable_rest_for_non_admins to prevent unauthorized REST requests.
* Created Nav menus ACF field in the base theme and replaced the outdated ACF Nav Menu Field plugin used to manage WordPress nav menus.

**Fixes**
* Removed outdated code from the header file to improve maintainability.
* Removed wp_generator output from `<head>` to prevent exposing the WordPress version, improving overall security.
* Fixed deprecated errors in the theme for improved compatibility with the latest WordPress version.

= 1.1.0 =
**Enhancements**
* Added custom Mega Menu functionality for desktop and responsive layouts.
* Added WordPress Menu option to enable Mega Menu per menu item.
* Implemented automatic generation of missing image alt and title attributes for improved SEO and accessibility.
* Added social share functionality for post detail templates with Theme Options control.
* Created a reusable FAQs block with full JS functionality.
* Refactored and optimized JavaScript across the theme, replacing all jQuery with modern Vanilla JS for better performance.
* Improved theme structure and code consistency for better long-term maintainability.

**Fixes**
* Resolved minor script warnings and deprecated code patterns.
* Improved frontend responsiveness for menu and block components.
* Cleaned up various theme functions for stability and reliability.

= 1.0.0 =
* Initial Release.
