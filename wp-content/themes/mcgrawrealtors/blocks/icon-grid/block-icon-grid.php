<?php
/**
 * Block Name: Icon Grid
 *
 * The template for displaying the custom Gutenberg block named Icon Grid.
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
$bst_ig_headline       = $bst_block_fields['bst_ig_headline'] ?? null;
$bst_ig_headline_check = BaseTheme::headline_check( $bst_ig_headline );
$bst_icon_grid_lists   = $bst_block_fields['bst_icon_grid_lists'] ?? null;
$spacer                = $bst_block_fields['spacers'] ?? null;

$bst_icon_grid_lists = is_array( $bst_icon_grid_lists )
	? array_filter(
		$bst_icon_grid_lists,
		function ( $row ) {
			return ! empty( $row['icon'] ) || ! empty( $row['title'] ) || ! empty( $row['description'] );
		}
	)
	: array();

if ( ! empty( $bst_ig_headline_check ) || ! empty( $bst_icon_grid_lists ) ) : ?>
	<div id="<?php echo esc_attr( $bst_block_html_id ); ?>" class="grid-section-variation icon-grid-block <?php echo esc_attr( trim( $bst_var_align_class . ' ' . $bst_var_class_name . ' ' . $bst_var_name ) ); ?> block-<?php echo esc_attr( $bst_block_name ); ?>"
		style="<?php echo esc_attr( $bst_block_styles ); ?>">

		<?php echo BaseTheme::the_spacer( $spacer, 'top' ); ?>
			
		<div class="icon-grid">
			<?php if ( ! empty( $bst_ig_headline_check ) ) : ?>
				<div class="icon-grid__header">
					<?php echo BaseTheme::headline( $bst_ig_headline, 'heading-1 mb-0' ); ?>
				</div>
				<div class="gl-s80"></div>
			<?php endif; ?>

			<?php if ( ! empty( $bst_icon_grid_lists ) ) : ?>
				<div class="icon-grid__lists">
					<?php foreach ( $bst_icon_grid_lists as $item ) :
						$icon        = $item['icon'] ?? null;
						$title       = $item['title'] ?? null;
						$description = $item['description'] ?? null;

						if ( ! empty( $icon ) || ! empty( $title ) || ! empty( $description ) ) : ?>
							<div class="icon-grid__item">
								<?php if ( ! empty( $icon ) ) : ?>
									<div class="icon-grid__icon">
										<?php echo wp_get_attachment_image( $icon, 'thumb_100' ); ?>
									</div>
								<?php endif; ?>

								<?php if ( ! empty( $icon ) && ( ! empty( $title ) ) ) : ?>
									<div class="gl-s24"></div>
								<?php endif; ?>

								<?php if ( ! empty( $title ) ) : ?>
									<div class="icon-grid__title label-2xl-semibold mb-0">
										<?php echo esc_html( $title ); ?>
									</div>
								<?php endif; ?>

								<?php if ( ! empty( $title ) && ! empty( $description ) ) : ?>
									<div class="gl-s12"></div>
								<?php endif; ?>

								<?php if ( ! empty( $description ) ) : ?>
									<div class="icon-grid__desc text-s-regular mb-0">
										<?php echo html_entity_decode( $description ); ?>
									</div>
								<?php endif; ?>
							</div>
						<?php endif;
					endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php echo BaseTheme::the_spacer( $spacer, 'bottom' ); ?>

	</div>
<?php endif; ?>