<?php
/**
 * Block Name: Theme Form
 *
 * The template for displaying the custom gutenberg block named Theme Form.
 *
 * @link https://www.advancedcustomfields.com/resources/blocks/
 *
 * @package Base Theme Package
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
if ( ! empty( $block['anchor'] ) ) {
	$bst_block_html_id = $block['anchor'];
}
// Making the unique ID for the block.
if ( $block['name'] ) {
	$bst_block_name = $block['name'];
	$bst_block_name = str_replace( '/', '-', $bst_block_name );
	$bst_var_name   = 'block-' . $bst_block_name;
}

// Block variables.
$bst_tf_headline = $bst_block_fields['bst_tf_headline'] ?? null;
$bst_tf_headline_check = BaseTheme::headline_check( $bst_tf_headline );
$bst_tf_content = $bst_block_fields['bst_tf_content'] ?? null;
$bst_tf_select_form_type = $bst_block_fields['bst_tf_select_form_type'] ?? 'gravity-form';
$bst_tf_form_selector = $bst_block_fields['bst_tf_form_selector'] ?? null;
$bst_tf_form_embed = $bst_block_fields['bst_tf_form_embed'] ?? null;
$spacer = $bst_block_fields['spacers'];

?>

<?php if ( ! empty( $bst_tf_headline_check ) || ! empty( $bst_tf_content ) || ! empty( $bst_tf_form_selector ) || ! empty( $bst_tf_form_embed ) ) : ?>

	<div id="<?php echo esc_html($bst_block_html_id); ?>" class="<?php echo esc_html($bst_var_align_class . ' ' . $bst_var_class_name . ' ' . $bst_var_name); ?> block-<?php echo esc_html($bst_block_name); ?>" 
		style="<?php echo esc_html($bst_block_styles); ?>	">
		<?php echo BaseTheme::the_spacer( $spacer, 'top' ); ?>

		<div class="theme-form-block">
			<?php if ( ! empty( $bst_tf_headline_check ) || ! empty( $bst_tf_content ) ) : ?>
                <div class="block-header center-align">
					<?php if ( ! empty( $bst_tf_headline_check ) ) : ?>
						<?php echo BaseTheme::headline( $bst_tf_headline, 'mb-0 heading-2 block-title' ); ?>
					<?php endif; ?>
                    
					<?php if ( ! empty( $bst_tf_headline_check ) && ! empty( $bst_tf_content ) ) : ?>
                        <div class="gl-s20"></div>
					<?php endif; ?>

					<?php if ( ! empty( $bst_tf_content ) ) : ?>
                        <div class="text-m-regular block-description">
                            <?php echo html_entity_decode( $bst_tf_content ); ?>
                        </div>
					<?php endif; ?>

					<?php if ( ( ! empty( $bst_tf_headline_check ) || ! empty( $bst_tf_content ) ) && ( ! empty( $bst_tf_form_selector ) || ! empty( $bst_tf_form_embed ) ) ) : ?>
                        <div class="gl-s80"></div>
					<?php endif; ?>
                </div>
			<?php endif; ?>

			<?php if ( ! empty( $bst_tf_form_selector ) || ! empty( $bst_tf_form_embed ) ) : ?>
                <div class="theme-form-block__form">
					<?php if ( $bst_tf_select_form_type === 'gravity-form' ) : ?>
						<?php echo ! empty( $bst_tf_form_selector ) ? do_shortcode( '[gravityform id="' . esc_attr( $bst_tf_form_selector ) . '" title="false" description="false" ajax="true" tabindex="0"]' ) : ''; ?>
					<?php else : ?>
						<?php echo html_entity_decode( $bst_tf_form_embed ); ?>
					<?php endif; ?>
                </div>
			<?php endif; ?>
        </div>

		<?php echo BaseTheme::the_spacer( $spacer, 'bottom' ); ?>
	</div>

<?php endif; ?>