<?php

/*
@package enpstheme

    =========================
        SHORTCODES
    =========================
*/


// Projects shortcode
function enps_projects( $atts, $content = null ) {
	
	//[projects]
	
	//get the attributes
	$atts = shortcode_atts(
		array(),
		$atts,
		'projects'
	);
    
    $myQuery = new WP_Query(array('post_type' => 'enps-project'));

    ob_start();
    if ($myQuery->have_posts()) : 
        echo '<div class="project-wrapper">';
        while ($myQuery->have_posts()) : $myQuery->the_post();
            get_template_part('template-parts/content', 'project');
        endwhile;  
        wp_reset_postdata(); 
        echo '</div>';
    endif;
    return ob_get_clean();
}
add_shortcode( 'projects', 'enps_projects' );