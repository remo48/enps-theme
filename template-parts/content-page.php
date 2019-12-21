<?php

/*
@package enpstheme

-- Page Post Format
*/

?>

<article id="post-<?php the_ID(); ?>" <?php post_class('page'); ?>>
    <div class="page-content">
        <?php the_content(); ?>
    </div>     

</article>