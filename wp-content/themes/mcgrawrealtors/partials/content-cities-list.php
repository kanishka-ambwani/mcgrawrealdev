<?php
/**
 * Template part for displaying City posts in the cities list.
 *
 * @package McGraw Realtors
 * @since 1.0.0
 */

list( $bst_var_post_id, $bst_fields, $bst_option_fields ) = BaseTheme::defaults();

$bst_city_list_image     = $bst_fields['bst_var_city_list_image'] ?? '';
$bst_theme_default_image = $bst_option_fields['bst_var_theme_default_image'] ?? '';
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'city-card' ); ?>>
	<a href="<?php the_permalink(); ?>" class="city-card__image-wrap">
		<?php if ( ! empty( $bst_city_list_image ) ) : ?>
			<?php echo wp_get_attachment_image( $bst_city_list_image, 'thumb_300', array( 'class' => 'city-card__image' ) ); ?>
		<?php elseif ( has_post_thumbnail() ) : ?>
			<?php BaseTheme::the_featured_image( $bst_var_post_id, 300, array( 'class' => 'city-card__image' ) ); ?>
		<?php elseif ( ! empty( $bst_theme_default_image ) ) : ?>
			<?php echo wp_get_attachment_image( $bst_theme_default_image, 'thumb_300', array( 'class' => 'city-card__image' ) ); ?>
		<?php else : ?>
			<img class="city-card__image city-card__image--placeholder" src="<?php echo esc_url( BASETHEME_DEFAULT_IMAGE ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
		<?php endif; ?>

		<h2 class="city-card__title"><?php echo html_entity_decode( get_the_title() ); ?></h2>
	</a>
</article>