<?php
/**
 * Plugin Name: RM Biz Calendar
 * Plugin URI: https://github.com/rocket-martue/rm-biz-calendar
 * Description: 営業日・イベントカレンダーをウィジェットに表示するプラグイン。BizCalendar (by redcocker) のフォーク版でセキュリティを強化。
 * Version: 3.0.0
 * Requires at least: 5.9
 * Requires PHP: 7.4
 * Author: Rocket-Martue
 * Author URI: https://github.com/rocket-martue
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: rm-biz-calendar
 * Domain Path: /languages
 *
 * Based on BizCalendar by redcocker.
 * Original: https://wordpress.org/plugins/biz-calendar/
 *
 * @package RM\BizCalendar
 */

namespace RM\BizCalendar;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// プラグイン定数.
define( 'RM_BIZ_CALENDAR_VERSION', '3.0.0' );
define( 'RM_BIZ_CALENDAR_FILE', __FILE__ );
define( 'RM_BIZ_CALENDAR_DIR', plugin_dir_path( __FILE__ ) );
define( 'RM_BIZ_CALENDAR_URL', plugin_dir_url( __FILE__ ) );

// オートローダー.
spl_autoload_register(
	function ( $class_name ) {
		$prefix   = 'RM\\BizCalendar\\';
		$base_dir = RM_BIZ_CALENDAR_DIR . 'includes/';

		$len = strlen( $prefix );
		if ( strncmp( $prefix, $class_name, $len ) !== 0 ) {
			return;
		}

		$relative_class = substr( $class_name, $len );
		$file           = $base_dir . 'class-' . strtolower( str_replace( '_', '-', $relative_class ) ) . '.php';

		if ( file_exists( $file ) ) {
			require $file;
		}
	}
);

// プラグイン初期化.
add_action(
	'plugins_loaded',
	function () {
		$plugin = new Plugin();
		$plugin->init();
	}
);

// ウィジェット登録（クロージャ使用 - create_function廃止）.
add_action(
	'widgets_init',
	function () {
		register_widget( Widget::class );
	}
);

// 有効化フック.
register_activation_hook( __FILE__, array( Plugin::class, 'activate' ) );
