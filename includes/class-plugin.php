<?php
/**
 * メインプラグインクラス
 *
 * @package RM\BizCalendar
 */

namespace RM\BizCalendar;

/**
 * プラグインのメインクラス
 */
class Plugin {

	/**
	 * オプション名（データベース保存キー、変更NG！）
	 */
	const OPTIONS = 'bizcalendar_options';

	/**
	 * 祝日オプション名（データベース保存キー、変更NG！）
	 */
	const NATIONAL_HOLIDAY = 'biz_national_holiday';

	/**
	 * 初期化
	 *
	 * @return void
	 */
	public function init() {
		// 管理画面の初期化.
		if ( is_admin() ) {
			$admin = new Admin();
			$admin->init();

			$ajax_handler = new Ajax_Handler();
			$ajax_handler->init();

			// 旧プラグイン検出.
			$this->check_old_plugin();
		}

		// フロントエンドのスクリプト/スタイル.
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
	}

	/**
	 * 有効化時の処理
	 *
	 * @return void
	 */
	public static function activate() {
		$option = get_option( self::OPTIONS );

		if ( ! is_array( $option ) ) {
			$default_options = array(
				'holiday_title'  => '定休日',
				'eventday_title' => 'イベント開催日',
				'sun'            => 'on',
				'mon'            => '',
				'tue'            => '',
				'wed'            => '',
				'thu'            => '',
				'fri'            => '',
				'sat'            => 'on',
				'holiday'        => 'on',
				'temp_holidays'  => '',
				'temp_weekdays'  => '',
				'eventdays'      => '',
				'eventday_url'   => '',
				'month_limit'    => '制限なし',
				'nextmonthlimit' => '12',
				'prevmonthlimit' => '12',
			);
			update_option( self::OPTIONS, $default_options );
		}

		$national_holiday = get_option( self::NATIONAL_HOLIDAY );

		if ( ! is_array( $national_holiday ) ) {
			$default_holiday = array(
				'national_holiday' => '',
				'file_name'        => '',
				'update'           => '',
			);
			update_option( self::NATIONAL_HOLIDAY, $default_holiday );
		}
	}

	/**
	 * オプション取得
	 *
	 * @return array|false オプション配列
	 */
	public static function get_option() {
		return get_option( self::OPTIONS );
	}

	/**
	 * 祝日オプション取得
	 *
	 * @return array|false 祝日オプション配列
	 */
	public static function get_national_holiday() {
		return get_option( self::NATIONAL_HOLIDAY );
	}

	/**
	 * オプション更新
	 *
	 * @param array $options オプション配列.
	 * @return bool 更新成功時true
	 */
	public static function update_option( $options ) {
		return update_option( self::OPTIONS, $options );
	}

	/**
	 * 祝日オプション更新
	 *
	 * @param array $options 祝日オプション配列.
	 * @return bool 更新成功時true
	 */
	public static function update_national_holiday( $options ) {
		return update_option( self::NATIONAL_HOLIDAY, $options );
	}

	/**
	 * フロントエンドスクリプト/スタイル読み込み
	 *
	 * @return void
	 */
	public function enqueue_scripts() {
		if ( is_admin() ) {
			return;
		}

		wp_enqueue_style(
			'rm-biz-calendar-style',
			RM_BIZ_CALENDAR_URL . 'assets/css/calendar.css',
			array(),
			RM_BIZ_CALENDAR_VERSION
		);

		wp_enqueue_script(
			'rm-biz-calendar-script',
			RM_BIZ_CALENDAR_URL . 'assets/js/calendar.js',
			array( 'jquery' ),
			RM_BIZ_CALENDAR_VERSION,
			true
		);

		// JSにオプションを渡す.
		$option              = self::get_option();
		$option['plugindir'] = RM_BIZ_CALENDAR_URL;

		$national_holiday           = self::get_national_holiday();
		$option['national_holiday'] = isset( $national_holiday['national_holiday'] ) ? $national_holiday['national_holiday'] : '';

		wp_localize_script( 'rm-biz-calendar-script', 'bizcalOptions', $option );
	}

	/**
	 * 旧プラグインが有効な場合に警告を表示
	 *
	 * @return void
	 */
	private function check_old_plugin() {
		if ( ! function_exists( 'is_plugin_active' ) ) {
			include_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		if ( is_plugin_active( 'biz-calendar/biz-calendar.php' ) ) {
			add_action( 'admin_notices', array( $this, 'old_plugin_warning' ) );
		}
	}

	/**
	 * 旧プラグイン警告メッセージ
	 *
	 * @return void
	 */
	public function old_plugin_warning() {
		?>
		<div class="notice notice-warning is-dismissible">
			<p>
				<strong>RM Biz Calendar:</strong>
				<?php esc_html_e( '旧「Biz Calendar」プラグインが有効です。競合を防ぐため、無効化してください。', 'rm-biz-calendar' ); ?>
			</p>
		</div>
		<?php
	}
}
