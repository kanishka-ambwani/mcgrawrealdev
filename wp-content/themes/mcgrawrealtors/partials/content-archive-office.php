<?php
/**
 * Template part for displaying Office posts in an archive.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package McGraw Realtors
 * @since 1.0.0
 */

list( $bst_var_post_id, $bst_fields, $bst_option_fields ) = BaseTheme::defaults();

$bst_var_offices_button_text = $args['button_text'] ?? 'See Details';
$bst_offices_address         = $bst_fields['bst_offices_address'] ?? '';
$bst_offices_agents_text     = $bst_fields['bst_offices_agents_text'] ?? '';
$bst_offices_agents_number   = $bst_fields['bst_offices_agents_number'] ?? '';
$bst_offices_listings_text   = $bst_fields['bst_offices_listings_text'] ?? '';
$bst_offices_listings_value  = $bst_fields['bst_offices_listings_number'] ?? '';
$bst_theme_default_image     = $bst_option_fields['bst_var_theme_default_image'] ?? '';
$bst_office_detail_url       = get_permalink();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'office-card' ); ?>>
	<?php if ( has_post_thumbnail() || ! empty( $bst_theme_default_image ) ) : ?>
		<a class="office-card__image-link" href="<?php echo esc_url( $bst_office_detail_url ); ?>">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php BaseTheme::the_featured_image( $bst_var_post_id, 400, array( 'class' => 'office-card__image' ) ); ?>
			<?php else : ?>
				<?php echo wp_get_attachment_image( $bst_theme_default_image, 'thumb_400', array( 'class' => 'office-card__image' ) ); ?>
			<?php endif; ?>
		</a>
	<?php endif; ?>

	<div class="office-card__content">
		<h2 class="office-card__title"><?php the_title(); ?></h2>

		<?php if ( ! empty( $bst_offices_address ) ) : ?>
			<div class="office-card__meta office-card__meta--address">
				<?php echo html_entity_decode( $bst_offices_address ); ?>
			</div>
		<?php endif; ?>
		
		<?php if ( ! empty( $bst_offices_agents_text ) && ! empty( $bst_offices_agents_number ) ) : ?>
			<div class="office-card__meta">
				<?php echo html_entity_decode( $bst_offices_agents_text ); ?>
				<?php if ( ! empty( $bst_offices_agents_text ) && ! empty( $bst_offices_agents_number ) ) : ?>:<?php endif; ?>
				<?php echo html_entity_decode( $bst_offices_agents_number ); ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $bst_offices_listings_text ) && ! empty( $bst_offices_listings_value ) ) : ?>
			<div class="office-card__meta">
				<?php echo html_entity_decode( $bst_offices_listings_text ); ?>
				<?php if ( ! empty( $bst_offices_listings_text ) && ! empty( $bst_offices_listings_value ) ) : ?>:<?php endif; ?>
				<?php echo html_entity_decode( $bst_offices_listings_value ); ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $bst_var_offices_button_text ) || $bst_office_detail_url ) : ?>
			<div class="office-card__actions">
				<?php if ( ! empty( $bst_var_offices_button_text ) ) : ?>
					<a class="office-card__button office-card__button--primary" href="<?php echo esc_url( $bst_office_detail_url ); ?>">
						<?php echo html_entity_decode( $bst_var_offices_button_text ); ?>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<span class="office-card__button office-card__button--secondary">Show Listings</span>
	</div>
</article>
