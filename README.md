# Shortcode for Rank Math

**English** | [繁體中文](README.zh-TW.md)

**[Download the WordPress plugin · 1.1.5 ZIP](https://github.com/ragsitemap-maker/Shortcode-for-Rank-Math/releases/download/v1.1.5/shortcode-for-rank-math-1.1.5.zip)**  ·  [Release notes](https://github.com/ragsitemap-maker/Shortcode-for-Rank-Math/releases/tag/v1.1.5)

WordPress 6.7+  ·  PHP 7.4+

Display Rank Math SEO data in WordPress pages and post-based Elementor Loop Items. Copy the shortcodes from **Tools → Shortcode Rank Math**.

## Install or update

1. Back up your site files and database before updating. Download `shortcode-for-rank-math-1.1.5.zip` above.
2. Open **Plugins → Add New Plugin → Upload Plugin** in WordPress. Upload the ZIP and activate the plugin.
3. Keep the `shortcode-for-rank-math/` directory on upgrades. GitHub’s automatic source archives are for developers.

## Getting started

Deactivate old snippets that register the same tags, then add one of these shortcodes to a page or Loop Item.

| Shortcode | Output |
| --- | --- |
| `[rm_seo_title]` | Resolved SEO title |
| `[rm_focus_keyword]` | All focus keywords |
| `[rm_focus_keyword_primary]` | First focus keyword |
| `[rm_primary_category]` | Primary category name |

For a category link, use `[rm_primary_category output="link"]`. Clear the Elementor and page caches once after upgrading.



License · [GPL-2.0-or-later](https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
