<?php

/*
@package enpstheme

-- Single Post Format
*/

?>

<article id="post-<?php the_ID(); ?>" <?php post_class('blog-post'); ?>>
        
    <header class="entry-header">

        <div class="entry-meta">
            <?php echo enps_posted_meta();?>
        </div>
        
        <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
        
        <?php if( has_post_thumbnail() ): ?>
            
            <div class="standard-featured"><?php the_post_thumbnail(); ?></div>
            
        <?php endif; ?>
    </header>
    
    <div class="entry-content">
        <?php the_content(); ?>

        <div class="entry-link">
            <div class="button-container">
                <a href="<?php echo get_permalink( get_option( 'page_for_posts' ) );?>" class="btn"><?php _e( 'Retourner');?></a>
            </div>

        </div>
    </div>


</article>