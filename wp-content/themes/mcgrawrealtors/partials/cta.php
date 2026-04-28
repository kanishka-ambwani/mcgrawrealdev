<?php
/**
 * Template part for footer cta
 *
 * @link https://developer.wordpress.org/themes/template-files-section/partial-and-miscellaneous-template-files/
 *
 * @package McGraw Realtors
 * @since 1.0.0
 */

list( $bst_var_post_id, $bst_fields, $bst_option_fields, $bst_queried_object ) = BaseTheme::defaults();

$bst_var_cta_visibility = $bst_fields['bst_var_cta_visibility'] ?? '';
$bst_var_choose_cta_option = $bst_fields['bst_var_choose_cta_option'] ?? 'global';

// Theme Options
$bst_var_tocta_title = $bst_option_fields['bst_var_tocta_title'] ?? null;
$bst_var_tocta_description = $bst_option_fields['bst_var_tocta_description'] ?? null;
$bst_var_tocta_button = $bst_option_fields['bst_var_tocta_button'] ?? null;
$bst_var_tocta_image_gallery = $bst_option_fields['bst_var_tocta_image_gallery'] ?? array();

// Page Options
$bst_var_pocta_title = $bst_fields['bst_var_pocta_title'] ?? null;
$bst_var_pocta_description = $bst_fields['bst_var_pocta_description'] ?? null;
$bst_var_pocta_button = $bst_fields['bst_var_pocta_button'] ?? null;
$bst_var_pocta_image_gallery = $bst_fields['bst_var_pocta_image_gallery'] ?? array();

?>

<?php if ( $bst_var_cta_visibility == 'show' ) :

	if ( $bst_var_choose_cta_option === 'manual' ) {
		$title              = $bst_var_pocta_title ?? null;
		$description		= $bst_var_pocta_description ?? null;
		$btn                = $bst_var_pocta_button ?? null;
		$image_gallery		= $bst_var_pocta_image_gallery ?? [];
	} else {
		$title              = $bst_var_tocta_title ?? null;
		$description		= $bst_var_tocta_description ?? null;
		$btn                = $bst_var_tocta_button ?? null;
		$image_gallery		= $bst_var_tocta_image_gallery ?? [];
	}
if(!empty($title) || !empty($description) || !empty($btn) || !empty($image_gallery)) : ?>

<section id="cta-section" class="cta-section">
	<!-- cta Start -->
	<div class="cta-single">
		<div class="wrapper">
			<?php if ( ! empty( $image_gallery ) && is_array( $image_gallery ) ) : ?>
				<div class="gallery-section">
					<?php foreach ( $image_gallery as $index => $image_id ) : 
						if (!empty($image_id)):  ?>
							<div class="cta-image cta-image-<?php echo esc_attr( $index + 1 ); ?>">
								<?php echo wp_get_attachment_image( $image_id, 'thumb_400' ); ?>
							</div>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $title ) || ! empty( $description ) || ! empty( $btn ) ) : ?>
				<div class="content-section">
					<?php if (!empty($title)): ?>
						<h2 class="heading-2">
							<?php echo html_entity_decode( $title ); ?>
						</h2>
					<?php endif; ?>

					<?php if (!empty ($description) ) : ?>
						<div class="description-text">
							<?php echo html_entity_decode( $description ); ?>
						</div>
					<?php endif; ?>

					<?php if (!empty ($btn) ) :
						echo BaseTheme::button( $btn, "site-btn is-style-site-primary-btn"); ?>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<!-- cta End -->
</section>

<?php endif;
endif; ?>