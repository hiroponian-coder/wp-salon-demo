<?php
/**
 * Title: トップの大見出し
 * Slug: salon-demo/hero
 * Categories: salon-demo
 * Description: トップページの一番上。キャッチコピーと予約ボタン。
 */
?>
<!-- wp:group {"align":"full","className":"salon-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1080px"}} -->
<div class="wp-block-group alignfull salon-hero" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%"><!-- wp:paragraph {"textColor":"primary","fontSize":"text-sm"} -->
<p class="has-primary-color has-text-color has-text-sm-font-size">HAIR &amp; BEAUTY SALON（架空）</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"text-xxl"} -->
<h1 class="wp-block-heading has-text-xxl-font-size">いつもの毎日を、<br>すこし心地よく。</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Salon RURI は、ゆったりした時間とていねいな施術を大切にする、架空の美容サロンです。カット・カラー・ヘッドスパまで、ご相談しながら進めます。</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#reserve">ご予約はこちら</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/menu/' ) ); ?>">メニューと料金</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/hero.svg' ) ); ?>" alt="サロンのイメージイラスト（架空）"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
