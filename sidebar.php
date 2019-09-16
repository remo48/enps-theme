<?php
/*

    @package enpstheme

*/

if ( ! is_active_sidebar('enps-sidebar')) {
    return;
}
?>

<aside id="secondary" class="widget-area" role="complementary">

    <?php dynamic_sidebar('enps-sidebar'); ?>

</aside>