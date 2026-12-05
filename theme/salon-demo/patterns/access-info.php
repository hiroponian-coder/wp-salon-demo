<?php
/**
 * Title: 店舗情報と地図
 * Slug: salon-demo/access-info
 * Categories: salon-demo
 * Description: 店舗案内ページ。住所・電話・アクセスの表と、地図の代わりの画像。
 */
?>
<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">店舗情報</h2>
<!-- /wp:heading -->

<!-- wp:table -->
<figure class="wp-block-table"><table><tbody><tr><td>店名</td><td>Salon RURI（架空）</td></tr><tr><td>住所</td><td>〒000-0000 架空県サンプル市デモ町1-2-3</td></tr><tr><td>電話</td><td>000-0000-0000（架空）</td></tr><tr><td>アクセス</td><td>デモ駅 東口から徒歩5分</td></tr><tr><td>席数</td><td>6席</td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"map-image"} -->
<figure class="wp-block-image size-large map-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/map.svg' ) ); ?>" alt="地図の代わりのイラスト（架空）"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
