/**
 * RM Biz Calendar - カレンダーJS
 *
 * @package RM\BizCalendar
 */

/* global jQuery, bizcalOptions */

jQuery( document ).ready(
	function ($) {
		'use strict';

		if ($( '#biz_calendar' ).length === 0) {
			return;
		}
		bizCalendar.start();
	}
);

var bizCalendar = {

	/**
	 * 設定オブジェクト
	 */
	setting: null,

	/**
	 * カレンダー開始
	 */
	start: function () {
		'use strict';

		var now      = new Date();
		this.setting = {
			year: now.getFullYear(),
			month: now.getMonth() + 1,
			options: window.bizcalOptions
		};
		document.getElementById( 'biz_calendar' ).innerHTML = this.getCalendar();
	},

	/**
	 * 前月へ移動
	 */
	downMonth: function () {
		'use strict';

		if (this.setting.month <= 1) {
			this.setting.month = 12;
			this.setting.year  = this.setting.year - 1;
		} else {
			this.setting.month = this.setting.month - 1;
		}
		document.getElementById( 'biz_calendar' ).innerHTML = this.getCalendar();
	},

	/**
	 * 次月へ移動
	 */
	upMonth: function () {
		'use strict';

		if (this.setting.month >= 12) {
			this.setting.month = 1;
			this.setting.year  = this.setting.year + 1;
		} else {
			this.setting.month = this.setting.month + 1;
		}
		document.getElementById( 'biz_calendar' ).innerHTML = this.getCalendar();
	},

	/**
	 * 今月へ移動
	 */
	goToday: function () {
		'use strict';

		var now = new Date();
		if (this.setting.month === now.getMonth() + 1 && this.setting.year === now.getFullYear()) {
			return;
		}
		this.setting.year                                   = now.getFullYear();
		this.setting.month                                  = now.getMonth() + 1;
		document.getElementById( 'biz_calendar' ).innerHTML = this.getCalendar();
	},

	/**
	 * HTMLエスケープ
	 *
	 * @param {string} text エスケープする文字列
	 * @return {string} エスケープ済み文字列
	 */
	escapeHtml: function (text) {
		'use strict';

		if ( ! text) {
			return '';
		}
		var div = document.createElement( 'div' );
		div.appendChild( document.createTextNode( text ) );
		return div.innerHTML;
	},

	/**
	 * カレンダーHTML生成
	 *
	 * @return {string} カレンダーHTML
	 */
	getCalendar: function () {
		'use strict';

		var weekArray = ['日', '月', '火', '水', '木', '金', '土'];
		var startDay  = this.getStartDayOfMonth( this.setting.year, this.setting.month );
		var lastDate  = this.getEndDateOfMonth( this.setting.year, this.setting.month );
		var calLine   = Math.ceil( (startDay + lastDate) / 7 );
		var calArray  = new Array( 7 * calLine );
		var i, j, date, html, title;

		// カレンダーの日付テーブル作成
		for (i = 0; i < 7 * calLine; i++) {
			if (i >= lastDate) {
				break;
			}
			calArray[i + startDay] = i + 1;
		}

		// カレンダーのタイトル
		title = this.setting.year + '年 ' + this.setting.month + '月';
		html  = '<table class="bizcal"><tr>';
		html += '<td class="calmonth" colspan="4">' + this.escapeHtml( title ) + '</td>';
		html += this.getPrevMonthTag();
		html += '<td class="calbtn today-img" onclick="bizCalendar.goToday()" title="今月へ"><img src="' + this.escapeHtml( this.setting.options.plugindir ) + 'images/today.png"></td>';
		html += this.getNextMonthTag();
		html += '</tr>';

		// カレンダーの曜日行
		html               += '<tr>';
		var weekArrayLength = weekArray.length;
		for (i = 0; i < weekArrayLength; i++) {
			html += '<th>' + this.escapeHtml( weekArray[i] ) + '</th>';
		}
		html += '</tr>';

		// カレンダーの日付
		for (i = 0; i < calLine; i++) {
			html += '<tr>';
			for (j = 0; j < 7; j++) {
				date  = (calArray[j + (i * 7)] !== undefined) ? calArray[j + (i * 7)] : '';
				html += '<td' + this.getDateClass( date, j ) + '>';
				html += this.getDateTag( date, j );
				html += '</td>';
			}
			html += '</tr>';
		}
		html += '</table>';

		// 説明文
		html += this.getHolidayTitle();
		html += this.getEventdayTitle();

		return html;
	},

	/**
	 * 定休日タイトル取得
	 *
	 * @return {string} 定休日タイトルHTML
	 */
	getHolidayTitle: function () {
		'use strict';

		if (this.setting.options.holiday_title !== '') {
			return '<p><span class="boxholiday"></span>' + this.escapeHtml( this.setting.options.holiday_title ) + '</p>';
		}
		return '';
	},

	/**
	 * イベント日タイトル取得
	 *
	 * @return {string} イベント日タイトルHTML
	 */
	getEventdayTitle: function () {
		'use strict';

		var tag;

		if (this.setting.options.eventday_title === '') {
			return '';
		}

		tag = '<p><span class="boxeventday"></span>';
		if (this.setting.options.eventday_url === '') {
			tag += this.escapeHtml( this.setting.options.eventday_title ) + '</p>';
			return tag;
		}
		tag += '<a href="' + this.escapeHtml( this.setting.options.eventday_url ) + '">' + this.escapeHtml( this.setting.options.eventday_title ) + '</a></p>';
		return tag;
	},

	/**
	 * 日付クラス取得
	 *
	 * @param {number|string} date 日付
	 * @param {number} day 曜日インデックス
	 * @return {string} クラス属性
	 */
	getDateClass: function (date, day) {
		'use strict';

		var today, attr, dateType;

		if (date === undefined || date === '') {
			return '';
		}

		today    = this.isToday( date );
		dateType = this.getDateType( date, day );

		switch (dateType) {
			case 'EVENTDAY':
				attr = today === false ? ' class="eventday"' : ' class="eventday today"';
				return attr;
			case 'HOLIDAY':
				attr = today === false ? ' class="holiday"' : ' class="holiday today"';
				return attr;
			default:
				attr = today === false ? '' : ' class="today"';
				return attr;
		}
	},

	/**
	 * 今日かどうか判定
	 *
	 * @param {number} date 日付
	 * @return {boolean} 今日の場合true
	 */
	isToday: function (date) {
		'use strict';

		var now = new Date();
		if (now.getFullYear() === this.setting.year &&
			now.getMonth() + 1 === this.setting.month &&
			now.getDate() === date) {
			return true;
		}
		return false;
	},

	/**
	 * 日付タグ取得
	 *
	 * @param {number|string} date 日付
	 * @param {number} day 曜日インデックス
	 * @return {string} 日付タグ
	 */
	getDateTag: function (date, day) {
		'use strict';

		var url;

		if (date === undefined || date === '') {
			return '';
		}

		url = this.setting.options.eventday_url;
		if (url === '') {
			return date;
		}

		if (this.getDateType( date, day ) === 'EVENTDAY') {
			return '<a href="' + this.escapeHtml( url ) + '">' + date + '</a>';
		}
		return date;
	},

	/**
	 * 日付タイプ取得
	 *
	 * @param {number} date 日付
	 * @param {number} day 曜日インデックス
	 * @return {string} 日付タイプ (EVENTDAY/HOLIDAY/WEEKDAY)
	 */
	getDateType: function (date, day) {
		'use strict';

		var fulldate = this.toFormatDate( this.setting.year, this.setting.month, date );
		var dayName  = ['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'];

		// イベント日
		if (this.setting.options.eventdays.indexOf( fulldate ) !== -1) {
			return 'EVENTDAY';
		}

		// 臨時営業日
		if (this.setting.options.temp_weekdays.indexOf( fulldate ) !== -1) {
			return 'WEEKDAY';
		}

		// 臨時休業日
		if (this.setting.options.temp_holidays.indexOf( fulldate ) !== -1) {
			return 'HOLIDAY';
		}

		// 定休日
		if (this.setting.options[dayName[day]] === 'on') {
			return 'HOLIDAY';
		}

		// 祝日
		if (this.isHoliday( fulldate )) {
			return 'HOLIDAY';
		}

		return 'WEEKDAY';
	},

	/**
	 * 祝日判定
	 *
	 * @param {string} fulldate 日付文字列 (YYYY-MM-DD)
	 * @return {boolean} 祝日の場合true
	 */
	isHoliday: function (fulldate) {
		'use strict';

		var holidays, i;

		if (this.setting.options.holiday === undefined || this.setting.options.holiday === 'off') {
			return false;
		}

		holidays = this.setting.options.national_holiday;
		if (holidays === undefined || holidays === '') {
			return false;
		}

		var holidaysLength = holidays.length;
		for (i = 0; i < holidaysLength; i++) {
			if (holidays[i] === fulldate) {
				return true;
			}
		}
		return false;
	},

	/**
	 * 日付フォーマット
	 *
	 * @param {number} y 年
	 * @param {number} m 月
	 * @param {number} d 日
	 * @return {string} フォーマット済み日付 (YYYY-MM-DD)
	 */
	toFormatDate: function (y, m, d) {
		'use strict';

		m = m < 10 ? '0' + m : m;
		d = d < 10 ? '0' + d : d;
		return y + '-' + m + '-' + d;
	},

	/**
	 * 月末日取得
	 *
	 * @param {number} year 年
	 * @param {number} month 月
	 * @return {number} 月末日
	 */
	getEndDateOfMonth: function (year, month) {
		'use strict';

		var date = new Date( year, month, 0 );
		return date.getDate();
	},

	/**
	 * 月初曜日取得
	 *
	 * @param {number} year 年
	 * @param {number} month 月
	 * @return {number} 曜日インデックス (0=日曜)
	 */
	getStartDayOfMonth: function (year, month) {
		'use strict';

		var date = new Date( year, month - 1, 1 );
		return date.getDay();
	},

	/**
	 * 前月ボタンタグ取得
	 *
	 * @return {string} 前月ボタンHTML
	 */
	getPrevMonthTag: function () {
		'use strict';

		var limit = this.setting.options.month_limit;
		var tag   = '<td class="calbtn down-img" onclick="bizCalendar.downMonth()" title="前の月へ"><img src="' +
			this.escapeHtml( this.setting.options.plugindir ) + 'images/down.png"></td>';
		var now, nowYear, nowMonth, canMove, prevLimit, prevLimitYear, prevLimitMonth;

		if (limit === undefined || limit === '制限なし') {
			return tag;
		}

		now      = new Date();
		nowYear  = now.getFullYear();
		nowMonth = now.getMonth() + 1;
		canMove  = true;

		if (limit === '年内') {
			if (this.setting.month === 1) {
				canMove = false;
			}
		} else if (limit === '年度内') {
			if (this.setting.month === 4) {
				canMove = false;
			}
		} else {
			prevLimit      = this.setting.options.prevmonthlimit === undefined ? 0 : this.setting.options.prevmonthlimit;
			prevLimitYear  = nowYear;
			prevLimitMonth = nowMonth - Number( prevLimit );
			if (prevLimitMonth < 1) {
				prevLimitYear  -= 1;
				prevLimitMonth += 12;
			}
			if (this.setting.month === prevLimitMonth && this.setting.year === prevLimitYear) {
				canMove = false;
			}
		}

		if ( ! canMove) {
			tag = '<td class="calbtn down-img"><img src="' + this.escapeHtml( this.setting.options.plugindir ) + 'images/down-limit.png"></td>';
		}
		return tag;
	},

	/**
	 * 次月ボタンタグ取得
	 *
	 * @return {string} 次月ボタンHTML
	 */
	getNextMonthTag: function () {
		'use strict';

		var limit = this.setting.options.month_limit;
		var tag   = '<td class="calbtn up-img" onclick="bizCalendar.upMonth()" title="次の月へ"><img src="' +
			this.escapeHtml( this.setting.options.plugindir ) + 'images/up.png"></td>';
		var now, nowYear, nowMonth, canMove, nextLimit, nextLimitYear, nextLimitMonth;

		if (limit === undefined || limit === '制限なし') {
			return tag;
		}

		now      = new Date();
		nowYear  = now.getFullYear();
		nowMonth = now.getMonth() + 1;
		canMove  = true;

		if (limit === '年内') {
			if (this.setting.month === 12) {
				canMove = false;
			}
		} else if (limit === '年度内') {
			if (this.setting.month === 3) {
				canMove = false;
			}
		} else {
			nextLimit      = this.setting.options.nextmonthlimit === undefined ? 0 : this.setting.options.nextmonthlimit;
			nextLimitYear  = nowYear;
			nextLimitMonth = nowMonth + Number( nextLimit );
			if (nextLimitMonth > 12) {
				nextLimitYear  += 1;
				nextLimitMonth -= 12;
			}
			if (this.setting.month === nextLimitMonth && this.setting.year === nextLimitYear) {
				canMove = false;
			}
		}

		if ( ! canMove) {
			tag = '<td class="calbtn up-img"><img src="' + this.escapeHtml( this.setting.options.plugindir ) + 'images/up-limit.png"></td>';
		}
		return tag;
	}
};
