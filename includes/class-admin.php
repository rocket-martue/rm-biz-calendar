<?php
/**
 * 管理画面クラス
 *
 * @package RM\BizCalendar
 */

namespace RM\BizCalendar;

/**
 * 管理画面UIを担当するクラス
 */
class Admin {

	/**
	 * オプション名
	 *
	 * @var string
	 */
	private $option_name;

	/**
	 * コンストラクタ
	 */
	public function __construct() {
		$this->option_name = Plugin::OPTIONS;
	}

	/**
	 * 初期化
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
	}

	/**
	 * 設定を登録
	 *
	 * @return void
	 */
	public function register_settings() {
		register_setting( $this->option_name, $this->option_name, array( $this, 'validate' ) );

		// 定休日セクション.
		add_settings_section(
			'fixed_holiday',
			__( '定休日', 'rm-biz-calendar' ),
			array( $this, 'section_fixed_holiday' ),
			'rm-biz-calendar'
		);

		add_settings_field( 'holiday_title', __( '定休日の説明', 'rm-biz-calendar' ), array( $this, 'field_holiday_title' ), 'rm-biz-calendar', 'fixed_holiday' );
		add_settings_field( 'chk_sun', __( '日曜日', 'rm-biz-calendar' ), array( $this, 'field_chk_sun' ), 'rm-biz-calendar', 'fixed_holiday' );
		add_settings_field( 'chk_mon', __( '月曜日', 'rm-biz-calendar' ), array( $this, 'field_chk_mon' ), 'rm-biz-calendar', 'fixed_holiday' );
		add_settings_field( 'chk_tue', __( '火曜日', 'rm-biz-calendar' ), array( $this, 'field_chk_tue' ), 'rm-biz-calendar', 'fixed_holiday' );
		add_settings_field( 'chk_wed', __( '水曜日', 'rm-biz-calendar' ), array( $this, 'field_chk_wed' ), 'rm-biz-calendar', 'fixed_holiday' );
		add_settings_field( 'chk_thu', __( '木曜日', 'rm-biz-calendar' ), array( $this, 'field_chk_thu' ), 'rm-biz-calendar', 'fixed_holiday' );
		add_settings_field( 'chk_fri', __( '金曜日', 'rm-biz-calendar' ), array( $this, 'field_chk_fri' ), 'rm-biz-calendar', 'fixed_holiday' );
		add_settings_field( 'chk_sat', __( '土曜日', 'rm-biz-calendar' ), array( $this, 'field_chk_sat' ), 'rm-biz-calendar', 'fixed_holiday' );
		add_settings_field( 'chk_holiday', __( '祝日を定休日にする', 'rm-biz-calendar' ), array( $this, 'field_chk_holiday' ), 'rm-biz-calendar', 'fixed_holiday' );

		// 臨時休業日セクション.
		add_settings_section(
			'temp_holiday',
			__( '臨時休営業日', 'rm-biz-calendar' ),
			array( $this, 'section_temp_holiday' ),
			'rm-biz-calendar'
		);

		add_settings_field( 'temp_holidays', __( '臨時休業日', 'rm-biz-calendar' ), array( $this, 'field_temp_holidays' ), 'rm-biz-calendar', 'temp_holiday' );
		add_settings_field( 'temp_weekdays', __( '臨時営業日', 'rm-biz-calendar' ), array( $this, 'field_temp_weekdays' ), 'rm-biz-calendar', 'temp_holiday' );

		// イベントセクション.
		add_settings_section(
			'eventday',
			__( 'イベント', 'rm-biz-calendar' ),
			array( $this, 'section_eventday' ),
			'rm-biz-calendar'
		);

		add_settings_field( 'eventday_title', __( 'イベントの説明', 'rm-biz-calendar' ), array( $this, 'field_eventday_title' ), 'rm-biz-calendar', 'eventday' );
		add_settings_field( 'eventday_url', __( 'イベントのURL', 'rm-biz-calendar' ), array( $this, 'field_eventday_url' ), 'rm-biz-calendar', 'eventday' );
		add_settings_field( 'eventdays', __( 'イベント日', 'rm-biz-calendar' ), array( $this, 'field_eventdays' ), 'rm-biz-calendar', 'eventday' );

		// 月送り制限セクション.
		add_settings_section(
			'monthlimit',
			__( '月送り制限', 'rm-biz-calendar' ),
			array( $this, 'section_monthlimit' ),
			'rm-biz-calendar'
		);

		add_settings_field( 'month_limit', __( '月送り制限設定', 'rm-biz-calendar' ), array( $this, 'field_month_limit' ), 'rm-biz-calendar', 'monthlimit' );
		add_settings_field( 'nextmonthlimit', __( '次の月', 'rm-biz-calendar' ), array( $this, 'field_nextmonthlimit' ), 'rm-biz-calendar', 'monthlimit' );
		add_settings_field( 'prevmonthlimit', __( '前の月', 'rm-biz-calendar' ), array( $this, 'field_prevmonthlimit' ), 'rm-biz-calendar', 'monthlimit' );
	}

	/**
	 * バリデーション
	 *
	 * @param array $input 入力値.
	 * @return array サニタイズ済みの値
	 */
	public function validate( $input ) {
		$input['holiday_title']  = sanitize_text_field( $input['holiday_title'] ?? '' );
		$input['eventday_title'] = sanitize_text_field( $input['eventday_title'] ?? '' );
		$input['eventday_url']   = esc_url_raw( $input['eventday_url'] ?? '' );
		$input['temp_holidays']  = sanitize_textarea_field( $input['temp_holidays'] ?? '' );
		$input['temp_weekdays']  = sanitize_textarea_field( $input['temp_weekdays'] ?? '' );
		$input['eventdays']      = sanitize_textarea_field( $input['eventdays'] ?? '' );

		return $input;
	}

	/**
	 * 管理画面メニュー追加
	 *
	 * @return void
	 */
	public function add_menu_page() {
		add_options_page(
			__( 'RM Biz Calendar設定', 'rm-biz-calendar' ),
			__( 'RM Biz Calendar', 'rm-biz-calendar' ),
			'manage_options',
			'rm-biz-calendar',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * 管理画面スクリプト読み込み
	 *
	 * @param string $hook フックサフィックス.
	 * @return void
	 */
	public function enqueue_admin_scripts( $hook ) {
		if ( 'settings_page_rm-biz-calendar' !== $hook ) {
			return;
		}

		wp_enqueue_script(
			'rm-biz-calendar-admin',
			RM_BIZ_CALENDAR_URL . 'assets/js/admin-upload.js',
			array( 'jquery' ),
			RM_BIZ_CALENDAR_VERSION,
			true
		);

		wp_localize_script(
			'rm-biz-calendar-admin',
			'rmBizCalendarAjax',
			array(
				'ajaxurl'  => admin_url( 'admin-ajax.php' ),
				'action'   => Ajax_Handler::ACTION,
				'security' => wp_create_nonce( Ajax_Handler::NONCE ),
			)
		);
	}

	/**
	 * 設定ページ表示
	 *
	 * @return void
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		include RM_BIZ_CALENDAR_DIR . 'admin/views/settings-page.php';
	}

	/**
	 * 定休日セクション説明
	 *
	 * @return void
	 */
	public function section_fixed_holiday() {
		echo '<p>' . esc_html__( '定休日として設定する曜日をチェックします。「祝日を定休日にする」には祝日ファイルの登録が必要です', 'rm-biz-calendar' ) . '</p>';
	}

	/**
	 * 臨時休業日セクション説明
	 *
	 * @return void
	 */
	public function section_temp_holiday() {
		echo '<p>' . esc_html__( '臨時営業日・休業日を設定します。', 'rm-biz-calendar' ) . '<br>';
		echo esc_html__( 'YYYY-MM-DD (例 2001-01-01)の形式で登録します。複数登録する場合は改行してください。', 'rm-biz-calendar' ) . '</p>';
	}

	/**
	 * イベントセクション説明
	 *
	 * @return void
	 */
	public function section_eventday() {
		echo '<p>' . esc_html__( 'イベントの説明、URL、日にちを登録します。', 'rm-biz-calendar' ) . '<br>';
		echo esc_html__( 'イベント日は、YYYY-MM-DD (例 2001-01-01)の形式で登録します。複数登録する場合は改行してください。', 'rm-biz-calendar' ) . '</p>';
	}

	/**
	 * 月送り制限セクション説明
	 *
	 * @return void
	 */
	public function section_monthlimit() {
		// 説明なし.
	}

	/**
	 * チェックボックスフィールド出力
	 *
	 * @param string $id フィールドID.
	 * @return void
	 */
	private function render_checkbox( $id ) {
		$options = get_option( $this->option_name );
		$checked = ! empty( $options[ $id ] ) ? 'checked="checked"' : '';
		$name    = $this->option_name . '[' . $id . ']';

		printf(
			'<input %s id="%s" name="%s" type="checkbox" />',
			esc_attr( $checked ),
			esc_attr( 'id_' . $id ),
			esc_attr( $name )
		);
	}

	/**
	 * テキストフィールド出力
	 *
	 * @param string $name フィールド名.
	 * @param int    $size サイズ.
	 * @return void
	 */
	private function render_text_field( $name, $size = 40 ) {
		$options = get_option( $this->option_name );
		$value   = $options[ $name ] ?? '';

		printf(
			'<input id="%s" name="%s" size="%d" type="text" value="%s" />',
			esc_attr( $name ),
			esc_attr( $this->option_name . '[' . $name . ']' ),
			(int) $size,
			esc_attr( $value )
		);
	}

	/**
	 * テキストエリア出力
	 *
	 * @param string $name フィールド名.
	 * @return void
	 */
	private function render_textarea( $name ) {
		$options = get_option( $this->option_name );
		$value   = $options[ $name ] ?? '';

		printf(
			'<textarea id="%s" name="%s" rows="7" cols="15">%s</textarea>',
			esc_attr( $name ),
			esc_attr( $this->option_name . '[' . $name . ']' ),
			esc_textarea( $value )
		);
	}

	// フィールドコールバック.

	/**
	 * 定休日タイトルフィールド
	 *
	 * @return void
	 */
	public function field_holiday_title() {
		$this->render_text_field( 'holiday_title', 40 );
	}

	/**
	 * 日曜日チェックボックス
	 *
	 * @return void
	 */
	public function field_chk_sun() {
		$this->render_checkbox( 'sun' );
	}

	/**
	 * 月曜日チェックボックス
	 *
	 * @return void
	 */
	public function field_chk_mon() {
		$this->render_checkbox( 'mon' );
	}

	/**
	 * 火曜日チェックボックス
	 *
	 * @return void
	 */
	public function field_chk_tue() {
		$this->render_checkbox( 'tue' );
	}

	/**
	 * 水曜日チェックボックス
	 *
	 * @return void
	 */
	public function field_chk_wed() {
		$this->render_checkbox( 'wed' );
	}

	/**
	 * 木曜日チェックボックス
	 *
	 * @return void
	 */
	public function field_chk_thu() {
		$this->render_checkbox( 'thu' );
	}

	/**
	 * 金曜日チェックボックス
	 *
	 * @return void
	 */
	public function field_chk_fri() {
		$this->render_checkbox( 'fri' );
	}

	/**
	 * 土曜日チェックボックス
	 *
	 * @return void
	 */
	public function field_chk_sat() {
		$this->render_checkbox( 'sat' );
	}

	/**
	 * 祝日チェックボックス
	 *
	 * @return void
	 */
	public function field_chk_holiday() {
		$this->render_checkbox( 'holiday' );
	}

	/**
	 * 臨時休業日テキストエリア
	 *
	 * @return void
	 */
	public function field_temp_holidays() {
		$this->render_textarea( 'temp_holidays' );
	}

	/**
	 * 臨時営業日テキストエリア
	 *
	 * @return void
	 */
	public function field_temp_weekdays() {
		$this->render_textarea( 'temp_weekdays' );
	}

	/**
	 * イベントタイトルフィールド
	 *
	 * @return void
	 */
	public function field_eventday_title() {
		$this->render_text_field( 'eventday_title', 40 );
	}

	/**
	 * イベントURLフィールド
	 *
	 * @return void
	 */
	public function field_eventday_url() {
		$this->render_text_field( 'eventday_url', 60 );
	}

	/**
	 * イベント日テキストエリア
	 *
	 * @return void
	 */
	public function field_eventdays() {
		$this->render_textarea( 'eventdays' );
	}

	/**
	 * 月送り制限ラジオボタン
	 *
	 * @return void
	 */
	public function field_month_limit() {
		$options = get_option( $this->option_name );
		$items   = array( '制限なし', '年内', '年度内', '指定' );

		foreach ( $items as $item ) {
			$checked = ( isset( $options['month_limit'] ) && $options['month_limit'] === $item ) ? 'checked="checked"' : '';
			printf(
				'<label><input %s value="%s" name="%s" type="radio" /> %s</label><br />',
				esc_attr( $checked ),
				esc_attr( $item ),
				esc_attr( $this->option_name . '[month_limit]' ),
				esc_html( $item )
			);
		}
	}

	/**
	 * 次の月制限セレクトボックス
	 *
	 * @return void
	 */
	public function field_nextmonthlimit() {
		$options = get_option( $this->option_name );
		$items   = range( 0, 12 );

		echo '<select id="nextmonthlimit" name="' . esc_attr( $this->option_name . '[nextmonthlimit]' ) . '">';
		foreach ( $items as $item ) {
			$selected = ( isset( $options['nextmonthlimit'] ) && $options['nextmonthlimit'] === (string) $item ) ? 'selected="selected"' : '';
			printf(
				'<option value="%s" %s>%s</option>',
				esc_attr( $item ),
				esc_attr( $selected ),
				esc_html( $item )
			);
		}
		echo '</select>';
		echo esc_html__( 'ヶ月先まで', 'rm-biz-calendar' );
	}

	/**
	 * 前の月制限セレクトボックス
	 *
	 * @return void
	 */
	public function field_prevmonthlimit() {
		$options = get_option( $this->option_name );
		$items   = range( 0, 12 );

		echo '<select id="prevmonthlimit" name="' . esc_attr( $this->option_name . '[prevmonthlimit]' ) . '">';
		foreach ( $items as $item ) {
			$selected = ( isset( $options['prevmonthlimit'] ) && $options['prevmonthlimit'] === (string) $item ) ? 'selected="selected"' : '';
			printf(
				'<option value="%s" %s>%s</option>',
				esc_attr( $item ),
				esc_attr( $selected ),
				esc_html( $item )
			);
		}
		echo '</select>';
		echo esc_html__( 'ヶ月前まで', 'rm-biz-calendar' );
	}
}
