( function( blocks, element, editor) {
 
	const el = element.createElement;
    const { registerBlockType } = blocks; 

    const { InnerBlocks, 
            InspectorControls, 
            withColors, 
            PanelColorSettings, 
            getColorClassName,
            ToggleControl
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
            isSmall: {
                type: 'boolean'
            },
        },
        
        edit: withColors('backgroundColor')( function(props) {  

            var bgClass = (( props.backgroundColor.class || '') + ' ' + props.className).trim();

            var bgStyle = {
                backgroundColor: props.backgroundColor.color,
                padding: '10px',
            };

            const inspectCtrl = 
                el( InspectorControls, {},
                    el( PanelColorSettings, {
                        title: 'Background Color Options',
                        colorSettings: [{
                            value: props.backgroundColor.color,
                            label: 'Background Color',
                            onChange: props.setBackgroundColor,
                        }]
                    }),
                    el( ToggleControl , {
                        title: 'Teaser size',
                        isSmall: {
                            value: props.isSmall,
                            label: 'Small',
                            onChange: (newSize) => {props.setAttribute({isSmall: newSize});}
                        }
                    })
                )

            // if (props.isSmall) {
            //     return (
            //         el( Fragment, {},
            //             el( InspectorControls, {},
            //                 el( PanelColorSettings, {
            //                     title: 'Background Color Options',
            //                     colorSettings: [{
            //                         value: props.backgroundColor.color,
            //                         label: 'Background Color',
            //                         onChange: props.setBackgroundColor,
            //                     }]
            //                 }),
            //                 el( ToggleControl , {
            //                     title: 'Teaser size',
            //                     isSmall: {
            //                         value: props.isSmall,
            //                         label: 'Small',
            //                         onChange: (newSize) => {props.setAttribute({isSmall: newSize});}
            //                     }
            //                 })
            //             ),

            //             el( 'div', { className: bgClass, style: bgStyle},
            //                 el(InnerBlocks,
            //                     {
            //                         template: [
            //                             ['core/heading', {align: 'center',
            //                                             level: '4'}], 
            //                             ['core/paragraph', {fontSize: 'small'}], 
            //                             ['core/button', {align: 'center'}] 
            //                         ]
            //                     }
            //                 ),
            //             )
            //         )
            //     );
            // } else {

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
                            }),
                            // el( PanelBody, {title: 'Teaser Size', initialOpen = true},
                            //     el (PanelRow, {}, 
                            //         el( ToggleControl , {
                            //             label: 'Teaser size',
                            //             value: props.attributes.isSmall,
                            //             onChange: (newSize) => {props.setAttribute({isSmall: newSize});}
                            //         })
                            //     )
                            // )
                        ),

                        el( 'div', { className: bgClass, style: bgStyle},
                            el(InnerBlocks,
                                {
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
            // }
        }),

        save: function(props) {

            var bgClass = getColorClassName('background-color', props.attributes.backgroundColor);

            var bgClasses = bgClass || '';

            var bgStyle = {
                backgroundColor: bgClass ? undefined : props.attributes.customBackgroundColor,
            }

            return (
                el( 'div', { className: bgClasses, style: bgStyle },
                    el('hr', {className: 'wp-block-separator'}),
                    el('div', {className: 'teaser-content'},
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