<h1>ENPS Theme Options</h1>
<?php settings_errors();?>

<form action="options.php" method="post">
    <?php 
    settings_fields('enps-contact-options');
    do_settings_sections('enps');
    ?>

    <h2>ENPS Projects</h2>
    <p>Use this shortcode to display the Projects in a Page or a Post</p>
    <code>[projects]</code>

    <?php submit_button(); ?>
</form>
