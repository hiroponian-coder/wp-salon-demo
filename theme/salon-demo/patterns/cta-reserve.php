<?php
/**
 * Title: 予約への案内
 * Slug: salon-demo/cta-reserve
 * Categories: salon-demo
 * Description: 予約ボタンのある帯。ページの一番下に置く。
 */
?>
<!-- wp:group {"anchor":"reserve","align":"full","backgroundColor":"base-2","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div id="reserve" class="wp-block-group alignfull has-base-2-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">ご予約</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">ご予約はお電話（000-0000-0000）またはWebから受け付けています。</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#reserve">Webで予約する</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"align":"center","fontSize":"text-sm"} -->
<p class="has-text-align-center has-text-sm-font-size">※デモサイトのため、このボタンは実際の予約には接続されていません。</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
