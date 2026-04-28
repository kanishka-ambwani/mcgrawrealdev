<?php
/**
 * Blocks related functions
 *
 * @link
 *
 * @package McGraw Realtors
 * @since 1.0.0
 */

namespace BaseTheme\Blocks;

use BaseTheme;

/**
 * Template Class For Blocks
 *
 * Template Class
 *
 * @category Setting_Class
 * @package  McGraw Realtors
 */
class WP_Theme_Blocks {
	/**
	 * Define class Constructor
	 **/
	public function __construct() {
		add_action( 'init', array( $this, 'register_acf_blocks' ) );
	}

	/**
	 * A function in which all acf blocks are registered
	 *
	 *  @return void
	 */
	public function register_acf_blocks() {

		register_block_type( BASETHEME_BLOCK_DIR . '/section-container' );

		// Register a block - Hero.
		self::register_acf_block('hero');

		// Register a block - FAQs.
		self::register_acf_block('faq', true);

		// Register a block - Stats.
		self::register_acf_block('stats', true);

		// Register a block - Icon Grid.
		self::register_acf_block('icon-grid', true);

		// Register a block - Image Alongside Text.
		self::register_acf_block('image-alongside-text', true);

		// Register a block - Midpage CTA.
		self::register_acf_block('midpage-cta', true);

		// Register a block - Block Quote.
		self::register_acf_block('block-quote', true);

		// Register a block - Theme Quote.
		self::register_acf_block('theme-quote', true);

		// Register a block - Theme Form.
		self::register_acf_block('theme-form', true);

		// Register a block - Agent Teaser.
		self::register_acf_block('agent-teaser', true);

		// Register a block - Logo Grid.
		self::register_acf_block('logo-grid', true);

		// Register a block - CTA Tiles.
		self::register_acf_block('cta-tiles', true);

		// Register a block - Image Gallery.
		self::register_acf_block('image-gallery', true);

		// Register a block - Timeline.
		self::register_acf_block('timeline', true);

		// Register a block - Theme Video.
		self::register_acf_block('theme-video', true);

		// Register a block - Contact Info.
		self::register_acf_block('contact-info', true);

	}


	/**
	 * A function which is used to register a block
	 *
	 * @param string  $block_name is the name of the block.
	 * @param boolean $has_script is boolean value that determines if block need to include script or not.
	 * @param array   $block_scripts is array to use when need external file in the block.
	 *
	 *  @return void
	 */
	protected static function register_acf_block( $block_name = null, $has_script = false, $block_scripts = null ) {
		if ( $has_script ) {
			$block_script_order = array( 'jquery' );
			$dependencies       = array();
			if ( $block_scripts ) {
				$dependencies = BaseTheme::register_scripts( $block_scripts );
			}
			$block_script_order = array_merge( $block_script_order, $dependencies );
			BaseTheme::register_script(
				'blocks/' . $block_name . '/' . $block_name . '.js',
				$block_script_order,
				args:array(
					'in_footer' => true,
					'strategy'  => 'defer',
				),
			);

			// Register block styles.
			$block_dir_url  = get_template_directory_uri() . '/blocks/' . $block_name;
			$block_dir_path = get_template_directory() . '/blocks/' . $block_name;
			$css_file       = $block_dir_path . '/' . $block_name . '.css';

			if ( file_exists( $css_file ) ) {
				wp_register_style(
					'wp-theme-' . $block_name,
					$block_dir_url . '/' . $block_name . '.css',
					array(),
					filemtime( $css_file )
				);
			}
		}

		register_block_type(
			BASETHEME_BLOCK_DIR . '/' . $block_name,
			array(
				'supports' => array(
					'anchor' => true,
				),
			)
		);
	}
}
new WP_Theme_Blocks();