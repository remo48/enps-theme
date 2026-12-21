<?php
/**
 * Title: Bloc « Comment aider » (texte turquoise + photo)
 * Slug: enps/aid-block
 * Categories: enps
 * Description: Moitié turquoise avec titre numéroté, texte et lien; moitié photo.
 */
?>
<!-- wp:columns {"align":"full","className":"enps-aid","style":{"spacing":{"blockGap":{"top":"0","left":"0"}}}} -->
<div class="wp-block-columns alignfull enps-aid">
<!-- wp:column {"backgroundColor":"turquoise","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"fontSize":"card-body"} -->
<div class="wp-block-column has-turquoise-background-color has-background has-card-body-font-size" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
<!-- wp:paragraph {"className":"is-style-label"} --><p class="is-style-label">(1)</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Aide aux écoles villageoises</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Quatre ans de soutien pour que les moins privilégiés aient la possibilité d’avoir une instruction de base.</p><!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-text-link"} --><p class="is-style-text-link"><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Soutien pour CHF 140.- par an</a></p><!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}}} -->
<div class="wp-block-column" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
<!-- wp:image {"aspectRatio":"880/580","scale":"cover"} --><figure class="wp-block-image"><img alt="" style="aspect-ratio:880/580;object-fit:cover"/></figure><!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
