<?php

/**
 * Block Name: Text Columns
 *
 * The template for displaying the custom gutenberg block named Text Columns.
 *
 * @link https://www.advancedcustomfields.com/resources/blocks/
 *
 * @package McGraw Realtors
 * @since 1.0.0
 */

list($bst_block_id, $bst_block_fields) = BaseTheme::defaults($block['id']);

// Set the block name for it's ID & class from it's file name.
$bst_block_name   = $block['name'];
$bst_block_name   = str_replace('acf/', '', $bst_block_name);
$bst_block_styles = BaseTheme::convert_to_css($block);
// Set the preview thumbnail for this block for gutenberg editor view.
if (isset($block['data']['preview'])) {
	echo '<img src="' . esc_url(get_template_directory_uri() . '/blocks/' . $bst_block_name . '/' . $block['data']['preview']) . '" style="width:100%; height:auto;">';
}
// create align class ("alignwide") from block setting ("wide").
$bst_var_align_class = $block['align'] ? 'align' . $block['align'] : '';

// Get the class name for the block to be used for it.
$bst_var_class_name = (isset($block['className'])) ? $block['className'] : null;

// Making the unique ID for the block.
$bst_block_html_id = 'block-' . $bst_block_name . '-' . $block['id'];

if (!empty($block['anchor'])) {
$bst_block_html_id = $block['anchor'];
}

// Making the unique ID for the block.
if ($block['name']) {
	$bst_block_name = $block['name'];
	$bst_block_name = str_replace('/', '-', $bst_block_name);
	$bst_var_name   = 'block-' . $bst_block_name;
}

// Block variables.
$bst_tc_headline = $bst_block_fields['bst_tc_headline'] ?? null;
$bst_tc_headline_check = BaseTheme::headline_check($bst_tc_headline);
$bst_tc_select_columns = $bst_block_fields['bst_tc_select_columns'] ?? 'two';
$bst_tc_repeater = $bst_block_fields['bst_tc_repeater'] ?? null;
$spacer = $bst_block_fields['spacers'];

$variation_class = ($bst_tc_select_columns === 'two') ? 'variation-two-col' : 'variation-three-col';

?>

<?php if (!empty($bst_tc_headline_check) || !empty($bst_tc_repeater)): ?>
	<?php echo BaseTheme::the_spacer($spacer, 'top');    ?>
	<?php echo !empty($bst_tc_headline_check) ? BaseTheme::headline($bst_tc_headline, 'heading-1 block-title mb-0') : ''; ?> 
	<?php echo (!empty($bst_tc_headline_check) && !empty($bst_tc_repeater)) ? '<div class="gl-s64"></div>' : ''; ?>
	<div class="column-text-block">
		<?php if (!empty($bst_tc_repeater)):?>
			<div class="column-text <?php echo $variation_class; ?>">
				<?php foreach ($bst_tc_repeater as $e_tc_rep) :
					$wysiwyg  = $e_tc_rep['wysiwyg'] ?? '';?>
					<?php echo !empty($wysiwyg) ? '<div class="column-col body-22-regular">' . html_entity_decode($wysiwyg) . '</div>' : ''; ?>          
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php echo BaseTheme::the_spacer($spacer, 'bottom'); ?>
<?php endif; ?>