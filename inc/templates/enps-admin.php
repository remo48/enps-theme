<h1>ENPS Theme Options</h1>
<?php settings_errors();?>
<form action="options.php" method="post">
    <?php 
    settings_fields('enps-settings-group'); 
    do_settings_sections('enps');
    submit_button();
    ?>
</form>