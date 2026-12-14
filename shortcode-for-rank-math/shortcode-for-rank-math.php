<?php
/**
 * Plugin Name: Shortcode for Rank Math
 * Description: Outputs Rank Math SEO data through shortcodes, including Elementor Loop Grid support and a copy-ready admin reference.
 * Version: 1.1.5
 * Requires at least: 6.7
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: shortcode-for-rank-math
 *
 * @package ShortcodeForRankMath
 */

namespace SFRM;

defined( 'ABSPATH' ) || exit;

define( 'SFRM_VERSION', '1.1.5' );
define( 'SFRM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SFRM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once SFRM_PLUGIN_DIR . 'includes/class-shortcode-renderer.php';
require_once SFRM_PLUGIN_DIR . 'includes/class-shortcode-registry.php';
require_once SFRM_PLUGIN_DIR . 'includes/class-elementor-bridge.php';
require_once SFRM_PLUGIN_DIR . 'includes/class-plugin.php';

if ( is_admin() ) {
	require_once SFRM_PLUGIN_DIR . 'includes/class-admin-page.php';
}

Plugin::bootstrap();
