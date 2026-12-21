<?php
/**
 * Title: Retour aux nouvelles
 * Slug: enps/back-to-news
 * Inserter: no
 */
$enps_news = (int) get_option( 'page_for_posts' );
$enps_url  = $enps_news ? get_permalink( $enps_news ) : home_url( '/' );
?>
<!-- wp:paragraph {"className":"is-style-text-link"} -->
<p class="is-style-text-link"><a href="<?php echo esc_url( $enps_url ); ?>">Retourner</a></p>
<!-- /wp:paragraph -->
