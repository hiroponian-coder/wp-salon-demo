<?php
/**
 * Title: 最新のお知らせ（3件）
 * Slug: salon-demo/news-latest
 * Categories: salon-demo
 * Description: トップページ。最新のお知らせを自動で3件表示。お知らせを書けば自動で入れ替わる。
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"base-2","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-2-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">お知らせ</h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<!-- wp:group {"className":"news-item","layout":{"type":"constrained"}} -->
<div class="wp-block-group news-item"><!-- wp:post-date {"format":"Y年n月j日","fontSize":"text-sm"} /-->

<!-- wp:post-title {"isLink":true,"fontSize":"text-lg"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:paragraph {"align":"right"} -->
<p class="has-text-align-right"><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">お知らせ一覧を見る →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
