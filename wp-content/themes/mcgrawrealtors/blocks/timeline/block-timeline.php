<?php
/**
 * Block Name: Timeline
 *
 * The template for displaying the block named Timeline.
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
if ( ! empty( $block['anchor'] ) ) {
	$bst_block_html_id = $block['anchor'];
}

// Making the unique ID for the block.
if ( ! empty( $block['name'] ) ) {
	$bst_block_name = $block['name'];
	$bst_block_name = str_replace( '/', '-', $bst_block_name );
	$bst_var_name   = 'block-' . $bst_block_name;
}

// Block variables.
$bst_t_headline       = $bst_block_fields['bst_t_headline'] ?? null;
$bst_t_headline_check = BaseTheme::headline_check( $bst_t_headline );
$bst_t_timeline_lists = $bst_block_fields['bst_t_timeline_lists'] ?? null;
$spacer               = $bst_block_fields['spacers'] ?? null;

$bst_t_timeline_lists = is_array( $bst_t_timeline_lists )
	? array_filter(
		$bst_t_timeline_lists,
		function ( $row ) {
			return ! empty( $row['year'] ) || ! empty( $row['title'] ) || ! empty( $row['description'] ) || ! empty( $row['image'] );
		}
	)
	: array();

$bst_timeline_count   = count( $bst_t_timeline_lists );
$bst_show_nav         = $bst_timeline_count > 1;

if ( ! empty( $bst_t_headline_check ) || ! empty( $bst_t_timeline_lists ) ) : ?>
	<div id="<?php echo esc_attr( $bst_block_html_id ); ?>" class="timeline-block <?php echo esc_attr( trim( $bst_var_align_class . ' ' . $bst_var_class_name . ' ' . $bst_var_name ) ); ?> block-<?php echo esc_attr( $bst_block_name ); ?>"
		style="<?php echo esc_attr( $bst_block_styles ); ?>">
		<?php echo BaseTheme::the_spacer( $spacer, 'top' ); ?>

		<div class="history-slider">
			<?php if ( ! empty( $bst_t_headline_check ) || $bst_show_nav ) : ?>
				<div class="history-slider__header">
					<?php if ( ! empty( $bst_t_headline_check ) ) : ?>
						<div class="history-slider__title-wrap">
							<?php echo BaseTheme::headline( $bst_t_headline, 'heading-1 block-title mb-0' ); ?>
						</div>
					<?php endif; ?>

					<?php if ( $bst_show_nav ) : ?>
						<div class="history-slider__nav" aria-label="Timeline Navigation">
							<button
								type="button"
								class="history-slider__nav-btn history-slider__nav-btn--prev js-history-prev"
								aria-label="Previous slide">
							</button>
							<button
								type="button"
								class="history-slider__nav-btn history-slider__nav-btn--next js-history-next"
								aria-label="Next slide">
							</button>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>

            <?php if ( ! empty( $bst_t_headline_check ) && ! empty( $bst_t_timeline_lists ) ) : ?>
                <div class="gl-s80"></div>
            <?php endif; ?>

			<?php if ( ! empty( $bst_t_timeline_lists ) ) : ?>
				<div class="swiper history-slider__swiper">
					<div class="swiper-wrapper history-slider__grid">

						<?php foreach ( $bst_t_timeline_lists as $item ) : 
                            $year        = $item['year'] ?? null;
                            $title       = $item['title'] ?? null;
                            $description = $item['description'] ?? null;
                            $image       = $item['image'] ?? null;
                            $image_position = $item['image_position'] ?? 'top';
                            $row_class      = 'top' === $image_position ? 'is-image-top' : 'is-image-bottom';

                            if ( ! empty( $year ) || ! empty( $title ) || ! empty( $description ) || ! empty( $image ) ) : ?>
							<div class="swiper-slide">
								<div class="history-slider__slide--row <?php echo esc_attr( $row_class ); ?>">

									<div class="history-slider__card">
										<?php if ( ! empty( $year ) ) : ?>
											<div class="history-slider__label label-m-semibold">
												<?php echo html_entity_decode( $year ); ?>
											</div>
										<?php endif; ?>

                                        <?php if ( ! empty( $year ) && ! empty( $title ) ) : ?>
                                             <div class="gl-s20"></div>
                                        <?php endif; ?>

										<?php if ( ! empty( $title ) ) : ?>
											<div class="label-2xl-semibold mb-0 history-slider__heading-title">
												<?php echo html_entity_decode( $title ); ?>
											</div>
										<?php endif; ?>

                                        <?php if ( ( ! empty( $year ) || ! empty( $title ) ) && ! empty( $description ) ) : ?>
										    <div class="gl-s20"></div>
                                        <?php endif; ?>

										<?php if ( ! empty( $description ) ) : ?>
											<div class="text-s-regular history-slider__desc">
												<?php echo html_entity_decode( $description ); ?>
											</div>
										<?php endif; ?>
									</div>

									<div class="history-slider__card history-slider__card--image">
										<?php if ( ! empty( $image ) ) : ?>
											<div class="history-slider__img-container">
												<?php echo wp_get_attachment_image( $image, 'thumb_300', array( 'class' => 'history-slider__img' ) ); ?>
											</div>
										<?php endif; ?>
									</div>

								</div>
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
		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider {
			position: relative;
			background: #00661f;
			color: #eaf4e8;
			padding: 10px 0 26px;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__header {
			display: flex;
			align-items: flex-start;
			justify-content: space-between;
			gap: 16px;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__title-wrap {
			max-width: 680px;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__title-wrap .block-title {
			color: #eaf4e8;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__title-wrap .block-title span {
			font-style: italic;
			font-weight: 500;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__nav {
			display: flex;
			align-items: center;
			gap: 12px;
			flex-shrink: 0;
			position: relative;
			z-index: 5;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__nav-btn {
			width: 56px;
			height: 56px;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			border: 0;
			border-radius: 50%;
			background: #b8d94a;
			position: relative;
			cursor: pointer;
			transition: transform 0.25s ease, opacity 0.25s ease;
			box-shadow: 0 4px 14px rgba(0, 0, 0, 0.22);
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__nav-btn::before {
			content: '';
			position: absolute;
			top: 50%;
			left: 50%;
			width: 14px;
			height: 14px;
			border-top: 2px solid #0e6028;
			border-right: 2px solid #0e6028;
			transform: translate(-65%, -50%) rotate(45deg);
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__nav-btn--prev::before {
			transform: translate(-35%, -50%) rotate(-135deg);
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__nav-btn:hover {
			transform: translateY(-2px);
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__nav-btn.swiper-button-disabled {
			opacity: 0.45;
			cursor: not-allowed;
			transform: none;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__swiper {
			overflow: hidden;
			padding: 6px 0;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__grid {
			display: flex;
			align-items: stretch;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__grid .swiper-slide {
			height: auto;
			box-sizing: border-box;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row {
			display: flex;
			flex-direction: column;
			align-items: flex-start;
			gap: 18px;
			position: relative;
			min-height: 230px;
			padding: 0 6px;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-top {
			padding-bottom: 98px;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-bottom {
			padding-top: 98px;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row::before {
			content: '';
			position: absolute;
			left: 0;
			width: 14px;
			height: 14px;
			background: #b8d94a;
			border-radius: 50%;
			z-index: 2;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row::after {
			content: '';
			position: absolute;
			left: 20px;
			right: -18px;
			height: 1px;
			background: rgba(255, 255, 255, 0.72);
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-top::before {
			bottom: 30px;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-top::after {
			bottom: 37px;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-bottom::before {
			top: 30px;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-bottom::after {
			top: 37px;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-bottom .history-slider__card {
			order: 2;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-bottom .history-slider__card--image {
			order: 1;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-top .history-slider__card {
			order: 1;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-top .history-slider__card--image {
			order: 2;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__card {
			min-width: 0;
			width: 100%;
			max-width: 320px;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__label {
			display: inline-flex;
			align-self: flex-start;
			padding: 4px 10px;
			background: #b8d94a;
			color: #0f3a1b;
			border-radius: 4px;
			line-height: 1;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__heading-title {
			line-height: 1.2;
			color: #f5f8f5;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__desc {
			color: rgba(245, 248, 245, 0.88);
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__desc > :last-child {
			margin-bottom: 0;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__card--image {
			display: flex;
			justify-content: flex-start;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__img-container {
			border-radius: 8px;
			overflow: hidden;
			line-height: 0;
			max-width: 260px;
			width: 100%;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__img {
			display: block;
			width: 100%;
			height: auto;
			object-fit: cover;
		}

		@media (max-width: 991px) {
			#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row {
				gap: 14px;
			}

			#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__img-container {
				max-width: 210px;
			}
		}

		@media (max-width: 767px) {
			#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__header {
				flex-direction: column;
				align-items: flex-start;
			}

			#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__nav-btn {
				width: 48px;
				height: 48px;
			}

			#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row {
				gap: 14px;
				min-height: initial;
				padding-top: 0;
				padding-bottom: 42px;
			}

			#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-top {
				display: flex;
				flex-direction: column-reverse;
			}
				
			#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-bottom {
				display: flex;
				flex-direction: column;
			}

			#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-top::before,
			#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-bottom::before {
				bottom: -26px;
				top: auto;
			}

			#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-top::after,
			#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-bottom::after {
				bottom: -19px;
				top: auto;
			}

			#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-bottom .history-slider__card,
			#<?php echo esc_html( $bst_block_html_id ); ?> .history-slider__slide--row.is-image-bottom .history-slider__card--image {
				order: unset;
			}
		}
	</style>

	<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

	<script>
        document.addEventListener('DOMContentLoaded', function () {

            const timelineBlock = document.getElementById('<?php echo esc_js( $bst_block_html_id ); ?>');
            if (!timelineBlock) return;

            const sliderEl = timelineBlock.querySelector('.history-slider__swiper');
            if (!sliderEl) return;

            const nextBtn = timelineBlock.querySelector('.js-history-next');
            const prevBtn = timelineBlock.querySelector('.js-history-prev');

            function initSwiper() {
                if (typeof Swiper === 'undefined') {
                    setTimeout(initSwiper, 100);
                    return;
                }

                const swiper = new Swiper(sliderEl, {
                    slidesPerView: 1.27,
                    spaceBetween: 37,
                    speed: 600,
                    navigation: {
                        prevEl: prevBtn,
                        nextEl: nextBtn,
                    },
                    breakpoints: {
                        768: {
                            slidesPerView: 2.2,
                            spaceBetween: 37,
                        },
                        1024: {
                            slidesPerView: 3.1,
                            spaceBetween: 44,
                        },
                        1200: {
                            slidesPerView: 3.1,
                            spaceBetween: 60,
                        },
                    },
                });

                if (nextBtn) nextBtn.addEventListener('click', () => swiper.slideNext());
                if (prevBtn) prevBtn.addEventListener('click', () => swiper.slidePrev());
            }

            initSwiper();
        });
	</script>

<?php endif; ?>
