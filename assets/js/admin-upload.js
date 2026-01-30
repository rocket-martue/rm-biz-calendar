/**
 * RM Biz Calendar - 管理画面アップロードJS
 *
 * @package RM\BizCalendar
 */

/* global jQuery, rmBizCalendarAjax */

jQuery( document ).ready(
	function ($) {
		'use strict';

		$( '#rm-biz-holidays-form' ).on(
			'submit',
			function (e) {
				e.preventDefault();

				var $result    = $( '#file-upload-result' );
				var $submit    = $( '#holidays-upload' );
				var $fileInput = $( '#holidays-file' );

				$result.html( '' ).removeClass( 'notice-success notice-error' );

				if ( ! $fileInput.val()) {
					$result.html( 'ファイルを選択してください' ).addClass( 'notice-error' );
					return false;
				}

				$result.html( 'ファイルをアップロードしています...' );
				$submit.prop( 'disabled', true );

				var formData = new FormData( this );
				formData.append( 'action', rmBizCalendarAjax.action );
				formData.append( 'security', rmBizCalendarAjax.security );

				$.ajax(
					{
						type: 'POST',
						url: rmBizCalendarAjax.ajaxurl,
						data: formData,
						dataType: 'json',
						contentType: false,
						processData: false,
						timeout: 20000
					}
				).done(
					function (response) {
						if (response.success) {
							$result.html( response.data.message ).css( 'color', 'green' );
							// ページをリロードして登録済みファイル情報を更新
							setTimeout(
								function () {
									location.reload();
								},
								1500
							);
						} else {
							$result.html( response.data.message ).css( 'color', 'red' );
						}
					}
				).fail(
					function () {
						$result.html( 'ファイルのアップロードに失敗しました' ).css( 'color', 'red' );
					}
				).always(
					function () {
						$fileInput.val( '' );
						$submit.prop( 'disabled', false );
					}
				);

				return false;
			}
		);
	}
);
