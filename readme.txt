=== RM Biz Calendar ===
Contributors: rocket-martue
Tags: calendar, business calendar, widget, schedule, holiday
Requires at least: 5.9
Tested up to: 6.4
Stable tag: 3.0.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

営業日・イベントカレンダーをウィジェットに表示するプラグイン。BizCalendar (by redcocker) のフォーク版でセキュリティを強化。

== Description ==

RM Biz Calendar は、サイドバーなどのウィジェットエリアに営業日カレンダーを表示するプラグインです。

このプラグインは [BizCalendar](https://wordpress.org/plugins/biz-calendar/)（作者: redcocker）のフォーク版で、以下のセキュリティ強化を行っています：

= セキュリティ強化内容 =

* CSRF対策（Nonce検証の追加）
* XSS対策（出力エスケープの徹底）
* 権限チェックの追加
* ファイルアップロードのバリデーション強化
* 非推奨関数（create_function, extract）の廃止

= 主な機能 =

* 定休日の設定（曜日単位）
* 臨時休業日・営業日の設定
* イベント日の設定
* 祝日データのアップロード（CSV対応）
* 月間カレンダー表示
* レスポンシブ対応

= データ互換性 =

オリジナルの BizCalendar からの移行を考慮し、以下のデータ互換性を維持しています：

* オプション名: `bizcalendar_options`
* 祝日データ: `biz_national_holiday`
* ウィジェットID: `BizCalendar`

BizCalendar を無効化し、RM Biz Calendar を有効化するだけで、既存のデータがそのまま引き継がれます。

== Installation ==

1. プラグインファイルを `/wp-content/plugins/rm-biz-calendar` ディレクトリにアップロード
2. WordPress の「プラグイン」メニューからプラグインを有効化
3. 「設定」→「RM Biz Calendar」から各種設定
4. 「外観」→「ウィジェット」で「RM Biz Calendar」をウィジェットエリアに追加

== Frequently Asked Questions ==

= BizCalendar からの移行方法は？ =

1. BizCalendar を無効化
2. RM Biz Calendar を有効化

データは自動的に引き継がれます。

= 祝日データはどこで取得できますか？ =

内閣府のウェブサイトから祝日データ（CSV）をダウンロードできます。
管理画面からアップロードして使用してください。

== Screenshots ==

1. カレンダーウィジェットの表示例
2. 管理画面の設定

== Changelog ==

= 3.0.0 =
* BizCalendar からフォーク
* セキュリティ強化（CSRF, XSS, 権限チェック）
* PHP 7.4+ 対応（名前空間使用）
* WordPress Coding Standards 準拠
* 非推奨関数の廃止

== Upgrade Notice ==

= 3.0.0 =
BizCalendar からのセキュリティ強化版。既存データはそのまま引き継がれます。

== Credits ==

このプラグインは [BizCalendar](https://wordpress.org/plugins/biz-calendar/)（作者: redcocker）をベースにしています。
オリジナル作者に感謝いたします。
