<?php
/*
	
@package enpstheme
	
	========================
		THEME CUSTOM POST TYPES
	========================
*/

$contact = get_option( 'activate_contact' );
if( @$contact == 1 ){
    add_action('init', 'enps_contact_custom_post_type');
    
    add_filter('manage_enps-contact_posts_columns', 'enps_set_enpscontact_columns');
    add_action('manage_enps-contact_posts_custom_column', 'enps_contact_custom_column', 10, 2);

    add_action('add_meta_boxes', 'enps_contact_add_meta_box');
    add_action('save_post', 'enps_save_email_data');
}

/* CONTACT CPT */

function enps_contact_custom_post_type() {
    $labels = array(
        'name'              => 'Messages',
        'singular_name'     => 'Message',
        'menu_name'         => 'Messages',
        'name_admin_bar'    => 'Message'
    );

    $args = array(
        'labels'            => $labels,
        'show_ui'           => true,
        'show_in_menu'      => true,
        'capability_type'   => 'post',
        'hierarchical'      => false,
        'menu_position'    => 26,
        'menu_icon'         => 'dashicons-email',
        'supports'          => array( 'title', 'editor', 'author' )
    );

    register_post_type('enps-contact', $args);
}

function enps_set_enpscontact_columns($columns) {
    $newColumns = array(
        'title'     => 'Name',
        'message'   => 'Message',
        'email'     => 'Email',
        'date'      => 'Date'
    );

    return $newColumns;
}

function enps_contact_custom_column($column, $post_id) {
    switch($column) {
        case 'message' :
            echo get_the_excerpt();
            break;
        case 'email' :
            $email = get_post_meta($post_id, '_contact_email_value_key', true);
            echo '<a href="mailto:'.$email.'">'.$email.'</a>';
            break;
    }
}

/* CONTACT META BOXES */

function enps_contact_add_meta_box() {
    add_meta_box('contact_email', 'E-Mail', 'enps_contact_email_callback', 'enps-contact');
}

function enps_contact_email_callback($post) {
    wp_nonce_field('enps_save_email_data', 'enps_contact_email_meta_box_nonce');
    $value = get_post_meta($post->ID, '_contact_email_value_key', true);
    echo '<label for="enps_contact_email_field">E-Mail Address: </label>';
    echo '<input type="email" id="enps_contact_email_field" name="enps_contact_email_field" value="'.esc_attr($value).'" size="25" />';
}

function enps_save_email_data($post_id) {
    if(!isset($_POST['enps_contact_email_meta_box_nonce'])) {
        return;
    }
    if (!wp_verify_nonce($_POST['enps_contact_email_meta_box_nonce'], 'enps_save_email_data')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (!isset($_POST['enps_contact_email_field'])) {
        return;
    }

    $my_data = sanitize_text_field($_POST['enps_contact_email_field']);
    update_post_meta($post_id, '_contact_email_value_key', $my_data);

}

/* PROJECT CPT */

function enps_project_custom_post_type() {
    $labels = array(
        'name'              => 'Projects',
        'singular_name'     => 'Project',
        'menu_name'         => 'Projects',
        'name_admin_bar'    => 'Project'
    );

    $args = array(
        'labels'            => $labels,
        'show_ui'           => true,
        'show_in_menu'      => true,
        'capability_type'   => 'post',
        'hierarchical'      => false,
        'menu_position'     => 25,
        'menu_icon'         => 'dashicons-text-page',
        'show_in_rest'      => true,
        'supports'          => array('title', 'editor', 'author', 'page-attributes')
    );

    register_post_type('enps-project', $args);
}

add_action('init', 'enps_project_custom_post_type');

function enps_set_enpsproject_columns($columns) {
    $newColumns = array(
        'title'     => 'Name',
    );

    return $newColumns;
}

add_filter('manage_enps-project_posts_columns', 'enps_set_enpsproject_columns');
