<?php
/**
 * Salon Demo テーマの設定。
 * ここは「テーマの部品の登録」だけ。お店の文章・料金・営業時間は、ここではなくエディタで直す。
 */

// スタイルを読み込む（見た目の細かい調整は style.css、色や文字は theme.json）
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'salon-demo', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
} );
add_action( 'after_setup_theme', function () {
	add_editor_style( 'style.css' );
} );

// ブロックパターンの分類「サロン」を作る（エディタの「パターン」にまとまって出る）
add_action( 'init', function () {
	register_block_pattern_category( 'salon-demo', array( 'label' => 'サロン（デモ）' ) );
} );

// 画面の下に常に出す「デモサイト」の表示。実在の店舗と誤解されないため、消さない。
add_action( 'wp_footer', function () {
	echo '<div class="demo-ribbon" role="note">デモサイト（架空の店舗です）</div>';
} );
