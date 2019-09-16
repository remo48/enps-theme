<h1>ENPS Contact Form</h1>
<?php settings_errors();?>

<p>Use this shortcode to activate the Contact Form inside a Page or a Post</p>
<code>[contact_form]</code>

<form action="options.php" method="post">
    <?php 
    settings_fields('enps-contact-options'); 
    do_settings_sections('enps_theme_contact');
    submit_button();
    ?>
</form>