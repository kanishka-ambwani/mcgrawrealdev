<?php
/**
 * Block Name: Theme Video
 *
 * The template for displaying the custom Gutenberg block named Theme Video.
 *
 * @link https://www.advancedcustomfields.com/resources/blocks/
 *
 * @package Base Theme Package
 * @since 1.0.0
 */

list( $bst_block_id, $bst_block_fields ) = BaseTheme::defaults( $block['id'] );

// Set the block name for its ID & class from its file name.
$bst_block_name   = str_replace( 'acf/', '', $block['name'] );
$bst_block_styles = BaseTheme::convert_to_css( $block );
$bst_var_name     = '';

// Set the preview thumbnail for this block for Gutenberg editor view.
if ( isset( $block['data']['preview'] ) ) {
	echo '<img src="' . esc_url( get_template_directory_uri() . '/blocks/' . $bst_block_name . '/' . $block['data']['preview'] ) . '" style="width:100%; height:auto;">';
}

// Create align class ("alignwide") from block setting ("wide").
$bst_var_align_class = ! empty( $block['align'] ) ? 'align' . $block['align'] : '';

// Get the class name for the block to be used for it.
$bst_var_class_name = $block['className'] ?? '';

// Making the unique ID for the block.
$bst_block_html_id = ! empty( $block['anchor'] ) ? $block['anchor'] : 'block-' . $bst_block_name . '-' . $block['id'];

// Making the unique ID for the block.
if ( ! empty( $block['name'] ) ) {
	$bst_var_name = 'block-' . str_replace( '/', '-', $block['name'] );
}

// Block variables.
$opts              = $bst_block_fields['bst_tv_video_options'] ?? [];
$choose_video_type = $opts['choose_video_type'] ?? '';
$youtube_id        = $opts['youtube_video_url'] ?? '';
$vimeo_id          = $opts['vimeo_video_url'] ?? '';
$upload_video_url  = $opts['video_file'] ?? '';
$upload_thumbnail  = $opts['thumbnail_image'] ?? '';
$spacer            = $bst_block_fields['spacers'] ?? null;

$video_url     = '';
$thumbnail_url = '';
$modal_id      = $bst_block_html_id . '-modal';

$theme_default = get_field( 'bst_var_theme_default_image', 'option' );

if ( $choose_video_type === 'youtube' && $youtube_id ) {
	$video_url     = 'https://www.youtube.com/embed/' . $youtube_id . '?autoplay=1&rel=0';
	$thumbnail_url = 'https://img.youtube.com/vi/' . $youtube_id . '/maxresdefault.jpg';
} elseif ( $choose_video_type === 'vimeo' && $vimeo_id ) {
	$video_url     = 'https://player.vimeo.com/video/' . $vimeo_id . '?autoplay=1&muted=1';
	$thumbnail_url = 'https://vumbnail.com/' . $vimeo_id . '.jpg';
} elseif ( $choose_video_type === 'upload' && $upload_video_url ) {
	$video_url     = $upload_video_url;
	$thumbnail_url = $upload_thumbnail ? wp_get_attachment_image_url( $upload_thumbnail, 'thumb_1200' ) : '';
}

if ( ! $thumbnail_url && $theme_default ) {
	$thumbnail_url = is_numeric( $theme_default )
		? wp_get_attachment_image_url( $theme_default, 'thumb_1200' )
		: $theme_default;
}
?>

<?php if ( ! empty( $video_url ) ) : ?>
<div id="<?php echo esc_attr( $bst_block_html_id ); ?>"
	class="<?php echo esc_attr( trim( $bst_var_align_class . ' ' . $bst_var_class_name . ' ' . $bst_var_name ) ); ?> block-<?php echo esc_attr( $bst_block_name ); ?>"
	style="<?php echo esc_attr( $bst_block_styles ); ?>">

	<?php echo BaseTheme::the_spacer( $spacer, 'top' ); ?>

	<div class="theme-video theme-video__block">
		<div class="theme-video__image-wrapper">
			<a href="#<?php echo esc_attr( $modal_id ); ?>" class="theme-video__link" role="button" aria-label="Play Video" data-lity>
				<?php if ( ! empty( $thumbnail_url ) ) : ?>
					<picture>
						<img src="<?php echo esc_url( $thumbnail_url ); ?>" class="theme-video__poster" alt="Video poster">
					</picture>
					<div class="theme-video__play-button" aria-hidden="true">
						<span class="theme-video__play-icon"></span>
					</div>
				<?php endif; ?>
			</a>
		</div>
	</div>

	<div id="<?php echo esc_attr( $modal_id ); ?>" class="lity-hide lity-container--large">
		<div class="lity-content-design video-content-design">
			<div class="video-wrapper">
				<?php if ( $choose_video_type === 'upload' ) : ?>
					<video controls autoplay playsinline preload="metadata"
						<?php echo $thumbnail_url ? 'poster="' . esc_url( $thumbnail_url ) . '"' : ''; ?>>
						<source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4">
					</video>
				<?php else : ?>
					<iframe src="<?php echo esc_url( $video_url ); ?>" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen loading="lazy">
					</iframe>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php echo BaseTheme::the_spacer( $spacer, 'bottom' ); ?>
</div>
<?php endif; ?>