( function( blocks, element, editor) {
 
	const el = element.createElement;
    const { registerBlockType } = blocks; 

    const { InnerBlocks, 
            InspectorControls, 
            withColors, 
            PanelColorSettings, 
            getColorClassName,
            RichText,
    } = editor;

    const {Fragment} = element;

    /* Container Block */

    registerBlockType( 'enps/teaser', {
        
        
        title: 'Teaser',
        icon: 'editor-table',
        category: 'enps-blocks',
        keywords: ['teaser', 'enps'],
        
        attributes: {
            backgroundColor: {
                type: 'string',
            },
            customBackgroundColor: {
                type: 'string',
            },
            title: {
                type: 'array',
                source: 'children',
                selector: 'h3',
            },
            text: {
                type: 'array',
                source: 'children',
                selector: 'p',
            },
            button_text: {
                type: 'string',
            },
        },
        
        edit: withColors('backgroundColor')( function(props) {

            function onChangeTitle (newTitle) {
                props.setAttributes( {title: newTitle} );
            }

            function onChangeLink (newLink) {
                props.setAttributes( {text: newLink} );
            }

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
                        el(InnerBlocks,
                            {
                                allowedBlocks: [ 'core/paragraph', 'core/heading', 'core/button'],
                                template: [ 
                                    ['core/heading', {align: 'center',
                                                      level: '3'}], 
                                    ['core/paragraph', {align: 'center',
                                                        fontSize: 'medium'}], 
                                    ['core/button', {align: 'center'}] 
                                ]
                            }
                        ),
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
                    el('div', {className: 'teaser'},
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