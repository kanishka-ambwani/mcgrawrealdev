<?php

/**
 * Block Name: Image Alongside Text
 *
 * The template for displaying the custom gutenberg block named Image Alongside Text.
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

// Making the unique ID for the block.
if ( $block['name'] ) {
	$bst_block_name = $block['name'];
	$bst_block_name = str_replace( '/', '-', $bst_block_name );
	$bst_var_name   = 'block-' . $bst_block_name;
}

// Block variables.
$bst_iat_headline        = $bst_block_fields['bst_iat_headline'] ?? null;
$bst_iat_headline_check  = BaseTheme::headline_check( $bst_iat_headline );
$bst_iat_content         = $bst_block_fields['bst_iat_content'] ?? null;
$bst_iat_image           = $bst_block_fields['bst_iat_image'] ?? null;
$bst_iat_button_1        = $bst_block_fields['bst_iat_button_1'] ?? null;
$bst_iat_button_2        = $bst_block_fields['bst_iat_button_2'] ?? null;
$bst_iat_image_alignment = $bst_block_fields['bst_iat_image_alignment'] ?? 'left';
$position_class          = ( 'right' === $bst_iat_image_alignment ) ? 'iot-block--rtl' : '';
$spacer                  = $bst_block_fields['spacers'] ?? null;

if ( ! empty( $bst_iat_headline_check ) || ! empty( $bst_iat_content ) || ! empty( $bst_iat_image ) || ! empty( $bst_iat_button_1 ) || ! empty( $bst_iat_button_2 ) ) : ?>

	<div id="<?php echo esc_attr( $bst_block_html_id ); ?>" class="image-alongside-text <?php echo esc_attr( trim( $bst_var_align_class . ' ' . $bst_var_class_name . ' ' . $bst_var_name ) ); ?> block-<?php echo esc_attr( $bst_block_name ); ?>" style="<?php echo esc_attr( $bst_block_styles ); ?>">
		<?php echo BaseTheme::the_spacer( $spacer, 'top' ); ?>
		
		<div class="iot-section">
            <article class="iot-block <?php echo esc_attr( $position_class ); ?>">
                <div class="iot-block__row">

					<?php if ( ! empty( $bst_iat_image ) ) : ?>
                        <div class="iot-block__col iot-block__col--left">
                            <div class="iot-block__image-mask">
                                <?php echo wp_get_attachment_image( $bst_iat_image, 'thumb_600'); ?>
                        	</div>
                        </div>
					<?php endif; ?>
					
					<?php if ( ! empty( $bst_iat_headline_check ) || ! empty( $bst_iat_content ) || ! empty( $bst_iat_button_1 ) || ! empty( $bst_iat_button_2 )) : ?>
                        <div class="iot-block__col iot-block__col--right">

							<?php if ( ! empty( $bst_iat_headline_check ) ) : ?>
								<?php echo BaseTheme::headline( $bst_iat_headline, 'iot-block__title heading-2 block-title mb-0' ); ?>
							<?php endif; ?>
							
							<?php if ( ! empty ( $bst_iat_headline_check ) && ! empty( $bst_iat_content ) ) : ?>
                                <div class="gl-s20"></div>
							<?php endif; ?>

							<?php if ( ! empty( $bst_iat_content ) ) : ?>
                                <div class="iot-block__description text-m-regular mb-0">
                                    <?php echo html_entity_decode( $bst_iat_content ); ?>
                                </div>
							<?php endif; ?>

							<?php if ( ( ! empty( $bst_iat_headline_check ) || ! empty( $bst_iat_content ) ) && ( ! empty( $bst_iat_button_1 ) || ! empty( $bst_iat_button_2 ) ) ) : ?>
                                    <div class="gl-s30"></div>
							<?php endif; ?>

							<?php if ( ! empty( $bst_iat_button_1 ) || ! empty( $bst_iat_button_2 ) ) : ?>
                                <div class="iot-block__actions">
									<?php
									if ( ! empty( $bst_iat_button_1 ) ) {
										echo BaseTheme::button( $bst_iat_button_1, 'site-btn is-style-site-lime-btn' );
									}
									if ( ! empty( $bst_iat_button_2 ) ) {
										echo BaseTheme::button( $bst_iat_button_2, 'site-btn is-style-site-secondary-dark-btn' );
									}
									?>
                                </div>
							<?php endif; ?>
                        </div>
					<?php endif; ?>
                </div>
            </article>
        </div>
		<?php echo BaseTheme::the_spacer( $spacer, 'bottom' ); ?>
	</div>
<?php endif; ?>
