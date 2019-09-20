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

    // Activate custom settings
    add_action( 'admin_init', 'enps_custom_settings' );

}
add_action( 'admin_menu', 'enps_add_admin_page' );

function enps_custom_settings() {
    // Contact Form Options
    register_setting('enps-contact-options', 'activate_contact');
    
    add_settings_section('enps-contact-section', 'Contact Form', 'enps_contact_section', 'enps');

    add_settings_field('activate-form', 'Activate Contact Form', 'enps_activate_contact', 'enps', 'enps-contact-section');

    // Logo Options
    //register_setting('enps-logo-options', 'logo');
    register_setting('enps-logo-options', 'activate_logo');

    add_settings_section('enps-logo-section', 'Custom Logo options', 'enps_logo_section', 'enps');

    add_settings_field('enps-activate-logo', 'Activate Logo', 'enps_activate_logo', 'enps', 'enps-logo-section');
    //add_settings_field('enps-logo', 'Logo', 'enps_logo', 'enps', 'enps-logo-section');
}

function enps_contact_section() {
    echo '<p>Activate and Deactivate the Built-In Contact Form.</p><p>Use this shortcode to activate the Contact Form inside a Page or a Post:</p><code>[contact_form]</code>';
}

function enps_activate_contact() {
    $options = get_option('activate_contact');
    $checked = (@$options == 1 ? 'checked' : '');
    echo '<label><input type="checkbox" id="activate_contact" name="activate_contact" value="1" ' .$checked.'/>Activate the Contact Form</label>';
}

function enps_logo_section() {
    echo '<p>Activate and Deactivate the Custom Logo option</p>';
}

function enps_activate_logo() {
    $options = get_option('activate_logo');
    $checked = (@$options == 1 ? 'checked' : '');
    echo '<label><input type="checkbox" id="activate_logo" name="activate_logo" value="1" ' .$checked.'/>Activate the Custom Logo</label>';
}

function enps_logo() {
    $picture = esc_attr( get_option( 'logo' ) );
	if( empty($picture) ){
		echo '<button type="button" class="button button-secondary" value="Upload Custom Logo" id="upload-button"><span class="enps-icon-button dashicons-before dashicons-format-image"></span> Upload Custom Logo</button><input type="hidden" id="logo" name="logo" value="" />';
	} else {
		echo '<button type="button" class="button button-secondary" value="Replace Custom Logo" id="upload-button"><span class="enps-icon-button dashicons-before dashicons-format-image"></span> Replace Custom Logo</button><input type="hidden" id="logo" name="logo" value="'.$picture.'" /> <button type="button" class="button button-secondary" value="Remove" id="remove-logo"><span class="enps-icon-button dashicons-before dashicons-no"></span> Remove</button>';
	}
}

// template submenu functions
function enps_theme_create_page() {
	require_once(get_template_directory() . '/inc/templates/enps-admin.php');
}