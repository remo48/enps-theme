<?php

/*
@package enpstheme

    ==============================
        THEME SUPPORT OPTIONS
    ==============================
*/

add_theme_support('post-thumbnails');

/* Activate Nav Menu Option */
function enps_register_nav_menu() {
    register_nav_menus(array(
        'primary'   => __('Primary Navigation Menu'),
        'footer'    => __('Footer Navigation Menu')
    ));
}
add_action('after_setup_theme', 'enps_register_nav_menu');

$logo = get_option('activate_logo');
if (@$logo == 1) {
    add_theme_support( 'custom-logo' );
}


/*
    ==============================
        SIDEBAR FUNCTIONS
    ==============================
*/

function enps_sidebar_init() {
    register_sidebar(
        array(
			'name' => esc_html__( 'Enps Sidebar', 'enpstheme'),
			'id' => 'enps-sidebar',
			'description' => 'Blog Right Sidebar',
			'before_widget' => '<section id="%1$s" class="enps-widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h2 class="enps-widget-title">',
			'after_title' => '</h2>'
		)
    );
}
add_action('widgets_init', 'enps_sidebar_init');

/*
    ==============================
        SIDEBAR FUNCTIONS
    ==============================
*/

function enps_footer_init() {
    register_sidebar(
        array(
			'name' => esc_html__( 'Enps Footer', 'enpstheme'),
			'id' => 'enps-footer',
			'description' => 'Footer Widget Area',
			'before_widget' => '<section id="%1$s" class="enps-widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h2 class="enps-widget-title">',
			'after_title' => '</h2>'
		)
    );
}
add_action('widgets_init', 'enps_footer_init');

/*
    ==============================
        BLOG LOOP CUSTOM FUNCTIONS
    ==============================
*/
function enps_posted_meta() {
    $date = get_the_date('d-m-Y');
    
    $comments_num = get_comments_number_text();
    if( comments_open() ){
	    if( $comments_num == 0 ){
			$comments = __('0 Commentaire');
		} elseif ( $comments_num > 1 ){
			$comments= $comments_num . __(' Commentaires');
		} else {
			$comments = __('1 Commentaire');
		}
		$comments = '<a class="comments-link" href="' . get_comments_link() . '">'. $comments .'</a>';
	} else {
		$comments = __('Les commentaires sont fermés');
    }
    
    $categories = get_the_category();
    $separator = ', ';
    $output = '';
    $i = 1;
    if (!empty($categories)):
        foreach ($categories as $category):
            if ($i > 1): 
                $output .= $separator;
            endif;
        $output .= '<a href="'.esc_url(get_category_link($category->term_id)).'" alt="'.esc_attr('View all posts in%s', $category->name).'">'.esc_html($category->name).'</a>';
        ++$i;
        endforeach;
    endif;

    return '<span class="posted-on">' . $date . '</span> / <span class=entry-categories>' . $output . '</span>';
}

function enps_get_attachment($num = 1) {
    $output = '';
	if( has_post_thumbnail() && $num == 1 ): 
		$output = wp_get_attachment_url( get_post_thumbnail_id( get_the_ID() ) );
	else:
		$attachments = get_posts( array( 
			'post_type' => 'attachment',
			'posts_per_page' => $num,
			'post_parent' => get_the_ID()
		) );
		if( $attachments && $num == 1 ):
			foreach ( $attachments as $attachment ):
				$output = wp_get_attachment_url( $attachment->ID );
            endforeach;
        elseif($attachments && $num > 1):
            $output = $attachments;
		endif;
		
		wp_reset_postdata();
		
	endif;
	
	return $output;
}

/*
    ==============================
        GUTENBERG EDITOR
    ==============================
*/

add_theme_support( 'editor-color-palette', array(
    array(
        'name' => __( 'white', 'enps'),
        'slug' => 'white',
        'color' => '#fff',
    ),
    array(
        'name' => __( 'black', 'enps'),
        'slug' => 'black',
        'color' => '#000',
    ),
    array(
        'name' => __( 'brown', 'enps'),
        'slug' => 'brown',
        'color' => '#DEC2A0',
    ),
    array(
        'name' => __( 'red', 'enps'),
        'slug' => 'red',
        'color' => '#f85c55',
    ),
    array(
        'name' => __( 'green', 'enps'),
        'slug' => 'green',
        'color' => '#69BFAC',
    ),
    array(
        'name' => __( 'blue', 'enps'),
        'slug' => 'blue',
        'color' => '#6C8CE0',
    ),
) );

add_theme_support('disable-custom-font-sizes');

add_theme_support( 'editor-styles' );
add_editor_style( 'css/style-editor.css' );

function enps_block_category( $categories, $post ) {
	return array_merge(
		$categories,
		array(
			array(
				'slug' => 'enps-blocks',
				'title' => __( 'ENPS', 'enps-blocks' ),
			),
		)
	);
}
add_filter( 'block_categories', 'enps_block_category', 10, 2);


/*
    ==============================
        INFINITE SCROLL (MAKES USE OF JETPACK PLUGIN)
    ==============================
*/

add_theme_support( 'infinite-scroll', array(
    'container' => 'content',
    'type' => 'click',
    'render' => 'enps_infinite_scroll_render',
   ) );

function enps_infinite_scroll_render() {
    if(have_posts()):
        while(have_posts()): the_post();
            get_template_part('template-parts/content', get_post_format());
        endwhile;
    endif;
}