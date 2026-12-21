<?php
/**
 * Title: Deux panneaux (rouge / turquoise)
 * Slug: enps/panels-duo
 * Categories: enps
 * Description: Deux panneaux de couleur côte à côte, chacun avec titre, texte et lien.
 */
?>
<!-- wp:columns {"align":"full","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignfull">
<!-- wp:column {"className":"is-style-panel-rouge","layout":{"type":"default"}} -->
<div class="wp-block-column is-style-panel-rouge">
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Qui sommes-nous ?</h2><!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center">Nous permettons à des enfants issus de familles dans le besoin d’aller à l’école. Sans notre soutien, ces enfants n’auraient, pour des raisons économiques ou sociales, pas accès à une scolarité.</p><!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-text-link","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} --><p class="is-style-text-link" style="margin-top:var(--wp--preset--spacing--60)"><a href="<?php echo esc_url( home_url( '/qui-sommes-nous/' ) ); ?>">Plus d’information</a></p><!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"is-style-panel-turquoise","layout":{"type":"default"}} -->
<div class="wp-block-column is-style-panel-turquoise">
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Nos projets</h2><!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center">L’association soutient des enfants à l’orphelinat de Bal Mandir à Kathmandu ainsi que dans des villages népalais.</p><!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-text-link","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} --><p class="is-style-text-link" style="margin-top:var(--wp--preset--spacing--60)"><a href="<?php echo esc_url( home_url( '/nos-projets/' ) ); ?>">Plus d’information</a></p><!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
