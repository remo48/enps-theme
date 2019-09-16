<?php

/*
@package enpstheme

-- Standard Post Format
*/

?>

<article id="post-<?php the_ID(); ?>" <?php post_class('project'); ?>>
    <div class="project-header">
        <?php the_title('<h2>', '</h2>'); ?>
    </div>    

    <div class="project-content">
        <?php the_content(); ?>
    </div>


</article>