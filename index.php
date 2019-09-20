<?php
/*

    @package enpstheme

*/

get_header();
get_sidebar(); ?>
    
    <div id="primary" class="content-area">
        
        <main id="main" class="site-main" role="main">
            
            <div class="post-container">
                <?php 
                    if(have_posts()):
                        while(have_posts()): the_post();
                            get_template_part('template-parts/content');
                        endwhile;
                    endif;
                ?>

            </div>

            <div class="button-container text-center">
                <a href="#" class="btn"><?php _e( 'Plus d\'articles');?></a>
            </div>

        </main>
    </div>


<?php get_footer(); ?>