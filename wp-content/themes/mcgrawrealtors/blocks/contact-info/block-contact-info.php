<?php
/**
 * Block Name: Contact Info
 *
 * The template for displaying the custom Gutenberg block named Contact Info.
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
$bst_ci_headline = $bst_block_fields['bst_ci_headline'] ?? null;
$bst_ci_headline_check = BaseTheme::headline_check($bst_ci_headline);
$bst_ci_address = $bst_block_fields['bst_ci_address'] ?? null; 
$bst_ci_phone = $bst_block_fields['bst_ci_phone'] ?? null;
$bst_ci_map_embed = $bst_block_fields['bst_ci_map_embed'] ?? null;
$bst_ci_button = $bst_block_fields['bst_ci_button'] ?? null;
$spacer = $bst_block_fields['spacers'] ?? null;

$bst_ci_phone_link = ! empty( $bst_ci_phone ) ? preg_replace( '/[^0-9\+]/', '', $bst_ci_phone ) : '';

if ( ! empty( $bst_ci_headline_check ) || ! empty( $bst_ci_address ) || ! empty( $bst_ci_phone ) || ! empty( $bst_ci_map_embed ) || ! empty( $bst_ci_button ) ) : ?>
	<div id="<?php echo esc_attr( $bst_block_html_id ); ?>" class="contact-info-block <?php echo esc_attr( trim( $bst_var_align_class . ' ' . $bst_var_class_name . ' ' . $bst_var_name ) ); ?> block-<?php echo esc_attr( $bst_block_name ); ?>"
		style="<?php echo esc_attr( $bst_block_styles ); ?>">
		<?php echo BaseTheme::the_spacer( $spacer, 'top' ); ?>

		<div class="contact-info">
            <?php if ( ! empty( $bst_ci_map_embed) ) : ?>
                <div class="contact-info__map">
                    <?php if ( ! empty( $bst_ci_map_embed ) ) : ?>
                        <?php echo html_entity_decode( $bst_ci_map_embed );  ?>
                    <?php else : ?>
                        <div class="contact-info__map-fallback" aria-hidden="true"></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ( ! empty( $bst_ci_headline_check ) || ! empty( $bst_ci_address ) || ! empty( $bst_ci_phone ) || ! empty( $bst_ci_button ) ) : ?>
                <div class="contact-info__content">
                    <?php if ( ! empty( $bst_ci_headline_check ) ) : ?>
                        <?php echo BaseTheme::headline( $bst_ci_headline, 'heading-2 mb-0 contact-info__title' ); ?>
                    <?php endif; ?>
                    
                    <?php if ( ! empty( $bst_ci_headline_check ) || ! empty( $bst_ci_address ) ) : ?>
                        <div class="gl-s36"></div>
                    <?php endif; ?>

                    <?php if ( ! empty( $bst_ci_address ) ) : ?>
                        <div class="contact-info__row">
                            <span class="contact-info__icon" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10 2.5C6.96243 2.5 4.5 4.96243 4.5 8C4.5 12.125 10 17.5 10 17.5C10 17.5 15.5 12.125 15.5 8C15.5 4.96243 13.0376 2.5 10 2.5Z" fill="#005E23"/>
                                    <circle cx="10" cy="8" r="2.2" fill="#AFE043"/>
                                </svg>
                            </span>
                            <div class="text-l-regular contact-info__text">
                                <?php echo html_entity_decode( $bst_ci_address ); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( $bst_ci_address && $bst_ci_phone ) : ?>
                        <div class="gl-s30"></div>
                    <?php endif; ?>

                    <?php if ( ! empty( $bst_ci_phone ) ) : ?>
                        <div class="contact-info__row">
                            <span class="contact-info__icon" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4.325 2.5C4.095 2.5 3.87667 2.60167 3.72917 2.7775L2.12167 4.69583C1.85 5.02333 1.78583 5.485 1.95667 5.875C3.42583 9.2525 5.99583 11.8217 9.3725 13.29C9.7625 13.46 10.2233 13.395 10.5517 13.1242L12.4708 11.5167C12.6467 11.3683 12.7475 11.15 12.7475 10.92V7.58333C12.7475 7.12333 12.39 6.7425 11.93 6.71333L9.0075 6.51583C8.6675 6.49333 8.3475 6.67 8.18 6.96667L7.32583 8.50333C5.97583 7.85083 4.89 6.765 4.2375 5.415L5.775 4.56083C6.07167 4.39333 6.24833 4.0725 6.22583 3.73333L6.02833 0.81C5.99917 0.35 5.61833 -0.00750001 5.15833 -0.00750001H4.325V2.5Z" transform="translate(3.5 3.5)" fill="#005E23"/>
                                </svg>
                            </span>
                            <?php if ( ! empty( $bst_ci_phone_link ) ) : ?>
                                <a class="text-l-regular contact-info__phone" href="tel:<?php echo esc_attr( $bst_ci_phone_link ); ?>">
                                    <?php echo html_entity_decode( $bst_ci_phone ); ?>
                                </a>
                            <?php else : ?>
                                <div class="text-l-regular contact-info__text"><?php echo html_entity_decode( $bst_ci_phone ); ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( ( $bst_ci_address || $bst_ci_phone ) && $bst_ci_button ) : ?>
                        <div class="gl-s40"></div>
                    <?php endif; ?>

                    <?php if ( ! empty( $bst_ci_button ) ) : ?>
                        <?php echo BaseTheme::button( $bst_ci_button, 'contact-info__btn' ); ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
		</div>
		<?php echo BaseTheme::the_spacer( $spacer, 'bottom' ); ?>
	</div>

	<style>
		#<?php echo esc_html( $bst_block_html_id ); ?> .contact-info {
			display: grid;
			grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr);
			border-radius: 10px;
			overflow: hidden;
			background: #eef0ee;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .contact-info__map {
			min-height: 320px;
			background: #dfe7df;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .contact-info__map iframe {
			display: block;
			width: 100%;
			height: 100%;
			min-height: 320px;
			border: 0;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .contact-info__map-fallback {
			height: 100%;
			min-height: 320px;
			background: linear-gradient(135deg, #c9d8c9 0%, #e4ece4 100%);
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .contact-info__content {
			padding: 28px 28px 32px;
			display: flex;
			flex-direction: column;
			justify-content: flex-start;
			color: #0b4f24;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .contact-info__title {
			color: #0b4f24;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .contact-info__row {
			display: flex;
			align-items: flex-start;
			gap: 10px;
			color: #0b4f24;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .contact-info__icon {
			display: inline-flex;
			flex-shrink: 0;
			margin-top: 2px;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .contact-info__text,
		#<?php echo esc_html( $bst_block_html_id ); ?> .contact-info__phone {
			color: #0b4f24;
			line-height: 1.4;
			text-decoration: none;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .contact-info__phone:hover {
			text-decoration: underline;
		}

		#<?php echo esc_html( $bst_block_html_id ); ?> .contact-info__btn {
			align-self: flex-start;
			letter-spacing: 0.1em;
		}

		@media (max-width: 991px) {
			#<?php echo esc_html( $bst_block_html_id ); ?> .contact-info {
				grid-template-columns: 1fr;
			}

			#<?php echo esc_html( $bst_block_html_id ); ?> .contact-info__map,
			#<?php echo esc_html( $bst_block_html_id ); ?> .contact-info__map iframe,
			#<?php echo esc_html( $bst_block_html_id ); ?> .contact-info__map-fallback {
				min-height: 280px;
			}
		}
	</style>
<?php endif; ?>
