<?php
/**
 * Canonical shortcode registry.
 *
 * @package ShortcodeForRankMath
 */

namespace SFRM;

defined( 'ABSPATH' ) || exit;

/**
 * Owns every shortcode tag and its admin-facing catalog metadata.
 */
final class Shortcode_Registry {

	/**
	 * Cached admin catalog groups for this request.
	 *
	 * @var array<string,array<string,mixed>>|null
	 */
	private static $catalog = null;

	/**
	 * Cached immutable definitions for this request.
	 *
	 * @var array<string,array<string,mixed>>|null
	 */
	private static $definitions = null;

	/**
	 * Register each shortcode with one callback.
	 *
	 * @return void
	 */
	public static function register() {
		foreach ( self::definitions() as $tag => $definition ) {
			add_shortcode( $tag, $definition['callback'] );
		}
	}

	/**
	 * Return all plugin-owned shortcode tags.
	 *
	 * @return string[]
	 */
	public static function tags() {
		return array_keys( self::definitions() );
	}

	/**
	 * Return the canonical runtime and catalog definitions.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	public static function definitions() {
		if ( null !== self::$definitions ) {
			return self::$definitions;
		}

		self::$definitions = [
			'rm_seo_title'             => [
				'group'       => 'seo_title',
				'callback'    => [ Shortcode_Renderer::class, 'seo_title' ],
				'label'       => __( 'SEO 標題', 'shortcode-for-rank-math' ),
				'description' => __( '輸出目前內容完整解析後的 Rank Math SEO 標題。', 'shortcode-for-rank-math' ),
				'examples'    => [
					[
						'label' => __( 'SEO 標題', 'shortcode-for-rank-math' ),
						'code'  => '[rm_seo_title]',
					],
				],
			],
			'rm_focus_keyword'         => [
				'group'       => 'focus_keywords',
				'callback'    => [ Shortcode_Renderer::class, 'focus_keywords' ],
				'label'       => __( '全部焦點關鍵字', 'shortcode-for-rank-math' ),
				'description' => __( '輸出目前內容完整的逗號分隔焦點關鍵字。', 'shortcode-for-rank-math' ),
				'examples'    => [
					[
						'label' => __( '全部焦點關鍵字', 'shortcode-for-rank-math' ),
						'code'  => '[rm_focus_keyword]',
					],
				],
			],
			'rm_focus_keyword_primary' => [
				'group'       => 'focus_keywords',
				'callback'    => [ Shortcode_Renderer::class, 'primary_focus_keyword' ],
				'label'       => __( '主要焦點關鍵字', 'shortcode-for-rank-math' ),
				'description' => __( '只輸出目前內容的第一個焦點關鍵字。', 'shortcode-for-rank-math' ),
				'examples'    => [
					[
						'label' => __( '主要焦點關鍵字', 'shortcode-for-rank-math' ),
						'code'  => '[rm_focus_keyword_primary]',
					],
				],
			],
			'rm_primary_category'      => [
				'group'       => 'primary_category',
				'callback'    => [ Shortcode_Renderer::class, 'primary_category' ],
				'label'       => __( '主要分類', 'shortcode-for-rank-math' ),
				'description' => __( '輸出目前內容在 Rank Math 指定的主要分類。', 'shortcode-for-rank-math' ),
				'examples'    => [
					[
						'label' => __( '分類名稱', 'shortcode-for-rank-math' ),
						'code'  => '[rm_primary_category output="name"]',
					],
					[
						'label' => __( '分類 Slug', 'shortcode-for-rank-math' ),
						'code'  => '[rm_primary_category output="slug"]',
					],
					[
						'label' => __( '分類網址', 'shortcode-for-rank-math' ),
						'code'  => '[rm_primary_category output="url"]',
					],
					[
						'label' => __( '可點擊分類連結', 'shortcode-for-rank-math' ),
						'code'  => '[rm_primary_category output="link"]',
					],
				],
			],
		];

		return self::$definitions;
	}

	/**
	 * Return the admin catalog grouped by product capability.
	 *
	 * Group metadata never repeats tag membership. Membership comes only from
	 * each canonical shortcode definition above.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	public static function catalog() {
		if ( null !== self::$catalog ) {
			return self::$catalog;
		}

		$catalog = [
			'seo_title'        => [
				'label'       => __( 'SEO 標題', 'shortcode-for-rank-math' ),
				'description' => __( '輸出目前內容完整解析後的 Rank Math SEO 標題。', 'shortcode-for-rank-math' ),
				'definitions' => [],
			],
			'focus_keywords'   => [
				'label'       => __( '焦點關鍵字', 'shortcode-for-rank-math' ),
				'description' => __( '輸出全部焦點關鍵字，或只輸出第一個主要焦點關鍵字。', 'shortcode-for-rank-math' ),
				'definitions' => [],
			],
			'primary_category' => [
				'label'       => __( '主要分類', 'shortcode-for-rank-math' ),
				'description' => __( '輸出目前內容在 Rank Math 指定的主要分類。', 'shortcode-for-rank-math' ),
				'definitions' => [],
			],
		];

		foreach ( self::definitions() as $tag => $definition ) {
			$group = isset( $definition['group'] ) && is_string( $definition['group'] )
				? $definition['group']
				: $tag;

			if ( ! isset( $catalog[ $group ] ) ) {
				$catalog[ $group ] = [
					'label'       => $definition['label'],
					'description' => $definition['description'],
					'definitions' => [],
				];
			}

			$catalog[ $group ]['definitions'][ $tag ] = $definition;
		}

		self::$catalog = array_filter(
			$catalog,
			static function ( $group ) {
				return ! empty( $group['definitions'] );
			}
		);

		return self::$catalog;
	}
}
