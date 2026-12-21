<?php
/**
 * Title: Projet numéroté
 * Slug: enps/project
 * Categories: enps
 * Description: Projet (1): titre, texte et photos en deux colonnes, carte, puis panneau turquoise « Comment aider? ».
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull">
<!-- wp:paragraph {"className":"is-style-label"} --><p class="is-style-label">(1)</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Titre du projet</h2><!-- /wp:heading -->
<!-- wp:image {"width":"420px","align":"center","className":"enps-project-map"} --><figure class="wp-block-image aligncenter is-resized enps-project-map"><img alt="Carte du Népal" style="width:420px"/></figure><!-- /wp:image -->
<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide">
<!-- wp:column {"fontSize":"card-body"} -->
<div class="wp-block-column has-card-body-font-size">
<!-- wp:paragraph --><p>Description du projet: où, avec qui, depuis quand.</p><!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:image {"aspectRatio":"880/580","scale":"cover"} --><figure class="wp-block-image"><img alt="" style="aspect-ratio:880/580;object-fit:cover"/></figure><!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:group {"align":"full","className":"is-style-panel-turquoise enps-project-aid","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-panel-turquoise enps-project-aid">
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Comment aider?</h2><!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center">Pour ce projet, nous proposons des parrainages d’un montant annuel de CHF 140.-.</p><!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-text-link"} --><p class="is-style-text-link"><a href="<?php echo esc_url( home_url( '/comment-aider/' ) ); ?>">Plus d’information</a></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
