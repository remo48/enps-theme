<?php
/*

    @package enpstheme

*/

get_header(); ?>
        
    <div id="primary" class="content-area">
        
        <main id="main" class="site-main" role="main">
            <div id="content">
            
            <?php 
                if(have_posts()):
            ?>

            <header class="archive-header">
                <?php the_archive_title('<h1 class="archive-title">', '</h1>'); ?>
            </header>

            <?php
                    while(have_posts()): the_post();
                        get_template_part('template-parts/content', 'archive');
                    endwhile;
                endif;
            ?>

            </div>
        </main>
    </div>


<?php get_footer(); ?>