<?php
/**
 * Read-only shortcode catalog admin page.
 *
 * @package ShortcodeForRankMath
 */

namespace SFRM;

defined( 'ABSPATH' ) || exit;

/**
 * Owns the Tools page and its page-scoped assets.
 */
final class Admin_Page {

	/**
	 * Hook suffix returned by WordPress for this page.
	 *
	 * @var string|false
	 */
	private static $hook_suffix = false;

	/**
	 * Register admin hooks.
	 *
	 * @return void
	 */
	public static function bootstrap() {
		add_action( 'admin_menu', [ __CLASS__, 'register_menu' ] );
		add_action( 'admin_menu', [ __CLASS__, 'order_menu' ], PHP_INT_MAX );
		add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue_assets' ] );
	}

	/**
	 * Add the read-only catalog under Tools.
	 *
	 * @return void
	 */
	public static function register_menu() {
		self::$hook_suffix = add_management_page(
			__( 'Shortcode Rank Math', 'shortcode-for-rank-math' ),
			__( 'Shortcode Rank Math', 'shortcode-for-rank-math' ),
			'manage_options',
			'shortcode-for-rank-math',
			[ __CLASS__, 'render' ]
		);
	}

	/**
	 * Place this page immediately before Scheduled Actions when both are present.
	 *
	 * @return void
	 */
	public static function order_menu() {
		global $submenu;

		if ( empty( $submenu['tools.php'] ) || ! is_array( $submenu['tools.php'] ) ) {
			return;
		}

		$items        = array_values( $submenu['tools.php'] );
		$own_index    = null;
		$target_index = null;
		foreach ( $items as $index => $item ) {
			if ( ! isset( $item[2] ) ) {
				continue;
			}
			if ( 'shortcode-for-rank-math' === $item[2] ) {
				$own_index = $index;
			} elseif ( 'action-scheduler' === $item[2] ) {
				$target_index = $index;
			}
		}

		if ( null === $own_index || null === $target_index || $own_index + 1 === $target_index ) {
			return;
		}

		$own_item = $items[ $own_index ];
		array_splice( $items, $own_index, 1 );
		if ( $own_index < $target_index ) {
			--$target_index;
		}
		array_splice( $items, $target_index, 0, [ $own_item ] );
		$submenu['tools.php'] = $items;
	}

	/**
	 * Load local assets only on this plugin page.
	 *
	 * @param string $hook_suffix Current admin page hook suffix.
	 * @return void
	 */
	public static function enqueue_assets( $hook_suffix ) {
		if ( false === self::$hook_suffix || self::$hook_suffix !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style(
			'sfrm-admin',
			SFRM_PLUGIN_URL . 'assets/admin.css',
			[],
			SFRM_VERSION
		);
		wp_enqueue_script(
			'sfrm-admin',
			SFRM_PLUGIN_URL . 'assets/admin.js',
			[],
			SFRM_VERSION,
			true
		);
	}

	/**
	 * Render the shortcode catalog.
	 *
	 * @return void
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( '你沒有權限檢視這個頁面。', 'shortcode-for-rank-math' ) );
		}

		$definitions   = Shortcode_Registry::definitions();
		$catalog       = Shortcode_Registry::catalog();
		$example_count = 0;
		foreach ( $definitions as $definition ) {
			$example_count += count( $definition['examples'] );
		}

		$rank_math_ready = class_exists( '\\RankMath\\Helper' );
		$elementor_ready = defined( 'ELEMENTOR_VERSION' ) || 0 < did_action( 'elementor/loaded' );
		?>
		<div class="wrap sfrm-admin-wrap">
			<div class="sfrm-hero">
				<div>
					<p class="sfrm-eyebrow"><?php echo esc_html__( 'SHORTCODE LIBRARY', 'shortcode-for-rank-math' ); ?></p>
					<h1><?php echo esc_html__( 'Shortcode Rank Math', 'shortcode-for-rank-math' ); ?></h1>
					<p class="sfrm-lead"><?php echo esc_html__( '集中查看並複製可在文章、頁面與 Elementor Loop Item 使用的 shortcode。', 'shortcode-for-rank-math' ); ?></p>
				</div>
				<span class="sfrm-version"><?php echo esc_html( 'v' . SFRM_VERSION ); ?></span>
			</div>

			<div class="sfrm-status-grid" aria-label="<?php echo esc_attr__( '整合狀態', 'shortcode-for-rank-math' ); ?>">
				<?php self::render_status( __( 'Rank Math API', 'shortcode-for-rank-math' ), $rank_math_ready, __( 'Metadata fallback 可用', 'shortcode-for-rank-math' ) ); ?>
				<?php self::render_status( __( 'Elementor', 'shortcode-for-rank-math' ), $elementor_ready, __( '標準 WordPress shortcode 仍可用', 'shortcode-for-rank-math' ) ); ?>
				<div class="sfrm-status-card">
					<span class="sfrm-status-label"><?php echo esc_html__( '可用項目', 'shortcode-for-rank-math' ); ?></span>
					<strong><?php echo esc_html( sprintf( __( '%1$d 個 tag · %2$d 組範例', 'shortcode-for-rank-math' ), count( $definitions ), $example_count ) ); ?></strong>
					<small><?php echo esc_html__( '清單直接來自 runtime registry', 'shortcode-for-rank-math' ); ?></small>
				</div>
			</div>

			<div class="sfrm-section-heading">
				<div>
					<h2><?php echo esc_html__( '可用 Shortcode', 'shortcode-for-rank-math' ); ?></h2>
					<p><?php echo esc_html__( '點擊即可複製完整語法。此頁不執行 shortcode，也不寫入任何設定。', 'shortcode-for-rank-math' ); ?></p>
				</div>
			</div>

			<div class="sfrm-card-grid">
				<?php foreach ( $catalog as $group_key => $group ) : ?>
					<section class="sfrm-shortcode-card" aria-labelledby="sfrm-<?php echo esc_attr( $group_key ); ?>">
						<div class="sfrm-card-header">
							<div>
								<div class="sfrm-card-tags">
									<?php foreach ( array_keys( $group['definitions'] ) as $tag ) : ?>
										<span class="sfrm-card-tag"><?php echo esc_html( $tag ); ?></span>
									<?php endforeach; ?>
								</div>
								<h3 id="sfrm-<?php echo esc_attr( $group_key ); ?>"><?php echo esc_html( $group['label'] ); ?></h3>
							</div>
							<span class="sfrm-read-only"><?php echo esc_html__( '唯讀', 'shortcode-for-rank-math' ); ?></span>
						</div>
						<p class="sfrm-description"><?php echo esc_html( $group['description'] ); ?></p>

						<div class="sfrm-examples">
							<?php foreach ( $group['definitions'] as $definition ) : ?>
								<div class="sfrm-definition">
									<?php if ( 1 < count( $group['definitions'] ) ) : ?>
										<div class="sfrm-definition-heading">
											<strong><?php echo esc_html( $definition['label'] ); ?></strong>
											<span><?php echo esc_html( $definition['description'] ); ?></span>
										</div>
									<?php endif; ?>
									<?php foreach ( $definition['examples'] as $example ) : ?>
										<div class="sfrm-copy-row">
											<span class="sfrm-example-label"><?php echo esc_html( $example['label'] ); ?></span>
											<div class="sfrm-copy-control">
												<code class="sfrm-shortcode-code" tabindex="0"><?php echo esc_html( $example['code'] ); ?></code>
												<button
													type="button"
													class="button button-primary sfrm-copy-button"
													data-sfrm-copy="<?php echo esc_attr( $example['code'] ); ?>"
													data-copy-label="<?php echo esc_attr__( '複製', 'shortcode-for-rank-math' ); ?>"
													data-copied-label="<?php echo esc_attr__( '已複製', 'shortcode-for-rank-math' ); ?>"
													data-failed-label="<?php echo esc_attr__( '請手動複製', 'shortcode-for-rank-math' ); ?>"
												>
													<?php echo esc_html__( '複製', 'shortcode-for-rank-math' ); ?>
												</button>
												<span class="screen-reader-text" data-sfrm-copy-status aria-live="polite"></span>
											</div>
										</div>
									<?php endforeach; ?>
								</div>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endforeach; ?>
			</div>

			<div class="sfrm-note">
				<strong><?php echo esc_html__( '使用限制', 'shortcode-for-rank-math' ); ?></strong>
				<p><?php echo esc_html__( 'Shortcode 需要目前文章、頁面、產品或自訂內容項目的 context。分類未指定、資料為空或無有效內容項目時，會安全輸出空字串。', 'shortcode-for-rank-math' ); ?></p>
			</div>
		</div>
		<?php
	}

	/**
	 * Render one dependency status card.
	 *
	 * @param string $label         Integration label.
	 * @param bool   $ready         Whether the integration is available.
	 * @param string $fallback_text Explanation used when unavailable.
	 * @return void
	 */
	private static function render_status( $label, $ready, $fallback_text ) {
		$status_text = $ready ? __( '已偵測', 'shortcode-for-rank-math' ) : __( '未偵測', 'shortcode-for-rank-math' );
		$detail      = $ready ? __( '整合已就緒', 'shortcode-for-rank-math' ) : $fallback_text;
		?>
		<div class="sfrm-status-card">
			<span class="sfrm-status-label"><?php echo esc_html( $label ); ?></span>
			<strong><span class="sfrm-dot <?php echo esc_attr( $ready ? 'is-ready' : 'is-muted' ); ?>" aria-hidden="true"></span><?php echo esc_html( $status_text ); ?></strong>
			<small><?php echo esc_html( $detail ); ?></small>
		</div>
		<?php
	}
}
