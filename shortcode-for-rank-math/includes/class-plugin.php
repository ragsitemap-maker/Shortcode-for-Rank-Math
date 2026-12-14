<?php
/**
 * Plugin bootstrap owner.
 *
 * @package ShortcodeForRankMath
 */

namespace SFRM;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the plugin's WordPress integration points.
 */
final class Plugin {

	/**
	 * Register WordPress hooks.
	 *
	 * @return void
	 */
	public static function bootstrap() {
		add_action( 'init', [ Shortcode_Registry::class, 'register' ], 20 );
		add_filter( 'elementor/widget/render_content', [ Elementor_Bridge::class, 'render_shortcodes' ], 10, 2 );
		add_filter( 'elementor/element/is_dynamic_content', [ Elementor_Bridge::class, 'is_dynamic_content' ], 10, 2 );

		if ( is_admin() && class_exists( Admin_Page::class ) ) {
			Admin_Page::bootstrap();
		}
	}
}

