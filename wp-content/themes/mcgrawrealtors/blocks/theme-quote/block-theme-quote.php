<?php

/**
 * Block Name: Theme Quote
 * 
 * The template for displaying the custom gutenberg block named Theme Quote.
 *
 * @package Base Theme Package
 * @since 1.0.0
 */

list( $bst_block_id, $bst_block_fields ) = BaseTheme::defaults( $block['id'] );

// Set the block name for its ID & class from its file name.
$bst_block_name   = $block['name'];
$bst_block_name   = str_replace( 'acf/', '', $bst_block_name );
$bst_block_styles = BaseTheme::convert_to_css( $block );

// Preview image for editor.
if ( isset( $block['data']['preview'] ) ) {
	echo '<img src="' . esc_url( get_template_directory_uri() . '/blocks/' . $bst_block_name . '/' . $block['data']['preview'] ) . '" style="width:100%; height:auto;">';
}

// Align/class helpers.
$bst_var_align_class = $block['align'] ? 'align' . $block['align'] : '';
$bst_var_class_name  = isset( $block['className'] ) ? $block['className'] : null;

// Unique ID.
$bst_block_html_id = 'block-' . $bst_block_name . '-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$bst_block_html_id = $block['anchor'];
}
if ( $block['name'] ) {
	$bst_block_name = $block['name'];
	$bst_block_name = str_replace( '/', '-', $bst_block_name );
	$bst_var_name   = 'block-' . $bst_block_name;
}

// Block Variables.
$selected_quotes = $bst_block_fields['bst_tq_selector'] ?? null;
$spacer          = $bst_block_fields['spacers'] ?? null;

$args = array(
	'post_type'      => 'quote',
	'post__in'       => ! empty( $selected_quotes ) ? $selected_quotes : array( 0 ),
	'orderby'        => 'post__in',
	'posts_per_page' => -1,
);

$quote_query = new WP_Query( $args );
$quote_count = $quote_query->post_count;

if ( $quote_query->have_posts() ) : ?>
	<div id="<?php echo esc_attr( $bst_block_html_id ); ?>" class="theme-quote bg-primary-green <?php echo esc_attr( trim( $bst_var_align_class . ' ' . $bst_var_class_name . ' ' . $bst_var_name ) ); ?> block-<?php echo esc_attr( $bst_block_name ); ?>" style="<?php echo esc_attr( $bst_block_styles ); ?>">
		<?php echo BaseTheme::the_spacer( $spacer, 'top' ); ?>

		<div class="gl-s96"></div>
		<div class="theme-quote__wrapper">
			<div class="theme-quote__icon">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/src/images/theme-quote-icon.svg' ); ?>" alt="quote">
			</div>
			<div class="gl-s36"></div>

			<div class="swiper theme-quote__slider">
				<div class="swiper-wrapper">
					<?php
					while ( $quote_query->have_posts() ) :
						$quote_query->the_post();
						$quote_id    = get_the_ID();
						$author      = get_field( 'bst_cpt_q_author', $quote_id );
						$designation = get_field( 'bst_cpt_q_designation', $quote_id );
						$quote_text  = get_field( 'bst_cpt_q_quote', $quote_id );
						$thumb_id    = get_post_thumbnail_id( $quote_id );

						if ( ! empty( $quote_text ) || ! empty( $author ) || ! empty( $designation ) || ! empty( $thumb_id ) ) :
					?>
						<div class="swiper-slide theme-quote__slide">
							<?php if ( ! empty( $quote_text ) ) : ?>
								<div class="theme-quote__content text-2xl-regular">
									<?php echo html_entity_decode( $quote_text ); ?>
								</div>
							<?php endif; ?>

							<div class="gl-s44"></div>

							<div class="theme-quote__author">
								<?php if ( ! empty( $thumb_id ) ) : ?>
									<div class="theme-quote__avatar">
										<?php echo wp_get_attachment_image( $thumb_id, 'thumb_80' ); ?>
									</div>
								<?php endif; ?>

								<div class="theme-quote__info">
									<?php if ( ! empty( $author ) ) : ?>
										<div class="theme-quote__name label-m-medium">
											<?php echo html_entity_decode( $author ); ?>
										</div>
									<?php endif; ?>

									<?php if ( ! empty( $designation ) ) : ?>
										<div class="theme-quote__designation label-2xs-regular">
											<?php echo html_entity_decode( $designation ); ?>
										</div>
									<?php endif; ?>
								</div>
							</div>
						</div>
					<?php endif; ?>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>

				<?php if ( $quote_count > 1 ) : ?>
					<div class="theme-quote__controls">
						<div class="swiper-button swiper-button-prev">
							<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/src/images/swipe-arrow-right.svg' ); ?>" alt="previous quote">
						</div>
						<div class="swiper-button swiper-button-next">
							<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/src/images/swipe-arrow-right.svg' ); ?>" alt="next quote">
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<div class="gl-s96"></div>

		<?php echo BaseTheme::the_spacer( $spacer, 'bottom' ); ?>
	</div>

	<style>
		.theme-quote {
			background: #0e6028;
			color: #e8f2e8;
			border-radius: 18px;
			overflow: hidden;
		}

		.theme-quote__wrapper {
			max-width: 960px;
			margin: 0 auto;
			position: relative;
		}

		.theme-quote__icon img {
			width: 46px;
			height: 40px;
		}

		.theme-quote__slider {
			position: relative;
		}

		.theme-quote__content {
			max-width: 760px;
			line-height: 1.7;
			color: #e8f2e8;
		}

		.theme-quote__slide {
			display: flex;
			flex-direction: column;
			gap: 0;
		}

		.theme-quote__author {
			display: flex;
			align-items: center;
			gap: 12px;
		}

		.theme-quote__avatar img {
			width: 48px;
			height: 48px;
			border-radius: 50%;
			object-fit: cover;
		}

		.theme-quote__name {
			color: #e8f2e8;
		}

		.theme-quote__designation {
			color: rgba(232, 242, 232, 0.8);
		}

		.theme-quote__controls {
			position: absolute;
			right: 0;
			bottom: 6px;
			display: flex;
			gap: 12px;
		}

		.swiper-button {
			width: 44px;
			height: 44px;
			border-radius: 50%;
			background: #c2e063;
			display: flex;
			align-items: center;
			justify-content: center;
			cursor: pointer;
			transition: transform 0.2s ease;
		}

		.swiper-button img {
			width: 18px;
			height: 18px;
		}

		.swiper-button-prev img {
			transform: rotate(180deg);
		}

		.swiper-button:focus-visible {
			outline: 2px solid #fff;
			outline-offset: 2px;
		}

		.swiper-button:hover {
			transform: translateY(-2px);
		}

		@media (max-width: 767px) {
			.theme-quote {
				padding: 32px 24px;
			}

			.theme-quote__wrapper {
				max-width: 100%;
			}

			.theme-quote__controls {
				position: static;
				margin-top: 20px;
				justify-content: flex-start;
			}
		}
	</style>

	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const block = document.getElementById('<?php echo esc_js( $bst_block_html_id ); ?>');
			if (!block) return;

			const sliderEl = block.querySelector('.theme-quote__slider');
			if (!sliderEl) return;

			const nextBtn = block.querySelector('.swiper-button-next');
			const prevBtn = block.querySelector('.swiper-button-prev');

			new Swiper(sliderEl, {
				loop: true,
				slidesPerView: 1,
				navigation: {
					nextEl: nextBtn,
					prevEl: prevBtn,
				},
				autoHeight: true,
			});
		});
	</script>
<?php endif; ?>
