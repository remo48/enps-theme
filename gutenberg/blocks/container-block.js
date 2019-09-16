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

    registerBlockType( 'enps/container', {
        
        
        title: 'Container',
        icon: 'editor-table',
        category: 'enps-blocks',
        keywords: ['container', 'enps'],
        
        attributes: {
            backgroundColor: {
                type: 'string',
            },
            customBackgroundColor: {
                type: 'string',
            },
        },
        
        edit: withColors('backgroundColor')( function(props) {

            var bgClass = (( props.backgroundColor.class || '') + ' ' + props.className).trim();

            var bgStyle = {
                backgroundColor: props.backgroundColor.color,
                padding: '10px',
            };

            return (
                el( Fragment, {},
                    el( InspectorControls, {},
                        el( PanelColorSettings, {
                            title: 'Background Color Options',
                            colorSettings: [{
                                value: props.backgroundColor.color,
                                label: 'Background Color',
                                onChange: props.setBackgroundColor,
                            }]
                        })
                    ),

                    el( 'div', { className: bgClass, style: bgStyle},
                        el( InnerBlocks, {})
                    )
                )
            );
        }),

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