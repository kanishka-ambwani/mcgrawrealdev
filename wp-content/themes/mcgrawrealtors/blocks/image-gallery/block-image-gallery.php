<?php

/**
 * Block Name: Image Gallery
 *
 * Renders a simple two/three-column image gallery based on ACF layouts.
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
$spacer = $bst_block_fields['spacers'] ?? null;
$rows   = $bst_block_fields['bst_ig_images'] ?? array();

$rows = is_array( $rows )
	? array_filter(
		$rows,
		function ( $row ) {

			$layout = $row['select_image_layout'] ?? '';

			if ( 'two-column' === $layout ) {
				return ! empty( $row['two_column']['image_1'] ) || ! empty( $row['two_column']['image_2'] );
			}
			if ( 'three-column' === $layout ) {
				return ! empty( $row['three_column']['image_1'] ) || ! empty( $row['three_column']['image_2'] ) || ! empty( $row['three_column']['image_3'] );
			}

			return false;
		}
	)
	: array();

if ( ! empty( $rows ) ) : 
?>
<div id="<?php echo esc_attr( $bst_block_html_id ); ?>" class="image-gallery <?php echo esc_attr( trim( $bst_var_align_class . ' ' . $bst_var_class_name . ' ' . $bst_var_name ) ); ?>" 
	style="<?php echo esc_attr( $bst_block_styles ); ?>">
		<?php echo BaseTheme::the_spacer( $spacer, 'top' ); ?>

		<div class="image-gallery__grid">
			<?php foreach ( $rows as $row ) :
				$layout = $row['select_image_layout'] ?? '';

				if ( 'two-column' === $layout ) :
					$image1 = $row['two_column']['image_1'] ?? null;
					$image2 = $row['two_column']['image_2'] ?? null;

					if (! empty( $image1 ) ) : ?>
						<div class="image-gallery__item">
							<?php echo wp_get_attachment_image( $image1, 'thumb_800' ); ?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $image2 ) ) : ?>
						<div class="image-gallery__item">
							<?php echo wp_get_attachment_image( $image2, 'thumb_800' ); ?>
						</div>
					<?php endif; ?>

				<?php endif; ?>

				<?php if ( 'three-column' === $layout ) :

					$image1 = $row['three_column']['image_1'] ?? null;
					$image2 = $row['three_column']['image_2'] ?? null;
					$image3 = $row['three_column']['image_3'] ?? null;

					if ( ! empty( $image1 ) ) : ?>
						<div class="image-gallery__item">
							<?php echo wp_get_attachment_image( $image1, 'thumb_400' ); ?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $image2 ) ) : ?>
						<div class="image-gallery__item">
							<?php echo wp_get_attachment_image( $image2, 'thumb_400' ); ?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $image3 ) ) : ?>
						<div class="image-gallery__item">
							<?php echo wp_get_attachment_image( $image3, 'thumb_400' ); ?>
						</div>
					<?php endif; ?>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
		<?php echo BaseTheme::the_spacer( $spacer, 'bottom' ); ?>
	</div>

	<style>
		#<?php echo esc_attr( $bst_block_html_id ); ?> {
			--gallery-gap: 16px;
			background: #0e6028;
			padding: 32px;
			border-radius: 12px;
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .image-gallery__grid {
			display: grid;
			gap: var(--gallery-gap);
			grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
		}

		@media (min-width: 900px) {
			#<?php echo esc_attr( $bst_block_html_id ); ?> .image-gallery__grid {
				grid-template-columns: 1.4fr 1.1fr 1.1fr;
				grid-template-areas:
					"a a b"
					"c d e";
			}

			#<?php echo esc_attr( $bst_block_html_id ); ?> .image-gallery__item:nth-child(1) { grid-area: a; }
			#<?php echo esc_attr( $bst_block_html_id ); ?> .image-gallery__item:nth-child(2) { grid-area: b; }
			#<?php echo esc_attr( $bst_block_html_id ); ?> .image-gallery__item:nth-child(3) { grid-area: c; }
			#<?php echo esc_attr( $bst_block_html_id ); ?> .image-gallery__item:nth-child(4) { grid-area: d; }
			#<?php echo esc_attr( $bst_block_html_id ); ?> .image-gallery__item:nth-child(5) { grid-area: e; }
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .image-gallery__item {
			margin: 0;
			border-radius: 10px;
			overflow: hidden;
			background: #103d1c;
			box-shadow: 0 10px 28px rgba(0, 0, 0, 0.18);
		}

		#<?php echo esc_attr( $bst_block_html_id ); ?> .image-gallery__item img {
			display: block;
			width: 100%;
			height: 100%;
			object-fit: cover;
		}

		@media (max-width: 640px) {
			#<?php echo esc_attr( $bst_block_html_id ); ?> {
				padding: 20px;
			}
		}
	</style>

<?php endif; ?>