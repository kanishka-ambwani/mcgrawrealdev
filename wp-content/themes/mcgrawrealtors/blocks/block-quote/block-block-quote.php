<?php
/**
 * Block Name: Block Quote
 *
 * The template for displaying the custom Gutenberg block named Block Quote.
 *
 * @link https://www.advancedcustomfields.com/resources/blocks/
 *
 * @package Base Theme Package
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
$bst_bq_quote = $bst_block_fields['bst_bq_quote'] ?? '';
$bst_bq_author = $bst_block_fields['bst_bq_author'] ?? '';
$bst_bq_designation = $bst_block_fields['bst_bq_designation'] ?? '';
$bst_bq_headshot = $bst_block_fields['bst_bq_headshot'] ?? '';
$spacer = $bst_block_fields['spacers'] ?? '';

if ( ! empty( $bst_bq_quote ) || ! empty( $bst_bq_author ) || ! empty( $bst_bq_designation ) || ! empty( $bst_bq_headshot ) ) : 
?>
<div id="<?php echo esc_attr( $bst_block_html_id ); ?>" class="block-quote-block <?php echo esc_attr( trim( $bst_var_align_class . ' ' . $bst_var_class_name . ' ' . $bst_var_name ) ); ?> block-<?php echo esc_attr( $bst_block_name ); ?>"
    style="<?php echo esc_attr( $bst_block_styles ); ?>">
    <?php echo BaseTheme::the_spacer( $spacer, 'top' ); ?>

        <div class="block-quote">
            <div class="block-quote__icon">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/src/images/quote-icon1.svg' ); ?>" alt="quote">
            </div>
            <div class="gl-s24"></div>

            <?php if ( ! empty( $bst_bq_quote ) ) : ?>
                <div class="block-quote__content text-2xl-regular">
                    <?php echo html_entity_decode( $bst_bq_quote ); ?>
                </div>
            <?php endif; ?>
            
            <?php if ( ! empty($bst_bq_quote) && ( ! empty( $bst_bq_author ) || ! empty( $bst_bq_designation ) || ! empty( $bst_bq_headshot ) ) ) : ?>
                <div class="gl-s36"></div>
            <?php endif; ?>

            <?php if ( ! empty( $bst_bq_author ) || ! empty( $bst_bq_designation ) || ! empty( $bst_bq_headshot ) ) : ?>
                <div class="block-quote__author">
                    <?php if ( ! empty( $bst_bq_headshot ) ) : ?>
                        <div class="block-quote__avatar">
                            <?php echo wp_get_attachment_image( $bst_bq_headshot, 'thumb_100' ); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( ! empty( $bst_bq_author ) || ! empty( $bst_bq_designation ) ) : ?>
                        <div class="block-quote__info">
                            <?php if ( ! empty( $bst_bq_author ) ) : ?>
                                <div class="block-quote__name label-m-medium">
                                    <?php echo html_entity_decode( $bst_bq_author ); ?>
                                </div>
                            <?php endif; ?>

                            <?php if ( ! empty( $bst_bq_designation ) ) : ?>
                                <div class="block-quote__designation label-2xs-regular">
                                    <?php echo html_entity_decode( $bst_bq_designation ); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php echo BaseTheme::the_spacer( $spacer, 'bottom' ); ?>
</div>
<?php endif; ?>