=== Velorax ===
Contributors: kindsoftua
Tags: one-column, two-columns, custom-colors, custom-logo, custom-menu, featured-images, theme-options, translation-ready, block-patterns, block-styles, wide-blocks, blog, portfolio
Requires at least: 6.4
Tested up to: 6.7
Requires PHP: 8.0
Stable tag: 1.3.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Modern SaaS, AI Startup, and Digital Product Agency WordPress theme with Dark/Light mode, Gutenberg Block Patterns, and One Click Demo Import support.

== Description ==

Velorax ([Theme Homepage](https://kindsoftua.com/velorax-wordpress-theme.html)) is a fast, conversion-focused WordPress theme built for SaaS startups, AI tools, software companies, and digital product agencies. It combines an Obsidian Dark and Clean Editorial Light dual color mode with native Block Editor (`theme.json` v3) tokens, Gutenberg Block Patterns, Bento feature grids, interactive Monthly/Annual pricing toggles, and clean typography.

Key features:
* Dual color system (Dark & Light) with front-end toggle and Customizer default
* Gutenberg Block Patterns (`Velorax SaaS & Agency` category) for visual page composition
* Modular landing page sections with Customizer controls
* Case Studies category template (`category-case-studies.php`)
* Interactive pricing toggle and platform architecture tabs (vanilla JavaScript, zero jQuery)
* Built-in AJAX contact and newsletter form handler with nonce and honeypot protection
* Compatible with One Click Demo Import, Contact Form 7, and WPForms

== Installation ==

1. In your WordPress admin panel, go to Appearance -> Themes and click Add New.
2. Click Upload Theme, select `velorax.zip`, and click Install Now.
3. Click Activate to enable the Velorax theme.
4. Go to Appearance -> Customize -> Velorax Theme Options to customize colors, homepage mode, and hero content.
5. (Optional) Install the "One Click Demo Import" plugin and import a preset under Appearance -> Import Demo Data.

== Frequently Asked Questions ==

= How do I edit the homepage visually with blocks? =
Go to Appearance -> Customize -> Velorax Theme Options -> Appearance & Colors, set Homepage Layout Mode to "Gutenberg Block Editor Content", and insert patterns from the "Velorax SaaS & Agency" category on your Home page.

= How do I add Case Studies? =
Create standard WordPress posts and assign them to the "Case Studies" category (`case-studies`). You can optionally add custom fields `_velorax_client_name` and `_velorax_key_metric` to display client labels and KPI badges.

== Changelog ==

= 1.3.3 =
* Added full multi-page WordPress page templates (Features & Platform, Pricing & FAQ, About & Studio, Contact, Full Width).
* Expanded WordPress Customizer with full editing controls for Site Logo sizing/title visibility and every module (Hero, Logos, Bento Features, Showcase Tabs, Case Studies, Pricing Plans, Testimonials, FAQ, Blog/CTA, Header/Footer).
* Updated demo XML with dedicated Features, Pricing, About, Blog, and Contact pages.

= 1.3.1 =
* Updated footer attribution label to "Designed by KindSoftUA".
* Added Customizer toggle under Header & Footer to show or hide the footer attribution link.

= 1.3.0 =
* Renamed theme to Velorax for WordPress.org Theme Directory compliance.
* Added Gutenberg Block Patterns and visual Homepage Layout Mode switcher.
* Added real AJAX `wp_mail()` contact and newsletter handler and CF7/WPForms styles.
* Added three niche demo import presets (SaaS & AI, Digital Agency, FinTech & Security).
* Refactored Case Studies to use native WordPress categories (`category-case-studies.php`).

== Copyright ==

Velorax WordPress Theme, Copyright 2026 KindSoftUA (https://kindsoftua.com/).
Velorax is distributed under the terms of the GNU GPL v2 or later.

Bundled assets:
* Fonts: Plus Jakarta Sans, Inter, and JetBrains Mono loaded from Google Fonts (SIL Open Font License 1.1).
* Artwork (`assets/images/hero-dashboard.webp`, `assets/images/case-study-1.webp`, `assets/images/telemetry-network.webp`): Original theme assets created for Velorax, licensed under GPLv2 or later.
