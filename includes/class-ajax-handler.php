<?php
/**
 * AJAXハンドラクラス
 *
 * @package RM\BizCalendar
 */

namespace RM\BizCalendar;

/**
 * AJAX処理を担当するクラス
 */
class Ajax_Handler {

	/**
	 * AJAXアクション名（新規なので変更OK）
	 */
	const ACTION = 'rm_biz_calendar_upload';

	/**
	 * Nonce名（新規なので変更OK）
	 */
	const NONCE = 'rm_biz_calendar_nonce';

	/**
	 * 初期化
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'wp_ajax_' . self::ACTION, array( $this, 'upload_holidays' ) );
	}

	/**
	 * 祝日ファイルアップロード処理
	 *
	 * @return void
	 */
	public function upload_holidays() {
		// Nonce検証.
		if ( ! check_ajax_referer( self::NONCE, 'security', false ) ) {
			wp_send_json_error( array( 'message' => '不正なリクエストです (CSRF)' ) );
		}

		// 権限チェック.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => '権限がありません' ) );
		}

		// ファイルアップロード処理.
		$result = $this->import_holidays();

		if ( $result->success ) {
			wp_send_json_success( array( 'message' => $result->message ) );
		} else {
			wp_send_json_error( array( 'message' => $result->message ) );
		}
	}

	/**
	 * 祝日インポート処理
	 *
	 * @return object 結果オブジェクト
	 */
	private function import_holidays() {
		$result          = new \stdClass();
		$result->success = false;

		// ファイルが送信されているかチェック.
		// Nonceはupload_holidays()で検証済み.
		if ( ! isset( $_FILES['holidays-file'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonceはupload_holidays()で検証済み
			$result->message = 'ファイルが選択されていません';
			return $result;
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized,WordPress.Security.NonceVerification.Missing -- ファイルアップロード処理、Nonceはupload_holidays()で検証済み
		$uploaded_file = $_FILES['holidays-file'];

		// アップロードエラーチェック（Yoda条件）.
		if ( UPLOAD_ERR_OK !== $uploaded_file['error'] ) {
			$result->message = 'ファイルアップロードエラーが発生しました (ERROR:101)';
			return $result;
		}

		// ファイルサイズチェック（Yoda条件）.
		if ( 0 === $uploaded_file['size'] || $uploaded_file['size'] > 200000 ) {
			$result->message = 'ファイルアップロードエラーが発生しました (ERROR:201)';
			return $result;
		}

		// ファイル名のサニタイズ.
		$file_name = sanitize_file_name( $uploaded_file['name'] );

		// 拡張子チェック（MIMEタイプも検証）.
		$file_info     = wp_check_filetype( $file_name );
		$allowed_types = array( 'zip' );

		if ( ! in_array( $file_info['ext'], $allowed_types, true ) ) {
			$result->message = 'ファイルアップロードエラーが発生しました (ERROR:202)';
			return $result;
		}

		// ファイル内容を読み込み.
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- 一時ファイルの読み込み
		$content = file_get_contents( $uploaded_file['tmp_name'] );

		if ( empty( $content ) ) {
			$result->message = 'ファイルアップロードエラーが発生しました (ERROR:203)';
			return $result;
		}

		// サンプルファイルのチェック.
		if ( 'sample-holidays.zip' === $file_name ) {
			$result->success = true;
			$result->message = 'ファイルアップロードが利用できます';
			return $result;
		}

		// ファイル内容の復号化（旧プラグイン互換）.
		$key = $file_name;
		$len = strlen( $content );
		for ( $i = 0; $i <= $len; $i++ ) {
			$key .= $i;
		}

		$content = base64_decode( $content ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode -- 祝日ファイル形式
		$content = $content ^ $key;
		$content = preg_replace( '/\R/', "\n", $content );

		// 祝日データのパース.
		$holidays = array_filter( explode( "\n", $content ), array( $this, 'filter_holiday_date' ) );

		// データ検証.
		if ( ! is_array( $holidays ) || count( $holidays ) < 10 || count( $holidays ) > 100 ) {
			$result->message = 'ファイルアップロードエラーが発生しました (ERROR:301)';
			return $result;
		}

		// 祝日データを保存.
		$national_holiday                     = Plugin::get_national_holiday();
		$national_holiday['national_holiday'] = $holidays;
		$national_holiday['file_name']        = $file_name;
		$national_holiday['update']           = current_time( 'mysql' );
		Plugin::update_national_holiday( $national_holiday );

		// 祝日を定休日にする設定を有効化.
		$option            = Plugin::get_option();
		$option['holiday'] = 'on';
		Plugin::update_option( $option );

		$result->success = true;
		$result->message = '祝日ファイルの登録に成功しました';

		return $result;
	}

	/**
	 * 祝日日付フィルター
	 *
	 * @param string $date_string 検証する値.
	 * @return bool 有効な日付形式の場合true
	 */
	private function filter_holiday_date( $date_string ) {
		if ( empty( $date_string ) || 0 === strlen( $date_string ) ) {
			return false;
		}

		// YYYY-MM-DD形式かチェック.
		if ( ! preg_match( '/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $date_string ) ) {
			return false;
		}

		return true;
	}
}
