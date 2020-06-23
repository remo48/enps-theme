( function( blocks, element, data) {
 
    var el = element.createElement,
        registerBlockType = blocks.registerBlockType,
        withSelect = data.withSelect;
 
    registerBlockType( 'enps/recent-posts', {
        title: 'Recent Posts',
        icon: 'grid-view',
        category: 'enps-blocks',

        edit: withSelect( function( select ) {
            return {
                posts: select( 'core' ).getEntityRecords( 'postType', 'post' ),
            };
        } )( function( props ) {
            if ( ! props.posts ) {
                return 'Loading...';
            }
 
            if ( props.posts.length === 0 ) {
                return 'No posts';
            }
            var className = props.className;
            var posts = props.posts.slice(0,4);
 
            return el(
                'ul',
                { className: className},
                posts.map(post => {
                    return el('li', {href: post.link}, post.title.rendered)
                })
            );
        } ),
    } );
 
} )(
	window.wp.blocks,
    window.wp.element,
    window.wp.data,
);