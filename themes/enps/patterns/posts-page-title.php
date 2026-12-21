<?php
/**
 * Title: Titre de la page des articles (lecteurs d’écran)
 * Slug: enps/posts-page-title
 * Inserter: no
 *
 * The posts page shows no visible title; this gives it an <h1> for screen
 * readers and document outlines, named after the page set in Réglages › Lecture.
 */
$enps_posts_page = (int) get_option( 'page_for_posts' );
$enps_title      = $enps_posts_page ? get_the_title( $enps_posts_page ) : get_bloginfo( 'name' );
?>
<!-- wp:heading {"level":1,"className":"screen-reader-text"} -->
<h1 class="wp-block-heading screen-reader-text"><?php echo esc_html( wp_strip_all_tags( $enps_title ) ); ?></h1>
<!-- /wp:heading -->
