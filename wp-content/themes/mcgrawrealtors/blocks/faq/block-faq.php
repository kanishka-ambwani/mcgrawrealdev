<?php
/**
 * Block Name: FAQ
 *
 * The template for displaying the custom gutenberg block named FAQ.
 *
 * @link https://www.advancedcustomfields.com/resources/blocks/
 *
 * @package McGraw Realtors
 * @since 1.0.0
 */

list( $bst_block_id, $bst_block_fields ) = BaseTheme::defaults( $block['id'] );

// Set the block name for its ID & class from its file name.
$bst_block_name   = $block['name'];
$bst_block_name   = str_replace( 'acf/', '', $bst_block_name );
$bst_block_styles = BaseTheme::convert_to_css( $block );

// Set the preview thumbnail for this block for Gutenberg editor view.
if ( isset( $block['data']['preview'] ) ) {
	echo '<img src="' . esc_url( get_template_directory_uri() . '/blocks/' . $bst_block_name . '/' . $block['data']['preview'] ) . '" style="width:100%; height:auto;">';
}

// Create align class ("alignwide") from block setting ("wide").
$bst_var_align_class = ! empty( $block['align'] ) ? 'align' . $block['align'] : '';

// Get the class name for the block to be used for it.
$bst_var_class_name = isset( $block['className'] ) ? $block['className'] : '';

// Making the unique ID for the block.
$bst_block_html_id = 'block-' . $bst_block_name . '-' . $block['id'];

// Making the unique ID for the block.
if ( ! empty( $block['name'] ) ) {
	$bst_block_name = $block['name'];
	$bst_block_name = str_replace( '/', '-', $bst_block_name );
	$bst_var_name   = 'block-' . $bst_block_name;
}

// Block variables.
$bst_faq_headline    = $bst_block_fields['bst_faq_headline'] ?? '';
$bst_faq_headline_check = BaseTheme::headline_check( $bst_faq_headline );
$bst_faq_description = $bst_block_fields['bst_faq_description'] ?? '';
$bst_faq_details     = $bst_block_fields['bst_faq_details'] ?? [];
$spacer              = $bst_block_fields['spacers'] ?? '';

$bst_faq_details = is_array( $bst_faq_details )
	? array_filter(
		$bst_faq_details,
		function ( $row ) {
			return ! empty( $row['short_text'] ) || ! empty( $row['content'] );
		}
	)
	: array();

if ( ! empty( $bst_faq_headline_check ) || ! empty( $bst_faq_description ) || ! empty( $bst_faq_details ) ) :
?>

<?php echo BaseTheme::the_spacer( $spacer, 'top' ); ?>

<div id="<?php echo esc_attr( $bst_block_html_id ); ?>" 
	class="faq-block <?php echo esc_attr( trim( $bst_var_align_class . ' ' . $bst_var_class_name ) ); ?>" 
	style="<?php echo esc_attr( $bst_block_styles ); ?>">
	<?php if ( ! empty( $bst_faq_headline_check ) || ! empty( $bst_faq_description ) ) : ?>
		<div class="faq-block__header">
			<?php if ( $bst_faq_headline_check ) : ?>
				<?php echo BaseTheme::headline( $bst_faq_headline, 'faq-block__title heading-2 heading-bold mb-0 center-align block-title' ); ?>
			<?php endif; ?>

			<?php if ( $bst_faq_headline_check && $bst_faq_description ) : ?>
				<div class="gl-s20"></div>
			<?php endif; ?>

			<?php if ( $bst_faq_description ) : ?>
				<div class="text-m-regular mb-0 center-align block-desc">
					<?php echo html_entity_decode( $bst_faq_description ); ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	
	<?php if ( (! empty( $bst_faq_headline_check ) || ! empty( $bst_faq_description ) ) && ! empty( $bst_faq_details ) ) : ?>
		<div class="gl-s80"></div>
	<?php endif; ?>

	<?php if ( $bst_faq_details ) : ?>

		<dl class="faq-block__list" role="list">
			<?php 
			$index = 1;
			foreach ( $bst_faq_details as $item ) :
				$short_text = $item['short_text'] ?? '';
				$content    = $item['content'] ?? '';
				$panel_id   = $bst_block_html_id . '-panel-' . $index;
				$trigger_id = $bst_block_html_id . '-trigger-' . $index;
			
			if ( ! empty( $short_text ) && ! empty( $content ) ) :
			?>

			<div class="faq-block__item" role="listitem">
				<dt class="faq-block__term">
					<button class="faq-block__trigger" id="<?php echo esc_attr( $trigger_id ); ?>" aria-expanded="false" aria-controls="<?php echo esc_attr( $panel_id ); ?>" type="button">
						<span class="faq-block__question label-l-semibold">
							<?php echo html_entity_decode( $short_text ); ?>
						</span>

						<span class="faq-block__icon" aria-hidden="true">
							<span class="faq-block__icon-shape"></span>
						</span>
					</button>
				</dt>

				<dd class="faq-block__panel" id="<?php echo esc_attr( $panel_id ); ?>" role="region" aria-labelledby="<?php echo esc_attr( $trigger_id ); ?>" hidden>
					<div class="faq-block__answer text-m-regular">
						<?php echo html_entity_decode( $content ); ?>
					</div>
				</dd>
			</div>
			<?php endif; ?>
			<?php $index++; endforeach; ?>
		</dl>
	<?php endif; ?>
</div>
<?php echo BaseTheme::the_spacer( $spacer, 'bottom' ); ?>
<?php endif; ?>
