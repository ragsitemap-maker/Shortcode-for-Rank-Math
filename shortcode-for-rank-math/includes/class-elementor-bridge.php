<?php
/**
 * Elementor shortcode rendering bridge.
 *
 * @package ShortcodeForRankMath
 */

namespace SFRM;

defined( 'ABSPATH' ) || exit;

/**
 * Processes only Elementor widgets containing this plugin's shortcodes.
 */
final class Elementor_Bridge {

	/**
	 * Cached detection regular expression.
	 *
	 * @var string|null
	 */
	private static $pattern = null;

	/**
	 * Keep raw shortcode values out of Elementor's static element cache.
	 *
	 * @param bool  $is_dynamic Existing dynamic-content decision.
	 * @param array $data       Raw Elementor element data.
	 * @return bool
	 */
	public static function is_dynamic_content( $is_dynamic, $data ) {
		if ( $is_dynamic || ! is_array( $data ) || ! isset( $data['settings'] ) || ! is_array( $data['settings'] ) ) {
			return $is_dynamic;
		}

		return self::has_raw_shortcode( $data['settings'] );
	}

	/**
	 * Render known shortcodes in Elementor widget output.
	 *
	 * @param mixed $widget_content Rendered widget HTML.
	 * @param mixed $widget         Elementor widget instance.
	 * @return mixed
	 */
	public static function render_shortcodes( $widget_content, $widget = null ) {
		if ( ! is_string( $widget_content ) || '' === $widget_content ) {
			return $widget_content;
		}

		if ( false === strpos( $widget_content, '[rm_' ) ) {
			return $widget_content;
		}

		if ( ! is_object( $widget ) || ! is_callable( [ $widget, 'get_name' ] ) || ! is_callable( [ $widget, 'get_data' ] ) ) {
			return $widget_content;
		}

		// These widgets already run WordPress's shortcode engine themselves.
		if ( in_array( $widget->get_name(), [ 'shortcode', 'text-editor' ], true ) ) {
			return $widget_content;
		}

		$settings = $widget->get_data( 'settings' );
		if ( ! is_array( $settings ) || ! self::has_raw_shortcode( $settings ) || ! self::contains_shortcode( $widget_content ) ) {
			return $widget_content;
		}

		$tags = array_filter( Shortcode_Registry::tags(), 'shortcode_exists' );
		if ( ! $tags ) {
			return $widget_content;
		}

		// Use WordPress's HTML/escape handling, but only with our registered tags.
		$widget_content = do_shortcodes_in_html_tags( $widget_content, false, $tags );
		$widget_content = preg_replace_callback( '~' . get_shortcode_regex( $tags ) . '~s', 'do_shortcode_tag', $widget_content );

		return unescape_invalid_shortcodes( $widget_content );
	}

	/**
	 * Find raw values without treating native dynamic-tag settings as raw text.
	 *
	 * @param mixed $value Raw setting or nested settings.
	 * @return bool
	 */
	private static function has_raw_shortcode( $value ) {
		if ( is_string( $value ) ) {
			return self::contains_shortcode( $value );
		}

		if ( ! is_array( $value ) || ( isset( $value['$$type'] ) && 'dynamic' === $value['$$type'] ) ) {
			return false;
		}

		$dynamic = isset( $value['__dynamic__'] ) && is_array( $value['__dynamic__'] ) ? $value['__dynamic__'] : [];
		foreach ( $value as $key => $setting ) {
			if ( '__dynamic__' !== $key && ! isset( $dynamic[ $key ] ) && self::has_raw_shortcode( $setting ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Match only the registry's shortcode names, with a cheap prefix guard.
	 *
	 * @param string $value Candidate text.
	 * @return bool
	 */
	private static function contains_shortcode( $value ) {
		if ( false === strpos( $value, '[rm_' ) ) {
			return false;
		}

		if ( null === self::$pattern ) {
			self::$pattern = '~' . get_shortcode_regex( Shortcode_Registry::tags() ) . '~s';
		}

		return 1 === preg_match( self::$pattern, $value );
	}
}

