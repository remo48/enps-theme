const {__} = wp.i18n;
const { registerBlockStyle, unregisterBlockStyle } = wp.blocks;


registerBlockStyle( 'core/heading', {
    name: 'default',
    label: __('Default'),
    isDefault: true,
});

registerBlockStyle( 'core/heading', {
    name: 'enum',
    label: __('Enumerate'),
    isDefault: false,
});

registerBlockStyle( 'core/button', {
    name: 'enps-button',
    label: __('ENPS'),
    isDefault: true,
});