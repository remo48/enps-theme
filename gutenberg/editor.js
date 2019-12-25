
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

    const kickerOptions = [
        {
            label: 'None',
            value: '',
        },
        {
            label: 'Enumeration',
            value: 'enumeration',
        },
    ];

    const addKickerControlAttribute = ( settings, name ) => {
        // Do nothing if it's another block than our defined ones.
        if ( ! enableKickerOnBlocks.includes( name ) ) {
            return settings;
        }
    
        // Use Lodash's assign to gracefully handle if attributes are undefined
        settings.attributes = lodash.assign( settings.attributes, {
            kicker: {
                type: 'string',
                default: kickerOptions[ 0 ].value,
            },

            customKicker: {
                type: 'string',
                default: kickerOptions[ 0 ].value,
            }
        } );
    
        return settings;
    };

    wp.hooks.addFilter( 'blocks.registerBlockType', 'enps/attribute/kicker', addKickerControlAttribute );

    const { createHigherOrderComponent } = wp.compose;
    const { Fragment } = wp.element;
    const { InspectorControls } = wp.editor;
    const { PanelBody, SelectControl, TextControl} = wp.components;

    var el = wp.element.createElement;

    const withKickerControl = createHigherOrderComponent( ( BlockEdit ) => {
        return ( props ) => {
            // Do nothing if it's another block than our defined ones.
            if ( ! enableKickerOnBlocks.includes( props.name ) ) {
                return el(
                    Fragment, {},
                    el( BlockEdit, props)
                )
            }
    
            const { kicker, customKicker } = props.attributes;
    
            // add has-spacing-xy class to block
            if ( kicker ) {
                props.attributes.className = `has-kicker-${ kicker }`;
            }
    
            return (
                el( Fragment, {},
                    el(BlockEdit, props),
                    el(InspectorControls, {},
                        el(PanelBody,
                            {
                                title: 'Kicker Control',
                                initialOpen: 'true',
                            },
                            el(SelectControl, 
                                {
                                    label: 'Kicker Type',
                                    value: kicker,
                                    options: kickerOptions,
                                    onChange: (selectedKicker) => {
                                        props.setAttributes({ kicker: selectedKicker});
                                    }

                                }
                            ),
                            el(TextControl,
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

    const addKickerProps = ( saveElementProps, blockType, attributes ) => {
        // Do nothing if it's another block than our defined ones.
        if ( ! enableKickerOnBlocks.includes( blockType.name ) ) {
            return saveElementProps;
        }
    
        const margins = {
            enumerate: 'blue',
        };
    
        if ( attributes.kicker in margins ) {
            // Use Lodash's assign to gracefully handle if attributes are undefined
            assign( saveElementProps, { style: { 'color': margins[ attributes.kicker ] } } );
        }
    
        return saveElementProps;
    };
    
    wp.hooks.addFilter( 'blocks.getSaveContent.extraProps', 'enps/get-save-content/extra-props', addKickerProps );
} );
