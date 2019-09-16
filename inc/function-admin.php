<?php

/*
@package enpstheme

    =========================
        ADMIN PAGE
    =========================
*/

function enps_add_admin_page() {
    // Generate ENPS admin page
    add_menu_page( 'ENPS Theme Options', 'ENPS', 'manage_options', 'enps', 'enps_theme_create_page', '', 110 );

    // Generate ENPS admin sub pages
    add_submenu_page('enps', 'ENPS Theme Options', 'General', 'manage_options', 'enps', 'enps_theme_create_page');
    add_submenu_page('enps', 'ENPS Contact Form', 'Contact Form', 'manage_options', 'enps_theme_contact', 'enps_theme_form_page');

    // Activate custom settings
    add_action( 'admin_init', 'enps_custom_settings' );

}
add_action( 'admin_menu', 'enps_add_admin_page' );

function enps_custom_settings() {
    // General Options
    register_setting('enps-settings-group', 'first_name');
    
    add_settings_section('enps-sidebar-options', 'Sidebar Options', 'enps_sidebar_options', 'enps');
    
    add_settings_field('sidebar-name', 'First Name', 'enps_sidebar_name', 'enps', 'enps-sidebar-options');

    // Contact Form Options
    register_setting('enps-contact-options', 'activate_contact');
    
    add_settings_section('enps-contact-section', 'Contact Form', 'enps_contact_section', 'enps_theme_contact');

    add_settings_field('activate-form', 'Activate Contact Form', 'enps_activate_contact', 'enps_theme_contact', 'enps-contact-section');
}

function enps_sidebar_options() {
    echo 'Customize your Sidebar information';
}
function enps_contact_section() {
    echo 'Activate and Deactivate the Built-In Contact Form';
}

function enps_sidebar_name() {
    $firstName = esc_attr(get_option('first_name'));
    echo '<input type="text" name="first_name" value="'.$firstName.'" placeholder="First Name"/>';

}
function enps_activate_contact() {
    $options = get_option('activate_contact');
    $checked = (@$options == 1 ? 'checked' : '');
    echo '<label><input type="checkbox" id="activate_contact" name="activate_contact" value="1" ' .$checked.'/>Activate the Contact Form</label>';
}

// template submenu functions
function enps_theme_create_page() {
	require_once(get_template_directory() . '/inc/templates/enps-admin.php');
}
function enps_theme_form_page() {
	require_once(get_template_directory() . '/inc/templates/enps-contact-form.php');
}

function enps_theme_custom_css() {

}