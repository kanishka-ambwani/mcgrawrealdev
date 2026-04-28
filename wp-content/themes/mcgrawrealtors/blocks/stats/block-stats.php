<?php

/**
 * Block Name: Stats
 *
 * The template for displaying the custom gutenberg block named Stats.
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
$bst_s_headline = $bst_block_fields['bst_s_headline'] ?? '';
$bst_s_headline_check = BaseTheme::headline_check($bst_s_headline);
$bst_s_description = $bst_block_fields['bst_s_description'] ?? '';
$bst_s_repeater = $bst_block_fields['bst_s_repeater'] ?? [];
$spacer = $bst_block_fields['spacers'] ?? '';

$bst_s_repeater = is_array($bst_s_repeater)
    ? array_filter(
        $bst_s_repeater,
        function ($row) {
            return !empty($row['number']) || !empty($row['label']);
        }
    )
    : array();

if (!empty($bst_s_headline_check) || !empty($bst_s_description) || !empty($bst_s_repeater)) :
?>

<?php echo BaseTheme::the_spacer($spacer, 'top'); ?>
<div id="<?php echo esc_attr($bst_block_html_id); ?>" class="stats-block <?php echo esc_attr(trim($bst_var_align_class . ' ' . $bst_var_class_name . ' ' . $bst_var_name)); ?>" style="<?php echo esc_attr($bst_block_styles); ?>">

    <?php if (!empty($bst_s_headline_check)) : ?>
        <?php echo BaseTheme::headline($bst_s_headline, 'stats-block__title heading-2 mb-0 block-title'); ?>
    <?php endif; ?>

    <?php if (!empty($bst_s_headline_check) && !empty($bst_s_description)) : ?>
        <div class="gl-s20"></div>
    <?php endif; ?>

    <?php if (!empty($bst_s_description)) : ?>
        <div class="text-m-regular stats-block__description mb-0 center-align block-desc">
            <?php echo html_entity_decode($bst_s_description); ?>
        </div>
    <?php endif; ?>

    <?php if ((!empty($bst_s_headline_check) || !empty($bst_s_description)) && !empty($bst_s_repeater)) : ?>
        <div class="gl-s80"></div>
    <?php endif; ?>

    <?php if (!empty($bst_s_repeater)) : ?>
        <div class="stats-block__list" role="list">
            <?php foreach ($bst_s_repeater as $repeater) :
                $prefix  = $repeater['prefix'] ?? '';
                $number  = $repeater['number'] ?? '';
                $postfix = $repeater['postfix'] ?? '';
                $label   = $repeater['label'] ?? '';

                if ( !empty($number) || !empty($label) ) : 
                ?>
                <div class="stats-block__item">
                    <div class="stats-block__content">
                        <?php if (!empty($number)) : ?>
                            <h3 class="stats-block__number label-huge-semibold mb-0 counter-number"
                                data-target="<?php echo esc_attr($number); ?>"
                                aria-label="<?php echo esc_attr($number); ?>">
                                <?php if (!empty($prefix)) : ?>
                                    <?php echo esc_html($prefix); ?>
                                <?php endif; ?>
                                <span class="count" aria-hidden="true"><?php echo esc_html($number); ?></span><?php echo esc_html($postfix); ?>
                            </h3>
                        <?php endif; ?>
                        
                        <?php if (!empty($number) && !empty($label)) : ?>
                            <div class="gl-s24 md-none"></div>
                        <?php endif; ?>

                        <?php if (!empty($label)) : ?>
                            <div class="stats-block__description label-2xl-semibold">
                                <?php echo html_entity_decode($label); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php echo BaseTheme::the_spacer($spacer, 'bottom'); ?>
<?php endif; ?>

<style>
	#<?php echo esc_attr($bst_block_html_id); ?> {
		background: #0e6028;
		padding: 80px 24px;
		text-align: center;
		border-radius: 12px;
	}

	#<?php echo esc_attr($bst_block_html_id); ?> .stats-block__title {
		color: #f1f4ec;
	}

	#<?php echo esc_attr($bst_block_html_id); ?> .stats-block__title span {
		font-style: italic;
		font-weight: 600;
	}

	#<?php echo esc_attr($bst_block_html_id); ?> .stats-block__description {
		color: #d4decf;
		max-width: 720px;
		margin-left: auto;
		margin-right: auto;
	}

	#<?php echo esc_attr($bst_block_html_id); ?> .stats-block__list {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
		gap: 32px;
		align-items: start;
	}

	#<?php echo esc_attr($bst_block_html_id); ?> .stats-block__number {
		color: #c7e35c;
		letter-spacing: 0.5px;
	}

	#<?php echo esc_attr($bst_block_html_id); ?> .stats-block__description.label-2xl-semibold {
		color: #e8f2e6;
	}

	@media (max-width: 640px) {
		#<?php echo esc_attr($bst_block_html_id); ?> {
			padding: 48px 16px;
		}
	}
</style>
