<?php
/**
 * ウィジェットクラス
 *
 * @package RM\BizCalendar
 */

namespace RM\BizCalendar;

/**
 * 営業日カレンダーウィジェット
 */
class Widget extends \WP_Widget {

	/**
	 * コンストラクタ
	 */
	public function __construct() {
		// ウィジェットIDは旧プラグインと同じ 'BizCalendar' を維持（データ引き継ぎのため）.
		parent::__construct(
			'BizCalendar',
			'RM Biz Calendar',
			array(
				'description' => __( '営業日・イベントカレンダー', 'rm-biz-calendar' ),
			)
		);
	}

	/**
	 * フロントエンド表示
	 *
	 * @param array $args     ウィジェット引数.
	 * @param array $instance 保存された値.
	 * @return void
	 */
	public function widget( $args, $instance ) {
		// extract() を使わず明示的に代入.
		$before_widget = $args['before_widget'];
		$after_widget  = $args['after_widget'];
		$before_title  = $args['before_title'];
		$after_title   = $args['after_title'];

		$title = apply_filters( 'widget_title', $instance['title'] ?? '' );

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPressが生成するウィジェットラッパー
		echo $before_widget;

		if ( ! empty( $title ) ) {
			// XSS対策: esc_html() でエスケープ.
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- before/after_titleはWordPressが生成
			echo $before_title . esc_html( $title ) . $after_title;
		}

		echo '<div id="biz_calendar"></div>';

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPressが生成するウィジェットラッパー
		echo $after_widget;
	}

	/**
	 * 保存処理
	 *
	 * @param array $new_instance 新しい値.
	 * @param array $old_instance 古い値.
	 * @return array 保存する値
	 */
	public function update( $new_instance, $old_instance ) {
		$instance          = array();
		$instance['title'] = sanitize_text_field( $new_instance['title'] ?? '' );
		return $instance;
	}

	/**
	 * 管理画面フォーム
	 *
	 * @param array $instance 保存された値.
	 * @return void
	 */
	public function form( $instance ) {
		$title = $instance['title'] ?? __( '営業日カレンダー', 'rm-biz-calendar' );
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">
				<?php esc_html_e( 'タイトル:', 'rm-biz-calendar' ); ?>
			</label>
			<input
				class="widefat"
				id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"
				name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>"
				type="text"
				value="<?php echo esc_attr( $title ); ?>"
			/>
		</p>
		<?php
	}
}
