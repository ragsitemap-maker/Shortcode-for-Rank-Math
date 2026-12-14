=== Shortcode for Rank Math ===
Tags: rank-math, shortcode, elementor, seo
Requires at least: 6.7
Requires PHP: 7.4
Stable tag: 1.1.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Outputs Rank Math SEO data and the primary category through shortcodes, including Elementor Loop Grid support and a copy-ready admin reference.

== Description ==

This plugin provides four read-only shortcode tags:

* `[rm_seo_title]` outputs the resolved Rank Math SEO title. Rank Math variables such as `%title%`, `%sep%`, and `%sitename%` are resolved first.
* `[rm_focus_keyword]` outputs the complete comma-separated focus-keyword value.
* `[rm_focus_keyword_primary]` outputs the first focus keyword only.
* `[rm_primary_category]` outputs the Rank Math primary category name.

The primary-category shortcode supports four output formats:

* `[rm_primary_category output="name"]` outputs the category name.
* `[rm_primary_category output="slug"]` outputs the category slug.
* `[rm_primary_category output="url"]` outputs the category archive URL.
* `[rm_primary_category output="link"]` outputs a safe clickable category link.

The plugin processes its own shortcodes in Elementor widget HTML when the widget has raw shortcode settings, including Heading widgets in post-based Loop Items. It leaves native Shortcode widgets, Text Editor widgets, and dynamic-tag-only output to Elementor. Widgets without these shortcodes take a fast no-op path.

A read-only reference page is available at Tools > Shortcode Rank Math. It lists every available shortcode and provides copy buttons. The page does not save options or execute shortcode previews.

The menu appears immediately before Scheduled Actions when that entry is present. Otherwise, it keeps its normal position under Tools.

Rank Math SEO is the intended data provider. If its PHP API is unavailable, the plugin reads existing Rank Math metadata directly where a safe fallback exists. An empty SEO title falls back to the normal post title.

== Installation ==

1. Upload the `shortcode-for-rank-math` directory to `/wp-content/plugins/`.
2. Deactivate old Code Snippets or theme snippets that register the same shortcode names.
3. Activate "Shortcode for Rank Math".
4. Open Tools > Shortcode Rank Math to copy the shortcode you need.
5. Purge Elementor and page-cache output once after upgrading.

== Frequently Asked Questions ==

= Can I use the shortcodes in an Elementor Loop Grid? =

Yes, for post-based loops. Add a shortcode to the Loop Item Template. Each rendered item uses its current post context. Taxonomy/term loops are not supported as term context providers.

= Which Elementor cache setting should I use? =

Use Default or Inactive for widgets containing these shortcodes. The plugin marks raw shortcode settings as dynamic under Default. Explicitly forcing Active can cache the first rendered value; Elementor handles that choice before the dynamic-content filter. Purge existing Elementor and page-cache output once after upgrading.

= Are raw shortcodes previewed everywhere in Editor V4? =

The bridge applies to PHP widget HTML rendering, including Atomic Heading and Paragraph. Client-side V4 previews and Markdown rendering can bypass this filter and display raw shortcode text. Where available, use Elementor's native Shortcode dynamic tag for those fields and verify the published page. Third-party widgets that execute shortcodes themselves require separate compatibility checks.

= What happens if a post has multiple categories but no valid Rank Math primary category? =

The primary-category shortcode returns an empty string rather than selecting an arbitrary category. If exactly one category is assigned, that category is used.

= Does the plugin change Rank Math data? =

No. It only reads the current content item and returns escaped output.

== Changelog ==

= 1.1.5 =

* Mark raw shortcode settings as dynamic for Elementor's default element cache.
* Avoid reprocessing native Shortcode/Text Editor widgets, dynamic-tag-only output, and parent widgets without raw shortcode settings.
* Restrict bridge execution to this plugin's registered shortcode tags while preserving WordPress HTML and escaping rules.
* Clarify cache, post-context, Editor V4 preview, and Markdown boundaries.

= 1.1.4 =

* Place Shortcode Rank Math immediately before Scheduled Actions under Tools.
* Preserve the normal menu position when Scheduled Actions is absent.

= 1.1.3 =

* Move the shortcode catalog from Settings to Tools.
* Rename its menu label and page title to "Shortcode Rank Math".

= 1.1.2 =

* Remove the Elementor Loop Grid quick-start notice from the admin catalog.
* Remove the notice-only CSS while preserving Elementor shortcode support.

= 1.1.1 =

* Group the complete and primary focus-keyword shortcodes in one admin catalog card.
* Keep the admin catalog grouping registry-driven while preserving all four tags and seven copy examples.

= 1.1.0 =

* Add the `[rm_primary_category]` shortcode with name, slug, URL, and link output modes.
* Add a read-only Settings page with a registry-driven shortcode catalog and copy buttons.
* Add request-local per-post caching for resolved values.
* Replace repeated Elementor shortcode scans with a prefix guard and one registry-driven match.
* Split runtime, registry, renderer, Elementor, and admin responsibilities into focused modules.

= 1.0.0 =

* Add resolved SEO-title, all-keywords, and primary-keyword shortcodes.
* Add targeted Elementor widget rendering support.
* Add safe fallback behavior when the Rank Math helper API is unavailable.
