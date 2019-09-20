<?php

/*
@package enpstheme

-- Standard Post Format
*/

?>

<article id="post-<?php the_ID(); ?>" <?php post_class('blog-post'); ?>>
        
    <header class="entry-header">

        <a class="standard-featured-link" href="<?php the_permalink(); ?>">
            <div class="standard-featured"><img src="<?php echo enps_get_attachment()?>"></div>
        </a>

        <div class="entry-meta">
            <?php echo enps_posted_meta();?>
        </div>

        <?php the_title('<h2 class="entry-title"><a href="'. esc_url( get_permalink() ) .'" rel="bookmark">', '</a></h2>'); ?>
</header>

    <div class="entry-content">

        <div class="entry-excerpt">
            <?php the_excerpt(); ?>
        </div>

        <div class="entry-link">
            <div class="button-container">
                <a href="<?php the_permalink();?>" class="btn"><?php _e( 'En lire plus');?></a>
            </div>
        </div>
    </div>


</article>