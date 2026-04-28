<?php
/**
 * Template Name: Blog
 * Template Post Type: page
 */
get_header();

list( $bst_var_post_id, $bst_fields ) = BaseTheme::defaults();
$bst_var_pagetitle = $bst_fields['bst_var_tblgho_title'] ?? get_the_title( $bst_var_post_id );
$bst_var_post_catagories = get_categories();
?>

<section id="hero-section" class="hero-section">
	<div class="blog-hero">
		<div class="wrapper">
			<h1><?php echo esc_html( $bst_var_pagetitle ); ?></h1>

			<ul class="blog-category-filter">
				<li><button class="active" data-term="0">All</button></li>
				<?php foreach ( $bst_var_post_catagories as $cat ) : ?>
					<li><button data-term="<?php echo esc_attr( $cat->slug ); ?>">
						<?php echo esc_html( $cat->name ); ?>
					</button></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

<section class="page-section container-1260">
	<div class="wrapper">

		<div id="ajax-post-wrapper" class="post-archive three-columns">
			<?php
			$paged = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;

			$bst_query = new WP_Query(
				array(
					'post_type'      => 'post',
					'posts_per_page' => get_option( 'posts_per_page' ),
					'paged'          => $paged,
				)
			);

			if ( $bst_query->have_posts() ) :
				while ( $bst_query->have_posts() ) : $bst_query->the_post();
					get_template_part( 'partials/content', 'archive-post' );
				endwhile;
			endif;
			wp_reset_postdata();
			?>
		</div>

		<?php if ( class_exists( 'BaseTheme' ) && $bst_query->max_num_pages > 1 ) : ?>
			<div class="center-align" id="ajax-pagination">
				<?php BaseTheme::ajax_pagination( $bst_query->max_num_pages, $paged, 2 ); ?>
			</div>
		<?php endif; ?>

	</div>
</section>

<?php get_footer(); ?>
