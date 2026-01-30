<?php
/**
 * 管理画面設定ページ
 *
 * @package RM\BizCalendar
 */

namespace RM\BizCalendar;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rm_biz_cal_national_holiday = Plugin::get_national_holiday();
?>
<div class="wrap">
	<h1><?php esc_html_e( 'RM Biz Calendar 設定', 'rm-biz-calendar' ); ?></h1>

	<h2><?php esc_html_e( '祝日ファイル登録', 'rm-biz-calendar' ); ?></h2>

	<div class="notice notice-info" style="border-left-color: #1E8CBE; padding: 10px;">
		<p>
			<?php esc_html_e( '祝日ファイルは', 'rm-biz-calendar' ); ?>
			<strong>
				<a href="http://residentbird.main.jp/bizplugin/store/biz-holiday/" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'こちらのサイト', 'rm-biz-calendar' ); ?>
				</a>
			</strong>
			<?php esc_html_e( 'で販売しています', 'rm-biz-calendar' ); ?>
		</p>
	</div>

	<?php if ( ! empty( $rm_biz_cal_national_holiday['file_name'] ) ) : ?>
		<div class="notice notice-success" style="padding: 10px;">
			<p>
				<strong><?php esc_html_e( '登録済みファイル:', 'rm-biz-calendar' ); ?></strong>
				<?php echo esc_html( $rm_biz_cal_national_holiday['file_name'] ); ?>
				<?php if ( ! empty( $rm_biz_cal_national_holiday['update'] ) ) : ?>
					(<?php echo esc_html( $rm_biz_cal_national_holiday['update'] ); ?>)
				<?php endif; ?>
			</p>
		</div>
	<?php endif; ?>

	<form id="rm-biz-holidays-form" enctype="multipart/form-data">
		<?php wp_nonce_field( Ajax_Handler::NONCE, 'security' ); ?>
		<table class="form-table">
			<tr>
				<th scope="row">
					<label for="holidays-file"><?php esc_html_e( '祝日ファイル', 'rm-biz-calendar' ); ?></label>
				</th>
				<td>
					<input id="holidays-file" name="holidays-file" type="file" accept=".zip" />
					<input id="holidays-upload" type="submit" class="button button-primary" value="<?php esc_attr_e( 'アップロード', 'rm-biz-calendar' ); ?>" />
					<span id="file-upload-result" style="padding-left: 10px; font-weight: bold;"></span>
				</td>
			</tr>
		</table>
	</form>

	<hr />

	<form action="options.php" method="post">
		<?php
		settings_fields( Plugin::OPTIONS );
		do_settings_sections( 'rm-biz-calendar' );
		submit_button( __( '変更を保存', 'rm-biz-calendar' ) );
		?>
	</form>
</div>
