<?php

/*
@package enpstheme

    ==============================
        ADMIN ENQUEUE FUNCTIONS
    ==============================
*/

function enps_load_admin_scripts($hook) {
    if ('toplevel_page_enps' != $hook) {return;}
    
    wp_register_style('enps_admin', get_template_directory_uri() . '/css/enps.admin.css', array(), 'all');
    wp_enqueue_style('enps_admin');
}
add_action('admin_enqueue_scripts', 'enps_load_admin_scripts');


/*
    ==============================
        FRONTEND ENQUEUE FUNCTIONS
    ==============================
*/

function enps_load_scripts() {
    // TODO change version number
    wp_enqueue_style('enps', get_template_directory_uri() . '/css/enps.css', array(), filemtime((get_template_directory() . '/css/enps.css')), 'all');

    wp_enqueue_style('Fjalla One', 'https://fonts.googleapis.com/css?family=Fjalla+One');
    wp_enqueue_style('Lora', 'https://fonts.googleapis.com/css?family=Lora:400,700');

    wp_enqueue_script('script', get_template_directory_uri() . '/js/script.js', array(), '1.0.0', 'all');
}
add_action('wp_enqueue_scripts', 'enps_load_scripts');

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