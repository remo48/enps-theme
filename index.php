<?php
/*

    @package enpstheme

*/

get_header();
get_sidebar(); ?>
    
    <div id="primary" class="content-area">
        
        <main id="main" class="site-main" role="main">
            
            <?php 
                if(have_posts()):
                    while(have_posts()): the_post();
                        get_template_part('template-parts/content');
                    endwhile;
                endif;
            ?>

        </main>
    </div>


<?php get_footer(); ?>