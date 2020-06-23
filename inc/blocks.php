<?php

/*
    ==============================
        GUTENBERG ENQUEUE BLOCKS
    ==============================
*/

function enps_block_assets() {
    wp_enqueue_script(
        'enps-container-block',
        get_template_directory_uri() . '/gutenberg/blocks/container-block.js',
        array( 'wp-blocks', 'wp-element' , 'wp-editor'),
        '1.0.0'
    );

    wp_enqueue_script(
        'enps-teaser-block', 
        get_template_directory_uri() . "/gutenberg/blocks/teaser-block.js", 
        array( 'wp-blocks', 'wp-element', 'wp-editor'),
        '1.0.3'
    );

    wp_enqueue_script(
        'enps-editor',
        get_template_directory_uri() . '/gutenberg/editor.js',
        array( 'wp-blocks', 'wp-element', 'wp-editor', 'wp-compose'),
        '1.0.7'
    );
}
add_action('enqueue_block_editor_assets', 'enps_block_assets');

// functions for dynamic rendering of block recent posts
function enps_recent_posts_render_callback( $block_attributes, $content ) {
    $recent_posts = wp_get_recent_posts( array(
        'numberposts' => 4,
        'post_status' => 'publish',
    ) );
    if ( count( $recent_posts ) === 0 ) {
        return 'No posts';
    }

    $article_columns = '';

    foreach ( $recent_posts as $post) {
        $post_id = $post['ID'];

        $article_columns .= sprintf(
            '<div class="wp-block-column">
                <div class="wp-block-enps-teaser has-blue-background-color">
                    <hr class="wp-block-separator">
                    <div class="teaser-content">
                        <h4 class="has-text-align-center" >%1$s</h4>
                        <p class="has-text-align-center has-normal-font-size">%2$s</p>
                        <div class="wp-block-button aligncenter">
                            <a class="wp-block-button__link" href="%3$s">En lire plus</a>
                        </div>
                    </div>
                </div>
            </div>',
            
            esc_html( get_the_title( $post_id ) ),
            get_the_excerpt($post_id),
            esc_url( get_permalink( $post_id ) )
        );
    }

    $block_content = sprintf(
        '<div class="wp-block-columns">%1$s</div>',
        $article_columns
    );

    return $block_content;

}
 
function enps_recent_posts() { 
    wp_register_script(
        'enps_recent_posts',
        get_template_directory_uri() . "/gutenberg/blocks/recent-posts.js", 
        array( 'wp-blocks', 'wp-element', 'wp-data'),
        '1.0.0'
    );
 
    register_block_type( 'enps/recent-posts', array(
        'editor_script' => 'enps_recent_posts',
        'render_callback' => 'enps_recent_posts_render_callback'
    ) );
 
}
add_action( 'init', 'enps_recent_posts' );