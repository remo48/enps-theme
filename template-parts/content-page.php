<?php

/*
@package enpstheme

-- Page Post Format
*/

?>

<article id="post-<?php the_ID(); ?>" <?php post_class('page'); ?>>
        
    <?php the_content(); ?>

</article>