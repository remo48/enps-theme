( function( blocks, element, editor) {
 
	const el = element.createElement;
    const { registerBlockType } = blocks; 

    const { InnerBlocks, 
            InspectorControls, 
            withColors, 
            PanelColorSettings, 
            getColorClassName
    } = editor;

    const {Fragment} = element;

    /* Container Block */

    registerBlockType( 'enps/coloumns', {
        
        
        title: 'Coloumns',
        icon: 'editor-table',
        category: 'enps-blocks',
        keywords: ['coloumns', 'enps'],
        
        edit: function(props) {
            return (
                el( Fragment, {},
                    el( 'div', { className: props.className},
                        el( InnerBlocks, {})
                    )
                )
            );
        },

        save: function(props) {

            var bgClass = getColorClassName('background-color', props.attributes.backgroundColor);

            var bgClasses = bgClass || '';

            var bgStyle = {
                backgroundColor: bgClass ? undefined : props.attributes.customBackgroundColor,
            }

            console.log(props.attributes.customBackgroundColor);

            return (
                el( 'div', { className: bgClasses, style: bgStyle },
                    el('div', {className: 'content-wrapper'},
                        el(InnerBlocks.Content, {})
                    )
                )
            );
        }
    });
 
} )(
	window.wp.blocks,
    window.wp.element,
    window.wp.editor,
);