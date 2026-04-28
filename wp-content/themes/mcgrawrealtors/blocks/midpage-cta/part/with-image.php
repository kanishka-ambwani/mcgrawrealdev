<?php
$with_image_data   = $bst_block_fields['with_image'] ?? null;
$bst_mcta_image = $bst_block_fields['bst_mcta_image'] ?? null;

if ( ! empty( $bst_mcta_headline_check ) || ! empty( $bst_mcta_description ) || ! empty( $bst_mcta_button ) || ! empty( $bst_mcta_image ) ) :
?>

<div class="midpage-cta-section bg-primary-green">
    <?php if ( ! empty( $bst_mcta_headline_check) || ! empty( $bst_mcta_description ) || ! empty( $bst_mcta_button ) ) : ?>
        <div class="image-animate__content">
            <?php if (!empty($bst_mcta_headline_check)) : ?>
                <?php echo BaseTheme::headline($bst_mcta_headline, 'midpage-cta__title heading-2 block-title'); ?>
            <?php endif; ?>
                
            <?php if ( ! empty( $bst_mcta_headline_check ) && !empty( $bst_mcta_description ) ) : ?>
                <div class="gl-s24"></div>
            <?php endif; ?>

            <?php if (!empty($bst_mcta_description)) : ?>
                <div class="midpage-cta__description text-m-regular">
                    <?php echo html_entity_decode($bst_mcta_description); ?>
                </div>
            <?php endif; ?>

            <?php if ( (! empty ($bst_mcta_headline_check) || ! empty( $bst_mcta_description ) ) &&  ! empty ( $bst_mcta_button ) ) : ?>
                <div class="gl-s44"></div>
            <?php endif; ?>

            <?php if ( ! empty( $bst_mcta_button ) ) : ?>
                <div class="midpage-cta__actions">
                    <?php
                    if (!empty($bst_mcta_button)) {
                        echo BaseTheme::button($bst_mcta_button, 'site-btn is-style-site-lime-btn');
                    }
                    ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($bst_mcta_image)) : ?>
        <div class="image-animate">
            <!-- CSS Orbit Lines -->
            <div class="circle-elements">
                <div class="image-animate__lines js-pulse-line" style="opacity: 0.3796;">
                    <div class="image-animate__circle image-animate__circle--1"></div>
                    <div class="image-animate__circle image-animate__circle--2"></div>
                    <div class="image-animate__circle image-animate__circle--3"></div>
                </div>
            </div>

            <div class="image-animate__content">
                <div class="image-animate__image-box">
                    <div class="image-view">
                        <?php echo wp_get_attachment_image( $bst_mcta_image, 'thumb_700' ); ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>