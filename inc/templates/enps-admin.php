<h1>ENPS Theme Options</h1>
<?php settings_errors();?>

<h2>ENPS Projects</h2>
<p>Use this shortcode to display the Projects in a Page or a Post</p>
<code>[projects]</code>

<form action="options.php" method="post">
    <?php 
    settings_fields('enps-contact-options');
    settings_fields('enps-logo-options');
    do_settings_sections('enps');
    submit_button();
    ?>
</form>
