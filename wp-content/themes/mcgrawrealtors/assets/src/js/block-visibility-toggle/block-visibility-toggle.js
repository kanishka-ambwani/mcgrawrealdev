console.log('Block Visibility Toggle JS loaded');

const { addFilter } = wp.hooks;
const { createHigherOrderComponent } = wp.compose;
const { Fragment } = wp.element;
const { InspectorControls } = wp.blockEditor || wp.editor;
const { PanelBody, ToggleControl } = wp.components;

// Add the attribute to all blocks
addFilter('blocks.registerBlockType', 'block-visibility-toggle/attribute', (settings) => {
    // Only add to ACF blocks
    if (!settings.name || !settings.name.startsWith('acf/')) {
        return settings;
    }

    // Exclude section-container if it's somehow ACF
    if (settings.name === 'basethemepack/section-container') {
        return settings;
    }

    if (!settings.attributes) {
        settings.attributes = {};
    }

    settings.attributes.showBlock = {
        type: 'boolean',
        default: true,
    };

    return settings;
});

// Add toggle control to block sidebar
const withToggleControl = createHigherOrderComponent((BlockEdit) => {
    return function (props) {
        const { attributes, setAttributes, name } = props;

        // Only add to ACF blocks
        if (!name.startsWith('acf/')) {
            return wp.element.createElement(BlockEdit, props);
        }

        // Exclude section-container
        if (name === 'basethemepack/section-container') {
            return wp.element.createElement(BlockEdit, props);
        }

        if (typeof attributes.showBlock === 'undefined') {
            return wp.element.createElement(BlockEdit, props);
        }

        return wp.element.createElement(
            Fragment,
            {},
            wp.element.createElement(BlockEdit, props),
            wp.element.createElement(
                InspectorControls,
                {},
                wp.element.createElement(
                    PanelBody,
                    { title: 'Visibility Settings', initialOpen: true },
                    wp.element.createElement(ToggleControl, {
                        label: 'Show Block',
                        checked: attributes.showBlock,
                        onChange: (value) => setAttributes({ showBlock: value }),
                    })
                )
            )
        );
    };
}, 'withToggleControl');

addFilter('editor.BlockEdit', 'block-visibility-toggle/with-toggle-control', withToggleControl);

// Conditionally hide block in editor if toggle is off
addFilter('blocks.getSaveContent.extraProps', 'block-visibility-toggle/save-content', (extraProps, blockType, attributes) => {
    // Only apply to ACF blocks
    if (!blockType.name || !blockType.name.startsWith('acf/')) {
        return extraProps;
    }

    // Exclude section-container
    if (blockType.name === 'basethemepack/section-container') {
        return extraProps;
    }

    if (attributes.showBlock === false) {
        extraProps.style = { display: 'none' };
    }
    return extraProps;
});

// Conditionally hide block in editor if toggle is off
addFilter('blocks.getSaveContent.extraProps', 'block-visibility-toggle/save-content', (extraProps, blockType, attributes) => {
    if (attributes.showBlock === false) {
        extraProps.style = { display: 'none' };
    }
    return extraProps;
});
