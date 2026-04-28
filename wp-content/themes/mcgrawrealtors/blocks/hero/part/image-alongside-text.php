<?php 
$bst_hero_image_alongside_text = $bst_block_fields['bst_hero_image_alongside_text'] ?? null;
$content = $bst_hero_image_alongside_text['content'] ?? null;
$image = $bst_hero_image_alongside_text['image'] ?? null;
$button_1 = $bst_hero_image_alongside_text['button_1'] ?? null;
$button_2 = $bst_hero_image_alongside_text['button_2'] ?? null;

if ( ! empty( $bst_hero_headline_check ) || ! empty( $content ) || ! empty( $image ) || ! empty( $button_1 ) || ! empty( $button_2 ) ) : ?>
	<section id="hero-section"
		class="hero-block hero-section hero-block--image-alongside-text container-1180 bg-primary-green">
		<div class="gl-s64"></div>
		<div class="hero-deafult">
			<div class="wrapper">
				<div class="hero-content">
					<?php if ( ! empty( $bst_hero_headline_check ) || ! empty( $content ) || ! empty( $button_1 ) || ! empty( $button_2 ) ) : ?>
						<div class="hero-deafult__content">

							<?php if ( ! empty( $bst_hero_headline_check ) ) : ?>
								<?php echo BaseTheme::headline( $bst_hero_headline, 'hero-deafult__title mb-0' ); ?>
							<?php endif; ?>

							<?php if ( ! empty( $bst_hero_headline_check ) && ! empty( $content ) ) : ?>
								<div class="gl-s20"></div>
							<?php endif; ?>

							<?php if ( ! empty( $content ) ) : ?>
								<div class="text-m-regular hero-deafult__description mb-0">
									<?php echo html_entity_decode( $content ); ?>
								</div>
							<?php endif; ?>

							<?php if ( ! empty($bst_hero_headline_check) || ! empty( $content ) && ( ! empty( $button_1 ) || ! empty( $button_2 ) ) ) : ?>
								<div class="gl-s36"></div>
							<?php endif; ?>

							<?php if ( ! empty( $button_1 ) || ! empty( $button_2 ) ) : ?>
								<div class="hero-deafult__actions">
									<?php
									if ( ! empty( $button_1 ) ) {
										echo BaseTheme::button( $button_1, 'site-btn' );
									}

									if ( ! empty( $button_2 ) ) {
										echo BaseTheme::button( $button_2, 'site-btn is-style-site-secondary-btn' );
									}
									?>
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