<?php
    /*
        This is the template for the header

        @package enpstheme
    */
?>
    </div><!-- main-content -->

    <footer id="colophon" class="site-footer">
        <div class="row">
            <div class="col">
                <?php if (has_nav_menu('footer')): ?>
                    <nav>
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'footer',
                            'menu_class'     => 'footer-nav',
                            'depth'          => 1
                        ));
                        ?>
                    </nav>
                <?php endif; ?>        
            </div>
    
            <div class="col">
                <aside class="widget-area" role="complementary">
                    <?php if (is_active_sidebar('enps-footer')) {
                        dynamic_sidebar('enps-footer');
                    }
                    ?>
                </aside>
            </div>
        </div>
    </footer>
</div> <!-- container -->
<?php wp_footer() ?>

</body>
</html>