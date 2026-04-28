<?php
/**
 * Block Name: Logo Grid
 *
 * @package McGraw Realtors
 * @since 1.0.0
 */

list($bst_block_id, $bst_block_fields) = BaseTheme::defaults($block['id']);

$bst_block_name = str_replace('acf/', '', $block['name']);
$bst_block_styles = BaseTheme::convert_to_css($block);

if (isset($block['data']['preview'])) {
    echo '<img src="' . esc_url(get_template_directory_uri() . '/blocks/' . $bst_block_name . '/' . $block['data']['preview']) . '" style="width:100%; height:auto;">';
    return;
}

$bst_var_align_class = $block['align'] ? 'align' . $block['align'] : '';
$bst_var_class_name = $block['className'] ?? null;
$bst_block_html_id = 'block-' . $bst_block_name . '-' . $block['id'];

if ($block['name']) {
    $bst_block_name_attr = str_replace('/', '-', $block['name']);
    $bst_var_name = 'block-' . $bst_block_name_attr;
}

// Block variables.
$bst_lg_headline = $bst_block_fields['bst_lg_headline'] ?? '';
$bst_lg_headline_check = BaseTheme::headline_check($bst_lg_headline);
$bst_lg_description = $bst_block_fields['bst_lg_description'] ?? '';
$bst_lg_logos = $bst_block_fields['bst_lg_logos'] ?? array();
$spacer = $bst_block_fields['spacer'] ?? null;

$bst_lg_logos = is_array( $bst_lg_logos )
	? array_filter(
		$bst_lg_logos,
		function ( $row ) {
			return ! empty( $row['logo'] );
		}
	)
	: array();

if ($bst_lg_headline_check || !empty($bst_lg_logos)) : ?>
    <?php echo BaseTheme::the_spacer($spacer, 'top'); ?>
    <div id="<?php echo esc_attr($bst_block_html_id); ?>"
        class="<?php echo esc_attr(trim($bst_var_align_class . ' ' . $bst_var_class_name . ' ' . $bst_var_name)); ?> block-<?php echo esc_attr($bst_block_name_attr); ?>"
        style="<?php echo esc_attr($bst_block_styles); ?>">
        
        <div class="logo-grid">
            <?php if ( ! empty( $bst_lg_headline_check ) ) : ?>
                <?php echo BaseTheme::headline( $bst_lg_headline, 'heading-2 block-title mb-0 center-text' ); ?>
            <?php endif; ?>
            
            <?php if ( ! empty( $bst_lg_headline_check ) && ! empty( $bst_lg_description ) ) : ?>
                <div class="gl-s20"></div>
            <?php endif; ?>

            <?php if ( ! empty( $bst_lg_description ) ) : ?>
                <div class="text-m-regular block-description center-text">
                    <?php echo html_entity_decode($bst_lg_description); ?>
                </div>
            <?php endif; ?>

            <?php if ( ( ! empty( $bst_lg_headline_check ) || ! empty( $bst_lg_description ) ) && ! empty( $bst_lg_logos ) ) : ?>
                <div class="gl-s80"></div>
            <?php endif; ?>

            <?php if (!empty($bst_lg_logos)) : ?>
                <div class="logo-grid__container">
                    <?php foreach ($bst_lg_logos as $item) :
                        $logo = $item['logo'] ?? null;
                        if ( ! empty( $logo ) ) : ?>
                            <div class="logo-grid__item">
                                <div class="logo-grid__img-wrapper">
                                    <?php echo wp_get_attachment_image($logo, 'thumb_400'); ?>
                                </div>
                            </div>
                        <?php endif;
                    endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php echo BaseTheme::the_spacer($spacer, 'bottom'); ?>
<?php endif; ?>