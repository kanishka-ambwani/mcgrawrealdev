<?php
$bst_hero_with_form = $bst_block_fields['bst_hero_with_form'] ?? null;
$content = $bst_hero_with_form['content'] ?? null;
$button = $bst_hero_with_form['button'] ?? null;
$select_form_type = $bst_hero_with_form['select_form_type'] ?? 'gravity-form';
$form_selector = $bst_hero_with_form['form_selector'] ?? null;
$form_embed = $bst_hero_with_form['form_embed'] ?? null;

if ( ! empty( $bst_hero_headline_check ) || ! empty( $content ) || ! empty( $button ) || ! empty( $form_selector ) || ! empty( $form_embed ) ) : ?>

<section id="hero-section" class="hero-block hero-section bg-primary-green hero-block--form container-1180">
    <div class="gl-s64"></div>
    <div class="wrapper">
        <div class="hero-block__content">
            <div class="hero-block__row hero-block--form__row">
                <?php if ( ! empty( $bst_hero_headline_check ) || ! empty( $content ) || ! empty( $button ) ) : ?>
                    <div class="hero-block__col hero-block__col--left hero-block--form__col-left">
                        <div class="hero-block--form__title-top">
                            <?php if ( ! empty( $bst_hero_headline_check ) ) : ?>
                                <?php echo BaseTheme::headline( $bst_hero_headline, 'hero-block--form__block-title heading-1 mb-0' ); ?>
                            <?php endif; ?>
                            <?php if ( ! empty( $bst_hero_headline_check ) && ! empty( $content ) ) : ?>
                                <div class="gl-s20"></div> 
                            <?php endif; ?>
                            <?php if ( ! empty( $content ) ) : ?>
                                <div class="hero-block--form__description  text-m-regular">
                                    <?php echo html_entity_decode( $content ); ?>
                                </div>
                            <?php endif; ?>
                            <?php if ( ( ! empty( $bst_hero_headline_check ) || ! empty( $content ) ) && ! empty( $button ) ) : ?>
                                <div class="gl-s36"></div>
                            <?php endif; ?>
                            <?php if ( ! empty( $button ) ) : ?>
                                <div class="hero-block--form__btn">
                                    <?php echo BaseTheme::button( $button, 'site-btn is-style-site-secondary-btn'); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ( ! empty( $form_selector ) || ! empty( $form_embed ) ) : ?>
                    <div class="hero-block__col hero-block__col--right hero-block--form__col-right">
                        <div class="theme-form">
                            <div class="gl-s36"></div>
                                <?php if ( $select_form_type === 'gravity-form' ) : ?>
                                   <?php echo ! empty( $form_selector ) ? do_shortcode( '[gravityform id="' . esc_attr( $form_selector ) . '" title="false" description="false" ajax="true" tabindex="0"]' ) : ''; ?>
                                <?php else : ?>
                                    <?php echo html_entity_decode( $form_embed ); ?>
                                <?php endif; ?>
                            <div class="gl-s36"></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="gl-s96"></div>
</section>
<?php endif; ?>