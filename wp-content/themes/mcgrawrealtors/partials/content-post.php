<?php
/**
 * Template part for displaying single post
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package McGraw Realtors
 * @since 1.0.0
 */

list( $bst_var_post_id, $bst_fields, $bst_option_fields, $bst_queried_object ) = BaseTheme::defaults();

$bst_var_post_categories  = get_the_category( $bst_var_post_id );
$bst_var_primary_category = $bst_var_post_categories[0] ?? null;
$bst_var_post_title       = get_the_title( $bst_var_post_id );
$bst_var_post_date        = get_the_date( 'F j Y', $bst_var_post_id );
$bst_var_back_link        = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog/' );
$bst_var_read_time        = BaseTheme::get_post_read_time( $bst_var_post_id );
$bst_theme_default_image  = get_field( 'bst_var_theme_default_image', 'option' );
$bst_var_featured_img     = get_the_post_thumbnail_url( $bst_var_post_id, 'thumb_600' );

if ( empty( $bst_var_featured_img ) && $bst_theme_default_image ) {
	$bst_var_featured_img = wp_get_attachment_image_url( $bst_theme_default_image, 'thumb_600' );
}

$bst_var_featured_img = $bst_var_featured_img ?: BASETHEME_DEFAULT_IMAGE;

$bst_theme_default_avatar      = $bst_option_fields['bst_var_theme_default_avatar__'];
$bst_default_avatar_hero       = $bst_theme_default_avatar ? wp_get_attachment_image_url( $bst_theme_default_avatar, 'thumb_100' ) : '';
$bst_default_avatar_author_bio = $bst_theme_default_avatar ? wp_get_attachment_image_url( $bst_theme_default_avatar, 'thumb_200' ) : '';
$bst_default_avatar_author_bio = $bst_default_avatar_author_bio ?: $bst_default_avatar_hero;

// Author fields.
$bst_show_bio          = $bst_fields( 'bst_var_bio_visibility', $bst_var_post_id );
$bst_bio_title         = get_field( 'bst_var_author_card_title', $bst_var_post_id );
$bst_selected_author_id = get_field( 'bst_var_select_author', $bst_var_post_id );
$bst_author_id          = $bst_selected_author_id ?: get_post_field( 'post_author', $bst_var_post_id );

if ( $bst_selected_author_id ) {
	$bst_var_author_name   = get_the_author_meta( 'display_name', $bst_selected_author_id );
	$bst_var_author_avatar_id = get_field( 'profile_picture', 'user_' . $bst_selected_author_id );
	$bst_var_author_avatar    = ! empty( $bst_var_author_avatar_id ) ? wp_get_attachment_image_url( $bst_var_author_avatar_id, 'thumb_100' ) : $bst_default_avatar_hero;
} else {
	list( $bst_var_author_avatar, $bst_var_author_name ) = BaseTheme::get_author_data( $bst_var_post_id );
	$bst_var_author_avatar_id = get_field( 'profile_picture', 'user_' . $bst_author_id );
	$bst_var_author_avatar    = ! empty( $bst_var_author_avatar_id ) ? wp_get_attachment_image_url( $bst_var_author_avatar_id, 'thumb_100' ) : $bst_default_avatar_hero;
}

$bst_author_bio_name = '';
$bst_author_bio_text = '';
$bst_author_bio_img  = '';

if ( $bst_author_id ) {
	$bst_author_bio_name = get_the_author_meta( 'display_name', $bst_author_id );
	$bst_author_bio_text = get_the_author_meta( 'description', $bst_author_id );
	$bst_author_bio_img_id = get_field( 'profile_picture', 'user_' . $bst_author_id );
	$bst_author_bio_img    = ! empty( $bst_author_bio_img_id ) ? wp_get_attachment_image_url( $bst_author_bio_img_id, 'thumb_200' ) : $bst_default_avatar_author_bio;
}

// Related posts fields.
$bst_related_title    = get_field( 'related_posts_title', $bst_var_post_id );
$bst_global_title     = get_field( 'related_posts_title', 'option' );
$bst_related_type     = get_field( 'related_posts_type', $bst_var_post_id );
$bst_related_manual   = get_field( 'manual_selection', $bst_var_post_id );
$bst_related_category = get_field( 'by_category_selection', $bst_var_post_id );

$bst_related_posts_args = array(
	'post_type'      => 'post',
	'posts_per_page' => 4,
	'post__not_in'   => array( $bst_var_post_id ),
);

if ( 'manual' === $bst_related_type && ! empty( $bst_related_manual ) ) {
	$bst_related_posts_args['post__in'] = $bst_related_manual;
	$bst_related_posts_args['orderby']  = 'post__in';
} elseif ( 'by-category' === $bst_related_type && ! empty( $bst_related_category ) ) {
	$bst_related_posts_args['category__in'] = (array) $bst_related_category;
} else {
	$bst_related_posts_args['orderby'] = 'date';
	$bst_related_posts_args['order']   = 'DESC';
}

$bst_related_posts_query = new WP_Query( $bst_related_posts_args );
$bst_has_related_posts   = $bst_related_posts_query->have_posts();
?>

<!-- hero start -->
<section id="hero-section" class="container-1180 hero-block hero-section blog-detail-hero bg-primary-green">
	<div class="hero-blog__hero-deafult">
		<div class="gl-s64"></div>
		<div class="wrapper">
			<a href="<?php echo esc_url( $bst_var_back_link ); ?>" class="blog-detail-hero__back-btn">
				<span class="blog-detail-hero__back-btn-circle">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/src/images/back-arrow.svg' ); ?>" alt="" class="blog-detail-hero__back-btn-icon">
				</span>
				<span class="blog-detail-hero__back-btn-text label-s-medium">Back</span>
			</a>
			<div class="gl-s32"></div>
			<div class="blog-detail featured-blog-post">
				<div class="blog-detail__news">
					<div class="blog-detail__item">
						<div class="blog-detail__col-left">
							<div class="blog-detail__content">
								<div class="blog-detail__sub-tag tag-with-date">
									<?php if ( ! empty( $bst_var_primary_category ) ) { ?>
										<a href="<?php echo esc_url( get_category_link( $bst_var_primary_category->term_id ) ); ?>" class="blog-tag label-2xs-medium"><?php echo esc_html( $bst_var_primary_category->name ); ?></a>
									<?php } ?>

									<div class="blog-detail__date-wrap date-with-icon">
										<div class="blog-detail__date-img date-img">
											<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/src/images/calendar-ic.svg' ); ?>" alt="">
										</div>
										<div class="blog-detail__date-text label-2xs-medium"><?php echo esc_html( $bst_var_post_date ); ?></div>
									</div>
								</div>
								<div class="gl-s30"></div>
								<h1 class="heading-4 blog-detail__block-title mb-0"><?php echo esc_html( $bst_var_post_title ); ?></h1>

								<?php if ( ! empty( $bst_var_author_name ) ) : ?>
									<div class="gl-s30"></div>
									<div class="inner-blog-post-row-flex">
										<?php if ( ! empty( $bst_var_author_avatar ) ) : ?>
											<div class="circle-img">
												<img src="<?php echo esc_url( $bst_var_author_avatar ); ?>" alt="<?php echo esc_attr( $bst_var_author_name ); ?>">
											</div>
										<?php endif; ?>
										<div class="post-inner">
											<div class="post-by label-2xs-regular">
												Posted by
											</div>
											<div class="gl-s4"></div>
											<div class="author-name label-m-medium">
												<?php echo esc_html( $bst_var_author_name ); ?>
											</div>
										</div>
									</div>
								<?php endif; ?>
							</div>
						</div>

						<div class="blog-detail__col-right">
							<div class="blog-detail__img-wrap">
								<img src="<?php echo esc_url( $bst_var_featured_img ); ?>" alt="<?php echo esc_attr( $bst_var_post_title ); ?>" class="blog-detail__img">
							</div>
						</div>
					</div>
				</div>
				<div class="gl-s52"></div>
				<hr class="md-none">
				<div class="gl-s24 md-none"></div>
				<div class="share-icon-wrapper">
					<div class="share-icon-wrapper__left-content">
						<span class="label-m-medium share-icon-wrapper__label">Share:</span>
						<?php BaseTheme::the_social_share_icons(); ?>
					</div>
					<hr class="desktop-none">
					<div class="share-icon-wrapper__right-content">
						<div class="share-icon-wrapper__time label-m-medium">
							<span>Reading time:</span>
							<span class="time-count">
								<?php echo esc_html( $bst_var_read_time . ' ' . ( 1 === $bst_var_read_time ? 'min' : 'mins' ) ); ?>
							</span>
						</div>
					</div>
				</div>
				<div class="gl-s24"></div>
			</div>
		</div>
	</div>
</section>

<!-- hero end -->

<section class="container-1180">
    <div class="wrapper">
        <div class="gl-s96"></div>
        <div class="blog-detail-content">
            <div class="blog-detail-content__inner">
                <div class="blog-detail-content__col-left">
					<?php the_content(); ?>
					<?php if ( ! empty( $bst_show_bio ) && ( ! empty( $bst_bio_title ) || ! empty( $bst_author_bio_name ) || ! empty( $bst_author_bio_text ) || ! empty( $bst_author_bio_img ) ) ) : ?>
						<div class="author-bio-block">
							<div class="author-bio">
								<?php if ( ! empty( $bst_bio_title ) ) : ?>
									<div class="author-bio__header">
										<h4 class="label-m-medium author-bio__title mb-0">
											<?php echo esc_html( $bst_bio_title ); ?>
										</h4>
									</div>
								<?php endif; ?>
								<div class="author-bio__content">
									<?php if ( ! empty( $bst_author_bio_img ) ) : ?>
										<div class="author-bio__img-wrap">
											<img src="<?php echo esc_url( $bst_author_bio_img ); ?>" alt="<?php echo esc_attr( $bst_author_bio_name ); ?>" class="author-bio__img">
										</div>
									<?php endif; ?>

									<?php if ( ! empty( $bst_author_bio_name ) || ! empty( $bst_author_bio_text ) ) : ?>
										<div class="author-bio__info">
											<?php if ( ! empty( $bst_author_bio_name ) ) : ?>
												<div class="label-2xl-medium author-bio__name mb-0">
													<?php echo esc_html( $bst_author_bio_name ); ?>
												</div>
											<?php endif; ?>
											<?php if ( ! empty( $bst_author_bio_name ) && ! empty( $bst_author_bio_text ) ) : ?>
												<div class="gl-s20"></div>
											<?php endif; ?>
											<?php if ( ! empty( $bst_author_bio_text ) ) : ?>
												<div class="text-m-regular author-bio__text mb-0">
													<?php echo esc_html( $bst_author_bio_text ); ?>
												</div>
											<?php endif; ?>
										</div>
									<?php endif; ?>
								</div>
							</div>
						</div>
					<?php endif; ?>
                </div>
                <div class="blog-detail-content__col-right">
					<?php if ( ! empty( $bst_has_related_posts ) ) : ?>
						<div class="blog-detail-content__sidebar bg-secondary-grey-green">
							<div class="blog-detail-content__sidebar--row">
								<div class="blog-detail-content__sidebar-title label-m-medium">
									<?php
									if ( ! empty( $bst_related_title ) ) {
										echo esc_html( $bst_related_title );
									} elseif ( ! empty( $bst_global_title ) ) {
										echo esc_html( $bst_global_title );
									} else {
										esc_html_e( 'Read also', 'mcgraw_realtors' );
									}
									?>
								</div>
							</div>

							<div class="gl-s24"></div>

							<div class="blog-detail-content__sidebar-list">
								<?php while ( $bst_related_posts_query->have_posts() ) : ?>
									<?php
									$bst_related_posts_query->the_post();
									$bst_thumb = get_the_post_thumbnail_url( get_the_ID(), 'thumb_200' ) ?: BASETHEME_DEFAULT_IMAGE;
									?>
									<a href="<?php the_permalink(); ?>" class="blog-detail-content__sidebar-item">
										<div class="blog-detail-content__sidebar-img-wrap">
											<img src="<?php echo esc_url( $bst_thumb ); ?>" alt="<?php the_title_attribute(); ?>" class="blog-detail-content__sidebar-img">
										</div>
										<div class="blog-detail-content__sidebar-text label-s-medium">
											<?php the_title(); ?>
										</div>
									</a>
								<?php endwhile; ?>
								<?php wp_reset_postdata(); ?>
							</div>
						</div>
					<?php endif; ?>
				</div>
            </div>
        </div>
    </div>
    <div class="gl-s128"></div>
    <div class="gl-s96"></div>
</section>

<style>
	/* ================= HERO ================= */

	.blog-detail-hero {
		background: #00561f;
		color: #f4f1e8;
		padding-bottom: 32px;
	}

	.blog-detail-hero .wrapper {
		max-width: 1180px;
		margin: 0 auto;
		padding: 0 24px;
	}

	.blog-detail__item {
		display: grid;
		grid-template-columns: minmax(0, 1.08fr) minmax(320px, 414px);
		gap: 48px;
		align-items: center;
	}

	.blog-detail__sub-tag {
		display: flex;
		align-items: center;
		flex-wrap: wrap;
		gap: 18px;
	}

	.blog-tag {
		padding: 6px 12px;
		border-radius: 999px;
		background: #b8d63a;
		color: #0c4b1b;
		font-size: 14px;
		font-weight: 600;
	}

	.blog-detail__block-title {
		max-width: 620px;
		font-size: clamp(42px, 5vw, 60px);
		line-height: 0.98;
		letter-spacing: -0.02em;
	}

	.blog-detail__img-wrap {
		border-radius: 14px;
		overflow: hidden;
	}

	.blog-detail__img {
		width: 100%;
		min-height: 295px;
		object-fit: cover;
	}

	/* ================= SHARE ================= */

	.share-icon-wrapper {
		display: flex;
		justify-content: space-between;
		align-items: center;
		gap: 24px;
	}

	.share-icon-wrapper__left-content {
		display: flex;
		align-items: center;
		gap: 14px;
	}

	.share-icon-wrapper__time {
		display: flex;
		align-items: center;
		gap: 6px;
	}

	.time-count {
		color: #b8d63a;
	}

	/* ================= CONTENT LAYOUT ================= */

	.blog-detail-content__inner {
		display: grid;
		grid-template-columns: 1fr 320px;
		gap: 48px;
	}

	/* LEFT CONTENT */

	.blog-detail-content__col-left {
		width: 100%;
	}

	.blog-detail-content__col-left h2,
	.blog-detail-content__col-left h3 {
		margin-bottom: 0;
	}

	.blog-detail-content__col-left p {
		margin-bottom: 16px;
	}

	.blog-detail-content__col-left ul {
		padding-left: 20px;
	}

	.blog-detail-content__col-left figure img {
		width: 100%;
		border-radius: 8px;
	}

	/* ================= VIDEO BLOCK ================= */

	.theme-video__block {
		position: relative;
	}

	.theme-video__image-wrapper {
		position: relative;
		border-radius: 12px;
		overflow: hidden;
	}

	.theme-video__poster {
		width: 100%;
		display: block;
	}

	.theme-video__play-button {
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
		width: 64px;
		height: 64px;
		background: #b8d63a;
		border-radius: 50%;
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.theme-video__play-icon {
		width: 0;
		height: 0;
		border-top: 8px solid transparent;
		border-bottom: 8px solid transparent;
		border-left: 12px solid #0c4b1b;
	}

	/* ================= SIDEBAR ================= */

	.blog-detail-content__sidebar {
		padding: 20px;
		border-radius: 12px;
		position: sticky;
		top: 100px;
	}

	.blog-detail-content__sidebar-list {
		display: flex;
		flex-direction: column;
		gap: 16px;
	}

	.blog-detail-content__sidebar-item {
		display: flex;
		gap: 12px;
		text-decoration: none;
	}

	.blog-detail-content__sidebar-img-wrap {
		width: 80px;
		height: 60px;
		border-radius: 6px;
		overflow: hidden;
	}

	.blog-detail-content__sidebar-img-wrap img {
		width: 100%;
		height: 100%;
		object-fit: cover;
	}

	/* ================= AUTHOR BIO ================= */

	.author-bio-block {
		padding: 24px;
		border-radius: 12px;
		background: #f4f1e8;
	}

	.author-bio__content {
		display: flex;
		gap: 20px;
		align-items: center;
	}

	.author-bio__img-wrap {
		width: 80px;
		height: 80px;
		border-radius: 50%;
		overflow: hidden;
	}

	.author-bio__img {
		width: 100%;
		height: 100%;
		object-fit: cover;
	}

	/* ================= RESPONSIVE ================= */

	@media (max-width: 991px) {

		.blog-detail__item {
			grid-template-columns: 1fr;
		}

		.blog-detail__col-right {
			order: -1;
		}

		.blog-detail-content__inner {
			grid-template-columns: 1fr;
		}

		.blog-detail-content__sidebar {
			position: relative;
			top: auto;
		}

		.share-icon-wrapper {
			flex-direction: column;
			align-items: flex-start;
		}
	}

	@media (max-width: 767px) {

		.blog-detail__block-title {
			font-size: 34px;
		}

		.theme-video__play-button {
			width: 48px;
			height: 48px;
		}
	}

</style>
