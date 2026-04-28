<?php
$bst_hero_scroll = $bst_block_fields['bst_hero_scroll'] ?? null;
$image = $bst_hero_scroll['image'] ?? null;
$link = $bst_hero_scroll['link'] ?? null;

if ( ! empty( $bst_hero_headline_check) || ! empty( $image ) || ! empty( $link ) ) : ?>

<section id="hero-section" class="hero-section hero-block hero-block--scroll container-1180 bg-primary-green">
	<div class="hero-deafult">
		<div class="wrapper">
			<div class="hero-content">
                <?php if ( ! empty( $bst_hero_headline_check) || ! empty( $link ) ) : ?>
                    <div class="hero-deafult__content">
                        <?php if ( ! empty( $bst_hero_headline_check) ) : ?>
                            <?php echo BaseTheme::headline( $bst_hero_headline, 'hero-deafult__title mb-0' ); ?>
                        <?php endif; ?>

                        <?php if ( ! empty( $bst_hero_headline_check) && ! empty( $link ) ) : ?>
                            <div class="gl-s36"></div>
                        <?php endif; ?>

                        <?php if ( ! empty( $link ) ) : ?>
                            <div class="hero-deafult__scroll">
                                <span class="scroll-down__icon">
                                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/src/images/swipe-arrow-right.svg" alt="" title="" />
                                </span>
                                <?php echo BaseTheme::button( $link, 'scroll-down scroll-down__text label-xs-caps-medium' ); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ( ! empty( $image ) ) : ?>
                    <div class="hero-deafult__image-box">
                        <div class="image-view">
                            <?php echo wp_get_attachment_image( $image, 'thumb_800' ); ?>
                        </div>
                    </div>
                <?php endif; ?>
			</div>
		</div>
	</div>
	<div class="gl-s96"></div>
</section>
<?php endif; ?>