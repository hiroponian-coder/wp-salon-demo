<?php
/**
 * デモ用の初期データ（ページ・お知らせ・共通パーツ）を作る。
 * WordPress Playground の blueprint.json から1回だけ呼ばれる。
 * 本番サイトでは使わない。何度呼んでも二重に作らない。
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( get_option( 'salon_demo_seeded' ) ) {
	return;
}

// パターンの中身（ブロックのHTML）を取り出す
function salon_demo_pattern( $slug ) {
	$p = WP_Block_Patterns_Registry::get_instance()->get_registered( 'salon-demo/' . $slug );
	return $p ? $p['content'] : '';
}

// 同期パターン（再利用ブロック）を作る。ここを直すと使っている全ページが変わる。
function salon_demo_synced( $title, $content ) {
	return wp_insert_post( array(
		'post_type'    => 'wp_block',
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_content' => $content,
	) );
}

// 同期パターンを、幅をそろえて置くための枠
function salon_demo_ref( $id ) {
	return '<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. '<!-- wp:block {"ref":' . (int) $id . '} /--></div><!-- /wp:group -->';
}

$hours_id = salon_demo_synced( '共通の営業時間', salon_demo_pattern( 'hours-table' ) );
$price_id = salon_demo_synced( '共通の料金表', salon_demo_pattern( 'price-table' ) );

function salon_demo_page( $title, $slug, $content, $order ) {
	return wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_content' => $content,
		'menu_order'   => $order,
	) );
}

$intro = function ( $title, $text ) {
	return '<!-- wp:paragraph --><p>' . $text . '</p><!-- /wp:paragraph -->';
};

$cta = salon_demo_pattern( 'cta-reserve' );

$home = salon_demo_page( 'ホーム', 'home',
	salon_demo_pattern( 'hero' ) . salon_demo_pattern( 'concept' ) . salon_demo_pattern( 'news-latest' )
	. salon_demo_ref( $hours_id ) . $cta, 0 );

salon_demo_page( 'メニューと料金', 'menu',
	$intro( '', 'カット・カラー・パーマなど、主なメニューと料金です。髪の長さやダメージの状態により変わることがあります。' )
	. salon_demo_ref( $price_id ) . $cta, 1 );

salon_demo_page( '店舗案内', 'access',
	salon_demo_pattern( 'access-info' ) . salon_demo_ref( $hours_id ) . $cta, 2 );

$news = salon_demo_page( 'お知らせ', 'news', '', 3 );

salon_demo_page( 'English', 'english', salon_demo_pattern( 'english-guide' ) . $cta, 4 );

// お知らせ（投稿）
$posts = array(
	array( '年末年始の営業についてのお知らせ', '2026-12-01 10:00:00', '年末年始は、12月30日から1月3日までお休みをいただきます。1月4日から通常どおり営業します。ご予約はお早めにどうぞ。' ),
	array( '冬のヘッドスパメニューを始めました', '2026-11-15 10:00:00', '空気が乾く季節に向けて、頭皮をいたわるヘッドスパメニューを追加しました。くわしくは「メニューと料金」をご覧ください。' ),
	array( 'ホームページをリニューアルしました', '2026-11-01 10:00:00', 'ホームページを新しくしました。お知らせや営業時間は、お店のスタッフが自分で更新していきます。' ),
);
foreach ( $posts as $p ) {
	wp_insert_post( array(
		'post_type'    => 'post',
		'post_status'  => 'publish',
		'post_title'   => $p[0],
		'post_date'    => $p[1],
		'post_content' => '<!-- wp:paragraph --><p>' . $p[2] . '</p><!-- /wp:paragraph -->',
	) );
}

// 最初から入っている「Hello world!」などを消す
wp_delete_post( 1, true );
$sample = get_page_by_path( 'sample-page' );
if ( $sample ) {
	wp_delete_post( $sample->ID, true );
}

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
update_option( 'page_for_posts', $news );
update_option( 'blogname', 'Salon RURI（デモ）' );
update_option( 'blogdescription', 'デモサイト（架空の店舗です）' );

global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%postname%/' );
$wp_rewrite->flush_rules( false );

// 管理画面の初回ガイドを出さない（デモを見る人の邪魔にならないように）
$admin = get_user_by( 'login', 'admin' );
if ( $admin ) {
	update_user_meta( $admin->ID, $GLOBALS['wpdb']->prefix . 'persisted_preferences', array(
		'core/edit-post' => array( 'welcomeGuide' => false, 'fullscreenMode' => false ),
		'core/edit-site' => array( 'welcomeGuide' => false ),
		'core/customize-widgets' => array( 'welcomeGuide' => false ),
	) );
}

update_option( 'salon_demo_seeded', 1 );
