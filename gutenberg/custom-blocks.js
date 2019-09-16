( function( blocks, element, editor, components ) {
 
	const el = element.createElement;
    const { registerBlockType } = blocks; 

    const { InnerBlocks, 
            InspectorControls, 
            withColors, 
            PanelColorSettings, 
            getColorClassName
    } = editor;

    const {Fragment} = element;
    const {TextControl, ToggleControl, Panel, PanelBody, PanelRow} = components;
    
    /* Contact Form Block */
 
	registerBlockType( 'enps/contact-form', {
        title: 'Contact Form',
        icon: 'email',
        category: 'enps-blocks',
        keywords: ['contact', 'form', 'enps'],
        edit: function(props) {
            return (
                el( 'div', { className: props.className },
                    el( 'form', { className: 'contact-form' },
                        el( 'p', {}, 'Contactez-nous'),
                        el( 'label', { 'for' : 'fullname'}, 'Nom: '),
                        el( 'input', { 'type': 'text', 'name' : 'fullname'} ),
                        el( 'label', { 'for' : 'email'}, 'E-Mail: '),
                        el( 'input', { 'type': 'email', 'name' : 'email'} ),
                        el( 'label', { 'for' : 'message'}, 'Message: '),
                        el( 'input', { 'type': 'textfield', 'name' : 'message'} ),
                        el( 'button', {}, 
                            'Subscribe' 
                        )
                    )
                )
            );
        },
        save: function(props) {
            return (
                el( 'div', { className: props.className },
                    el( 'form', { className: 'contact-form' },
                        el( 'p', {}, 'Contactez-nous'),

                        el( 'label', { 'for' : 'fullname'}, 'Nom: '),
                        el( 'input', { 'type': 'text', 'name' : 'fullname', 'id' : 'fullname'} ),

                        el( 'label', { 'for' : 'email'}, 'E-Mail: '),
                        el( 'input', { 'type': 'email', 'name' : 'email', 'id' : 'email'} ),

                        el( 'label', { 'for' : 'message'}, 'Message: '),
                        el( 'textarea', { 'name' : 'message', 'id' : 'message'} ),

                        el( 'button', {}, 
                            'Subscribe' 
                        )
                    )
                )
            );
        }
    });

    /* latest Post Block */

    registerBlockType( 'enps/latest-posts', {
        title: 'Latest Posts',
        icon: 'email',
        category: 'enps-blocks',
        keywords: ['posts', 'latest', 'enps'],
        edit: function(props) {
            return (
                el( 'div', { className: props.className },
                    'latest posts'
                )
            );
        },
        save: function(props) {
            return (
                el( 'div', { className: props.className },
                
                )
            );
        }
    });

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
                            colorSettings: {
                                value: props.backgroundColor.color,
                                label: 'Background Color',
                                onChange: props.setBackgroundColor,
                            }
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

            var bgStyles = {
                backgroundColor: bgClass ? undefined : props.attributes.customBackgroundColor,
            }

            console.log(props.attributes.customBackgroundColor);

            return (
                el( 'div', { className: bgClasses, style: bgStyles },
                    el(InnerBlocks.Content, {})
                )
            );
        }
    });
 
} )(
	window.wp.blocks,
    window.wp.element,
    window.wp.editor,
    window.wp.components,
);