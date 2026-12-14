<?php
/**
 * Shortcode data resolution and output rendering.
 *
 * @package ShortcodeForRankMath
 */

namespace SFRM;

defined( 'ABSPATH' ) || exit;

/**
 * Resolves each value on demand and escapes it for its final output context.
 */
final class Shortcode_Renderer {

	/**
	 * Request-local values, isolated by post ID.
	 *
	 * @var array<int,array<string,mixed>>
	 */
	private static $cache = [];

	/**
	 * Return the current post's fully resolved Rank Math SEO title.
	 *
	 * @return string
	 */
	public static function seo_title() {
		$post = self::current_post();
		if ( null === $post ) {
			return '';
		}

		if ( ! self::has_cached( $post->ID, 'seo_title' ) ) {
			$title = '';

			if ( is_callable( [ '\\RankMath\\Helper', 'replace_seo_fields' ] ) ) {
				$title = \RankMath\Helper::replace_seo_fields( '%seo_title%', $post );
			}

			if ( ! is_scalar( $title ) || '' === trim( (string) $title ) ) {
				$title = get_post_meta( $post->ID, 'rank_math_title', true );

				if ( is_scalar( $title ) && '' !== trim( (string) $title ) && is_callable( [ '\\RankMath\\Helper', 'replace_vars' ] ) ) {
					$title = \RankMath\Helper::replace_vars( (string) $title, $post );
				}
			}

			if ( ! is_scalar( $title ) || '' === trim( (string) $title ) ) {
				$title = get_the_title( $post );
			}

			self::set_cached( $post->ID, 'seo_title', $title );
		}

		return self::escape_text( self::get_cached( $post->ID, 'seo_title' ) );
	}

	/**
	 * Return all focus keywords as one comma-separated value.
	 *
	 * @return string
	 */
	public static function focus_keywords() {
		$post = self::current_post();
		if ( null === $post ) {
			return '';
		}

		return self::escape_text( self::raw_focus_keywords( $post ) );
	}

	/**
	 * Return only the first focus keyword.
	 *
	 * @return string
	 */
	public static function primary_focus_keyword() {
		$post = self::current_post();
		if ( null === $post ) {
			return '';
		}

		$keywords = self::raw_focus_keywords( $post );
		if ( ! is_scalar( $keywords ) || '' === trim( (string) $keywords ) ) {
			return '';
		}

		$parts = explode( ',', (string) $keywords, 2 );

		return self::escape_text( trim( $parts[0] ) );
	}

	/**
	 * Return the current post's Rank Math primary category.
	 *
	 * @param mixed $attributes Shortcode attributes.
	 * @return string
	 */
	public static function primary_category( $attributes = [] ) {
		$attributes = shortcode_atts(
			[ 'output' => 'name' ],
			is_array( $attributes ) ? $attributes : [],
			'rm_primary_category'
		);

		$output = is_scalar( $attributes['output'] ) ? strtolower( trim( (string) $attributes['output'] ) ) : 'name';
		if ( ! in_array( $output, [ 'name', 'slug', 'url', 'link' ], true ) ) {
			$output = 'name';
		}

		$post = self::current_post();
		if ( null === $post ) {
			return '';
		}

		$term = self::primary_term( $post );
		if ( ! is_object( $term ) || ! isset( $term->name, $term->slug, $term->term_id ) ) {
			return '';
		}

		if ( 'name' === $output ) {
			return self::escape_text( $term->name );
		}

		if ( 'slug' === $output ) {
			return self::escape_text( $term->slug );
		}

		$url = get_term_link( $term );
		if ( is_wp_error( $url ) || ! is_scalar( $url ) || '' === trim( (string) $url ) ) {
			return '';
		}

		$url_escaped = esc_url( (string) $url );
		if ( '' === $url_escaped ) {
			return '';
		}

		if ( 'url' === $output ) {
			return $url_escaped;
		}

		return '<a class="sfrm-primary-category" href="' . $url_escaped . '">' . self::escape_text( $term->name ) . '</a>';
	}

	/**
	 * Resolve the current post without assuming a frontend global exists.
	 *
	 * @return object|null
	 */
	private static function current_post() {
		$post = get_post();

		if ( ! is_object( $post ) || ! isset( $post->ID ) || 1 > (int) $post->ID ) {
			return null;
		}

		return $post;
	}

	/**
	 * Read focus keywords with a Rank Math helper and metadata fallback.
	 *
	 * @param object $post Current post.
	 * @return mixed
	 */
	private static function raw_focus_keywords( $post ) {
		if ( self::has_cached( $post->ID, 'focus_keywords' ) ) {
			return self::get_cached( $post->ID, 'focus_keywords' );
		}

		if ( is_callable( [ '\\RankMath\\Helper', 'get_post_meta' ] ) ) {
			$keywords = \RankMath\Helper::get_post_meta( 'focus_keyword', $post->ID, '' );
		} else {
			$keywords = get_post_meta( $post->ID, 'rank_math_focus_keyword', true );
		}

		self::set_cached( $post->ID, 'focus_keywords', $keywords );

		return $keywords;
	}

	/**
	 * Resolve the Rank Math primary term once per post and request.
	 *
	 * @param object $post Current post.
	 * @return object|null
	 */
	private static function primary_term( $post ) {
		if ( self::has_cached( $post->ID, 'primary_term' ) ) {
			return self::get_cached( $post->ID, 'primary_term' );
		}

		$term     = null;
		$taxonomy = self::primary_taxonomy( $post );

		if ( '' !== $taxonomy ) {
			$terms = get_the_terms( $post, $taxonomy );

			if ( ! is_wp_error( $terms ) && is_array( $terms ) && ! empty( $terms ) ) {
				$terms      = array_values(
					array_filter(
						$terms,
						static function ( $candidate ) use ( $taxonomy ) {
							return is_object( $candidate )
								&& isset( $candidate->term_id, $candidate->taxonomy )
								&& 0 < (int) $candidate->term_id
								&& $taxonomy === $candidate->taxonomy;
						}
					)
				);
				$primary_id = self::primary_term_id( $post->ID, $taxonomy );

				if ( 0 < $primary_id ) {
					foreach ( $terms as $candidate ) {
						if ( $primary_id === (int) $candidate->term_id ) {
							$term = $candidate;
							break;
						}
					}
				}

				if ( null === $term && 1 === count( $terms ) ) {
					$term = $terms[0];
				}
			}
		}

		self::set_cached( $post->ID, 'primary_term', $term );

		return $term;
	}

	/**
	 * Resolve the configured primary taxonomy for a post.
	 *
	 * @param object $post Current post.
	 * @return string
	 */
	private static function primary_taxonomy( $post ) {
		$post_type = get_post_type( $post );
		if ( ! is_scalar( $post_type ) || '' === (string) $post_type ) {
			return '';
		}

		$post_type = (string) $post_type;

		if ( is_callable( [ '\\RankMath\\Helper', 'get_settings' ] ) ) {
			$taxonomy = \RankMath\Helper::get_settings( 'titles.pt_' . $post_type . '_primary_taxonomy', false );
			if ( ! is_scalar( $taxonomy ) || '' === trim( (string) $taxonomy ) || 'off' === $taxonomy ) {
				return '';
			}
			$taxonomy = (string) $taxonomy;
		} elseif ( is_object_in_taxonomy( $post_type, 'category' ) ) {
			$taxonomy = 'category';
		} else {
			return '';
		}

		if ( ! taxonomy_exists( $taxonomy ) || ! is_object_in_taxonomy( $post_type, $taxonomy ) ) {
			return '';
		}

		return $taxonomy;
	}

	/**
	 * Read and normalize the primary term ID.
	 *
	 * @param int    $post_id  Post ID.
	 * @param string $taxonomy Taxonomy name.
	 * @return int
	 */
	private static function primary_term_id( $post_id, $taxonomy ) {
		if ( is_callable( [ '\\RankMath\\Helper', 'get_post_meta' ] ) ) {
			$primary_id = \RankMath\Helper::get_post_meta( 'primary_' . $taxonomy, $post_id, '' );
		} else {
			$primary_id = get_post_meta( $post_id, 'rank_math_primary_' . $taxonomy, true );
		}

		return is_scalar( $primary_id ) ? absint( $primary_id ) : 0;
	}

	/**
	 * Test whether a request-local value has been resolved, including null.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $key     Value key.
	 * @return bool
	 */
	private static function has_cached( $post_id, $key ) {
		return isset( self::$cache[ $post_id ] ) && array_key_exists( $key, self::$cache[ $post_id ] );
	}

	/**
	 * Store a request-local value.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $key     Value key.
	 * @param mixed  $value   Value.
	 * @return void
	 */
	private static function set_cached( $post_id, $key, $value ) {
		if ( ! isset( self::$cache[ $post_id ] ) ) {
			self::$cache[ $post_id ] = [];
		}

		self::$cache[ $post_id ][ $key ] = $value;
	}

	/**
	 * Return a request-local value.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $key     Value key.
	 * @return mixed
	 */
	private static function get_cached( $post_id, $key ) {
		return self::$cache[ $post_id ][ $key ];
	}

	/**
	 * Convert a scalar value to safe HTML text.
	 *
	 * @param mixed $value Value to render.
	 * @return string
	 */
	private static function escape_text( $value ) {
		if ( ! is_scalar( $value ) ) {
			return '';
		}

		return esc_html( wp_strip_all_tags( (string) $value, true ) );
	}
}

