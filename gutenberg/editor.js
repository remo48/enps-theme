
wp.domReady( () => {
    /* custom block styles */

    wp.blocks.unregisterBlockStyle( 'core/button', 'default' );
	wp.blocks.unregisterBlockStyle( 'core/button', 'outline' );
    wp.blocks.unregisterBlockStyle( 'core/button', 'squared' );
    wp.blocks.unregisterBlockStyle( 'core/button', 'fill' );
    
    wp.blocks.registerBlockStyle( 'core/heading', {
        name: 'default',
        label: 'Default',
        isDefault: true,
    });
    
    wp.blocks.registerBlockStyle( 'core/heading', {
        name: 'enum',
        label: 'Enumerate',
        isDefault: false,
    });
    
    wp.blocks.registerBlockStyle( 'core/button', {
        name: 'enps-button',
        label: 'ENPS',
        isDefault: true,
    });

    wp.blocks.registerBlockStyle( 'core/button', {
        name: 'enps-button-small',
        label: 'ENPS Small',
        isDefault: false,
    });
    
    wp.blocks.registerBlockStyle( 'core/image', {
        name: 'full-width-image',
        label: 'Full Width Image',
        isDefault: false,
    });

    wp.blocks.registerBlockStyle( 'core/list', {
        name: 'dash',
        label: 'Dash',
        isDefault: true,
    });

    /* custom block inspector controls */

    const enableKickerOnBlocks = [ 'core/heading' ];

    const addKickerControlAttribute = ( settings, name ) => {
        // Do nothing if it's another block than our defined ones.
        if ( ! enableKickerOnBlocks.includes( name ) ) {
            return settings;
        }
    
        // Use Lodash's assign to gracefully handle if attributes are undefined
        settings.attributes = lodash.assign( settings.attributes, {
            isEnabledKicker: {
                type: 'boolean',
                default: false,
            },

            customKicker: {
                type: 'string',
                default: '',
            }
        } );
    
        return settings;
    };

    wp.hooks.addFilter( 'blocks.registerBlockType', 'enps/attribute/kicker', addKickerControlAttribute );

    const { createHigherOrderComponent } = wp.compose;
    const { cloneElement, Fragment } = wp.element;
    const { InspectorControls } = wp.editor;
    const { PanelBody, CheckboxControl, TextControl} = wp.components;

    var el = wp.element.createElement;

    const withKickerControl = createHigherOrderComponent( ( BlockEdit ) => {
        return ( props ) => {
            if ( ! enableKickerOnBlocks.includes( props.name ) ) {
                return el(
                    Fragment, {},
                    el( BlockEdit, props)
                )
            }
    
            const { isEnabledKicker, customKicker } = props.attributes;
    
    
            return (
                el( Fragment, {},
                    isEnabledKicker && el('div', {className: 'enps-kicker'}, customKicker),
                    el(BlockEdit, props),
                    el(InspectorControls, {},
                        el(PanelBody,
                            {
                                title: 'Kicker Control',
                                initialOpen: 'true',
                            },
                            el(CheckboxControl, 
                                {
                                    label: 'Activate Kicker',
                                    checked: isEnabledKicker,
                                    onChange: (selectedKicker) => {
                                        props.setAttributes({ isEnabledKicker: selectedKicker});
                                    }

                                }
                            ),
                            isEnabledKicker && el(TextControl,
                                {
                                    label: 'Custom Kicker',
                                    value: customKicker,
                                    onChange: (newKicker) => {
                                        props.setAttributes( {customKicker: newKicker} );
                                    }
                                }
                            ),
                        )
                    )
                )
            );
        };
    }, 'withKickerControl' );
    
    wp.hooks.addFilter( 'editor.BlockEdit', 'enps/with-kicker-control', withKickerControl );

    const addKickerProps = ( saveElement, blockType, attributes ) => {
        // Do nothing if it's another block than our defined ones.
        if ( ! enableKickerOnBlocks.includes( blockType.name ) ) {
            return saveElement;
        }
    
        const { isEnabledKicker, customKicker } = attributes;

        if ( isEnabledKicker ) {
            return el('div', {className: "enps-has-kicker"}, 
                [isEnabledKicker && el('div', {className: 'enps-kicker'}, customKicker), 
                saveElement]
            )
        }
        
        return saveElement;
    };
    
    wp.hooks.addFilter( 'blocks.getSaveElement', 'enps/addKickerProps', addKickerProps );

} );
