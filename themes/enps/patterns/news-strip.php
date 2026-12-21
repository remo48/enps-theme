<?php
/**
 * Title: Bande de nouvelles (4 articles)
 * Slug: enps/news-strip
 * Categories: enps
 * Description: Les quatre derniers articles du blog en cartes bleues.
 * Block Types: core/query
 */
?>
<!-- wp:query {"queryId":2,"query":{"perPage":4,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"full"} -->
<div class="wp-block-query alignfull">
<!-- wp:post-template {"className":"enps-news-grid","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"16rem"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<!-- wp:group {"className":"enps-news-card","backgroundColor":"bleu","textColor":"noir","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group enps-news-card has-noir-color has-bleu-background-color has-text-color has-background">
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","right":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|20"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20)">
<!-- wp:post-title {"level":3,"isLink":true,"textAlign":"center"} /-->
<!-- wp:post-excerpt {"excerptLength":25,"fontSize":"card-body"} /-->
<!-- wp:read-more {"content":"En lire plus"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
