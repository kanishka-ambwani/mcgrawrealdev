<?php
/**
 * Block Visibility Toggle
 * Description: Adds a show/hide toggle option to all Gutenberg blocks.
 *
 * @package McGraw Realtors
 * @since 1.0.0
 */

namespace BaseTheme\BlockVisibility;

/**
 * Template Class For Block Visibility Toggle
 *
 * Template Class
 *
 * @category Block_Visibility_Class
 * @package  McGraw Realtors
 */
class WP_Theme_Block_Visibility_Toggle {
	/**
	 * Define class Constructor
	 **/
	public function __construct() {
		add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_block_editor_assets_callback' ) ); 
		add_filter( 'render_block', array( $this, 'filter_render_block' ), 10, 2 );
	}

	/**
	 * Enqueue Block Editor Assets
	 *
	 * @return void
	 */
	public function enqueue_block_editor_assets_callback() {
		wp_enqueue_script(
			'block-visibility-toggle',
			get_template_directory_uri() . '/assets/src/js/block-visibility-toggle/block-visibility-toggle.js',
			array( 'wp-blocks', 'wp-element', 'wp-compose', 'wp-editor', 'wp-components', 'wp-edit-post', 'wp-block-editor' ),
			filemtime( get_template_directory() . '/assets/src/js/block-visibility-toggle/block-visibility-toggle.js' )
		);
	}
	/**
	 * Filter block rendering on frontend
	 *
	 * @param string $block_content The block content.
	 * @param array  $block         The block data.
	 * @return string
	 */
	public function filter_render_block( $block_content, $block ) {
		if ( isset( $block['attrs']['showBlock'] ) && $block['attrs']['showBlock'] === false ) {
			return ''; // Hide block if toggle is off
		}
		return $block_content;
	}
	
}
new WP_Theme_Block_Visibility_Toggle();
