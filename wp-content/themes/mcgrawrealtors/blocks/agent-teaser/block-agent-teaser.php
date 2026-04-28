<?php
/**
 * Block Name: Agent Teaser
 *
 * Mirrors the hero block structure: chooses a variation and includes the matching partial.
 * Variations: bt, manual, by-location-office.
 *
 * @package McGraw Realtors
 * @since 1.0.0
 */

list( $bst_block_id, $bst_block_fields ) = BaseTheme::defaults( $block['id'] );

// Set the block name for its ID & class from its file name.
$bst_block_name   = $block['name'];
$bst_block_name   = str_replace( 'acf/', '', $bst_block_name );
$bst_block_styles = BaseTheme::convert_to_css( $block );

// Preview thumbnail for the editor.
if ( isset( $block['data']['preview'] ) ) {
	echo '<img src="' . esc_url( get_template_directory_uri() . '/blocks/' . $bst_block_name . '/' . $block['data']['preview'] ) . '" style="width:100%; height:auto;">';
}

// Create align class ("alignwide") from block setting ("wide").
$bst_var_align_class = $block['align'] ? 'align' . $block['align'] : '';

// Get the class name for the block to be used for it.
$bst_var_class_name = isset( $block['className'] ) ? $block['className'] : null;

// Making the unique ID for the block.
$bst_block_html_id = 'block-' . $bst_block_name . '-' . $block['id'];

// Making the unique ID for the block.
if ( $block['name'] ) {
	$bst_block_name = $block['name'];
	$bst_block_name = str_replace( '/', '-', $bst_block_name );
	$bst_var_name   = 'block-' . $bst_block_name;
}

// Block variables.
$bst_at_headline = $bst_block_fields['bst_at_headline'] ?? null;
$bst_at_headline_check = BaseTheme::headline_check($bst_at_headline);
$bst_at_choose_variation = $bst_block_fields['bst_at_choose_variation'] ?? 'bt';
$spacer = $bst_block_fields['spacers'] ?? null;

?>
<?php echo BaseTheme::the_spacer($spacer, 'top'); ?>
<div id="<?php echo esc_attr($bst_block_html_id); ?>"
    class="<?php echo esc_attr(trim($bst_var_align_class . ' ' . $bst_var_class_name . ' ' . $bst_var_name)); ?> block-<?php echo esc_attr($bst_block_name); ?>"
    style="<?php echo esc_attr($bst_block_styles); ?>">
	<?php
    if($bst_at_choose_variation === 'bt'):
		include 'part/bt.php';
	endif;
    if($bst_at_choose_variation === 'manual'):
		include 'part/manual.php';
	endif;
    if($bst_at_choose_variation === 'by-location-office'):
        include 'part/by-location-office.php';
	endif;
	?>
</div>
<?php echo BaseTheme::the_spacer($spacer, 'bottom'); ?>