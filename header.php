<?php
    /*
        This is the template for the header

        @package enpstheme
    */
?>
<!DOCTYPE html>
<html <?php language_attributes();?>>
    <head>
        <meta charset="<?php bloginfo('charset');?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php bloginfo('name'); wp_title();?></title>
        <meta name="description" content="<?php bloginfo('description')?>">
        <link rel="profile" href="http://gmgp.org/xfn/11">
        <?php if (is_singular() && pings_open(get_queried_object())): ?>
            <link rel="pingback" href="<?php bloginfo('pingback_url')?>">
        <?php endif ?>
        <?php wp_head() ?>
    </head>

<body <?php body_class(); ?>>
    <div class="container">
        
        <header class="site-header">


                <div class="site-header-wrapper">
                    
                    <div class="hidden-laptop site-header-spacer"></div>
                    
                    <div class="site-header-content">

                        <div class="title">
                            <h1 class="hide"><?php bloginfo('name')?></h1>
                            <a class="hidden-laptop" href="<?php echo home_url();?>"><h2>Enfant Nepalais <br /> Parrainages Scolaires</h2></a>
                            <a class="show-laptop" href="<?php echo home_url();?>"><h2>Enfant Nepalais - Parrainages Scolaires</h2></a>

                            <?php
                            $custom_logo_id = get_theme_mod( 'custom_logo' );
                            $logo = wp_get_attachment_image_src( $custom_logo_id , 'full' );
                            if ( has_custom_logo() ) {
                                    echo '<a href="'. home_url() .'" class="logo"><img src="' . esc_url( $logo[0] ) . '" alt="' . get_bloginfo( 'name' ) . '"></a>';
                            } 
                            ?>  
                        </div>
                        
                        <span class="navbar-toggle" id="js-navbar-toggle">
                            <div class="bar1"></div>
                            <div class="bar2"></div>
                        </span>
                        <nav>
                            <?php 
                                wp_nav_menu(array(
                                    'theme_location'    => 'primary',
                                    'container'         => false,
                                    'menu_id'           => 'js-menu',
                                    'menu_class'        => 'main-nav',
                                    'depth'             => 1
                                ));
                            ?>
                        </nav>

                        <div class="mobile-menu-bg hidden-laptop" id="js-background"></div>
                    </div><!-- site-header-content -->
                </div><!-- site-header-wrapper -->
                
        </header>

        <div class="main-content">

    