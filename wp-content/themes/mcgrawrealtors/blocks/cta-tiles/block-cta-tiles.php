<?php

/**
 * Block Name: CTA Tiles
 *
 * Renders the CTA Tiles block with swiper-ready markup.
 */

list( $bst_block_id, $bst_block_fields ) = BaseTheme::defaults( $block['id'] );

// Block name & styles.
$bst_block_name   = str_replace( 'acf/', '', $block['name'] ?? '' );
$bst_block_styles = BaseTheme::convert_to_css( $block );

// Preview in editor.
if ( isset( $block['data']['preview'] ) ) {
	echo '<img src="' . esc_url( get_template_directory_uri() . '/blocks/' . $bst_block_name . '/' . $block['data']['preview'] ) . '" style="width:100%; height:auto;">';
}

// Classes.
$bst_var_align_class = ! empty( $block['align'] ) ? 'align' . $block['align'] : '';
$bst_var_class_name  = $block['className'] ?? null;

// Unique ID.
$bst_block_html_id = 'block-' . str_replace( '/', '-', $bst_block_name ) . '-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$bst_block_html_id = $block['anchor'];
}

// Block name class.
$bst_var_name = '';
if ( ! empty( $block['name'] ) ) {
	$bst_var_name = 'block-' . str_replace( '/', '-', $block['name'] );
}

// Fields.
$bst_cta_tiles_headline       = $bst_block_fields['bst_cta_tiles_headline'] ?? null;
$bst_cta_tiles_headline_check = BaseTheme::headline_check( $bst_cta_tiles_headline );
$bst_cta_tiles                = $bst_block_fields['bst_cta_tiles'] ?? array();
$spacer                       = $bst_block_fields['spacers'] ?? null;

$bst_cta_tiles = is_array( $bst_cta_tiles )
	? array_filter(
		$bst_cta_tiles,
		function ( $row ) {
			return ! empty( $row['title'] ) || ! empty( $row['description'] ) || ! empty( $row['image'] ) || ! empty( $row['icon'] );
		}
	)
	: array();

if ( ! empty( $bst_cta_tiles_headline_check ) || ! empty( $bst_cta_tiles ) ) : ?>
	<div id="<?php echo esc_attr( $bst_block_html_id ); ?>" class="<?php echo esc_attr( trim( $bst_var_align_class . ' ' . $bst_var_class_name . ' ' . $bst_var_name ) ); ?> block-<?php echo esc_attr( $bst_block_name ); ?>" style="<?php echo esc_attr( $bst_block_styles ); ?>">

		<div class="cta-tiles">
			<?php echo BaseTheme::the_spacer( $spacer, 'top' ); ?>
			<?php if ( ! empty( $bst_cta_tiles_headline_check ) ) : ?>
				<div class="cta-tiles__header">
					<?php echo BaseTheme::headline( $bst_cta_tiles_headline, 'heading-2 mb-0' ); ?>
				</div>
			<?php endif; ?>
			
			<?php if ( ! empty ( $bst_cta_tiles_headline_check ) && ! empty( $bst_cta_tiles ) ) : ?>
				<div class="gl-s80"></div>
			<?php endif; ?>

			<?php if ( ! empty( $bst_cta_tiles ) ) : ?>
				<div class="swiper js-cta-tiles-swiper">
					<div class="swiper-wrapper">
						<?php foreach ( $bst_cta_tiles as $tile ) :
							$title        = $tile['title'] ?? '';
							$description  = $tile['description'] ?? '';
							$choice       = $tile['image_options'] ?? 'background-image';
							$bg_image_id  = $tile['image'] ?? null;
							$icon_id      = $tile['icon'] ?? null;
							$link         = $tile['link'] ?? null;
							$link_url     = $link['url'] ?? '';
							$link_title   = $link['title'] ?? __( 'Learn More', 'mcgraw' );
							$link_target  = $link['target'] ?? '_self';

							if ( ! empty ( $title ) || ! empty( $description ) || ! empty( $bg_image_id ) || ! empty( $icon_id ) || ! empty( $link_url ) ) :
							?>

							<div class="swiper-slide">
								<?php if ( ! empty( $link_url ) ) : ?>
									<a href="<?php echo esc_url( $link_url ); ?>" class="cta-tiles__item" target="<?php echo esc_attr( $link_target ); ?>">
								<?php else : ?>
									<div class="cta-tiles__item">
								<?php endif; ?>
									<div class="cta-tiles__image" style="background: linear-gradient(247deg, #50785B -13.41%, #AFD13C 147.43%)">
										<div class="cta-tiles__images">
											<?php
											if ( 'icon' === $choice && ! empty( $icon_id ) ) {
												echo wp_get_attachment_image( $icon_id, 'thumb_400', array( 'alt' => esc_attr( $title ) ) );
											} elseif ( ! empty( $bg_image_id ) ) {
												echo wp_get_attachment_image( $bg_image_id, 'thumb_800', array( 'alt' => esc_attr( $title ) ) );
											}
											?>
										</div>
									</div>
								
									<div class="cta-tiles__body">
										<?php if ( (! empty( $icon_id ) || ! empty( $bg_image_id ) ) && ( ! empty( $title ) || ! empty( $description ) || ! empty( $link_url ) ) ) : ?>
											<div class="gl-s20"></div>
										<?php endif; ?>

										<?php if ( ! empty( $title ) ) : ?>
											<div class="label-2xl-semibold cta-tiles__name mb-0"><?php echo html_entity_decode( $title ); ?></div>
										<?php endif; ?>
										
										<?php if ( ! empty( $title ) && ! empty( $description ) ) : ?>
											<div class="gl-s12"></div>
										<?php endif; ?>

										<?php if ( ! empty( $description ) ) : ?>
											<div class="text-s-regular cta-tiles__description"><?php echo html_entity_decode( $description ); ?></div>
										<?php endif; ?>
										
										<?php if ( ( ! empty( $title ) || ! empty( $description ) ) && ! empty( $link_url ) ) : ?>
											<div class="gl-s20"></div>
										<?php endif; ?>

										<?php if ( ! empty( $link_url )) : ?>
											<div class="cta-tiles__btn-row">
												<div href="<?php echo esc_url( $link_url ); ?>" class="cta-tiles__cta site-btn is-style-site-text-btn" target="<?php echo esc_attr( $link_target ); ?>">
													<?php echo html_entity_decode( $link_title ); ?>
												</div>
											</div>
										<?php endif; ?>
										
										<?php if ( ! empty( $title ) || ! empty( $description ) || ! empty( $link_url )  ) : ?>
											<div class="gl-s20"></div>
										<?php endif; ?>

									</div>
								<?php if ( ! empty( $link_url ) ) : ?>
									</a>
								<?php else : ?>
									</div>
								<?php endif; ?>
							</div>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>

		<?php echo BaseTheme::the_spacer( $spacer, 'bottom' ); ?>
	</div>

	<style>
		#<?php echo esc_attr( $bst_block_html_id ); ?> {
			--cta-tiles-gap: 24px;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .cta-tiles {
			background: #e8efe6;
			padding: 24px;
			border-radius: 16px;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .cta-tiles__header .heading-2 {
			color: #0e6028;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .swiper {
			overflow: visible;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .swiper-wrapper {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
			gap: var(--cta-tiles-gap);
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .swiper-slide {
			height: 100%;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .cta-tiles__item {
			background: #ffffff;
			border-radius: 16px;
			box-shadow: 0 18px 42px rgba(17, 43, 28, 0.14);
			overflow: hidden;
			display: flex;
			flex-direction: column;
			height: 100%;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .cta-tiles__image {
			padding: 12px;
			min-height: 140px;
			display: flex;
			align-items: center;
			justify-content: center;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .cta-tiles__images img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			border-radius: 12px;
			box-shadow: 0 10px 20px rgba(0, 0, 0, 0.18);
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .cta-tiles__body {
			padding: 0 18px 18px;
			display: flex;
			flex-direction: column;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .cta-tiles__name {
			color: #0e6028;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .cta-tiles__description {
			color: #4d5c4d;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .cta-tiles__btn-row .cta-tiles__cta {
			color: #0e6028;
		}

		@media (max-width: 640px) {
			#<?php echo esc_attr( $bst_block_html_id ); ?> .cta-tiles {
				padding: 16px;
			}
		}
	</style>
<?php endif; ?>