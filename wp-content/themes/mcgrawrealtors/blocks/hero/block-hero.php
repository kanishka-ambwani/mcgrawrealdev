<?php
/**
 * Block Name: Hero
 *
 * The template for displaying the custom gutenberg block named Hero.
 *
 * @link https://www.advancedcustomfields.com/resources/blocks/
 *
 * @package McGraw Realtors
 * @since 1.0.0
 */

list( $bst_block_id, $bst_block_fields ) = BaseTheme::defaults( $block['id'] );

// Set the block name for it's ID & class from it's file name.
$bst_block_name   = $block['name'];
$bst_block_name   = str_replace( 'acf/', '', $bst_block_name );
$bst_block_styles = BaseTheme::convert_to_css( $block );
// Set the preview thumbnail for this block for gutenberg editor view.
if ( isset( $block['data']['preview'] ) ) {
	echo '<img src="' . esc_url( get_template_directory_uri() . '/blocks/' . $bst_block_name . '/' . $block['data']['preview'] ) . '" style="width:100%; height:auto;">';
}
// create align class ("alignwide") from block setting ("wide").
$bst_var_align_class = $block['align'] ? 'align' . $block['align'] : '';

// Get the class name for the block to be used for it.
$bst_var_class_name = ( isset( $block['className'] ) ) ? $block['className'] : null;

// Making the unique ID for the block.
$bst_block_html_id = 'block-' . $bst_block_name . '-' . $block['id'];

// Making the unique ID for the block.
if ( $block['name'] ) {
	$bst_block_name = $block['name'];
	$bst_block_name = str_replace( '/', '-', $bst_block_name );
	$bst_var_name   = 'block-' . $bst_block_name;
}

// Block variables.
$bst_hero_headline = $bst_block_fields['bst_hero_headline'] ?? null;
$bst_hero_choose_variation = $bst_block_fields['bst_hero_choose_variation'] ?? null;
$bst_hero_headline_check = BaseTheme::headline_check($bst_hero_headline);


?>
<div id="<?php echo esc_html($bst_block_html_id); ?>" class="<?php echo esc_html($bst_var_align_class . ' ' . $bst_var_class_name . ' ' . $bst_var_name); ?> block-<?php echo esc_html($bst_block_name); ?>"
    style="<?php echo esc_html($bst_block_styles); ?> ">
	<?php 
	if($bst_hero_choose_variation === 'home'):
		include 'part/home.php';
	endif;
	if($bst_hero_choose_variation === 'image-alongside-text'):
		include 'part/image-alongside-text.php';
	endif;
	if($bst_hero_choose_variation === 'text-only'):
		include 'part/text-only.php';
	endif;
	if($bst_hero_choose_variation === 'scroll'):
		include 'part/scroll.php';
	endif;
	if($bst_hero_choose_variation === 'with-form'):
		include 'part/with-form.php';
	endif;
	?>
</div>
